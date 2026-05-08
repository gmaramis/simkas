<?php

namespace App\Http\Controllers;

use App\Models\ExpenseRequest;
use App\Models\ExpenseRequestPurchaseReceipt;
use App\Models\Pos;
use App\Models\Reimbursement;
use App\Models\ReimbursementItem;
use App\Models\Transaction;
use App\Services\BookPeriodService;
use App\Services\FonnteService;
use App\Support\FundRealizationAccess;
use App\Support\LimitedFundCoordinatorAccess;
use App\Support\NavNotificationCache;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class RealizationController extends Controller
{
    public function index(Request $request)
    {
        // Get filter parameters
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');
        $userId = $request->get('user_id');
        $posId = $request->get('pos_id');
        $search = $request->get('search');
        $timelinePerPage = max(5, min(50, (int) $request->get('per_page', 10)));
        $listPerPage = max(5, min(50, (int) $request->get('list_per_page', 15)));

        $restrictLimitedFund = LimitedFundCoordinatorAccess::restrictedToLimitedFundCoordinator($request->user());
        $allowedFundPosIds = FundRealizationAccess::allowedFundPosIds($request->user());

        $approvedBase = ExpenseRequest::withRelations()
            ->approved()
            ->notRealized();
        if ($restrictLimitedFund) {
            $approvedBase->where('user_id', $request->user()->id);
            if ($allowedFundPosIds !== []) {
                $approvedBase->whereIn('pos_id', $allowedFundPosIds);
            }
        }
        $approvedRequests = $approvedBase
            ->orderBy('approved_at', 'desc')
            ->paginate($listPerPage, ['*'], 'pending_page')
            ->withQueryString();

        $realizedBase = ExpenseRequest::withRelations()
            ->approved()
            ->realized();
        if ($restrictLimitedFund) {
            $realizedBase->where('user_id', $request->user()->id);
            if ($allowedFundPosIds !== []) {
                $realizedBase->whereIn('pos_id', $allowedFundPosIds);
            }
        }
        $realizedRequests = $realizedBase
            ->orderBy('realized_at', 'desc')
            ->paginate($listPerPage, ['*'], 'realized_page')
            ->withQueryString();

        if ($restrictLimitedFund) {
            $request->merge([
                'user_id' => $request->user()->id,
            ]);
            if (count($allowedFundPosIds) === 1) {
                $request->merge(['pos_id' => $allowedFundPosIds[0]]);
            }
        }
        $timelinePosFilter = $restrictLimitedFund && count($allowedFundPosIds) > 1
            ? $allowedFundPosIds
            : null;
        $groupedRealizationsPaginated = $this->buildGroupedTimelinePaginator($request, $timelinePerPage, $timelinePosFilter);

        // Optimasi: Cache filter options yang jarang berubah
        $users = Cache::remember('realization_users_list', 1800, function () {
            return \App\Models\User::whereHas('expenseRequests', function ($query) {
                $query->whereNotNull('realized_at');
            })->orderBy('name')->get();
        });

        $posList = Cache::remember('realization_pos_list', 1800, function () {
            return Pos::whereHas('transactions', function ($query) {
                $query->where('type', 'EXPENSE')->whereNotNull('reference_id');
            })->orderBy('name')->get();
        });

        // Pass filter values to view
        $filters = [
            'date_from' => $dateFrom,
            'date_to' => $dateTo,
            'user_id' => $userId,
            'pos_id' => $posId,
            'search' => $search,
            'per_page' => $timelinePerPage,
            'list_per_page' => $listPerPage,
        ];

        return view('realization.index', compact(
            'approvedRequests',
            'realizedRequests',
            'groupedRealizationsPaginated',
            'users',
            'posList',
            'filters'
        ));
    }

    /**
     * Timeline: paginasi per pengajuan (reference_id) tanpa memuat semua transaksi ke memori.
     */
    protected function buildGroupedTimelinePaginator(Request $request, int $perPage, ?array $restrictPosIds = null): LengthAwarePaginator
    {
        $pageName = 'page';
        $baseQuery = Transaction::query()
            ->where('type', 'EXPENSE')
            ->whereNotNull('reference_id')
            ->whereHas('expenseRequest', static function ($query) {
                $query->whereNotNull('realized_at');
            });

        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');
        if ($dateFrom) {
            $baseQuery->whereDate('created_at', '>=', $dateFrom);
        }
        if ($dateTo) {
            $baseQuery->whereDate('created_at', '<=', $dateTo);
        }
        if ($request->filled('user_id')) {
            $uid = (int) $request->user_id;
            $baseQuery->whereHas('expenseRequest', static fn ($q) => $q->where('user_id', $uid));
        }
        if ($restrictPosIds !== null && $restrictPosIds !== []) {
            $baseQuery->whereIn('pos_id', $restrictPosIds);
        } elseif ($request->filled('pos_id')) {
            $baseQuery->where('pos_id', (int) $request->pos_id);
        }
        if ($search = trim((string) $request->get('search'))) {
            $baseQuery->where(function ($query) use ($search) {
                $query->where('description', 'LIKE', '%'.$search.'%')
                    ->orWhereHas('expenseRequest', function ($q2) use ($search) {
                        $q2->where('description', 'LIKE', '%'.$search.'%');
                        if (is_numeric($search)) {
                            $q2->orWhere('id', (int) $search);
                        }
                    });
            });
        }

        $groupedSub = $baseQuery->clone()
            ->select('reference_id')
            ->selectRaw('MAX(created_at) as latest_realization')
            ->groupBy('reference_id');

        $aggregateQuery = DB::query()
            ->fromSub($groupedSub->toBase(), 'timeline_groups')
            ->orderByDesc('latest_realization');

        $total = (int) (clone $aggregateQuery)->count();
        $page = Paginator::resolveCurrentPage($pageName);

        if ($total === 0) {
            return (new LengthAwarePaginator(
                collect(),
                0,
                $perPage,
                $page,
                ['path' => Paginator::resolveCurrentPath(), 'pageName' => $pageName]
            ))->withQueryString();
        }

        $rows = $aggregateQuery->forPage($page, $perPage)->get();
        $idsOrdered = $rows->pluck('reference_id')->all();

        if ($idsOrdered === []) {
            return (new LengthAwarePaginator(
                collect(),
                $total,
                $perPage,
                $page,
                ['path' => Paginator::resolveCurrentPath(), 'pageName' => $pageName]
            ))->withQueryString();
        }

        $allTx = Transaction::with(['pos', 'expenseRequest.user', 'expenseRequest.purchaseReceipts'])
            ->where('type', 'EXPENSE')
            ->whereIn('reference_id', $idsOrdered)
            ->orderByDesc('created_at')
            ->get()
            ->groupBy('reference_id');

        $orderedGroups = collect($idsOrdered)->map(function ($refId) use ($allTx) {
            $transactions = $allTx->get($refId, collect());
            if ($transactions->isEmpty()) {
                return null;
            }
            $expenseRequest = $transactions->first()->expenseRequest;
            if (! $expenseRequest) {
                return null;
            }
            $sorted = $transactions->sortByDesc('created_at')->values();

            return [
                'expense_request_id' => $refId,
                'expense_request' => $expenseRequest,
                'transactions' => $sorted,
                'total_amount' => $transactions->sum('amount'),
                'latest_realization' => $sorted->first()->created_at,
                'transaction_count' => $transactions->count(),
                'pos' => $transactions->first()->pos,
            ];
        })->filter()->values();

        return (new LengthAwarePaginator(
            $orderedGroups,
            $total,
            $perPage,
            $page,
            [
                'path' => Paginator::resolveCurrentPath(),
                'pageName' => $pageName,
            ]
        ))->withQueryString();
    }

    public function show($id)
    {
        // Optimasi: Gunakan withRelations scope
        $expenseRequest = ExpenseRequest::withRelations()->findOrFail($id);

        FundRealizationAccess::ensureUserMayAccessExpenseRequest(Auth::user(), $expenseRequest);

        if ($expenseRequest->status !== 'approved' || $expenseRequest->realized_at) {
            return redirect()->route('realization.index')->with('error', 'Pengajuan tidak dapat direalisasi');
        }

        return view('realization.show', compact('expenseRequest'));
    }

    public function detail($id)
    {
        // Optimasi: Gunakan withRelations scope
        $expenseRequest = ExpenseRequest::withRelations()->findOrFail($id);

        FundRealizationAccess::ensureUserMayAccessExpenseRequest(Auth::user(), $expenseRequest);

        if (! $expenseRequest->realized_at) {
            return redirect()->route('realization.index')->with('error', 'Pengajuan belum direalisasi');
        }

        return view('realization.detail', compact('expenseRequest'));
    }

    public function realize(Request $request, $id)
    {
        $this->logRealizationStart($id, $request);

        $validationResult = $this->validateRealizationRequest($request);
        if ($validationResult !== true) {
            return $validationResult;
        }

        $purchaseResult = $this->storePurchaseReceiptLines($request);
        if (isset($purchaseResult['error'])) {
            return $purchaseResult['error'];
        }
        $purchaseLines = $purchaseResult['lines'];
        $realAmount = $purchaseResult['real_total'];

        $filePaths = $this->handleReturnAndExcessUploads($request);
        if (isset($filePaths['error'])) {
            return $filePaths['error'];
        }

        BookPeriodService::ensureGeneralOpen(now());

        try {
            DB::beginTransaction();

            $expenseRequest = ExpenseRequest::whereKey($id)->lockForUpdate()->firstOrFail();

            FundRealizationAccess::ensureUserMayAccessExpenseRequest(Auth::user(), $expenseRequest);

            if (! $this->canRealize($expenseRequest)) {
                DB::rollBack();

                return $this->rejectRealization($expenseRequest);
            }

            $this->updateExpenseRequest($expenseRequest, $request, $realAmount, $purchaseLines, $filePaths);
            $expenseRequest->refresh();

            $this->createOrUpdateTransactions($expenseRequest, $request, $realAmount, $purchaseLines, $filePaths);

            $pos = Pos::whereKey($expenseRequest->pos_id)->lockForUpdate()->firstOrFail();
            $this->updatePosBalance($expenseRequest, $realAmount, $pos);

            $this->handleReimbursement($expenseRequest, $realAmount);

            DB::commit();
        } catch (\RuntimeException $e) {
            DB::rollBack();
            Log::warning('Realisasi ditolak: saldo tidak cukup', ['id' => $id, 'message' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => collect($e->errors())->flatten()->first() ?? $e->getMessage(),
                'errors' => $e->errors(),
            ], 422);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Realisasi gagal', [
                'id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: '.$e->getMessage(),
            ], 500);
        }

        $expenseRequest->refresh();
        $pos->refresh();
        $this->clearCaches($pos, $expenseRequest);
        $finalBalance = $this->getFinalBalance($pos);

        return $this->createSuccessResponse($expenseRequest, $realAmount, $finalBalance, $pos);
    }

    public function downloadReceipt($id, $type = 'purchase')
    {
        $expenseRequest = ExpenseRequest::findOrFail($id);
        FundRealizationAccess::ensureUserMayAccessExpenseRequest(Auth::user(), $expenseRequest);

        $filePath = null;
        if ($type === 'purchase') {
            $filePath = $expenseRequest->purchase_receipt_file;
        } elseif ($type === 'return') {
            $filePath = $expenseRequest->return_receipt_file;
        } elseif ($type === 'excess') {
            $filePath = $expenseRequest->excess_receipt_file;
        }

        if (! $filePath) {
            return redirect()->back()->with('error', 'File nota tidak ditemukan');
        }

        $file = \Illuminate\Support\Facades\Storage::disk('public')->get($filePath);
        $fileName = basename($filePath);
        $mimeType = mime_content_type(\Illuminate\Support\Facades\Storage::disk('public')->path($filePath));

        return response($file, 200, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'attachment; filename="'.$fileName.'"',
        ]);
    }

    public function previewReceipt($id, $type = 'purchase')
    {
        $expenseRequest = ExpenseRequest::findOrFail($id);
        FundRealizationAccess::ensureUserMayAccessExpenseRequest(Auth::user(), $expenseRequest);

        $filePath = null;
        if ($type === 'purchase') {
            $filePath = $expenseRequest->purchase_receipt_file;
        } elseif ($type === 'return') {
            $filePath = $expenseRequest->return_receipt_file;
        } elseif ($type === 'excess') {
            $filePath = $expenseRequest->excess_receipt_file;
        }

        if (! $filePath) {
            return response()->json(['error' => 'File nota tidak ditemukan'], 404);
        }

        $fullPath = \Illuminate\Support\Facades\Storage::disk('public')->path($filePath);

        if (! file_exists($fullPath)) {
            return response()->json(['error' => 'File tidak ditemukan'], 404);
        }

        $mimeType = mime_content_type($fullPath);

        return response()->file($fullPath, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline',
        ]);
    }

    public function downloadPurchaseReceiptLine(int $id, ExpenseRequestPurchaseReceipt $purchaseReceipt)
    {
        $expenseRequest = ExpenseRequest::findOrFail($id);
        FundRealizationAccess::ensureUserMayAccessExpenseRequest(Auth::user(), $expenseRequest);

        if ($purchaseReceipt->expense_request_id !== $expenseRequest->id) {
            abort(404);
        }

        $filePath = $purchaseReceipt->file_path;
        if (! $filePath || ! \Illuminate\Support\Facades\Storage::disk('public')->exists($filePath)) {
            return redirect()->back()->with('error', 'File nota tidak ditemukan');
        }

        $file = \Illuminate\Support\Facades\Storage::disk('public')->get($filePath);
        $fileName = basename($filePath);
        $mimeType = mime_content_type(\Illuminate\Support\Facades\Storage::disk('public')->path($filePath));

        return response($file, 200, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'attachment; filename="'.$fileName.'"',
        ]);
    }

    public function previewPurchaseReceiptLine(int $id, ExpenseRequestPurchaseReceipt $purchaseReceipt)
    {
        $expenseRequest = ExpenseRequest::findOrFail($id);
        FundRealizationAccess::ensureUserMayAccessExpenseRequest(Auth::user(), $expenseRequest);

        if ($purchaseReceipt->expense_request_id !== $expenseRequest->id) {
            return response()->json(['error' => 'Tidak ditemukan'], 404);
        }

        $filePath = $purchaseReceipt->file_path;
        if (! $filePath) {
            return response()->json(['error' => 'File nota tidak ditemukan'], 404);
        }

        $fullPath = \Illuminate\Support\Facades\Storage::disk('public')->path($filePath);

        if (! file_exists($fullPath)) {
            return response()->json(['error' => 'File tidak ditemukan'], 404);
        }

        $mimeType = mime_content_type($fullPath);

        return response()->file($fullPath, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline',
        ]);
    }

    private function createReimbursement($expenseRequest, $realAmount)
    {
        Log::info('createReimbursement method called', [
            'expense_request_id' => $expenseRequest->id,
            'real_amount' => $realAmount,
            'requested_amount' => $expenseRequest->amount,
        ]);

        // Check if reimbursement already exists
        $existingReimbursement = Reimbursement::where('expense_request_id', $expenseRequest->id)->first();
        if ($existingReimbursement) {
            Log::info('Reimbursement already exists, skipping creation', [
                'expense_request_id' => $expenseRequest->id,
                'existing_reimbursement_id' => $existingReimbursement->id,
            ]);

            return $existingReimbursement;
        }

        // Calculate the excess amount that needs to be reimbursed
        $excessAmount = $realAmount - $expenseRequest->amount;

        Log::info('Creating reimbursement record', [
            'expense_request_id' => $expenseRequest->id,
            'user_id' => $expenseRequest->user_id,
            'excess_amount' => $excessAmount,
        ]);

        // Create reimbursement record
        $reimbursement = Reimbursement::create([
            'expense_request_id' => $expenseRequest->id,
            'user_id' => $expenseRequest->user_id,
            'amount' => $excessAmount, // Only the excess amount needs to be reimbursed
            'status' => 'pending',
        ]);

        Log::info('Reimbursement record created', [
            'reimbursement_id' => $reimbursement->id,
        ]);

        NavNotificationCache::forgetPendingReimbursements();

        // Create reimbursement items
        $reimbursementItem = ReimbursementItem::create([
            'reimbursement_id' => $reimbursement->id,
            'type' => 'excess',
            'amount' => $excessAmount,
            'description' => 'Pembelian lebih dari pengajuan: '.$expenseRequest->description,
        ]);

        Log::info('Reimbursement item created', [
            'reimbursement_item_id' => $reimbursementItem->id,
            'reimbursement_id' => $reimbursement->id,
        ]);

        // Send WhatsApp notification to head pastor
        try {
            $this->sendReimbursementNotification($reimbursement);
            Log::info('WhatsApp notification sent for reimbursement', [
                'reimbursement_id' => $reimbursement->id,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to send WhatsApp notification for reimbursement', [
                'reimbursement_id' => $reimbursement->id,
                'error' => $e->getMessage(),
            ]);
        }

        return $reimbursement;
    }

    private function sendReimbursementNotification($reimbursement)
    {
        $fonnteService = new FonnteService;
        $fonnteService->sendReimbursementNotification($reimbursement);
    }

    /**
     * Log the start of realization process
     */
    private function logRealizationStart($id, Request $request): void
    {
        file_put_contents(storage_path('logs/realization_debug.log'),
            'REALIZATION METHOD CALLED at '.now()."\n".
            'ID: '.$id."\n".
            'Request Data: '.json_encode($request->all())."\n".
            "---\n", FILE_APPEND);

        Log::info('REALIZATION METHOD CALLED', [
            'id' => $id,
            'request_data' => $request->all(),
            'timestamp' => now(),
        ]);
    }

    /**
     * Check if expense request can be realized
     */
    private function canRealize(ExpenseRequest $expenseRequest): bool
    {
        return $expenseRequest->status === 'approved' && ! $expenseRequest->realized_at;
    }

    /**
     * Reject realization with appropriate response
     */
    private function rejectRealization(ExpenseRequest $expenseRequest)
    {
        Log::info('REALIZATION REJECTED', [
            'id' => $expenseRequest->id,
            'status' => $expenseRequest->status,
            'realized_at' => $expenseRequest->realized_at,
        ]);

        return response()->json([
            'success' => false,
            'message' => 'Pengajuan tidak dapat direalisasi',
        ]);
    }

    /**
     * Validasi input realisasi (multi-nota pembelian).
     */
    private function validateRealizationRequest(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'purchase_receipt_files' => 'required|array|min:1|max:30',
                'purchase_receipt_files.*' => 'required|file|mimes:pdf,jpg,jpeg,png,webp|max:2048',
                'purchase_receipt_amounts' => 'required|array|min:1|max:30',
                'purchase_receipt_amounts.*' => 'required|numeric|min:0.01',
                'return_receipt_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
                'excess_receipt_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
                'remaining_amount_numeric' => 'nullable|numeric|min:0',
                'excess_amount_numeric' => 'nullable|numeric|min:0',
                'realization_notes' => 'nullable|string|max:500',
            ], [
                'purchase_receipt_files.*.max' => 'Setiap file nota maksimal 2 MB (2048 KB). Foto biasanya sudah dikompres di peramban — pilih ulang file; PDF harus diperkecil di perangkat.',
                'purchase_receipt_files.*.mimes' => 'Format nota: PDF, JPG, JPEG, PNG, atau WebP.',
            ]);

            $validator->after(function (\Illuminate\Validation\Validator $v) use ($request) {
                $files = array_values(array_filter($request->file('purchase_receipt_files', [])));
                $amounts = array_values($request->input('purchase_receipt_amounts', []));
                if (count($files) !== count($amounts)) {
                    $v->errors()->add('purchase_receipt_files', 'Jumlah file nota harus sama dengan jumlah nominal per nota.');
                }
            });

            $validator->validate();

            return true;
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors(),
            ], 422);
        }
    }

    /**
     * Simpan file nota pembelian per baris; total real = jumlah nominal per nota.
     *
     * @return array{lines: array<int, array{path: string, amount: float}>, real_total: float}|array{error: \Illuminate\Http\JsonResponse}
     */
    private function storePurchaseReceiptLines(Request $request): array
    {
        $files = array_values(array_filter($request->file('purchase_receipt_files', [])));
        $amounts = array_values($request->input('purchase_receipt_amounts', []));

        if (count($files) !== count($amounts) || count($files) < 1) {
            return ['error' => response()->json([
                'success' => false,
                'message' => 'Data nota tidak lengkap.',
            ], 422)];
        }

        $lines = [];
        try {
            foreach ($files as $i => $file) {
                $path = $file->store('receipts', 'public');
                $lines[] = [
                    'path' => $path,
                    'amount' => round((float) $amounts[$i], 2),
                ];
            }
        } catch (\Exception $e) {
            return ['error' => response()->json([
                'success' => false,
                'message' => 'Gagal mengupload file: '.$e->getMessage(),
            ], 500)];
        }

        $realTotal = round(array_sum(array_column($lines, 'amount')), 2);

        return [
            'lines' => $lines,
            'real_total' => $realTotal,
        ];
    }

    /**
     * Upload bukti pengembalian / kelebihan (opsional).
     *
     * @return array{return_receipt: ?string, excess_receipt: ?string}|array{error: \Illuminate\Http\JsonResponse}
     */
    private function handleReturnAndExcessUploads(Request $request): array
    {
        $returnReceiptPath = null;
        if ($request->hasFile('return_receipt_file')) {
            try {
                $returnReceiptPath = $request->file('return_receipt_file')->store('receipts', 'public');
            } catch (\Exception $e) {
                return ['error' => response()->json([
                    'success' => false,
                    'message' => 'Gagal mengupload bukti pengembalian: '.$e->getMessage(),
                ], 500)];
            }
        }

        $excessReceiptPath = null;
        if ($request->hasFile('excess_receipt_file')) {
            try {
                $excessReceiptPath = $request->file('excess_receipt_file')->store('receipts', 'public');
            } catch (\Exception $e) {
                return ['error' => response()->json([
                    'success' => false,
                    'message' => 'Gagal mengupload bukti pembelian tambahan: '.$e->getMessage(),
                ], 500)];
            }
        }

        return [
            'return_receipt' => $returnReceiptPath,
            'excess_receipt' => $excessReceiptPath,
        ];
    }

    /**
     * Update expense request with realization data
     */
    private function updateExpenseRequest(ExpenseRequest $expenseRequest, Request $request, float $realAmount, array $purchaseLines, array $filePaths): void
    {
        try {
            $firstPurchasePath = $purchaseLines[0]['path'] ?? null;

            $expenseRequest->update([
                'realized_at' => now(),
                'real_amount' => $realAmount,
                'purchase_receipt_file' => $firstPurchasePath,
                'remaining_amount' => $request->input('remaining_amount_numeric'),
                'return_receipt_file' => $filePaths['return_receipt'],
                'excess_amount' => $request->input('excess_amount_numeric'),
                'excess_receipt_file' => $filePaths['excess_receipt'],
                'realization_notes' => $request->input('realization_notes'),
            ]);

            foreach ($purchaseLines as $order => $line) {
                ExpenseRequestPurchaseReceipt::create([
                    'expense_request_id' => $expenseRequest->id,
                    'file_path' => $line['path'],
                    'amount' => $line['amount'],
                    'sort_order' => $order,
                ]);
            }
        } catch (\Exception $e) {
            throw new \Exception('Gagal menyimpan data: '.$e->getMessage());
        }
    }

    /**
     * Create or update transactions for realization
     */
    private function createOrUpdateTransactions(ExpenseRequest $expenseRequest, Request $request, float $realAmount, array $purchaseLines, array $filePaths): void
    {
        $primaryReceiptPath = $purchaseLines[0]['path'] ?? null;

        // Cek apakah sudah ada transaksi dari ApprovalController
        $existingTransaction = Transaction::where('reference_id', $expenseRequest->id)
            ->where('amount', $expenseRequest->amount) // Transaksi dari approval seharusnya sesuai dengan amount yang diajukan
            ->first();

        if (! $existingTransaction) {
            // Jika belum ada transaksi dari approval, buat transaksi baru dengan realAmount
            Transaction::create([
                'pos_id' => $expenseRequest->pos_id,
                'type' => 'EXPENSE',
                'amount' => $realAmount,
                'description' => $expenseRequest->description,
                'reference_id' => $expenseRequest->id,
                'receipt_file' => $primaryReceiptPath,
                'transaction_date' => now()->toDateString(), // Tanggal realisasi
            ]);
        } else {
            // Transaksi persetujuan memakai plafon; setelah realisasi buku harus mencatat nilai sebenarnya
            $existingTransaction->update([
                'amount' => $realAmount,
                'receipt_file' => $primaryReceiptPath,
                'transaction_date' => now()->toDateString(),
            ]);
        }

        // Create return transaction if needed
        $remainingAmount = $request->input('remaining_amount_numeric');
        if ($remainingAmount && $remainingAmount > 0) {
            Transaction::create([
                'pos_id' => $expenseRequest->pos_id,
                'type' => 'INCOME',
                'amount' => $remainingAmount,
                'description' => 'Pengembalian sisa dari: '.$expenseRequest->description,
                'reference_id' => $expenseRequest->id,
                'receipt_file' => $filePaths['return_receipt'],
                'transaction_date' => now()->toDateString(), // Tanggal realisasi
            ]);
        }

        // Create excess transaction if needed
        $excessAmount = $request->input('excess_amount_numeric');
        if ($excessAmount && $excessAmount > 0) {
            Transaction::create([
                'pos_id' => $expenseRequest->pos_id,
                'type' => 'EXPENSE',
                'amount' => $excessAmount,
                'description' => 'Pembelian tambahan dari: '.$expenseRequest->description,
                'reference_id' => $expenseRequest->id,
                'receipt_file' => $filePaths['excess_receipt'],
                'transaction_date' => now()->toDateString(), // Tanggal realisasi
            ]);
        }
    }

    /**
     * Update POS balance based on realization
     */
    private function updatePosBalance(ExpenseRequest $expenseRequest, float $realAmount, Pos $pos): float
    {
        try {
            $requestedAmount = (float) $expenseRequest->amount;
            $oldBalance = (float) $pos->current_balance;

            $this->logRealizationTransaction($expenseRequest, $pos, $requestedAmount, $realAmount, $oldBalance);

            $difference = $requestedAmount - $realAmount;

            if ($difference > 0) {
                $this->incrementPosBalance($pos, $difference, $oldBalance);
            } elseif ($difference < 0) {
                $this->decrementPosBalance($pos, abs($difference), $oldBalance);
            } else {
                $this->logNoBalanceAdjustment($pos, $requestedAmount, $realAmount, $difference);
            }

            return $oldBalance;
        } catch (\RuntimeException $e) {
            throw $e;
        } catch (\Exception $e) {
            Log::error('POS Balance Update Failed', [
                'pos_id' => $pos->id ?? 'unknown',
                'error' => $e->getMessage(),
            ]);
            throw new \Exception('Gagal mengupdate saldo POS: '.$e->getMessage());
        }
    }

    /**
     * Log realization transaction for audit trail
     */
    private function logRealizationTransaction(ExpenseRequest $expenseRequest, Pos $pos, float $requestedAmount, float $realAmount, float $oldBalance): void
    {
        $currentUser = Auth::user();
        Log::info('Realization Transaction Created', [
            'expense_request_id' => $expenseRequest->id,
            'pos_id' => $pos->id,
            'pos_name' => $pos->name,
            'requested_amount' => $requestedAmount,
            'real_amount' => $realAmount,
            'difference' => $requestedAmount - $realAmount,
            'old_balance' => $oldBalance,
            'realized_at' => now(),
            'realized_by' => $currentUser ? $currentUser->name : 'System',
        ]);

        Log::info('POS Balance Correction - DETAILED', [
            'pos_id' => $pos->id,
            'pos_name' => $pos->name,
            'old_balance' => $oldBalance,
            'old_balance_type' => gettype($oldBalance),
            'requested_amount' => $requestedAmount,
            'requested_amount_type' => gettype($requestedAmount),
            'real_amount' => $realAmount,
            'real_amount_type' => gettype($realAmount),
            'difference' => $requestedAmount - $realAmount,
            'difference_type' => gettype($requestedAmount - $realAmount),
            'difference_abs' => abs($requestedAmount - $realAmount),
        ]);
    }

    /**
     * Increment POS balance
     */
    private function incrementPosBalance(Pos $pos, float $difference, float $oldBalance): void
    {
        Log::info('BEFORE DB UPDATE - Increment', [
            'pos_id' => $pos->id,
            'current_balance' => $oldBalance,
            'increment_amount' => $difference,
        ]);

        $affectedRows = DB::table('pos')
            ->where('id', $pos->id)
            ->increment('current_balance', $difference);

        Log::info('AFTER DB UPDATE - Increment', [
            'pos_id' => $pos->id,
            'affected_rows' => $affectedRows,
            'increment_amount' => $difference,
        ]);

        $pos->refresh();
        $directBalance = DB::table('pos')->where('id', $pos->id)->value('current_balance');

        Log::info('POS Balance Increased (Correction)', [
            'pos_id' => $pos->id,
            'old_balance' => $oldBalance,
            'correction_amount' => $difference,
            'model_balance' => $pos->current_balance,
            'direct_db_balance' => $directBalance,
            'affected_rows' => $affectedRows,
        ]);
    }

    /**
     * Decrement POS balance
     */
    private function decrementPosBalance(Pos $pos, float $difference, float $oldBalance): void
    {
        $pos->refresh();
        $current = (float) $pos->current_balance;
        if ($current < $difference) {
            throw new \RuntimeException(
                'Saldo POS tidak mencukupi untuk nominal pembelian tambahan pada realisasi. Diperlukan Rp '.number_format($difference, 0, ',', '.').', saldo saat ini Rp '.number_format($current, 0, ',', '.').'.'
            );
        }

        Log::info('BEFORE DB UPDATE - Decrement', [
            'pos_id' => $pos->id,
            'current_balance' => $oldBalance,
            'decrement_amount' => $difference,
        ]);

        $affectedRows = DB::table('pos')
            ->where('id', $pos->id)
            ->where('current_balance', '>=', $difference)
            ->decrement('current_balance', $difference);

        if ($affectedRows === 0) {
            throw new \RuntimeException(
                'Saldo POS tidak mencukupi (konkuren/benahi saldo). Silakan coba lagi.'
            );
        }

        Log::info('AFTER DB UPDATE - Decrement', [
            'pos_id' => $pos->id,
            'affected_rows' => $affectedRows,
            'decrement_amount' => $difference,
        ]);

        $pos->refresh();
        $directBalance = DB::table('pos')->where('id', $pos->id)->value('current_balance');

        Log::info('POS Balance Decreased (Additional)', [
            'pos_id' => $pos->id,
            'old_balance' => $oldBalance,
            'additional_deduction' => $difference,
            'model_balance' => $pos->current_balance,
            'direct_db_balance' => $directBalance,
            'affected_rows' => $affectedRows,
        ]);
    }

    /**
     * Log when no balance adjustment is needed
     */
    private function logNoBalanceAdjustment(Pos $pos, float $requestedAmount, float $realAmount, float $difference): void
    {
        Log::info('No POS Balance Adjustment Needed', [
            'pos_id' => $pos->id,
            'requested_amount' => $requestedAmount,
            'real_amount' => $realAmount,
            'difference' => $difference,
        ]);
    }

    /**
     * Handle reimbursement creation if needed
     */
    private function handleReimbursement(ExpenseRequest $expenseRequest, float $realAmount): void
    {
        if ($realAmount > $expenseRequest->amount) {
            try {
                Log::info('Auto-creating reimbursement', [
                    'expense_request_id' => $expenseRequest->id,
                    'requested_amount' => $expenseRequest->amount,
                    'real_amount' => $realAmount,
                    'excess_amount' => $realAmount - $expenseRequest->amount,
                ]);

                $this->createReimbursement($expenseRequest, $realAmount);

                Log::info('Reimbursement auto-created successfully', [
                    'expense_request_id' => $expenseRequest->id,
                ]);
            } catch (\Exception $e) {
                Log::error('Failed to auto-create reimbursement', [
                    'expense_request_id' => $expenseRequest->id,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ]);
            }
        }
    }

    /**
     * Clear relevant caches
     */
    private function clearCaches(Pos $pos, ?ExpenseRequest $expenseRequest = null): void
    {
        Cache::forget('pos_balance_'.$pos->id);
        Cache::forget('total_pos_balance');
        Cache::forget('dashboard_stats');
        Cache::forget('active_pos_list');
        Cache::forget('pending_realization_count');
        if ($expenseRequest) {
            NavNotificationCache::forgetPendingRealizationForExpenseApplicant((int) $expenseRequest->user_id);
        }
    }

    /**
     * Get final balance after all operations
     */
    private function getFinalBalance(Pos $pos): float
    {
        $pos->refresh();
        $finalBalance = DB::table('pos')->where('id', $pos->id)->value('current_balance');

        $rawBalance = DB::select('SELECT current_balance FROM pos WHERE id = ?', [$pos->id]);
        $rawBalanceValue = $rawBalance[0]->current_balance ?? 'NULL';

        Log::info('Final POS Balance Check - COMPREHENSIVE', [
            'pos_id' => $pos->id,
            'model_balance' => $pos->current_balance,
            'direct_db_balance' => $finalBalance,
            'raw_query_balance' => $rawBalanceValue,
            'all_balances_match' => ($pos->current_balance == $finalBalance && $finalBalance == $rawBalanceValue),
        ]);

        return (float) $finalBalance;
    }

    /**
     * Create success response for realization
     */
    private function createSuccessResponse(ExpenseRequest $expenseRequest, float $realAmount, float $finalBalance, Pos $pos)
    {
        $requested = (float) $expenseRequest->amount;
        $diff = $requested - $realAmount;
        $message = 'Pengeluaran berhasil direalisasi.';
        if ($diff > 0.01) {
            $message .= ' Selisih plafon Rp '.number_format($diff, 0, ',', '.')
                .' dikembalikan ke saldo POS '.$pos->name.'.';
        } elseif ($diff < -0.01) {
            $message .= ' Tambahan Rp '.number_format(abs($diff), 0, ',', '.')
                .' telah diperhitungkan terhadap saldo POS '.$pos->name.'.';
        }

        return response()->json([
            'success' => true,
            'message' => $message,
            'updated_balance' => $finalBalance,
            'pos_id' => $pos->id,
            'pos_name' => $pos->name,
        ]);
    }
}
