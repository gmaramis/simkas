<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pos;
use App\Models\ExpenseRequest;
use App\Models\Transaction;
use App\Models\KasKecil;
use App\Models\IncomeSource;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $pos = Pos::where('is_active', true)->get();
        $pendingRequests = ExpenseRequest::where('status', 'pending')->count();
        $totalBalance = Pos::sum('current_balance');
        
        // Get current month kas kecil
        $currentMonth = now()->format('Y-m');
        $kasKecil = KasKecil::where('month_year', $currentMonth)->first();
        
        // Recent transactions with pagination and filters
        $query = Transaction::with('pos')->orderBy('created_at', 'desc');
        
        // Filter by date range
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }
        
        // Filter by month
        if ($request->filled('month')) {
            $query->whereMonth('created_at', $request->month);
        }
        
        // Filter by year
        if ($request->filled('year')) {
            $query->whereYear('created_at', $request->year);
        }
        
        // Filter by POS
        if ($request->filled('pos_id')) {
            $query->where('pos_id', $request->pos_id);
        }
        
        // Filter by transaction type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        
        $recentTransactions = $query->paginate(10)->withQueryString();
        
        // Get income sources for dropdown
        $incomeSources = IncomeSource::where('is_active', true)->get();

        return view('dashboard', compact('pos', 'pendingRequests', 'totalBalance', 'kasKecil', 'recentTransactions', 'incomeSources'));
    }
}
