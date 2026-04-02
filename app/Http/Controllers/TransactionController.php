<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Pos;
use App\Models\IncomeSource;
use App\Models\ExpenseRequest;
use App\Models\Ibadah;
use App\Models\KasKecilCategory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Concerns\FilterTransactions;
use App\Services\BookPeriodService;

class TransactionController extends Controller
{
    use FilterTransactions;

    public function index(Request $request)
    {
        // Optimasi: Cache POS dan IncomeSource
        $pos = Cache::remember('active_pos_list', 3600, function () {
            return Pos::active()->get();
        });
        
        $incomeSources = Cache::remember('active_income_sources', 3600, function () {
            return IncomeSource::where('is_active', true)->orderBy('name')->get();
        });

        $ibadah = Ibadah::where('is_active', true)->orderBy('sort_order')->get();
        $kasKecilCategories = KasKecilCategory::active()->ordered()->get();

        // Optimasi: Gunakan scopes dan trait untuk filter
        $query = Transaction::withRelations()
            ->orderBy('transaction_date', 'desc')
            ->orderBy('created_at', 'desc');
        
        // Apply filters menggunakan trait
        $this->applyTransactionFilters($query, $request);
        
        $perPage = $this->getValidatedPerPage($request, 15);
        $transactions = $query->paginate($perPage)->withQueryString();

        return view('transactions.index', compact('transactions', 'pos', 'incomeSources', 'ibadah', 'kasKecilCategories'));
    }

    public function addIncome(Request $request)
    {
        $request->validate([
            'pos_id' => 'required|exists:pos,id',
            'amount' => 'required|numeric|min:1',
            'description' => 'nullable|string|max:255',
            'income_source_id' => 'required|exists:income_sources,id',
            'transaction_date' => 'required|date',
            'ibadah_id' => [
                'required',
                'integer',
                Rule::exists('ibadah', 'id')->where('is_active', true),
            ],
        ]);

        BookPeriodService::ensureGeneralOpen($request->transaction_date);

        $posId = (int) $request->pos_id;

        DB::beginTransaction();
        try {
            $pos = Pos::findOrFail($posId);

            $transaction = Transaction::create([
                'pos_id' => $posId,
                'type' => 'INCOME',
                'transaction_date' => $request->transaction_date,
                'amount' => $request->amount,
                'description' => $request->description ?? '',
                'income_source_id' => $request->income_source_id,
                'ibadah_id' => $request->ibadah_id,
            ]);

            // Update POS balance menggunakan increment untuk thread safety
            $pos->increment('current_balance', $request->amount);

            DB::commit();

            // Clear cache yang bisa membuat saldo terlihat "tidak berubah"
            Cache::forget('total_pos_balance');
            Cache::forget('active_pos_list');
            Cache::forget('dashboard_stats');

            return response()->json([
                'success' => true,
                'message' => 'Pemasukan berhasil ditambahkan!',
                'transaction' => $transaction
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => collect($e->errors())->flatten()->first() ?? $e->getMessage(),
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function addExpense(Request $request)
    {
        $request->validate([
            'pos_id' => 'required|exists:pos,id',
            'amount' => 'required|numeric|min:1',
            'description' => 'required|string|max:255',
            'transaction_date' => 'required|date',
            'kas_kecil_category_id' => [
                'nullable',
                'integer',
                Rule::exists('kas_kecil_categories', 'id')->where('is_active', true),
            ],
        ]);

        if ($request->filled('kas_kecil_category_id')) {
            return response()->json([
                'success' => false,
                'message' => 'Pengajuan ini termasuk kategori Kas Kecil. '
                    . 'Pengeluaran semacam ini tidak diproses dari halaman Transaksi. '
                    . 'Silakan buka menu Kas Kecil, lalu tambah transaksi pengeluaran dengan kategori yang sesuai (beserta lampiran jika perlu).',
                'kas_kecil_url' => url(route('kas-kecil.index')),
            ], 422);
        }

        $pos = Pos::findOrFail($request->pos_id);

        $pendingExpenses = (float) ExpenseRequest::where('pos_id', $pos->id)
            ->where('status', 'pending')
            ->sum('amount');

        $balance = (float) $pos->current_balance;
        $availableBalance = $balance - $pendingExpenses;
        $requestAmount = (float) $request->amount;

        if ($availableBalance < $requestAmount) {
            return response()->json([
                'success' => false,
                'message' => 'Saldo tidak mencukupi. Saldo tersedia: Rp ' . number_format($availableBalance, 0, ',', '.')
                    . ' (Saldo: Rp ' . number_format($balance, 0, ',', '.')
                    . ' - Pending: Rp ' . number_format($pendingExpenses, 0, ',', '.') . ')',
            ], 422);
        }

        $expenseRequest = ExpenseRequest::create([
            'user_id' => Auth::id(),
            'pos_id' => $request->pos_id,
            'amount' => $request->amount,
            'description' => $request->description,
            'status' => 'pending',
        ]);

        Cache::forget('dashboard_stats');

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan pengeluaran berhasil dikirim untuk persetujuan!',
            'expense_request' => $expenseRequest,
        ]);
    }
}