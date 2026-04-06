<?php

namespace App\Support;

use App\Models\User;

/**
 * Koordinator dana terbatas: akses Youth dan/atau Dana Sosial tanpa modul keuangan penuh.
 */
final class LimitedFundCoordinatorAccess
{
    public static function hasFullFinanceAccess(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        return $user->hasRole('admin')
            || $user->hasPermissionTo('view-all-transactions')
            || $user->hasPermissionTo('create-transactions');
    }

    public static function restrictedToLimitedFundCoordinator(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        if (self::hasFullFinanceAccess($user)) {
            return false;
        }

        return $user->hasPermissionTo('view-youth-fund')
            || $user->hasPermissionTo('view-social-fund');
    }
}
