<?php

namespace App\Http\Controllers;

use App\Models\BookPeriodClosure;
use App\Models\KasKecil;
use App\Models\KasKecilCategory;
use App\Models\KasKecilTransaction;
use App\Models\KasKecilTransactionReceipt;
use App\Models\Pos;
use App\Models\Transaction;
use App\Models\User;
use App\Services\BookPeriodService;
use App\Services\OfferingPosService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class KasKecilController extends Controller
{
    public function index()
    {
        $kasKecil = KasKecil::first();

        if (! $kasKecil) {
            // Create default kas kecil if not exists
            $kasKecil = KasKecil::create([
                'name' => 'Kas Kecil Gereja',
                'description' => 'Kas kecil untuk biaya operasional gereja',
                'current_balance' => 0,
                'monthly_budget' => 0,
                'month_year' => now()->format('Y-m'),
                'is_active' => true,
            ]);
        }

        // Check if needs monthly reset
        // Perbaikan: Hanya reset jika memang perlu, dan tidak menghapus saldo yang sudah ada
        if ($kasKecil->needsMonthlyReset()) {
            $kasKecil->resetForNewMonth();
        } else {
            // Pastikan saldo selalu sinkron dengan transaksi yang sudah approved
            // Recalculate balance untuk memastikan akurasi
            $kasKecil->recalculateBalance();
        }

        $transactions = $kasKecil->transactions()
            ->with(['user', 'approvedBy', 'category', 'subcategory', 'receiptItems'])
            ->orderBy('transaction_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        // Optimasi: Hitung stats dalam satu query
        $currentMonth = now()->startOfMonth();
        $currentMonthEnd = now()->endOfMonth();

        $statsQuery = $kasKecil->transactions()
            ->selectRaw('
                SUM(CASE WHEN type = "debit" AND transaction_type = "expense"
                    AND transaction_date >= ? AND transaction_date <= ? THEN amount ELSE 0 END) as current_month_expenses,
                SUM(CASE WHEN type = "credit" AND transaction_type = "reimbursement"
                    AND transaction_date >= ? AND transaction_date <= ? THEN amount ELSE 0 END) as current_month_reimbursements
            ', [$currentMonth, $currentMonthEnd, $currentMonth, $currentMonthEnd])
            ->first();

        $stats = [
            'current_balance' => $kasKecil->current_balance,
            'effective_balance' => max(0.0, (float) $kasKecil->current_balance),
            'monthly_budget' => $kasKecil->monthly_budget,
            'remaining_budget' => $kasKecil->monthly_budget - ($statsQuery->current_month_expenses ?? 0),
            'current_month_expenses' => $statsQuery->current_month_expenses ?? 0,
            'current_month_reimbursements' => $statsQuery->current_month_reimbursements ?? 0,
        ];

        // Get saldo persembahan untuk modal transfer
        $persembahanPos = OfferingPosService::offeringPos();
        $persembahanBalance = $persembahanPos ? $persembahanPos->current_balance : 0;

        $kasKecilMissingReceiptCount = 0;
        $kasKecilPendingRealizationCount = 0;
        $user = Auth::user();
        if ($user instanceof User && ($user->hasRole('admin') || $user->hasPermissionTo('manage-kas-kecil'))) {
            $kkId = (int) $kasKecil->id;
            $kasKecilMissingReceiptCount = (int) Cache::remember(
                KasKecilTransaction::missingReceiptCountCacheKey($kkId),
                120,
                fn () => KasKecilTransaction::countExpensesMissingReceiptThisMonth($kasKecil)
            );
            $kasKecilPendingRealizationCount = (int) Cache::remember(
                KasKecilTransaction::pendingRealizationCountCacheKey($kkId),
                120,
                fn () => KasKecilTransaction::countPendingKasKecilRealization($kasKecil)
            );
        }

        return view('kas-kecil.index', compact('kasKecil', 'transactions', 'stats', 'persembahanBalance', 'kasKecilMissingReceiptCount', 'kasKecilPendingRealizationCount'));
    }

    /**
     * Pengaturan master kas kecil (nama, deskripsi, plafon bulanan, status aktif).
     */
    public function settings()
    {
        $kasKecil = KasKecil::first();

        if (! $kasKecil) {
            $kasKecil = KasKecil::create([
                'name' => 'Kas Kecil Gereja',
                'description' => 'Kas kecil untuk biaya operasional gereja',
                'current_balance' => 0,
                'monthly_budget' => 0,
                'month_year' => now()->format('Y-m'),
                'is_active' => true,
            ]);
        }

        return view('kas-kecil.settings', compact('kasKecil'));
    }

    public function updateSettings(Request $request)
    {
        $kasKecil = KasKecil::first();

        if (! $kasKecil) {
            return redirect()->route('kas-kecil.settings')
                ->with('error', 'Kas kecil tidak ditemukan.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'monthly_budget' => 'nullable|string',
            'monthly_budget_numeric' => 'nullable|numeric|min:0',
            'is_active' => 'sometimes|boolean',
        ]);

        $budget = $this->parseMonthlyBudgetFromRequest($request);

        $kasKecil->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'monthly_budget' => round($budget, 2),
            'is_active' => $request->boolean('is_active'),
        ]);

        $kasKecil->clearCache();

        return redirect()->route('kas-kecil.settings')
            ->with('success', 'Pengaturan kas kecil berhasil disimpan.');
    }

    public function create()
    {
        $kasKecil = KasKecil::first();
        if (! $kasKecil) {
            return redirect()->route('kas-kecil.index')->with('error', 'Kas kecil tidak ditemukan.');
        }

        if ($this->getKasKecilAvailableBalance($kasKecil) <= 0) {
            return redirect()
                ->route('kas-kecil.index')
                ->with('error', 'Saldo kas kecil tidak mencukupi. Silakan transfer dari persembahan terlebih dahulu.');
        }

        $categories = KasKecilCategory::query()
            ->active()
            ->with(['subcategories' => function ($q) {
                $q->active()->ordered();
            }])
            ->ordered()
            ->get();

        $categoriesData = $categories->map(function ($c) {
            return [
                'id' => $c->id,
                'name' => $c->name,
                'subcategories' => $c->subcategories->map(function ($s) {
                    return [
                        'id' => $s->id,
                        'name' => $s->name,
                    ];
                })->values(),
            ];
        })->values();

        return view('kas-kecil.create', compact('categories', 'categoriesData'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:debit',
            'amount' => 'required',
            'amount_numeric' => 'nullable|numeric',
            'description' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'transaction_type' => 'required|in:expense,reimbursement,adjustment',
            'kas_kecil_category_id' => [
                'nullable',
                'required_if:transaction_type,expense',
                'integer',
                Rule::exists('kas_kecil_categories', 'id')->where(function ($q) {
                    $q->where('is_active', true);
                }),
            ],
            'kas_kecil_subcategory_id' => [
                'nullable',
                'required_if:transaction_type,expense',
                'integer',
                Rule::exists('kas_kecil_subcategories', 'id')->where(function ($q) use ($request) {
                    $q->where('is_active', true);
                    if ($request->filled('kas_kecil_category_id')) {
                        $q->where('kas_kecil_category_id', $request->kas_kecil_category_id);
                    }
                }),
            ],
            'transaction_date' => 'required|date',
            'receipt' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'defer_realization' => 'nullable|boolean',
        ]);

        // Force type to debit (kas kecil hanya untuk pengeluaran)
        $request->merge(['type' => 'debit']);

        $deferRealization = $request->boolean('defer_realization')
            && $request->transaction_type === 'expense';

        // Validasi: Transaksi hanya bisa dibuat untuk bulan berjalan
        $transactionDate = \Carbon\Carbon::parse($request->transaction_date);
        $currentMonth = now()->startOfMonth();
        $currentMonthEnd = now()->endOfMonth();

        if ($transactionDate->lt($currentMonth) || $transactionDate->gt($currentMonthEnd)) {
            return redirect()->back()
                ->with('error', 'Transaksi hanya bisa dibuat untuk bulan berjalan ('.now()->format('F Y').').')
                ->withInput();
        }

        $kasKecil = KasKecil::first();

        if (! $kasKecil) {
            return redirect()->back()->with('error', 'Kas kecil tidak ditemukan.');
        }

        $amount = $this->parseKasKecilFormAmount($request);
        if ($amount < 1) {
            return redirect()->back()
                ->withErrors(['amount' => 'Jumlah harus diisi dan minimal Rp 1.'])
                ->withInput();
        }

        BookPeriodService::ensureKasKecilOpen($request->transaction_date);

        DB::beginTransaction();
        try {
            $receiptPath = null;
            if (! $deferRealization && $request->hasFile('receipt')) {
                $receiptPath = $request->file('receipt')->store('kas-kecil/receipts', 'public');
            }

            // Kas kecil: operasional langsung tercatat (tanpa persetujuan terpisah)
            $availableBefore = $this->getKasKecilAvailableBalance($kasKecil);
            if ($availableBefore < $amount) {
                DB::rollback();

                return redirect()->back()
                    ->with('error', 'Saldo kas kecil tidak mencukupi. Tersedia: Rp '
                        .number_format($availableBefore, 0, ',', '.').'.');
            }

            KasKecilTransaction::create([
                'kas_kecil_id' => $kasKecil->id,
                'user_id' => Auth::id(),
                'type' => $request->type,
                'amount' => $amount,
                'requested_amount' => $deferRealization ? $amount : null,
                'description' => $request->description,
                'notes' => $request->notes,
                'reference_number' => 'KK-'.strtoupper(Str::random(8)),
                'transaction_type' => $request->transaction_type,
                'kas_kecil_category_id' => $request->transaction_type === 'expense' ? $request->kas_kecil_category_id : null,
                'kas_kecil_subcategory_id' => $request->transaction_type === 'expense' ? $request->kas_kecil_subcategory_id : null,
                'receipt_path' => $deferRealization ? null : $receiptPath,
                'transaction_date' => $request->transaction_date,
                'balance_after' => 0,
                'is_approved' => true,
                'approved_by' => Auth::id(),
                'approved_at' => now(),
                'realized_at' => $deferRealization ? null : now(),
            ]);

            $kasKecil->recalculateBalance();
            $kasKecil->clearCache();

            DB::commit();

            $successMsg = $deferRealization
                ? 'Plafon pengeluaran tercatat. Saldo dipotong sesuai plafon — lengkapi nominal dan nota melalui menu Realisasi di daftar transaksi.'
                : 'Transaksi kas kecil berhasil ditambahkan.';

            return redirect()->route('kas-kecil.index')
                ->with('success', $successMsg);

        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: '.$e->getMessage());
        }
    }

    /**
     * Form realisasi: nominal nyata + nota (setelah plafon tercatat).
     */
    public function realizeForm($id)
    {
        $transaction = KasKecilTransaction::with(['kasKecil', 'category', 'subcategory', 'user'])->findOrFail($id);

        if (! $transaction->isPendingKasKecilRealization()) {
            return redirect()->route('kas-kecil.index')
                ->with('error', 'Transaksi ini tidak menunggu realisasi kas kecil.');
        }

        $transactionDate = \Carbon\Carbon::parse($transaction->transaction_date);
        $currentMonth = now()->startOfMonth();
        $currentMonthEnd = now()->endOfMonth();
        if ($transactionDate->lt($currentMonth) || $transactionDate->gt($currentMonthEnd)) {
            return redirect()->route('kas-kecil.index')
                ->with('error', 'Realisasi hanya untuk transaksi bulan berjalan.');
        }

        return view('kas-kecil.realize', compact('transaction'));
    }

    public function realizeStore(Request $request, $id)
    {
        $transaction = KasKecilTransaction::with('kasKecil')->findOrFail($id);

        if (! $transaction->isPendingKasKecilRealization()) {
            return redirect()->route('kas-kecil.index')
                ->with('error', 'Transaksi ini tidak menunggu realisasi kas kecil.');
        }

        $transactionDate = \Carbon\Carbon::parse($transaction->transaction_date);
        $currentMonth = now()->startOfMonth();
        $currentMonthEnd = now()->endOfMonth();
        if ($transactionDate->lt($currentMonth) || $transactionDate->gt($currentMonthEnd)) {
            return redirect()->route('kas-kecil.index')
                ->with('error', 'Realisasi hanya untuk transaksi bulan berjalan.');
        }

        $request->validate([
            'purchase_receipt_files' => 'required|array|min:1|max:30',
            'purchase_receipt_files.*' => 'required|file|mimes:jpg,jpeg,png,webp,pdf|max:2048',
            'purchase_receipt_amounts' => 'required|array|min:1|max:30',
            'purchase_receipt_amounts.*' => 'required|numeric|min:0.01',
            'realization_notes' => 'nullable|string|max:500',
        ], [
            'purchase_receipt_files.*.max' => 'Setiap file nota maksimal 2 MB (2048 KB). Foto biasanya sudah dikompres di peramban — pilih ulang file; PDF harus diperkecil di perangkat.',
            'purchase_receipt_files.*.mimes' => 'Format nota: PDF, JPG, JPEG, PNG, atau WebP.',
        ]);

        $files = array_values(array_filter($request->file('purchase_receipt_files', [])));
        $amounts = array_values($request->input('purchase_receipt_amounts', []));
        if (count($files) !== count($amounts)) {
            return redirect()->back()
                ->with('error', 'Jumlah file nota dan nominal per nota harus sama.')
                ->withInput();
        }

        $lines = [];
        foreach ($amounts as $a) {
            $lines[] = ['path' => null, 'amount' => round((float) $a, 2)];
        }

        $realAmount = round(array_sum(array_column($lines, 'amount')), 2);
        $plafon = (float) $transaction->amount;

        $kasKecil = $transaction->kasKecil;
        $kasKecil->refresh();
        $increase = $realAmount - $plafon;
        if ($increase > 0 && $this->getKasKecilAvailableBalance($kasKecil) < $increase) {
            return redirect()->back()
                ->with('error', 'Saldo kas kecil tidak mencukupi untuk nominal real lebih besar dari plafon. Tersedia: Rp '
                    .number_format($this->getKasKecilAvailableBalance($kasKecil), 0, ',', '.')
                    .'. Perlu tambahan: Rp '.number_format($increase, 0, ',', '.').'.')
                ->withInput();
        }

        BookPeriodService::ensureKasKecilOpen($transaction->transaction_date);

        DB::beginTransaction();
        try {
            foreach ($files as $i => $file) {
                $lines[$i]['path'] = $file->store('kas-kecil/receipts', 'public');
            }

            $notesSuffix = $request->filled('realization_notes') ? "\n\n[Realisasi] ".$request->realization_notes : '';
            $transaction->update([
                'amount' => $realAmount,
                'receipt_path' => $lines[0]['path'],
                'realized_at' => now(),
                'notes' => trim((string) $transaction->notes).$notesSuffix,
            ]);

            foreach ($lines as $order => $line) {
                KasKecilTransactionReceipt::create([
                    'kas_kecil_transaction_id' => $transaction->id,
                    'file_path' => $line['path'],
                    'amount' => $line['amount'],
                    'sort_order' => $order,
                ]);
            }

            $kasKecil->recalculateBalance();
            $kasKecil->clearCache();

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->with('error', 'Gagal menyimpan realisasi: '.$e->getMessage())
                ->withInput();
        }

        $diff = $plafon - $realAmount;
        $message = 'Realisasi kas kecil berhasil.';
        if ($diff > 0.01) {
            $message .= ' Selisih plafon Rp '.number_format($diff, 0, ',', '.')
                .' dikembalikan ke saldo kas kecil.';
        } elseif ($diff < -0.01) {
            $message .= ' Tambahan Rp '.number_format(abs($diff), 0, ',', '.')
                .' telah diperhitungkan pada saldo kas kecil.';
        }

        return redirect()->route('kas-kecil.index')->with('success', $message);
    }

    public function downloadRealizationReceiptLine($id, KasKecilTransactionReceipt $receiptItem)
    {
        $transaction = KasKecilTransaction::findOrFail($id);
        if ((int) $receiptItem->kas_kecil_transaction_id !== (int) $transaction->id) {
            abort(404);
        }

        $path = $receiptItem->file_path;
        if (! $path || ! Storage::disk('public')->exists($path)) {
            return redirect()->back()->with('error', 'Berkas tidak ditemukan.');
        }

        $full = Storage::disk('public')->path($path);

        return response()->download($full, basename($path));
    }

    public function previewRealizationReceiptLine($id, KasKecilTransactionReceipt $receiptItem)
    {
        $transaction = KasKecilTransaction::findOrFail($id);
        if ((int) $receiptItem->kas_kecil_transaction_id !== (int) $transaction->id) {
            abort(404);
        }

        $fullPath = Storage::disk('public')->path($receiptItem->file_path);
        if (! file_exists($fullPath)) {
            abort(404);
        }

        return response()->file($fullPath, [
            'Content-Type' => mime_content_type($fullPath),
            'Content-Disposition' => 'inline',
        ]);
    }

    public function transferFromOffering(Request $request)
    {
        $user = Auth::user();
        if (! $user instanceof User || ! $user->canTransferKasKecilFromOffering()) {
            abort(403, 'Hanya admin, bendahara, atau gembala sidang yang dapat mentransfer dari persembahan ke kas kecil. Hubungi administrator bila peran Anda perlu disesuaikan.');
        }

        $request->validate([
            'amount' => 'required',
            'amount_numeric' => 'nullable|numeric|min:1',
            'transaction_date' => 'required|date',
        ]);

        // Validasi: Transfer hanya bisa dilakukan untuk bulan berjalan
        $transactionDate = \Carbon\Carbon::parse($request->transaction_date);
        $currentMonth = now()->startOfMonth();
        $currentMonthEnd = now()->endOfMonth();

        if ($transactionDate->lt($currentMonth) || $transactionDate->gt($currentMonthEnd)) {
            return redirect()->back()
                ->with('error', 'Transfer hanya bisa dilakukan untuk bulan berjalan ('.now()->format('F Y').').');
        }

        // Parse amount - gunakan amount_numeric jika ada (dari formatted input), jika tidak parse amount
        if ($request->has('amount_numeric') && $request->amount_numeric) {
            $amount = (float) $request->amount_numeric;
        } else {
            // Jika amount_numeric tidak ada, parse dari amount (hilangkan titik/koma)
            $amountStr = str_replace(['.', ','], '', $request->amount);
            $amount = (float) $amountStr;
        }

        // Validasi amount
        if ($amount <= 0) {
            return redirect()->back()
                ->with('error', 'Jumlah transfer harus lebih dari 0.');
        }

        // Generate deskripsi otomatis berdasarkan bulan
        $transactionDate = \Carbon\Carbon::parse($request->transaction_date);
        $description = 'Transfer dari Persembahan untuk operasional bulan '.$transactionDate->format('F Y');

        if (! KasKecil::query()->exists() || ! OfferingPosService::exists()) {
            return redirect()->back()->with('error', 'Kas kecil atau POS Persembahan tidak ditemukan.');
        }

        BookPeriodService::ensureTransferOfferingOpen($request->transaction_date);

        DB::beginTransaction();
        try {
            $kasKecil = KasKecil::query()->lockForUpdate()->first();
            $persembahanPos = Pos::query()
                ->whereKey(OfferingPosService::offeringPos()?->id)
                ->lockForUpdate()
                ->first();

            if (! $kasKecil || ! $persembahanPos) {
                DB::rollBack();

                return redirect()->back()->with('error', 'Kas kecil atau POS Persembahan tidak ditemukan.');
            }

            if ((float) $persembahanPos->current_balance < $amount) {
                DB::rollBack();

                return redirect()->back()
                    ->with('error', 'Saldo persembahan tidak mencukupi. Saldo tersedia: Rp '.number_format((float) $persembahanPos->current_balance, 0, ',', '.'));
            }

            $newKasKecilBalance = (float) $kasKecil->current_balance + $amount;

            // Create kas kecil transaction (credit)
            $kasKecilTransaction = KasKecilTransaction::create([
                'kas_kecil_id' => $kasKecil->id,
                'user_id' => Auth::id(),
                'type' => 'credit',
                'amount' => $amount,
                'description' => $description,
                'transaction_type' => 'transfer_from_offering',
                'transaction_date' => $request->transaction_date,
                'balance_after' => $newKasKecilBalance,
                'is_approved' => true,
                'approved_by' => Auth::id(),
                'approved_at' => now(),
            ]);

            // Create main transaction (debit from persembahan)
            // Transaction model tidak punya user_id dan balance_after
            Transaction::create([
                'pos_id' => $persembahanPos->id,
                'type' => 'EXPENSE',
                'amount' => $amount,
                'description' => 'Transfer ke Kas Kecil: '.$description,
                'transaction_date' => $request->transaction_date,
            ]);

            // Update balances menggunakan increment/decrement untuk thread safety
            $kasKecil->increment('current_balance', $amount);
            $persembahanPos->decrement('current_balance', $amount);

            // Refresh untuk memastikan balance terupdate
            $kasKecil->refresh();
            $persembahanPos->refresh();

            // Perbaikan: Recalculate balance untuk memastikan akurasi
            $kasKecil->recalculateBalance();

            // Clear cache setelah transfer
            $kasKecil->clearCache();

            // Clear cache POS/dashboard (saldo POS di dashboard/list bisa tertinggal)
            Cache::forget('total_pos_balance');
            Cache::forget('active_pos_list');
            Cache::forget('dashboard_stats');

            DB::commit();

            return redirect()->route('kas-kecil.index')
                ->with('success', 'Transfer dari persembahan ke kas kecil berhasil sebesar Rp '.number_format($amount, 0, ',', '.').'.');

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Transfer error: '.$e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'amount' => $amount,
                'request' => $request->all(),
            ]);

            return redirect()->back()->with('error', 'Terjadi kesalahan: '.$e->getMessage());
        }
    }

    public function approve($id)
    {
        $this->authorizeKasKecilWorkflow();

        $transaction = KasKecilTransaction::findOrFail($id);

        if ($transaction->is_approved) {
            return redirect()->back()->with('error', 'Transaksi sudah disetujui.');
        }

        // Validasi: Tidak bisa approve transaksi dari bulan yang sudah lewat
        $transactionDate = \Carbon\Carbon::parse($transaction->transaction_date);
        $currentMonth = now()->startOfMonth();

        if ($transactionDate->lt($currentMonth)) {
            return redirect()->back()->with('error', 'Tidak dapat menyetujui transaksi dari bulan yang sudah lewat. Hanya transaksi bulan berjalan yang dapat disetujui.');
        }

        BookPeriodService::ensureKasKecilOpen($transaction->transaction_date);

        DB::beginTransaction();
        try {
            $kasKecil = $transaction->kasKecil;
            $currentBalance = $kasKecil->current_balance;
            $amount = $transaction->amount;

            // Calculate new balance based on transaction type
            if ($transaction->type === 'debit') {
                // Validasi saldo sebelum approve debit
                if ($currentBalance < $amount) {
                    DB::rollback();

                    return redirect()->back()
                        ->with('error', 'Saldo kas kecil tidak mencukupi untuk menyetujui transaksi ini.');
                }
                $newBalance = $currentBalance - $amount;
            } else {
                $newBalance = $currentBalance + $amount;
            }

            // Update transaction
            $transaction->update([
                'is_approved' => true,
                'approved_by' => Auth::id(),
                'approved_at' => now(),
                'balance_after' => $newBalance,
            ]);

            // Update kas kecil balance
            $kasKecil->update(['current_balance' => $newBalance]);

            // Perbaikan: Recalculate balance untuk memastikan akurasi
            $kasKecil->recalculateBalance();

            // Clear cache
            $kasKecil->clearCache();

            DB::commit();

            return redirect()->back()->with('success', 'Transaksi berhasil disetujui.');
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: '.$e->getMessage());
        }
    }

    public function reject($id)
    {
        $this->authorizeKasKecilWorkflow();

        // Optimasi: Eager load kasKecil relationship untuk menghindari N+1
        $transaction = KasKecilTransaction::with('kasKecil')->findOrFail($id);

        if ($transaction->is_approved) {
            return redirect()->back()->with('error', 'Transaksi sudah disetujui. Tidak dapat ditolak.');
        }

        // Validasi: Tidak bisa reject transaksi dari bulan yang sudah lewat
        $transactionDate = \Carbon\Carbon::parse($transaction->transaction_date);
        $currentMonth = now()->startOfMonth();

        if ($transactionDate->lt($currentMonth)) {
            return redirect()->back()->with('error', 'Tidak dapat menolak transaksi dari bulan yang sudah lewat. Hanya transaksi bulan berjalan yang dapat dikelola.');
        }

        BookPeriodService::ensureKasKecilOpen($transaction->transaction_date);

        DB::beginTransaction();
        try {
            // Jika transaksi belum disetujui, saldo belum berubah
            // Jadi tidak perlu reverse balance, cukup hapus transaksi
            $kasKecil = $transaction->kasKecil;

            $transaction->delete();

            // Clear cache setelah reject transaksi
            $kasKecil->clearCache();

            DB::commit();

            return redirect()->back()->with('success', 'Transaksi berhasil ditolak dan dihapus.');
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: '.$e->getMessage());
        }
    }

    /**
     * Edit transaksi kas kecil (hanya untuk transaksi yang belum approved)
     */
    public function edit($id)
    {
        $transaction = KasKecilTransaction::with(['kasKecil', 'user'])->findOrFail($id);

        // Validasi: Hanya bisa edit transaksi bulan berjalan
        $transactionDate = \Carbon\Carbon::parse($transaction->transaction_date);
        $currentMonth = now()->startOfMonth();
        $currentMonthEnd = now()->endOfMonth();

        if ($transactionDate->lt($currentMonth) || $transactionDate->gt($currentMonthEnd)) {
            return redirect()->route('kas-kecil.index')
                ->with('error', 'Hanya transaksi bulan berjalan yang dapat diedit.');
        }

        if ($transaction->isPendingKasKecilRealization()) {
            return redirect()->route('kas-kecil.realize', $transaction->id)
                ->with('info', 'Transaksi ini menunggu realisasi: gunakan halaman Realisasi untuk nominal & nota sesuai pembelian.');
        }

        return view('kas-kecil.edit', compact('transaction'));
    }

    /**
     * Update transaksi kas kecil
     */
    public function update(Request $request, $id)
    {
        $transaction = KasKecilTransaction::with('kasKecil')->findOrFail($id);

        $request->validate([
            'amount' => 'required',
            'amount_numeric' => 'nullable|numeric',
            'description' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'transaction_date' => 'required|date',
            'receipt' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $amount = $this->parseKasKecilFormAmount($request);
        if ($amount < 1) {
            return redirect()->back()
                ->withErrors(['amount' => 'Jumlah harus diisi dan minimal Rp 1.'])
                ->withInput();
        }

        // Validasi: Transaksi hanya bisa diubah untuk bulan berjalan
        $transactionDate = \Carbon\Carbon::parse($request->transaction_date);
        $currentMonth = now()->startOfMonth();
        $currentMonthEnd = now()->endOfMonth();

        if ($transactionDate->lt($currentMonth) || $transactionDate->gt($currentMonthEnd)) {
            return redirect()->back()
                ->with('error', 'Transaksi hanya bisa diubah untuk bulan berjalan ('.now()->format('F Y').').')
                ->withInput();
        }

        if ($transaction->isPendingKasKecilRealization()) {
            return redirect()->route('kas-kecil.realize', $transaction->id)
                ->with('error', 'Untuk transaksi plafon, gunakan halaman Realisasi Kas Kecil.');
        }

        BookPeriodService::ensureKasKecilOpen($request->transaction_date);
        BookPeriodService::ensureKasKecilOpen($transaction->transaction_date);

        DB::beginTransaction();
        try {
            $kasKecil = $transaction->kasKecil;

            // Handle file upload
            $receiptPath = $transaction->receipt_path; // Keep existing if not updated
            if ($request->hasFile('receipt')) {
                // Delete old receipt if exists
                if ($receiptPath && Storage::disk('public')->exists($receiptPath)) {
                    Storage::disk('public')->delete($receiptPath);
                }
                $receiptPath = $request->file('receipt')->store('kas-kecil/receipts', 'public');
            }

            // Update transaction
            $transaction->update([
                'amount' => $amount,
                'description' => $request->description,
                'notes' => $request->notes,
                'transaction_date' => $request->transaction_date,
                'receipt_path' => $receiptPath,
            ]);

            $kasKecil->recalculateBalance();
            $kasKecil->clearCache();

            DB::commit();

            return redirect()->route('kas-kecil.index')
                ->with('success', 'Transaksi berhasil diubah.');

        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: '.$e->getMessage())
                ->withInput();
        }
    }

    /**
     * Delete transaksi kas kecil (hanya untuk transaksi yang belum approved)
     */
    public function destroy($id)
    {
        $transaction = KasKecilTransaction::with('kasKecil')->findOrFail($id);

        // Validasi: Hanya bisa delete transaksi bulan berjalan
        $transactionDate = \Carbon\Carbon::parse($transaction->transaction_date);
        $currentMonth = now()->startOfMonth();
        $currentMonthEnd = now()->endOfMonth();

        if ($transactionDate->lt($currentMonth) || $transactionDate->gt($currentMonthEnd)) {
            return redirect()->back()
                ->with('error', 'Hanya transaksi bulan berjalan yang dapat dihapus.');
        }

        BookPeriodService::ensureKasKecilOpen($transaction->transaction_date);

        DB::beginTransaction();
        try {
            $kasKecil = $transaction->kasKecil;

            // Delete receipt file if exists
            if ($transaction->receipt_path && Storage::disk('public')->exists($transaction->receipt_path)) {
                Storage::disk('public')->delete($transaction->receipt_path);
            }

            $transaction->delete();

            $kasKecil->recalculateBalance();
            $kasKecil->clearCache();

            DB::commit();

            return redirect()->route('kas-kecil.index')
                ->with('success', 'Transaksi berhasil dihapus.');

        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: '.$e->getMessage());
        }
    }

    /**
     * Buat transaksi adjustment untuk koreksi transaksi yang sudah approved
     */
    public function createAdjustment(Request $request, $id)
    {
        $originalTransaction = KasKecilTransaction::with('kasKecil')->findOrFail($id);

        // Validasi - adjustment_amount_numeric bisa berupa string angka (dari JavaScript)
        $request->validate([
            'adjustment_amount' => 'required',
            'adjustment_amount_numeric' => 'required',
            'adjustment_description' => 'required|string|max:255',
            'adjustment_notes' => 'nullable|string',
            'adjustment_date' => 'required|date',
        ]);

        // Validasi: Adjustment hanya bisa dibuat untuk bulan berjalan
        $adjustmentDate = \Carbon\Carbon::parse($request->adjustment_date);
        $currentMonth = now()->startOfMonth();
        $currentMonthEnd = now()->endOfMonth();

        if ($adjustmentDate->lt($currentMonth) || $adjustmentDate->gt($currentMonthEnd)) {
            return redirect()->back()
                ->with('error', 'Adjustment hanya bisa dibuat untuk bulan berjalan ('.now()->format('F Y').').')
                ->withInput();
        }

        BookPeriodService::ensureKasKecilOpen($request->adjustment_date);
        BookPeriodService::ensureKasKecilOpen($originalTransaction->transaction_date);

        // Parse amount - gunakan adjustment_amount_numeric jika ada (dari formatted input), jika tidak parse adjustment_amount
        $adjustmentAmountRaw = 0;
        $isNegative = false;

        // Log untuk debugging
        Log::info('Adjustment Request', [
            'adjustment_amount' => $request->adjustment_amount,
            'adjustment_amount_numeric' => $request->adjustment_amount_numeric,
        ]);

        if ($request->has('adjustment_amount_numeric') && $request->adjustment_amount_numeric !== null && $request->adjustment_amount_numeric !== '') {
            // Gunakan nilai numeric yang sudah di-parse oleh JavaScript
            $numericValue = trim((string) $request->adjustment_amount_numeric);

            // Cek apakah nilai asli negatif
            if (strpos($numericValue, '-') === 0) {
                $isNegative = true;
                $numericValue = ltrim($numericValue, '-');
            }

            // Validasi bahwa numericValue hanya berisi angka (tidak ada karakter lain)
            if (! preg_match('/^\d+$/', $numericValue)) {
                Log::error('Invalid adjustment amount format', [
                    'input' => $request->adjustment_amount_numeric,
                    'trimmed' => $numericValue,
                ]);

                return redirect()->back()
                    ->with('error', 'Format jumlah adjustment tidak valid. Pastikan hanya angka yang diinput.')
                    ->withInput();
            }

            // Convert ke float - pastikan tidak ada masalah dengan angka besar
            $adjustmentAmountRaw = (float) $numericValue;

            // Validasi: Pastikan nilai yang di-parse benar (tidak 0)
            if ($adjustmentAmountRaw <= 0) {
                Log::error('Invalid adjustment amount value', [
                    'input' => $request->adjustment_amount_numeric,
                    'trimmed' => $numericValue,
                    'parsed' => $adjustmentAmountRaw,
                ]);

                return redirect()->back()
                    ->with('error', 'Jumlah adjustment harus lebih dari 0.')
                    ->withInput();
            }

            // Log untuk debugging
            Log::info('Adjustment Amount Parsing Success', [
                'input_raw' => $request->adjustment_amount_numeric,
                'input_type' => gettype($request->adjustment_amount_numeric),
                'trimmed' => $numericValue,
                'parsed' => $adjustmentAmountRaw,
                'parsed_type' => gettype($adjustmentAmountRaw),
                'is_negative' => $isNegative,
            ]);
        } else {
            // Jika adjustment_amount_numeric tidak ada, parse dari adjustment_amount (hilangkan titik/koma)
            $amountStr = str_replace(['.', ','], '', $request->adjustment_amount);
            // Cek apakah ada tanda minus
            if (strpos($amountStr, '-') === 0) {
                $isNegative = true;
                $amountStr = ltrim($amountStr, '-');
            }
            $adjustmentAmountRaw = floatval($amountStr);

            Log::warning('Adjustment: Using fallback parsing from adjustment_amount', [
                'adjustment_amount' => $request->adjustment_amount,
                'parsed' => $adjustmentAmountRaw,
            ]);
        }

        // Log hasil parsing untuk debugging
        Log::info('Parsed Adjustment', [
            'raw_amount' => $adjustmentAmountRaw,
            'is_negative' => $isNegative,
            'adjustment_amount_input' => $request->adjustment_amount,
            'adjustment_amount_numeric_input' => $request->adjustment_amount_numeric,
        ]);

        // Validasi amount (nilai absolut harus lebih dari 0)
        if ($adjustmentAmountRaw <= 0) {
            return redirect()->back()
                ->with('error', 'Jumlah adjustment harus lebih dari 0.')
                ->withInput();
        }

        DB::beginTransaction();
        try {
            $kasKecil = $originalTransaction->kasKecil;
            $adjustmentAmount = $adjustmentAmountRaw;

            // Validasi saldo jika adjustment negatif (debit)
            if ($isNegative && $kasKecil->current_balance < $adjustmentAmount) {
                DB::rollback();

                return redirect()->back()
                    ->with('error', 'Saldo kas kecil tidak mencukupi untuk adjustment ini. Saldo saat ini: Rp '.number_format($kasKecil->current_balance, 0, ',', '.'))
                    ->withInput();
            }

            // Tentukan type adjustment berdasarkan apakah perlu menambah atau mengurangi saldo
            // Jika adjustment_amount positif, berarti perlu menambah saldo (credit)
            // Jika adjustment_amount negatif, berarti perlu mengurangi saldo (debit)
            $adjustmentType = $isNegative ? 'debit' : 'credit';

            // Hitung saldo baru
            $currentBalance = $kasKecil->current_balance;
            if ($adjustmentType === 'credit') {
                $newBalance = $currentBalance + $adjustmentAmount;
            } else {
                // Validasi saldo tidak boleh negatif
                if ($currentBalance < $adjustmentAmount) {
                    DB::rollback();

                    return redirect()->back()
                        ->with('error', 'Saldo kas kecil tidak mencukupi untuk adjustment ini.')
                        ->withInput();
                }
                $newBalance = $currentBalance - $adjustmentAmount;
            }

            // Create adjustment transaction
            $adjustmentTransaction = KasKecilTransaction::create([
                'kas_kecil_id' => $kasKecil->id,
                'user_id' => Auth::id(),
                'type' => $adjustmentType,
                'amount' => $adjustmentAmount,
                'description' => 'Adjustment: '.$request->adjustment_description.' (Koreksi dari transaksi #'.$originalTransaction->reference_number.')',
                'notes' => ($request->adjustment_notes ? $request->adjustment_notes."\n\n" : '').'Referensi transaksi asli: #'.$originalTransaction->reference_number,
                'reference_number' => 'KK-ADJ-'.strtoupper(Str::random(8)),
                'transaction_type' => 'adjustment',
                'transaction_date' => $request->adjustment_date,
                'balance_after' => $newBalance,
                'is_approved' => true, // Adjustment auto-approved
                'approved_by' => Auth::id(),
                'approved_at' => now(),
            ]);

            // Log untuk debugging
            Log::info('Adjustment Transaction Created', [
                'transaction_id' => $adjustmentTransaction->id,
                'type' => $adjustmentType,
                'amount' => $adjustmentAmount,
                'new_balance' => $newBalance,
                'current_balance_before' => $currentBalance,
            ]);

            // Update kas kecil balance menggunakan increment/decrement untuk thread safety
            if ($adjustmentType === 'credit') {
                $kasKecil->increment('current_balance', $adjustmentAmount);
            } else {
                $kasKecil->decrement('current_balance', $adjustmentAmount);
            }

            // Refresh untuk mendapatkan nilai terbaru
            $kasKecil->refresh();

            // Recalculate balance untuk memastikan akurasi (setelah transaksi sudah tersimpan)
            $kasKecil->recalculateBalance();

            // Log hasil recalculate
            Log::info('After Recalculate Balance', [
                'recalculated_balance' => $kasKecil->current_balance,
                'expected_balance' => $newBalance,
            ]);

            // Clear cache
            $kasKecil->clearCache();

            DB::commit();

            return redirect()->route('kas-kecil.index')
                ->with('success', 'Transaksi adjustment berhasil dibuat untuk koreksi transaksi #'.$originalTransaction->reference_number.'.');

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Adjustment error: '.$e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'original_transaction_id' => $id,
                'request' => $request->all(),
            ]);

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: '.$e->getMessage())
                ->withInput();
        }
    }

    public function report(Request $request)
    {
        // Support filter by month and year (monthly report)
        $month = $request->get('month', now()->month);
        $year = $request->get('year', now()->year);

        // If start_date and end_date provided, use them, otherwise use month/year
        if ($request->has('start_date') && $request->has('end_date')) {
            $startDate = $request->get('start_date');
            $endDate = $request->get('end_date');
        } else {
            $startDate = \Carbon\Carbon::create($year, $month, 1)->startOfMonth()->format('Y-m-d');
            $endDate = \Carbon\Carbon::create($year, $month, 1)->endOfMonth()->format('Y-m-d');
        }

        $kasKecil = KasKecil::first();

        if (! $kasKecil) {
            return redirect()->route('kas-kecil.index')
                ->with('error', 'Kas kecil tidak ditemukan.');
        }

        // Get saldo awal bulan (balance before first transaction of the month)
        // Calculate by getting the last transaction before this month
        $lastTransactionBefore = $kasKecil->transactions()
            ->whereDate('transaction_date', '<', $startDate)
            ->orderBy('transaction_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->first();

        if ($lastTransactionBefore) {
            $balanceBeforeMonth = $lastTransactionBefore->balance_after;
        } else {
            // If no transaction before, check first transaction of the month
            $firstTransaction = $this->applyKasKecilReportPeriod($kasKecil->transactions(), $startDate, $endDate)
                ->orderBy('transaction_date', 'asc')
                ->orderBy('created_at', 'asc')
                ->first();

            if ($firstTransaction) {
                // Reverse calculate balance before first transaction
                if ($firstTransaction->type === 'credit') {
                    $balanceBeforeMonth = $firstTransaction->balance_after - $firstTransaction->amount;
                } else {
                    $balanceBeforeMonth = $firstTransaction->balance_after + $firstTransaction->amount;
                }
            } else {
                // No transactions at all, use current balance as starting point
                $balanceBeforeMonth = $kasKecil->current_balance;
            }
        }

        // Optimasi: Hitung summary dalam satu query terpisah
        $summaryQuery = $this->applyKasKecilReportPeriod($kasKecil->transactions(), $startDate, $endDate)
            ->selectRaw('
                COUNT(*) as total_transactions,
                SUM(CASE WHEN type = "debit" THEN amount ELSE 0 END) as total_debit,
                SUM(CASE WHEN type = "credit" THEN amount ELSE 0 END) as total_credit
            ')
            ->first();

        $transactions = $this->applyKasKecilReportPeriod($kasKecil->transactions(), $startDate, $endDate)
            ->with(['user', 'approvedBy'])
            ->orderBy('transaction_date', 'asc')
            ->orderBy('created_at', 'asc')
            ->get();

        $totalDebit = $summaryQuery->total_debit ?? 0;
        $totalCredit = $summaryQuery->total_credit ?? 0;

        $summary = [
            'balance_before' => $balanceBeforeMonth,
            'total_debit' => $totalDebit,
            'total_credit' => $totalCredit,
            'net_balance' => $totalCredit - $totalDebit,
            'balance_after' => $balanceBeforeMonth + ($totalCredit - $totalDebit),
            'total_transactions' => $summaryQuery->total_transactions ?? 0,
            'month' => $month,
            'year' => $year,
            'month_name' => \Carbon\Carbon::create($year, $month, 1)->format('F Y'),
        ];

        $closedBookWatermark = BookPeriodService::rangeTouchesClosedMonth(
            BookPeriodClosure::SCOPE_KAS_KECIL,
            $startDate,
            $endDate
        );

        return view('kas-kecil.report', compact('kasKecil', 'transactions', 'summary', 'startDate', 'endDate', 'closedBookWatermark'));
    }

    public function exportPdf(Request $request)
    {
        // Support filter by month and year
        $month = $request->get('month', now()->month);
        $year = $request->get('year', now()->year);

        if ($request->has('start_date') && $request->has('end_date')) {
            $startDate = $request->get('start_date');
            $endDate = $request->get('end_date');
        } else {
            $startDate = \Carbon\Carbon::create($year, $month, 1)->startOfMonth()->format('Y-m-d');
            $endDate = \Carbon\Carbon::create($year, $month, 1)->endOfMonth()->format('Y-m-d');
        }

        $kasKecil = KasKecil::first();

        if (! $kasKecil) {
            return redirect()->route('kas-kecil.index')
                ->with('error', 'Kas kecil tidak ditemukan.');
        }

        // Get saldo awal bulan
        $lastTransactionBefore = $kasKecil->transactions()
            ->whereDate('transaction_date', '<', $startDate)
            ->orderBy('transaction_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->first();

        if ($lastTransactionBefore) {
            $balanceBeforeMonth = $lastTransactionBefore->balance_after;
        } else {
            $firstTransaction = $this->applyKasKecilReportPeriod($kasKecil->transactions(), $startDate, $endDate)
                ->orderBy('transaction_date', 'asc')
                ->orderBy('created_at', 'asc')
                ->first();

            if ($firstTransaction) {
                if ($firstTransaction->type === 'credit') {
                    $balanceBeforeMonth = $firstTransaction->balance_after - $firstTransaction->amount;
                } else {
                    $balanceBeforeMonth = $firstTransaction->balance_after + $firstTransaction->amount;
                }
            } else {
                $balanceBeforeMonth = $kasKecil->current_balance;
            }
        }

        // Optimasi: Hitung summary dalam satu query terpisah
        $summaryQuery = $this->applyKasKecilReportPeriod($kasKecil->transactions(), $startDate, $endDate)
            ->selectRaw('
                COUNT(*) as total_transactions,
                SUM(CASE WHEN type = "debit" THEN amount ELSE 0 END) as total_debit,
                SUM(CASE WHEN type = "credit" THEN amount ELSE 0 END) as total_credit
            ')
            ->first();

        $transactions = $this->applyKasKecilReportPeriod($kasKecil->transactions(), $startDate, $endDate)
            ->with(['user', 'approvedBy'])
            ->orderBy('transaction_date', 'asc')
            ->orderBy('created_at', 'asc')
            ->get();

        $totalDebit = $summaryQuery->total_debit ?? 0;
        $totalCredit = $summaryQuery->total_credit ?? 0;

        $summary = [
            'balance_before' => $balanceBeforeMonth,
            'total_debit' => $totalDebit,
            'total_credit' => $totalCredit,
            'net_balance' => $totalCredit - $totalDebit,
            'balance_after' => $balanceBeforeMonth + ($totalCredit - $totalDebit),
            'total_transactions' => $summaryQuery->total_transactions ?? 0,
            'month_name' => \Carbon\Carbon::create($year, $month, 1)->format('F Y'),
        ];

        $closedBookWatermark = BookPeriodService::rangeTouchesClosedMonth(
            BookPeriodClosure::SCOPE_KAS_KECIL,
            $startDate,
            $endDate
        );

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('kas-kecil.pdf', compact('kasKecil', 'transactions', 'summary', 'startDate', 'endDate', 'closedBookWatermark'));
        $filename = 'laporan-kas-kecil-'.\Carbon\Carbon::create($year, $month, 1)->format('F-Y').'.pdf';

        return $pdf->download($filename);
    }

    /**
     * Filter transaksi ke periode laporan inklusif. Pakai whereDate (bukan whereBetween string)
     * agar di SQLite nilai datetime tersimpan sebagai teks tidak membuat transaksi tanggal akhir bulan terlewat.
     */
    protected function applyKasKecilReportPeriod(Builder|HasMany $query, string $startDate, string $endDate)
    {
        return $query->whereDate('transaction_date', '>=', $startDate)
            ->whereDate('transaction_date', '<=', $endDate);
    }

    /**
     * Kolom amount di form bisa berformat Indonesia (mis. "75.000").
     * Di PHP (float) "75.000" bernilai 75 — salah. Utamakan amount_numeric dari JS; fallback hanya digit.
     */
    protected function parseKasKecilFormAmount(Request $request): float
    {
        $numericRaw = $request->input('amount_numeric');
        if ($numericRaw !== null && $numericRaw !== '') {
            return max(0.0, (float) $numericRaw);
        }

        $digitsOnly = preg_replace('/\D/', '', (string) $request->input('amount', ''));

        return $digitsOnly !== '' ? (float) $digitsOnly : 0.0;
    }

    /** Parsing plafon bulanan (form bisa berformat Rp / titik). */
    protected function parseMonthlyBudgetFromRequest(Request $request): float
    {
        $numericRaw = $request->input('monthly_budget_numeric');
        if ($numericRaw !== null && $numericRaw !== '') {
            return max(0.0, (float) $numericRaw);
        }

        $digitsOnly = preg_replace('/\D/', '', (string) $request->input('monthly_budget', ''));

        return $digitsOnly !== '' ? (float) $digitsOnly : 0.0;
    }

    /** Saldo kas kecil yang masih bisa dipakai (sudah termasuk semua transaksi tercatat). */
    protected function getKasKecilAvailableBalance(KasKecil $kasKecil): float
    {
        $kasKecil->refresh();

        return max(0.0, (float) $kasKecil->current_balance);
    }

    /** Sama dengan akses menu Persetujuan pengeluaran */
    protected function authorizeKasKecilWorkflow(): void
    {
        $user = Auth::user();
        if (! $user instanceof User) {
            abort(403);
        }
        if ($user->hasRole('admin')) {
            return;
        }
        if ($user->hasAnyPermission(['approve-expenses', 'approve-expense-request'])) {
            return;
        }

        abort(403, 'Anda tidak memiliki izin untuk menyetujui atau menolak transaksi kas kecil.');
    }
}
