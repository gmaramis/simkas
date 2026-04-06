<?php

namespace App\Services;

use App\Models\ExpenseRequest;
use App\Models\IncomeSource;
use App\Models\Pos;
use App\Models\Transaction;
use Illuminate\Support\Collection;

class SocialFundService
{
    /** Nama POS di tabel `pos` (selaras dengan PosSeeder). */
    public const POS_NAME = 'Dana Sosial';

    /** Nama jenis kolekte yang mengarah ke POS Dana Sosial. */
    public const INCOME_SOURCE_NAME = 'Dana Sosial';

    public static function socialPos(): ?Pos
    {
        return Pos::query()
            ->where('name', self::POS_NAME)
            ->where('is_active', true)
            ->first();
    }

    /**
     * Ringkas dana sosial untuk dashboard / halaman dana sosial.
     *
     * @return array{
     *   socialPos: ?Pos,
     *   pendingExpenses: Collection<int, ExpenseRequest>,
     *   pendingTotal: float,
     *   monthIncome: float,
     *   monthExpense: float,
     *   recentTransactions: Collection<int, Transaction>,
     *   socialIncomeSource: ?IncomeSource,
     *   mySocialPendingExpenseCount: int,
     * }
     */
    public static function summary(?int $userId = null): array
    {
        $socialPos = self::socialPos();

        if (! $socialPos) {
            return [
                'socialPos' => null,
                'pendingExpenses' => collect(),
                'pendingTotal' => 0.0,
                'monthIncome' => 0.0,
                'monthExpense' => 0.0,
                'recentTransactions' => collect(),
                'socialIncomeSource' => null,
                'mySocialPendingExpenseCount' => 0,
            ];
        }

        $pendingExpenses = ExpenseRequest::query()
            ->where('pos_id', $socialPos->id)
            ->where('status', 'pending')
            ->orderByDesc('created_at')
            ->get();

        $now = now();
        $monthIncome = (float) Transaction::query()
            ->where('pos_id', $socialPos->id)
            ->where('type', 'INCOME')
            ->whereYear('transaction_date', $now->year)
            ->whereMonth('transaction_date', $now->month)
            ->sum('amount');

        $monthExpense = (float) Transaction::query()
            ->where('pos_id', $socialPos->id)
            ->where('type', 'EXPENSE')
            ->whereYear('transaction_date', $now->year)
            ->whereMonth('transaction_date', $now->month)
            ->sum('amount');

        $recentTransactions = Transaction::withRelations()
            ->where('pos_id', $socialPos->id)
            ->orderByDesc('transaction_date')
            ->orderByDesc('created_at')
            ->limit(25)
            ->get();

        $socialIncomeSource = IncomeSource::query()
            ->where('is_active', true)
            ->where('name', self::INCOME_SOURCE_NAME)
            ->first();

        $mySocialPendingExpenseCount = 0;
        if ($userId !== null) {
            $mySocialPendingExpenseCount = (int) ExpenseRequest::query()
                ->where('pos_id', $socialPos->id)
                ->where('user_id', $userId)
                ->where('status', 'pending')
                ->count();
        }

        return [
            'socialPos' => $socialPos,
            'pendingExpenses' => $pendingExpenses,
            'pendingTotal' => (float) $pendingExpenses->sum('amount'),
            'monthIncome' => $monthIncome,
            'monthExpense' => $monthExpense,
            'recentTransactions' => $recentTransactions,
            'socialIncomeSource' => $socialIncomeSource,
            'mySocialPendingExpenseCount' => $mySocialPendingExpenseCount,
        ];
    }
}
