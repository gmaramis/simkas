<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pos;
use App\Models\ExpenseRequest;
use App\Models\Transaction;
use App\Models\KasKecil;
use App\Models\IncomeSource;
use Illuminate\Support\Facades\Cache;
use App\Http\Controllers\Concerns\FilterTransactions;

class DashboardController extends Controller
{
    use FilterTransactions;

    public function index(Request $request)
    {
        // Optimasi: Cache POS dan IncomeSource yang jarang berubah
        $pos = Cache::remember('active_pos_list', 3600, function () {
            return Pos::active()->get();
        });
        
        $incomeSources = Cache::remember('active_income_sources', 3600, function () {
            return IncomeSource::where('is_active', true)->get();
        });
        
        // Optimasi: Cache pending requests count
        $pendingRequests = Cache::remember('pending_requests_count', 300, function () {
            return ExpenseRequest::pending()->count();
        });

        $pendingRealizationCount = 0;
        if ($request->user()->hasRole('admin') || $request->user()->hasPermissionTo('realize-expenses')) {
            $pendingRealizationCount = (int) Cache::remember('pending_realization_count', 300, function () {
                return ExpenseRequest::approved()->notRealized()->count();
            });
        }

        $myPendingRealizationCount = ExpenseRequest::approved()
            ->notRealized()
            ->where('user_id', $request->user()->id)
            ->count();

        // Optimasi: Gunakan cached total balance
        $totalBalance = Pos::getTotalBalance();
        
        // Get current month kas kecil
        $currentMonth = now()->format('Y-m');
        $kasKecil = KasKecil::where('month_year', $currentMonth)->first();
        
        // Optimasi: Gunakan scopes dan trait untuk filter
        $query = Transaction::withRelations()
            ->orderBy('transaction_date', 'desc')
            ->orderBy('created_at', 'desc');
        
        // Apply filters menggunakan trait
        $this->applyTransactionFilters($query, $request);
        
        $recentTransactions = $query->paginate(10)->withQueryString();

        return view('dashboard', compact(
            'pos',
            'pendingRequests',
            'pendingRealizationCount',
            'myPendingRealizationCount',
            'totalBalance',
            'kasKecil',
            'recentTransactions',
            'incomeSources'
        ));
    }
}
