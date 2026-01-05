<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ExpenseRequest;
use App\Models\Transaction;
use App\Models\Pos;
use App\Models\Reimbursement;
use App\Models\ReimbursementItem;
use App\Services\FonnteService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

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
        $perPage = $request->get('per_page', 10);

        $approvedRequests = ExpenseRequest::with(['user', 'pos'])
            ->where('status', 'approved')
            ->whereNull('realized_at')
            ->orderBy('approved_at', 'desc')
            ->get();
            
        $realizedRequests = ExpenseRequest::with(['user', 'pos'])
            ->where('status', 'approved')
            ->whereNotNull('realized_at')
            ->orderBy('realized_at', 'desc')
            ->limit(20)
            ->get();

        // Get realization transactions with filters
        $realizationsQuery = Transaction::with(['pos', 'expenseRequest.user'])
            ->where('type', 'EXPENSE')
            ->whereNotNull('reference_id')
            ->whereHas('expenseRequest', function($query) {
                $query->whereNotNull('realized_at');
            });

        // Apply filters
        if ($dateFrom) {
            $realizationsQuery->whereDate('created_at', '>=', $dateFrom);
        }
        if ($dateTo) {
            $realizationsQuery->whereDate('created_at', '<=', $dateTo);
        }
        if ($userId) {
            $realizationsQuery->whereHas('expenseRequest', function($query) use ($userId) {
                $query->where('user_id', $userId);
            });
        }
        if ($posId) {
            $realizationsQuery->where('pos_id', $posId);
        }
        if ($search) {
            $realizationsQuery->where(function($query) use ($search) {
                $query->where('description', 'LIKE', "%{$search}%")
                      ->orWhereHas('expenseRequest', function($q) use ($search) {
                          $q->where('description', 'LIKE', "%{$search}%")
                            ->orWhere('id', 'LIKE', "%{$search}%");
                      });
            });
        }

        $recentRealizations = $realizationsQuery
            ->orderBy('created_at', 'desc')
            ->get();

        // Group transactions by expense request ID to create timeline
        $groupedRealizations = $recentRealizations->groupBy('reference_id')->map(function ($transactions, $expenseRequestId) {
            $expenseRequest = $transactions->first()->expenseRequest;
            return [
                'expense_request_id' => $expenseRequestId,
                'expense_request' => $expenseRequest,
                'transactions' => $transactions->sortByDesc('created_at'),
                'total_amount' => $transactions->sum('amount'),
                'latest_realization' => $transactions->sortByDesc('created_at')->first()->created_at,
                'transaction_count' => $transactions->count(),
                'pos' => $transactions->first()->pos
            ];
        })->sortByDesc('latest_realization');

        // Paginate grouped realizations
        $groupedRealizationsPaginated = $this->paginateCollection($groupedRealizations, $perPage);

        // Get filter options
        $users = \App\Models\User::whereHas('expenseRequests', function($query) {
            $query->whereNotNull('realized_at');
        })->orderBy('name')->get();

        $posList = Pos::whereHas('transactions', function($query) {
            $query->where('type', 'EXPENSE')->whereNotNull('reference_id');
        })->orderBy('name')->get();

        // Pass filter values to view
        $filters = [
            'date_from' => $dateFrom,
            'date_to' => $dateTo,
            'user_id' => $userId,
            'pos_id' => $posId,
            'search' => $search,
            'per_page' => $perPage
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
     * Paginate a collection
     */
    private function paginateCollection($items, $perPage = 10, $page = null, $options = [])
    {
        $page = $page ?: (\Illuminate\Pagination\Paginator::resolveCurrentPage() ?: 1);
        $items = $items instanceof \Illuminate\Support\Collection ? $items : \Illuminate\Support\Collection::make($items);
        
        return new \Illuminate\Pagination\LengthAwarePaginator(
            $items->forPage($page, $perPage)->values(),
            $items->count(),
            $perPage,
            $page,
            [
                'path' => \Illuminate\Pagination\Paginator::resolveCurrentPath(),
                'pageName' => 'page',
            ]
        );
    }

    public function show($id)
    {
        $expenseRequest = ExpenseRequest::with(['user', 'pos'])->findOrFail($id);
        
        if ($expenseRequest->status !== 'approved' || $expenseRequest->realized_at) {
            return redirect()->route('realization.index')->with('error', 'Pengajuan tidak dapat direalisasi');
        }
        
        return view('realization.show', compact('expenseRequest'));
    }

    public function detail($id)
    {
        $expenseRequest = ExpenseRequest::with(['user', 'pos'])->findOrFail($id);
        
        if (!$expenseRequest->realized_at) {
            return redirect()->route('realization.index')->with('error', 'Pengajuan belum direalisasi');
        }
        
        return view('realization.detail', compact('expenseRequest'));
    }

    public function realize(Request $request, $id)
    {
        $this->logRealizationStart($id, $request);
        
        $expenseRequest = ExpenseRequest::findOrFail($id);
        
        if (!$this->canRealize($expenseRequest)) {
            return $this->rejectRealization($expenseRequest);
        }

        $realAmount = $this->getRealAmount($request);
        
        $validationResult = $this->validateRealizationRequest($request);
        if ($validationResult !== true) {
            return $validationResult;
        }

        $filePaths = $this->handleFileUploads($request);
        if (isset($filePaths['error'])) {
            return $filePaths['error'];
        }

        $this->updateExpenseRequest($expenseRequest, $request, $realAmount, $filePaths);
        $this->createOrUpdateTransactions($expenseRequest, $request, $realAmount, $filePaths);
        
        $pos = $expenseRequest->pos;
        $oldBalance = $this->updatePosBalance($expenseRequest, $realAmount, $pos);
        
        $this->handleReimbursement($expenseRequest, $realAmount);
        $this->clearCaches($pos);
        
        $finalBalance = $this->getFinalBalance($pos);
        
        return $this->createSuccessResponse($expenseRequest, $realAmount, $oldBalance, $finalBalance, $pos);
    }

    public function downloadReceipt($id, $type = 'purchase')
    {
        $expenseRequest = ExpenseRequest::findOrFail($id);
        
        $filePath = null;
        if ($type === 'purchase') {
            $filePath = $expenseRequest->purchase_receipt_file;
        } elseif ($type === 'return') {
            $filePath = $expenseRequest->return_receipt_file;
        } elseif ($type === 'excess') {
            $filePath = $expenseRequest->excess_receipt_file;
        }
        
        if (!$filePath) {
            return redirect()->back()->with('error', 'File nota tidak ditemukan');
        }

        $file = Storage::disk('public')->get($filePath);
        $fileName = basename($filePath);
        $mimeType = mime_content_type(Storage::disk('public')->path($filePath));
        
        return response($file, 200, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"'
        ]);
    }

    public function previewReceipt($id, $type = 'purchase')
    {
        $expenseRequest = ExpenseRequest::findOrFail($id);
        
        $filePath = null;
        if ($type === 'purchase') {
            $filePath = $expenseRequest->purchase_receipt_file;
        } elseif ($type === 'return') {
            $filePath = $expenseRequest->return_receipt_file;
        }
        
        if (!$filePath) {
            return response()->json(['error' => 'File nota tidak ditemukan'], 404);
        }

        $fullPath = Storage::disk('public')->path($filePath);
        
        if (!file_exists($fullPath)) {
            return response()->json(['error' => 'File tidak ditemukan'], 404);
        }

        $mimeType = mime_content_type($fullPath);
        
        return response()->file($fullPath, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline'
        ]);
    }

    private function createReimbursement($expenseRequest, $realAmount)
    {
        Log::info('createReimbursement method called', [
            'expense_request_id' => $expenseRequest->id,
            'real_amount' => $realAmount,
            'requested_amount' => $expenseRequest->amount
        ]);
        
        // Check if reimbursement already exists
        $existingReimbursement = Reimbursement::where('expense_request_id', $expenseRequest->id)->first();
        if ($existingReimbursement) {
            Log::info('Reimbursement already exists, skipping creation', [
                'expense_request_id' => $expenseRequest->id,
                'existing_reimbursement_id' => $existingReimbursement->id
            ]);
            return $existingReimbursement;
        }
        
        // Calculate the excess amount that needs to be reimbursed
        $excessAmount = $realAmount - $expenseRequest->amount;
        
        Log::info('Creating reimbursement record', [
            'expense_request_id' => $expenseRequest->id,
            'user_id' => $expenseRequest->user_id,
            'excess_amount' => $excessAmount
        ]);
        
        // Create reimbursement record
        $reimbursement = Reimbursement::create([
            'expense_request_id' => $expenseRequest->id,
            'user_id' => $expenseRequest->user_id,
            'amount' => $excessAmount, // Only the excess amount needs to be reimbursed
            'status' => 'pending'
        ]);

        Log::info('Reimbursement record created', [
            'reimbursement_id' => $reimbursement->id
        ]);

        // Create reimbursement items
        $reimbursementItem = ReimbursementItem::create([
            'reimbursement_id' => $reimbursement->id,
            'type' => 'excess',
            'amount' => $excessAmount,
            'description' => 'Pembelian lebih dari pengajuan: ' . $expenseRequest->description
        ]);

        Log::info('Reimbursement item created', [
            'reimbursement_item_id' => $reimbursementItem->id,
            'reimbursement_id' => $reimbursement->id
        ]);

        // Send WhatsApp notification to head pastor
        try {
            $this->sendReimbursementNotification($reimbursement);
            Log::info('WhatsApp notification sent for reimbursement', [
                'reimbursement_id' => $reimbursement->id
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to send WhatsApp notification for reimbursement', [
                'reimbursement_id' => $reimbursement->id,
                'error' => $e->getMessage()
            ]);
        }
        
        return $reimbursement;
    }

    private function sendReimbursementNotification($reimbursement)
    {
        $fonnteService = new FonnteService();
        $fonnteService->sendReimbursementNotification($reimbursement);
    }

    /**
     * Log the start of realization process
     */
    private function logRealizationStart($id, Request $request): void
    {
        file_put_contents(storage_path('logs/realization_debug.log'), 
            "REALIZATION METHOD CALLED at " . now() . "\n" .
            "ID: " . $id . "\n" .
            "Request Data: " . json_encode($request->all()) . "\n" .
            "---\n", FILE_APPEND);
        
        Log::info('REALIZATION METHOD CALLED', [
            'id' => $id,
            'request_data' => $request->all(),
            'timestamp' => now()
        ]);
    }

    /**
     * Check if expense request can be realized
     */
    private function canRealize(ExpenseRequest $expenseRequest): bool
    {
        return $expenseRequest->status === 'approved' && !$expenseRequest->realized_at;
    }

    /**
     * Reject realization with appropriate response
     */
    private function rejectRealization(ExpenseRequest $expenseRequest)
    {
        Log::info('REALIZATION REJECTED', [
            'id' => $expenseRequest->id,
            'status' => $expenseRequest->status,
            'realized_at' => $expenseRequest->realized_at
        ]);
        
        return response()->json([
            'success' => false,
            'message' => 'Pengajuan tidak dapat direalisasi'
        ]);
    }

    /**
     * Get real amount from request
     */
    private function getRealAmount(Request $request): float
    {
        return (float) ($request->input('real_amount_numeric') ?: $request->input('real_amount'));
    }

    /**
     * Validate realization request
     */
    private function validateRealizationRequest(Request $request)
    {
        try {
            $request->validate([
                'real_amount_numeric' => 'required|numeric|min:1',
                'purchase_receipt_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
                'remaining_amount_numeric' => 'nullable|numeric|min:0',
                'excess_amount_numeric' => 'nullable|numeric|min:0',
                'realization_notes' => 'nullable|string|max:500'
            ]);
            return true;
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);
        }
    }

    /**
     * Handle file uploads for realization
     */
    private function handleFileUploads(Request $request): array
    {
        try {
            $purchaseReceiptPath = $request->file('purchase_receipt_file')->store('receipts', 'public');
        } catch (\Exception $e) {
            return ['error' => response()->json([
                'success' => false,
                'message' => 'Gagal mengupload file: ' . $e->getMessage()
            ], 500)];
        }
        
        $returnReceiptPath = null;
        if ($request->hasFile('return_receipt_file')) {
            $returnReceiptPath = $request->file('return_receipt_file')->store('receipts', 'public');
        }
        
        $excessReceiptPath = null;
        if ($request->hasFile('excess_receipt_file')) {
            $excessReceiptPath = $request->file('excess_receipt_file')->store('receipts', 'public');
        }

        return [
            'purchase_receipt' => $purchaseReceiptPath,
            'return_receipt' => $returnReceiptPath,
            'excess_receipt' => $excessReceiptPath
        ];
    }

    /**
     * Update expense request with realization data
     */
    private function updateExpenseRequest(ExpenseRequest $expenseRequest, Request $request, float $realAmount, array $filePaths): void
    {
        try {
            $expenseRequest->update([
                'realized_at' => now(),
                'real_amount' => $realAmount,
                'purchase_receipt_file' => $filePaths['purchase_receipt'],
                'remaining_amount' => $request->input('remaining_amount_numeric'),
                'return_receipt_file' => $filePaths['return_receipt'],
                'excess_amount' => $request->input('excess_amount_numeric'),
                'excess_receipt_file' => $filePaths['excess_receipt'],
                'realization_notes' => $request->input('realization_notes')
            ]);
        } catch (\Exception $e) {
            throw new \Exception('Gagal menyimpan data: ' . $e->getMessage());
        }
    }

    /**
     * Create or update transactions for realization
     */
    private function createOrUpdateTransactions(ExpenseRequest $expenseRequest, Request $request, float $realAmount, array $filePaths): void
    {
        // Cek apakah sudah ada transaksi dari ApprovalController
        $existingTransaction = Transaction::where('reference_id', $expenseRequest->id)
            ->where('amount', $expenseRequest->amount) // Transaksi dari approval seharusnya sesuai dengan amount yang diajukan
            ->first();
        
        if (!$existingTransaction) {
            // Jika belum ada transaksi dari approval, buat transaksi baru dengan realAmount
            Transaction::create([
                'pos_id' => $expenseRequest->pos_id,
                'type' => 'EXPENSE',
                'amount' => $realAmount,
                'description' => $expenseRequest->description,
                'reference_id' => $expenseRequest->id,
                'receipt_file' => $filePaths['purchase_receipt'],
                'transaction_date' => now()->toDateString() // Tanggal realisasi
            ]);
        } else {
            // Jika sudah ada transaksi dari approval, JANGAN di-update
            // Hanya update receipt_file dan transaction_date untuk audit trail
            $existingTransaction->update([
                'receipt_file' => $filePaths['purchase_receipt'],
                'transaction_date' => now()->toDateString() // Update tanggal realisasi
            ]);
        }

        // Create return transaction if needed
        $remainingAmount = $request->input('remaining_amount_numeric');
        if ($remainingAmount && $remainingAmount > 0) {
            Transaction::create([
                'pos_id' => $expenseRequest->pos_id,
                'type' => 'INCOME',
                'amount' => $remainingAmount,
                'description' => 'Pengembalian sisa dari: ' . $expenseRequest->description,
                'reference_id' => $expenseRequest->id,
                'receipt_file' => $filePaths['return_receipt'],
                'transaction_date' => now()->toDateString() // Tanggal realisasi
            ]);
        }
        
        // Create excess transaction if needed
        $excessAmount = $request->input('excess_amount_numeric');
        if ($excessAmount && $excessAmount > 0) {
            Transaction::create([
                'pos_id' => $expenseRequest->pos_id,
                'type' => 'EXPENSE',
                'amount' => $excessAmount,
                'description' => 'Pembelian tambahan dari: ' . $expenseRequest->description,
                'reference_id' => $expenseRequest->id,
                'receipt_file' => $filePaths['excess_receipt'],
                'transaction_date' => now()->toDateString() // Tanggal realisasi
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
            
        } catch (\Exception $e) {
            Log::error('POS Balance Update Failed', [
                'pos_id' => $pos->id ?? 'unknown',
                'error' => $e->getMessage()
            ]);
            throw new \Exception('Gagal mengupdate saldo POS: ' . $e->getMessage());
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
            'realized_by' => $currentUser ? $currentUser->name : 'System'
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
            'difference_abs' => abs($requestedAmount - $realAmount)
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
            'increment_amount' => $difference
        ]);
        
        $affectedRows = DB::table('pos')
            ->where('id', $pos->id)
            ->increment('current_balance', $difference);
        
        Log::info('AFTER DB UPDATE - Increment', [
            'pos_id' => $pos->id,
            'affected_rows' => $affectedRows,
            'increment_amount' => $difference
        ]);
        
        $pos->refresh();
        $directBalance = DB::table('pos')->where('id', $pos->id)->value('current_balance');
        
        Log::info('POS Balance Increased (Correction)', [
            'pos_id' => $pos->id,
            'old_balance' => $oldBalance,
            'correction_amount' => $difference,
            'model_balance' => $pos->current_balance,
            'direct_db_balance' => $directBalance,
            'affected_rows' => $affectedRows
        ]);
    }

    /**
     * Decrement POS balance
     */
    private function decrementPosBalance(Pos $pos, float $difference, float $oldBalance): void
    {
        Log::info('BEFORE DB UPDATE - Decrement', [
            'pos_id' => $pos->id,
            'current_balance' => $oldBalance,
            'decrement_amount' => $difference
        ]);
        
        $affectedRows = DB::table('pos')
            ->where('id', $pos->id)
            ->decrement('current_balance', $difference);
        
        Log::info('AFTER DB UPDATE - Decrement', [
            'pos_id' => $pos->id,
            'affected_rows' => $affectedRows,
            'decrement_amount' => $difference
        ]);
        
        $pos->refresh();
        $directBalance = DB::table('pos')->where('id', $pos->id)->value('current_balance');
        
        Log::info('POS Balance Decreased (Additional)', [
            'pos_id' => $pos->id,
            'old_balance' => $oldBalance,
            'additional_deduction' => $difference,
            'model_balance' => $pos->current_balance,
            'direct_db_balance' => $directBalance,
            'affected_rows' => $affectedRows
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
            'difference' => $difference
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
                    'excess_amount' => $realAmount - $expenseRequest->amount
                ]);
                
                $this->createReimbursement($expenseRequest, $realAmount);
                
                Log::info('Reimbursement auto-created successfully', [
                    'expense_request_id' => $expenseRequest->id
                ]);
            } catch (\Exception $e) {
                Log::error('Failed to auto-create reimbursement', [
                    'expense_request_id' => $expenseRequest->id,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
            }
        }
    }

    /**
     * Clear relevant caches
     */
    private function clearCaches(Pos $pos): void
    {
        Cache::forget('pos_balance_' . $pos->id);
        Cache::forget('total_pos_balance');
        Cache::forget('dashboard_stats');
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
            'all_balances_match' => ($pos->current_balance == $finalBalance && $finalBalance == $rawBalanceValue)
        ]);
        
        return (float) $finalBalance;
    }

    /**
     * Create success response for realization
     */
    private function createSuccessResponse(ExpenseRequest $expenseRequest, float $realAmount, float $oldBalance, float $finalBalance, Pos $pos)
    {
        return response()->json([
            'success' => true,
            'message' => 'Pengeluaran berhasil direalisasi!',
            'updated_balance' => $finalBalance,
            'pos_id' => $pos->id,
            'pos_name' => $pos->name,
            'debug_info' => [
                'requested_amount' => $expenseRequest->amount,
                'real_amount' => $realAmount,
                'difference' => $expenseRequest->amount - $realAmount,
                'old_balance' => $oldBalance,
                'new_balance' => $finalBalance
            ]
        ]);
    }
}
