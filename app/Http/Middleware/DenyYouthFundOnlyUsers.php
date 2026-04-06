<?php

namespace App\Http\Middleware;

use App\Support\LimitedFundCoordinatorAccess;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Koordinator Dana Youth / Dana Sosial tanpa keuangan penuh tidak boleh membuka modul keuangan umum.
 */
class DenyYouthFundOnlyUsers
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (! $user) {
            return $next($request);
        }

        if (LimitedFundCoordinatorAccess::restrictedToLimitedFundCoordinator($user)) {
            abort(403, 'Akun ini hanya dapat mengakses modul Dana Youth atau Dana Sosial.');
        }

        return $next($request);
    }
}
