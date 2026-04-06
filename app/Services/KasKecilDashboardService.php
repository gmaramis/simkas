<?php

namespace App\Services;

use App\Models\KasKecil;
use App\Models\KasKecilTransaction;
use Illuminate\Support\Collection;

class KasKecilDashboardService
{
    /**
     * Ringkasan ringan untuk dashboard staf kas (tanpa reset bulan / transfer otomatis).
     *
     * @return array{
     *   kasKecil: ?KasKecil,
     *   stats: ?array<string, float|int>,
     *   recentTransactions: Collection<int, KasKecilTransaction>,
     * }
     */
    public static function officeSummary(): array
    {
        $kasKecil = KasKecil::query()->first();

        if (! $kasKecil) {
            return [
                'kasKecil' => null,
                'stats' => null,
                'recentTransactions' => collect(),
            ];
        }

        $currentMonth = now()->startOfMonth();
        $currentMonthEnd = now()->endOfMonth();

        $statsRow = $kasKecil->transactions()
            ->selectRaw('
                SUM(CASE WHEN type = "debit" AND transaction_type = "expense"
                    AND transaction_date >= ? AND transaction_date <= ? THEN amount ELSE 0 END) as current_month_expenses,
                SUM(CASE WHEN type = "credit" AND transaction_type = "reimbursement"
                    AND transaction_date >= ? AND transaction_date <= ? THEN amount ELSE 0 END) as current_month_reimbursements
            ', [$currentMonth, $currentMonthEnd, $currentMonth, $currentMonthEnd])
            ->first();

        $monthExpenses = (float) ($statsRow->current_month_expenses ?? 0);
        $monthReimb = (float) ($statsRow->current_month_reimbursements ?? 0);

        $stats = [
            'current_balance' => (float) $kasKecil->current_balance,
            'monthly_budget' => (float) $kasKecil->monthly_budget,
            'current_month_expenses' => $monthExpenses,
            'current_month_reimbursements' => $monthReimb,
            'remaining_budget' => (float) $kasKecil->monthly_budget - $monthExpenses,
        ];

        $recentTransactions = $kasKecil->transactions()
            ->with(['user', 'category', 'subcategory'])
            ->orderByDesc('transaction_date')
            ->orderByDesc('created_at')
            ->limit(12)
            ->get();

        return [
            'kasKecil' => $kasKecil,
            'stats' => $stats,
            'recentTransactions' => $recentTransactions,
        ];
    }
}
