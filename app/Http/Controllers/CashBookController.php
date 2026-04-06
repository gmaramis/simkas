<?php

namespace App\Http\Controllers;

use App\Models\Pos;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;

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

        // Saldo berjalan per baris: satu muatan per POS (bukan satu query per baris halaman)
        $pageItems = $transactions->getCollection();
        $maxCreatedByPos = [];
        foreach ($pageItems as $tx) {
            $pid = $tx->pos_id;
            if (! isset($maxCreatedByPos[$pid]) || $tx->created_at > $maxCreatedByPos[$pid]) {
                $maxCreatedByPos[$pid] = $tx->created_at;
            }
        }
        $txListsByPos = [];
        foreach ($maxCreatedByPos as $pid => $maxCreated) {
            $txListsByPos[$pid] = Transaction::query()
                ->where('pos_id', $pid)
                ->where('created_at', '<=', $maxCreated)
                ->orderBy('created_at')
                ->get(['id', 'pos_id', 'type', 'amount', 'created_at']);
        }
        $pageItems->transform(function ($transaction) use ($txListsByPos) {
            $runningBalance = 0;
            foreach ($txListsByPos[$transaction->pos_id] as $t) {
                if ($t->created_at->gt($transaction->created_at)) {
                    break;
                }
                $runningBalance += $t->type === 'INCOME' ? $t->amount : -$t->amount;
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
            'per_page' => $perPage,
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

        // Get related transactions for context (tanpa mutasi tanggal pada model $transaction)
        $createdAt = $transaction->created_at;
        $from = $createdAt->copy()->subDays(7);
        $to = $createdAt->copy()->addDays(7);
        $relatedTransactions = Transaction::with(['pos', 'expenseRequest.user'])
            ->where('pos_id', $transaction->pos_id)
            ->where('created_at', '>=', $from)
            ->where('created_at', '<=', $to)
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

        $filters = [
            'pos_id' => $posId,
            'date_from' => $dateFrom,
            'date_to' => $dateTo,
            'type' => $type,
            'per_page' => null,
        ];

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
            'transaction_count' => $query->count(),
        ];
    }
}
