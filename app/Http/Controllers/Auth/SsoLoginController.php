<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class SsoLoginController extends Controller
{
    /**
     * Alihkan ke halaman otorisasi penyedia SSO (OAuth2/OIDC).
     */
    public function redirectToProvider(Request $request)
    {
        if (! config('sso.enabled')) {
            return redirect()
                ->route('login')
                ->with('sso_error', 'Masuk SSO belum diaktifkan. Gunakan email dan kata sandi, atau hubungi administrator.');
        }

        $authorizeUrl = config('sso.authorize_url');
        $clientId = config('sso.client_id');

        if (empty($authorizeUrl) || empty($clientId)) {
            return redirect()
                ->route('login')
                ->with('sso_error', 'Konfigurasi SSO belum lengkap (authorize URL / client id).');
        }

        $state = Str::random(48);
        $request->session()->put('sso_oauth_state', $state);

        $query = http_build_query([
            'client_id' => $clientId,
            'redirect_uri' => route('login.sso.callback', [], true),
            'response_type' => 'code',
            'scope' => config('sso.scope'),
            'state' => $state,
        ], '', '&', PHP_QUERY_RFC3986);

        return redirect()->away(rtrim($authorizeUrl, '?&').'?'.$query);
    }

    /**
     * Callback dari penyedia SSO: tukar code, ambil profil, login pengguna lokal.
     */
    public function handleCallback(Request $request)
    {
        if (! config('sso.enabled')) {
            return redirect()->route('login');
        }

        $state = $request->session()->pull('sso_oauth_state');
        if (! $state || ! hash_equals((string) $state, (string) $request->query('state', ''))) {
            return redirect()
                ->route('login')
                ->with('sso_error', 'Sesi SSO tidak valid. Silakan coba masuk lagi.');
        }

        if ($request->filled('error')) {
            Log::warning('SSO provider error', ['query' => $request->query()]);

            return redirect()
                ->route('login')
                ->with('sso_error', 'Penyedia SSO menolak permintaan: '.($request->query('error_description') ?: $request->query('error')));
        }

        $code = $request->query('code');
        if (! $code) {
            return redirect()
                ->route('login')
                ->with('sso_error', 'Kode otorisasi SSO tidak diterima.');
        }

        $tokenUrl = config('sso.token_url');
        $userinfoUrl = config('sso.userinfo_url');

        if (empty($tokenUrl) || empty($userinfoUrl)) {
            return redirect()
                ->route('login')
                ->with('sso_error', 'Konfigurasi SSO belum lengkap (token / userinfo URL). Hubungi administrator.');
        }

        $tokenResponse = Http::asForm()->post($tokenUrl, [
            'grant_type' => 'authorization_code',
            'client_id' => config('sso.client_id'),
            'client_secret' => config('sso.client_secret'),
            'redirect_uri' => route('login.sso.callback', [], true),
            'code' => $code,
        ]);

        if (! $tokenResponse->successful()) {
            Log::warning('SSO token exchange failed', [
                'status' => $tokenResponse->status(),
                'body' => $tokenResponse->body(),
            ]);

            return redirect()
                ->route('login')
                ->with('sso_error', 'Gagal menukar kode SSO. Coba lagi atau hubungi administrator.');
        }

        $accessToken = $tokenResponse->json('access_token');
        if (! $accessToken) {
            Log::warning('SSO token response without access_token', ['body' => $tokenResponse->json()]);

            return redirect()
                ->route('login')
                ->with('sso_error', 'Respons token SSO tidak valid.');
        }

        $profileResponse = Http::withToken($accessToken)
            ->acceptJson()
            ->get($userinfoUrl);

        if (! $profileResponse->successful()) {
            Log::warning('SSO userinfo failed', [
                'status' => $profileResponse->status(),
                'body' => $profileResponse->body(),
            ]);

            return redirect()
                ->route('login')
                ->with('sso_error', 'Gagal mengambil profil dari penyedia SSO.');
        }

        $profile = $profileResponse->json();
        $emailClaim = config('sso.email_claim');
        $email = data_get($profile, $emailClaim);

        if (! is_string($email) || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Log::warning('SSO profile missing valid email', ['claim' => $emailClaim, 'keys' => array_keys($profile ?? [])]);

            return redirect()
                ->route('login')
                ->with('sso_error', 'Penyedia SSO tidak mengembalikan alamat email yang valid.');
        }

        $user = User::query()->where('email', $email)->first();

        if (! $user) {
            if (! config('sso.auto_provision')) {
                return redirect()
                    ->route('login')
                    ->with('sso_error', 'Email ini belum terdaftar di Simkas. Hubungi administrator untuk menambahkan akun.');
            }

            $name = data_get($profile, config('sso.name_claim'));
            if (! is_string($name) || $name === '') {
                $name = Str::before($email, '@');
            }

            $user = User::query()->create([
                'name' => $name,
                'email' => $email,
                'password' => bcrypt(Str::password(32)),
            ]);

            $roleName = config('sso.default_role');
            if (is_string($roleName) && $roleName !== '' && Role::query()->where('name', $roleName)->where('guard_name', 'web')->exists()) {
                $user->assignRole($roleName);
            }
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }
}
