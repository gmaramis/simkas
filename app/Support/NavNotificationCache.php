<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;

/**
 * Kunci cache untuk badge antrean di layout dashboard.
 */
final class NavNotificationCache
{
    public const PENDING_REIMBURSEMENTS = 'pending_reimbursements_count';

    public static function pendingRealizationLimitedFundKey(int $userId): string
    {
        return 'pending_realization_count_lfc_'.$userId;
    }

    public static function forgetPendingReimbursements(): void
    {
        Cache::forget(self::PENDING_REIMBURSEMENTS);
    }

    public static function forgetPendingRealizationForExpenseApplicant(int $userId): void
    {
        Cache::forget(self::pendingRealizationLimitedFundKey($userId));
    }
}
