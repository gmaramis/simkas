<?php

namespace App\Support;

use App\Models\ExpenseRequest;
use App\Models\User;
use App\Services\SocialFundService;
use App\Services\YouthFundService;

/**
 * Otorisasi realisasi untuk bendahara penuh vs koordinator dana terbatas.
 */
final class FundRealizationAccess
{
    public static function ensureUserMayAccessExpenseRequest(?User $user, ExpenseRequest $expenseRequest): void
    {
        if (! $user) {
            abort(403);
        }

        if (LimitedFundCoordinatorAccess::hasFullFinanceAccess($user)
            || $user->hasPermissionTo('realize-expenses')) {
            return;
        }

        if (! LimitedFundCoordinatorAccess::restrictedToLimitedFundCoordinator($user)) {
            return;
        }

        if ((int) $expenseRequest->user_id !== (int) $user->id) {
            abort(403);
        }

        $allowed = self::allowedFundPosIds($user);
        if ($allowed === [] || ! in_array((int) $expenseRequest->pos_id, $allowed, true)) {
            abort(403);
        }
    }

    /**
     * @return list<int>
     */
    public static function allowedFundPosIds(User $user): array
    {
        $ids = [];
        if ($user->hasPermissionTo('view-youth-fund')) {
            $id = YouthFundService::youthPos()?->id;
            if ($id !== null) {
                $ids[] = (int) $id;
            }
        }
        if ($user->hasPermissionTo('view-social-fund')) {
            $id = SocialFundService::socialPos()?->id;
            if ($id !== null) {
                $ids[] = (int) $id;
            }
        }

        return array_values(array_unique($ids));
    }
}
