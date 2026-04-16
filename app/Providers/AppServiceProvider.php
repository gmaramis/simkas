<?php

namespace App\Providers;

use App\Models\ExpenseRequest;
use App\Models\KasKecil;
use App\Models\KasKecilTransaction;
use App\Models\Reimbursement;
use App\Models\User;
use App\Support\FundRealizationAccess;
use App\Support\LimitedFundCoordinatorAccess;
use App\Support\NavNotificationCache;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Admin sebagai superuser (role admin selalu lolos pengecekan permission)
        Gate::before(function ($user, $ability) {
            return method_exists($user, 'hasRole') && $user->hasRole('admin') ? true : null;
        });

        // Data untuk notifikasi in-app (dashboard layout)
        View::composer('layouts.dashboard', function ($view) {
            $user = Auth::user();

            $pendingCount = 0;
            if ($user instanceof User && ($user->hasRole('admin') || $user->hasAnyPermission(['approve-expenses', 'approve-expense-request']))) {
                $pendingCount = (int) Cache::remember('pending_requests_count', 60, fn () => ExpenseRequest::pending()->count());
            }

            $pendingRealizationCount = 0;
            if ($user instanceof User) {
                if ($user->hasRole('admin') || $user->hasPermissionTo('realize-expenses')) {
                    $pendingRealizationCount = (int) Cache::remember(
                        'pending_realization_count',
                        60,
                        fn () => ExpenseRequest::approved()->notRealized()->count()
                    );
                } elseif (LimitedFundCoordinatorAccess::restrictedToLimitedFundCoordinator($user)) {
                    $allowedFundPosIds = FundRealizationAccess::allowedFundPosIds($user);
                    $cacheKey = NavNotificationCache::pendingRealizationLimitedFundKey((int) $user->id);
                    $pendingRealizationCount = (int) Cache::remember(
                        $cacheKey,
                        60,
                        function () use ($user, $allowedFundPosIds) {
                            $q = ExpenseRequest::approved()->notRealized()->where('user_id', $user->id);
                            if ($allowedFundPosIds !== []) {
                                $q->whereIn('pos_id', $allowedFundPosIds);
                            }

                            return $q->count();
                        }
                    );
                }
            }

            $pendingReimbursementCount = 0;
            if ($user instanceof User && ($user->hasRole('admin') || $user->hasPermissionTo('manage-reimbursements'))) {
                $pendingReimbursementCount = (int) Cache::remember(
                    NavNotificationCache::PENDING_REIMBURSEMENTS,
                    60,
                    fn () => Reimbursement::query()->where('status', 'pending')->count()
                );
            }

            $kasKecilMissingReceiptCount = 0;
            if ($user instanceof User && ($user->hasRole('admin') || $user->hasPermissionTo('manage-kas-kecil'))) {
                $kas = KasKecil::query()->first();
                if ($kas) {
                    $kasKecilMissingReceiptCount = (int) Cache::remember(
                        KasKecilTransaction::missingReceiptCountCacheKey((int) $kas->id),
                        120,
                        fn () => KasKecilTransaction::countExpensesMissingReceiptThisMonth($kas)
                    );
                }
            }

            $view->with('pendingApprovalCount', $pendingCount);
            $view->with('pendingRealizationCount', $pendingRealizationCount);
            $view->with('pendingReimbursementCount', $pendingReimbursementCount);
            $view->with('kasKecilMissingReceiptCount', $kasKecilMissingReceiptCount);
        });
    }
}
