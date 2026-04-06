<?php

namespace App\Support;

use App\Models\User;

/**
 * Hanya koordinator Dana Sosial (tanpa Youth dan tanpa keuangan penuh) — untuk label menu / UX.
 */
final class SocialFundAccess
{
    public static function restrictedToSocialFundOnly(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        if (! $user->hasPermissionTo('view-social-fund')) {
            return false;
        }

        if ($user->hasPermissionTo('view-youth-fund')) {
            return false;
        }

        return ! LimitedFundCoordinatorAccess::hasFullFinanceAccess($user);
    }
}
