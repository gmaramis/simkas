<?php

namespace App\Http\Middleware;

use App\Support\KasKecilOfficeAccess;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Staf kantor (akses kas kecil saja) tidak boleh membuka modul keuangan umum lain.
 */
class DenyKasKecilOfficeOnlyUsers
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (! $user) {
            return $next($request);
        }

        if (KasKecilOfficeAccess::restrictedToKasKecilOfficeOnly($user)) {
            abort(403, 'Akun ini hanya dapat mengakses Kas Kecil.');
        }

        return $next($request);
    }
}
