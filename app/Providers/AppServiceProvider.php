<?php

namespace App\Providers;

use App\Models\ExpenseRequest;
use App\Models\KasKecil;
use App\Models\KasKecilTransaction;
use App\Models\User;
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
            if ($user instanceof User && ($user->hasRole('admin') || $user->hasPermissionTo('realize-expenses'))) {
                $pendingRealizationCount = (int) Cache::remember(
                    'pending_realization_count',
                    60,
                    fn () => ExpenseRequest::approved()->notRealized()->count()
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
            $view->with('kasKecilMissingReceiptCount', $kasKecilMissingReceiptCount);
        });
    }
}
