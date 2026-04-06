<?php

namespace App\Services;

use App\Models\ExpenseRequest;
use App\Models\IncomeSource;
use App\Models\Pos;
use App\Models\Transaction;
use Illuminate\Support\Collection;

class YouthFundService
{
    /** Nama POS di tabel `pos` untuk dana pemuda/remaja (harus selaras dengan PosSeeder). */
    public const POS_NAME = 'Youth';

    public static function youthPos(): ?Pos
    {
        return Pos::query()
            ->where('name', self::POS_NAME)
            ->where('is_active', true)
            ->first();
    }

    /**
     * Ringkas dana youth untuk dashboard / halaman dana youth.
     *
     * @return array{
     *   youthPos: ?Pos,
     *   pendingExpenses: Collection<int, ExpenseRequest>,
     *   pendingTotal: float,
     *   monthIncome: float,
     *   monthExpense: float,
     *   recentTransactions: Collection<int, Transaction>,
     *   youthIncomeSource: ?IncomeSource,
     *   myYouthPendingExpenseCount: int,
     * }
     */
    public static function summary(?int $userId = null): array
    {
        $youthPos = self::youthPos();

        if (! $youthPos) {
            return [
                'youthPos' => null,
                'pendingExpenses' => collect(),
                'pendingTotal' => 0.0,
                'monthIncome' => 0.0,
                'monthExpense' => 0.0,
                'recentTransactions' => collect(),
                'youthIncomeSource' => null,
                'myYouthPendingExpenseCount' => 0,
            ];
        }

        $pendingExpenses = ExpenseRequest::query()
            ->where('pos_id', $youthPos->id)
            ->where('status', 'pending')
            ->orderByDesc('created_at')
            ->get();

        $now = now();
        $monthIncome = (float) Transaction::query()
            ->where('pos_id', $youthPos->id)
            ->where('type', 'INCOME')
            ->whereYear('transaction_date', $now->year)
            ->whereMonth('transaction_date', $now->month)
            ->sum('amount');

        $monthExpense = (float) Transaction::query()
            ->where('pos_id', $youthPos->id)
            ->where('type', 'EXPENSE')
            ->whereYear('transaction_date', $now->year)
            ->whereMonth('transaction_date', $now->month)
            ->sum('amount');

        $recentTransactions = Transaction::withRelations()
            ->where('pos_id', $youthPos->id)
            ->orderByDesc('transaction_date')
            ->orderByDesc('created_at')
            ->limit(25)
            ->get();

        $youthIncomeSource = IncomeSource::query()
            ->where('is_active', true)
            ->where('name', 'Dana Youth')
            ->first();

        $myYouthPendingExpenseCount = 0;
        if ($userId !== null) {
            $myYouthPendingExpenseCount = (int) ExpenseRequest::query()
                ->where('pos_id', $youthPos->id)
                ->where('user_id', $userId)
                ->where('status', 'pending')
                ->count();
        }

        return [
            'youthPos' => $youthPos,
            'pendingExpenses' => $pendingExpenses,
            'pendingTotal' => (float) $pendingExpenses->sum('amount'),
            'monthIncome' => $monthIncome,
            'monthExpense' => $monthExpense,
            'recentTransactions' => $recentTransactions,
            'youthIncomeSource' => $youthIncomeSource,
            'myYouthPendingExpenseCount' => $myYouthPendingExpenseCount,
        ];
    }
}
