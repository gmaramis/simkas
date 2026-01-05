<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Pos;
use App\Models\IncomeSource;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        // Get all POS for filter
        $pos = Pos::where('is_active', true)->get();
        
        // Get income sources for dropdown
        $incomeSources = IncomeSource::where('is_active', true)->get();
        
        // Build query for transactions with pagination and filters
        $query = Transaction::with('pos')->orderBy('transaction_date', 'desc')->orderBy('created_at', 'desc');
        
        // Filter by date range - gunakan transaction_date bukan created_at
        if ($request->filled('start_date')) {
            $query->whereDate('transaction_date', '>=', $request->start_date);
        }
        
        if ($request->filled('end_date')) {
            $query->whereDate('transaction_date', '<=', $request->end_date);
        }
        
        // Filter by month - gunakan transaction_date
        if ($request->filled('month')) {
            $query->whereMonth('transaction_date', $request->month);
        }
        
        // Filter by year - gunakan transaction_date
        if ($request->filled('year')) {
            $query->whereYear('transaction_date', $request->year);
        }
        
        // Filter by POS
        if ($request->filled('pos_id')) {
            $query->where('pos_id', $request->pos_id);
        }
        
        // Filter by transaction type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        
        // Get per_page parameter with default 15
        $perPage = $request->get('per_page', 15);
        
        // Validate per_page to prevent abuse
        $allowedPerPage = [10, 15, 25, 50, 100];
        if (!in_array($perPage, $allowedPerPage)) {
            $perPage = 15;
        }
        
        $transactions = $query->paginate($perPage)->withQueryString();

        return view('transactions.index', compact('transactions', 'pos', 'incomeSources'));
    }

    public function addIncome(Request $request)
    {
        $request->validate([
            'pos_id' => 'required|exists:pos,id',
            'amount' => 'required|numeric|min:1',
            'description' => 'nullable|string|max:255',
            'income_source_id' => 'required|exists:income_sources,id',
            'transaction_date' => 'required|date'
        ]);

        $pos = Pos::findOrFail($request->pos_id);

        // Create transaction
        $transaction = Transaction::create([
            'pos_id' => $request->pos_id,
            'type' => 'INCOME',
            'transaction_date' => $request->transaction_date,
            'amount' => $request->amount,
            'description' => $request->description,
            'income_source_id' => $request->income_source_id
        ]);

        // Update POS balance
        $pos->increment('current_balance', $request->amount);

        return response()->json([
            'success' => true,
            'message' => 'Pemasukan berhasil ditambahkan!',
            'transaction' => $transaction
        ]);
    }

    public function addExpense(Request $request)
    {
        $request->validate([
            'pos_id' => 'required|exists:pos,id',
            'amount' => 'required|numeric|min:1',
            'description' => 'required|string|max:255',
            'transaction_date' => 'required|date'
        ]);

        $pos = Pos::findOrFail($request->pos_id);
        
        // Hitung total pengajuan pending yang sudah ada untuk POS ini
        $pendingExpenses = \App\Models\ExpenseRequest::where('pos_id', $pos->id)
            ->where('status', 'pending')
            ->sum('amount');
        
        // Hitung saldo yang tersedia (saldo saat ini dikurangi pending expenses)
        $availableBalance = $pos->current_balance - $pendingExpenses;
        
        // Validasi saldo sebelum membuat pengajuan
        if ($availableBalance < $request->amount) {
            return response()->json([
                'success' => false,
                'message' => 'Saldo tidak mencukupi. Saldo tersedia: Rp ' . number_format($availableBalance, 0, ',', '.') . 
                            ' (Saldo: Rp ' . number_format($pos->current_balance, 0, ',', '.') . 
                            ' - Pending: Rp ' . number_format($pendingExpenses, 0, ',', '.') . ')'
            ], 422);
        }

        // Create expense request
        $expenseRequest = \App\Models\ExpenseRequest::create([
            'user_id' => Auth::id(),
            'pos_id' => $request->pos_id,
            'amount' => $request->amount,
            'description' => $request->description,
            'status' => 'pending'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan pengeluaran berhasil dikirim untuk persetujuan!',
            'expense_request' => $expenseRequest
        ]);
    }
}