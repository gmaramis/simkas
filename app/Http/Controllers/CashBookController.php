<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Pos;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CashBookController extends Controller
{
    public function index(Request $request)
    {
        // Get filter parameters
        $posId = $request->get('pos_id');
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');
        $type = $request->get('type');
        $perPage = $request->get('per_page', 20);

        // Build query
        $query = Transaction::with(['pos', 'expenseRequest.user'])
            ->orderBy('created_at', 'desc');

        // Apply filters
        if ($posId) {
            $query->where('pos_id', $posId);
        }
        if ($dateFrom) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }
        if ($dateTo) {
            $query->whereDate('created_at', '<=', $dateTo);
        }
        if ($type) {
            $query->where('type', $type);
        }

        // Get transactions with pagination
        $transactions = $query->paginate($perPage);

        // Calculate running balance
        $transactions->getCollection()->transform(function ($transaction, $index) use ($transactions) {
            // Get all transactions up to this point
            $allTransactions = Transaction::with(['pos'])
                ->where('pos_id', $transaction->pos_id)
                ->where('created_at', '<=', $transaction->created_at)
                ->orderBy('created_at', 'asc')
                ->get();

            // Calculate running balance
            $runningBalance = 0;
            foreach ($allTransactions as $t) {
                if ($t->type === 'INCOME') {
                    $runningBalance += $t->amount;
                } else {
                    $runningBalance -= $t->amount;
                }
            }

            $transaction->running_balance = $runningBalance;
            return $transaction;
        });

        // Get filter options
        $posList = Pos::orderBy('name')->get();
        $users = User::orderBy('name')->get();

        // Get summary data
        $summary = $this->getSummaryData($request);

        // Pass filter values to view
        $filters = [
            'pos_id' => $posId,
            'date_from' => $dateFrom,
            'date_to' => $dateTo,
            'type' => $type,
            'per_page' => $perPage
        ];

        return view('cash-book.index', compact(
            'transactions',
            'posList',
            'users',
            'summary',
            'filters'
        ));
    }

    public function show($id)
    {
        $transaction = Transaction::with(['pos', 'expenseRequest.user', 'expenseRequest'])
            ->findOrFail($id);

        // Get related transactions for context
        $relatedTransactions = Transaction::with(['pos', 'expenseRequest.user'])
            ->where('pos_id', $transaction->pos_id)
            ->where('created_at', '>=', $transaction->created_at->subDays(7))
            ->where('created_at', '<=', $transaction->created_at->addDays(7))
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('cash-book.show', compact('transaction', 'relatedTransactions'));
    }

    public function export(Request $request)
    {
        // Get filter parameters
        $posId = $request->get('pos_id');
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');
        $type = $request->get('type');

        // Build query
        $query = Transaction::with(['pos', 'expenseRequest.user'])
            ->orderBy('created_at', 'asc');

        // Apply filters
        if ($posId) {
            $query->where('pos_id', $posId);
        }
        if ($dateFrom) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }
        if ($dateTo) {
            $query->whereDate('created_at', '<=', $dateTo);
        }
        if ($type) {
            $query->where('type', $type);
        }

        $transactions = $query->get();

        // Calculate running balance
        $runningBalance = 0;
        $transactions->transform(function ($transaction) use (&$runningBalance) {
            if ($transaction->type === 'INCOME') {
                $runningBalance += $transaction->amount;
            } else {
                $runningBalance -= $transaction->amount;
            }
            $transaction->running_balance = $runningBalance;
            return $transaction;
        });

        // Get summary data
        $summary = $this->getSummaryData($request);

        return view('cash-book.export', compact('transactions', 'summary', 'filters'));
    }

    private function getSummaryData($request)
    {
        $posId = $request->get('pos_id');
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');
        $type = $request->get('type');

        $query = Transaction::query();

        if ($posId) {
            $query->where('pos_id', $posId);
        }
        if ($dateFrom) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }
        if ($dateTo) {
            $query->whereDate('created_at', '<=', $dateTo);
        }
        if ($type) {
            $query->where('type', $type);
        }

        $totalIncome = (clone $query)->where('type', 'INCOME')->sum('amount');
        $totalExpense = (clone $query)->where('type', 'EXPENSE')->sum('amount');
        $netBalance = $totalIncome - $totalExpense;

        return [
            'total_income' => $totalIncome,
            'total_expense' => $totalExpense,
            'net_balance' => $netBalance,
            'transaction_count' => $query->count()
        ];
    }
}
