<?php

namespace App\Http\Controllers;

use App\Models\ExpenseRequest;
use App\Models\IncomeSource;
use App\Models\Pos;
use App\Models\Transaction;
use App\Services\BookPeriodService;
use App\Services\YouthFundService;
use App\Support\ReferenceDataCache;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class YouthFundController extends Controller
{
    /**
     * Ringkas Dana Youth (POS Youth): saldo, pengajuan tertunda, mutasi terkini.
     */
    public function index(Request $request): View
    {
        $summary = YouthFundService::summary(Auth::id());
        $youthPos = $summary['youthPos'];

        if (! $youthPos) {
            return view('youth-fund.unconfigured', [
                'youthPosName' => YouthFundService::POS_NAME,
            ]);
        }

        $incomeSources = Cache::remember('active_income_sources', 3600, static fn () => IncomeSource::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get());
        $ibadah = ReferenceDataCache::activeIbadah();
        $kasKecilCategories = ReferenceDataCache::activeKasKecilCategories();
        $canPostYouthTransactions = $request->user()->can('manage-youth-fund-transactions')
            || $request->user()->can('create-transactions');

        return view('youth-fund.index', array_merge($summary, [
            'incomeSources' => $incomeSources,
            'ibadah' => $ibadah,
            'kasKecilCategories' => $kasKecilCategories,
            'canPostYouthTransactions' => $canPostYouthTransactions,
            'prefillOpen' => $request->query('open'),
        ]));
    }

    /**
     * Pemasukan khusus POS Youth (gembala pemuda / bendahara youth).
     */
    public function storeIncome(Request $request): JsonResponse
    {
        $youthPos = YouthFundService::youthPos();
        if (! $youthPos) {
            return response()->json(['success' => false, 'message' => 'POS Youth tidak dikonfigurasi.'], 422);
        }

        $request->validate([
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

        DB::beginTransaction();
        try {
            $pos = Pos::findOrFail($youthPos->id);

            $transaction = Transaction::create([
                'pos_id' => $pos->id,
                'type' => 'INCOME',
                'transaction_date' => $request->transaction_date,
                'amount' => $request->amount,
                'description' => $request->description ?? '',
                'income_source_id' => $request->income_source_id,
                'ibadah_id' => $request->ibadah_id,
            ]);

            $pos->increment('current_balance', $request->amount);

            DB::commit();

            Cache::forget('total_pos_balance');
            Cache::forget('active_pos_list');
            Cache::forget('dashboard_stats');

            return response()->json([
                'success' => true,
                'message' => 'Pemasukan Dana Youth berhasil dicatat!',
                'transaction' => $transaction,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Pengajuan pengeluaran dari saldo POS Youth.
     */
    public function storeExpense(Request $request): JsonResponse
    {
        $youthPos = YouthFundService::youthPos();
        if (! $youthPos) {
            return response()->json(['success' => false, 'message' => 'POS Youth tidak dikonfigurasi.'], 422);
        }

        $request->validate([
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
                'message' => 'Pengeluaran kas kecil tidak diproses dari halaman Dana Youth. Gunakan menu Kas Kecil.',
                'kas_kecil_url' => url(route('kas-kecil.index')),
            ], 422);
        }

        $pos = Pos::findOrFail($youthPos->id);

        $pendingExpenses = (float) ExpenseRequest::where('pos_id', $pos->id)
            ->where('status', 'pending')
            ->sum('amount');

        $balance = (float) $pos->current_balance;
        $availableBalance = $balance - $pendingExpenses;
        $requestAmount = (float) $request->amount;

        if ($availableBalance < $requestAmount) {
            return response()->json([
                'success' => false,
                'message' => 'Saldo Youth tidak mencukupi. Saldo tersedia: Rp '.number_format($availableBalance, 0, ',', '.')
                    .' (Saldo: Rp '.number_format($balance, 0, ',', '.')
                    .' - Pending: Rp '.number_format($pendingExpenses, 0, ',', '.').')',
            ], 422);
        }

        $expenseRequest = ExpenseRequest::create([
            'user_id' => Auth::id(),
            'pos_id' => $pos->id,
            'amount' => $request->amount,
            'description' => $request->description,
            'status' => 'pending',
        ]);

        Cache::forget('dashboard_stats');

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan pengeluaran Dana Youth berhasil dikirim untuk persetujuan!',
            'expense_request' => $expenseRequest,
        ]);
    }
}
