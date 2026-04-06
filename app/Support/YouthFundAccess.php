<?php

namespace App\Support;

use App\Models\ExpenseRequest;
use App\Models\User;

/**
 * Koordinator Youth saja (tanpa Dana Sosial dan tanpa keuangan penuh) — untuk label menu / UX.
 */
final class YouthFundAccess
{
    public static function restrictedToYouthFundOnly(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        if (! $user->hasPermissionTo('view-youth-fund')) {
            return false;
        }

        if ($user->hasPermissionTo('view-social-fund')) {
            return false;
        }

        return ! LimitedFundCoordinatorAccess::hasFullFinanceAccess($user);
    }

    public static function ensureYouthPastorMayAccessExpenseRequest(User $user, ExpenseRequest $expenseRequest): void
    {
        FundRealizationAccess::ensureUserMayAccessExpenseRequest($user, $expenseRequest);
    }
}
