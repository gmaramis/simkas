<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KasKecil;
use App\Models\KasKecilTransaction;
use App\Models\Transaction;
use App\Models\Pos;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class KasKecilController extends Controller
{
    public function index()
    {
        $kasKecil = KasKecil::first();
        
        if (!$kasKecil) {
            // Create default kas kecil if not exists
            $kasKecil = KasKecil::create([
                'name' => 'Kas Kecil Gereja',
                'description' => 'Kas kecil untuk biaya operasional gereja',
                'current_balance' => 0,
                'monthly_budget' => 0,
                'is_active' => true
            ]);
        }

        // Check if needs monthly reset
        if ($kasKecil->needsMonthlyReset()) {
            $kasKecil->resetForNewMonth();
        }

        $transactions = $kasKecil->transactions()
            ->with(['user', 'approvedBy'])
            ->orderBy('transaction_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        // Optimasi: Hitung stats dalam satu query
        $currentMonth = now()->startOfMonth();
        $currentMonthEnd = now()->endOfMonth();
        
        $statsQuery = $kasKecil->transactions()
            ->selectRaw('
                COUNT(*) as total_transactions,
                SUM(CASE WHEN is_approved = 0 THEN 1 ELSE 0 END) as pending_count,
                SUM(CASE WHEN type = "debit" AND transaction_type = "expense" 
                    AND transaction_date >= ? AND transaction_date <= ? THEN amount ELSE 0 END) as current_month_expenses,
                SUM(CASE WHEN type = "credit" AND transaction_type = "reimbursement" 
                    AND transaction_date >= ? AND transaction_date <= ? THEN amount ELSE 0 END) as current_month_reimbursements
            ', [$currentMonth, $currentMonthEnd, $currentMonth, $currentMonthEnd])
            ->first();

        $stats = [
            'current_balance' => $kasKecil->current_balance,
            'monthly_budget' => $kasKecil->monthly_budget,
            'remaining_budget' => $kasKecil->monthly_budget - ($statsQuery->current_month_expenses ?? 0),
            'current_month_expenses' => $statsQuery->current_month_expenses ?? 0,
            'current_month_reimbursements' => $statsQuery->current_month_reimbursements ?? 0,
            'pending_transactions' => $statsQuery->pending_count ?? 0
        ];

        // Get saldo persembahan untuk modal transfer
        $persembahanPos = Pos::where('name', 'Persembahan')->first();
        $persembahanBalance = $persembahanPos ? $persembahanPos->current_balance : 0;

        return view('kas-kecil.index', compact('kasKecil', 'transactions', 'stats', 'persembahanBalance'));
    }

    public function create()
    {
        return view('kas-kecil.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:debit',
            'amount' => 'required|numeric|min:0',
            'description' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'transaction_type' => 'required|in:expense,reimbursement,adjustment',
            'transaction_date' => 'required|date',
            'receipt' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048'
        ]);

        // Force type to debit (kas kecil hanya untuk pengeluaran)
        $request->merge(['type' => 'debit']);

        // Validasi: Transaksi hanya bisa dibuat untuk bulan berjalan
        $transactionDate = \Carbon\Carbon::parse($request->transaction_date);
        $currentMonth = now()->startOfMonth();
        $currentMonthEnd = now()->endOfMonth();
        
        if ($transactionDate->lt($currentMonth) || $transactionDate->gt($currentMonthEnd)) {
            return redirect()->back()
                ->with('error', 'Transaksi hanya bisa dibuat untuk bulan berjalan (' . now()->format('F Y') . ').')
                ->withInput();
        }

        $kasKecil = KasKecil::first();
        
        if (!$kasKecil) {
            return redirect()->back()->with('error', 'Kas kecil tidak ditemukan.');
        }

        DB::beginTransaction();
        try {
            // Handle file upload
            $receiptPath = null;
            if ($request->hasFile('receipt')) {
                $receiptPath = $request->file('receipt')->store('kas-kecil/receipts', 'public');
            }

            // Calculate new balance
            $currentBalance = $kasKecil->current_balance;
            $amount = $request->amount;
            
            // Kas kecil hanya untuk pengeluaran (debit)
            // Validasi saldo tidak boleh negatif
            if ($currentBalance < $amount) {
                DB::rollback();
                return redirect()->back()
                    ->with('error', 'Saldo kas kecil tidak mencukupi. Saldo saat ini: Rp ' . number_format((float)$currentBalance, 0, ',', '.'));
            }
            $newBalance = $currentBalance - $amount;

            // Check if user has gembala role
            $user = Auth::user();
            $isGembala = false;
            
            if ($user) {
                // Check if user has gembala role using direct database query
                $userRole = DB::table('model_has_roles')
                    ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                    ->where('model_has_roles.model_id', $user->id)
                    ->where('model_has_roles.model_type', get_class($user))
                    ->where('roles.name', 'gembala-sidang')
                    ->exists();
                
                $isGembala = $userRole;
            }
            
            // Create transaction
            $transaction = KasKecilTransaction::create([
                'kas_kecil_id' => $kasKecil->id,
                'user_id' => Auth::id(),
                'type' => $request->type,
                'amount' => $amount,
                'description' => $request->description,
                'notes' => $request->notes,
                'reference_number' => 'KK-' . strtoupper(Str::random(8)),
                'transaction_type' => $request->transaction_type,
                'receipt_path' => $receiptPath,
                'transaction_date' => $request->transaction_date,
                'balance_after' => $newBalance,
                'is_approved' => $isGembala, // Auto approve for gembala
                'approved_by' => $isGembala ? Auth::id() : null,
                'approved_at' => $isGembala ? now() : null
            ]);

            // Update kas kecil balance hanya jika sudah disetujui
            if ($isGembala) {
                $kasKecil->update(['current_balance' => $newBalance]);
            }

            // Clear cache setelah transaksi baru
            $kasKecil->clearCache();

            DB::commit();

            return redirect()->route('kas-kecil.index')
                ->with('success', 'Transaksi kas kecil berhasil ditambahkan.' . ($isGembala ? '' : ' Menunggu persetujuan.'));

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function transferFromOffering(Request $request)
    {
        $request->validate([
            'amount' => 'required',
            'amount_numeric' => 'nullable|numeric|min:1',
            'transaction_date' => 'required|date'
        ]);

        // Validasi: Transfer hanya bisa dilakukan untuk bulan berjalan
        $transactionDate = \Carbon\Carbon::parse($request->transaction_date);
        $currentMonth = now()->startOfMonth();
        $currentMonthEnd = now()->endOfMonth();
        
        if ($transactionDate->lt($currentMonth) || $transactionDate->gt($currentMonthEnd)) {
            return redirect()->back()
                ->with('error', 'Transfer hanya bisa dilakukan untuk bulan berjalan (' . now()->format('F Y') . ').');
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
        $description = 'Transfer dari Persembahan untuk operasional bulan ' . $transactionDate->format('F Y');

        // Optimasi: Gunakan single query untuk validasi
        $kasKecil = KasKecil::first();
        $persembahanPos = Pos::where('name', 'Persembahan')->first();
        
        if (!$kasKecil || !$persembahanPos) {
            return redirect()->back()->with('error', 'Kas kecil atau POS Persembahan tidak ditemukan.');
        }

        // Refresh untuk mendapatkan saldo terbaru
        $kasKecil->refresh();
        $persembahanPos->refresh();

        // Validasi saldo
        if ($persembahanPos->current_balance < $amount) {
            return redirect()->back()
                ->with('error', 'Saldo persembahan tidak mencukupi. Saldo tersedia: Rp ' . number_format((float)$persembahanPos->current_balance, 0, ',', '.'));
        }

        DB::beginTransaction();
        try {
            // Hitung saldo baru
            $newKasKecilBalance = $kasKecil->current_balance + $amount;
            $newPersembahanBalance = $persembahanPos->current_balance - $amount;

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
                'approved_at' => now()
            ]);

            // Create main transaction (debit from persembahan)
            // Transaction model tidak punya user_id dan balance_after
            Transaction::create([
                'pos_id' => $persembahanPos->id,
                'type' => 'EXPENSE',
                'amount' => $amount,
                'description' => 'Transfer ke Kas Kecil: ' . $description,
                'transaction_date' => $request->transaction_date,
            ]);

            // Update balances menggunakan increment/decrement untuk thread safety
            $kasKecil->increment('current_balance', $amount);
            $persembahanPos->decrement('current_balance', $amount);

            // Refresh untuk memastikan balance terupdate
            $kasKecil->refresh();
            $persembahanPos->refresh();

            // Clear cache setelah transfer
            $kasKecil->clearCache();

            DB::commit();

            return redirect()->route('kas-kecil.index')
                ->with('success', 'Transfer dari persembahan ke kas kecil berhasil sebesar Rp ' . number_format($amount, 0, ',', '.') . '.');

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Transfer error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'amount' => $amount,
                'request' => $request->all()
            ]);
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function approve($id)
    {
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
                'balance_after' => $newBalance
            ]);

            // Update kas kecil balance
            $kasKecil->update(['current_balance' => $newBalance]);

            // Clear cache
            $kasKecil->clearCache();

            DB::commit();

            return redirect()->back()->with('success', 'Transaksi berhasil disetujui.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function reject($id)
    {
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
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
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
        
        if (!$kasKecil) {
            return redirect()->route('kas-kecil.index')
                ->with('error', 'Kas kecil tidak ditemukan.');
        }
        
        // Get saldo awal bulan (balance before first transaction of the month)
        // Calculate by getting the last transaction before this month
        $lastTransactionBefore = $kasKecil->transactions()
            ->where('transaction_date', '<', $startDate)
            ->where('is_approved', true)
            ->orderBy('transaction_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->first();
        
        if ($lastTransactionBefore) {
            $balanceBeforeMonth = $lastTransactionBefore->balance_after;
        } else {
            // If no transaction before, check first transaction of the month
            $firstTransaction = $kasKecil->transactions()
                ->whereBetween('transaction_date', [$startDate, $endDate])
                ->where('is_approved', true)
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
        $summaryQuery = $kasKecil->transactions()
            ->whereBetween('transaction_date', [$startDate, $endDate])
            ->where('is_approved', true) // Only count approved transactions
            ->selectRaw('
                COUNT(*) as total_transactions,
                SUM(CASE WHEN type = "debit" THEN amount ELSE 0 END) as total_debit,
                SUM(CASE WHEN type = "credit" THEN amount ELSE 0 END) as total_credit
            ')
            ->first();

        $transactions = $kasKecil->transactions()
            ->whereBetween('transaction_date', [$startDate, $endDate])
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
            'month_name' => \Carbon\Carbon::create($year, $month, 1)->format('F Y')
        ];

        return view('kas-kecil.report', compact('kasKecil', 'transactions', 'summary', 'startDate', 'endDate'));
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
        
        if (!$kasKecil) {
            return redirect()->route('kas-kecil.index')
                ->with('error', 'Kas kecil tidak ditemukan.');
        }
        
        // Get saldo awal bulan
        $lastTransactionBefore = $kasKecil->transactions()
            ->where('transaction_date', '<', $startDate)
            ->where('is_approved', true)
            ->orderBy('transaction_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->first();
        
        if ($lastTransactionBefore) {
            $balanceBeforeMonth = $lastTransactionBefore->balance_after;
        } else {
            $firstTransaction = $kasKecil->transactions()
                ->whereBetween('transaction_date', [$startDate, $endDate])
                ->where('is_approved', true)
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
        $summaryQuery = $kasKecil->transactions()
            ->whereBetween('transaction_date', [$startDate, $endDate])
            ->where('is_approved', true)
            ->selectRaw('
                COUNT(*) as total_transactions,
                SUM(CASE WHEN type = "debit" THEN amount ELSE 0 END) as total_debit,
                SUM(CASE WHEN type = "credit" THEN amount ELSE 0 END) as total_credit
            ')
            ->first();

        $transactions = $kasKecil->transactions()
            ->whereBetween('transaction_date', [$startDate, $endDate])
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
            'month_name' => \Carbon\Carbon::create($year, $month, 1)->format('F Y')
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('kas-kecil.pdf', compact('kasKecil', 'transactions', 'summary', 'startDate', 'endDate'));
        $filename = 'laporan-kas-kecil-' . \Carbon\Carbon::create($year, $month, 1)->format('F-Y') . '.pdf';
        return $pdf->download($filename);
    }
}
