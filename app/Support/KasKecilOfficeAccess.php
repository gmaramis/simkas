<?php

namespace App\Support;

use App\Models\User;

/**
 * Staf kantor: akses modul Kas Kecil tanpa dashboard / transaksi keuangan gereja penuh.
 */
final class KasKecilOfficeAccess
{
    public static function hasFullFinanceDashboard(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        return $user->hasRole('admin')
            || $user->hasPermissionTo('view-all-transactions')
            || $user->hasPermissionTo('create-transactions');
    }

    public static function restrictedToKasKecilOfficeOnly(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        if (LimitedFundCoordinatorAccess::restrictedToLimitedFundCoordinator($user)) {
            return false;
        }

        if (self::hasFullFinanceDashboard($user)) {
            return false;
        }

        return $user->hasPermissionTo('access-kas-kecil')
            || $user->hasPermissionTo('manage-kas-kecil')
            || $user->hasPermissionTo('manage-kas-kecil-categories');
    }
}
