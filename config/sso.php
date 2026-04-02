<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Single Sign-On (OAuth2 / OpenID Connect)
    |--------------------------------------------------------------------------
    |
    | Set SSO_ENABLED=true dan isi URL penyedia setelah IdP siap.
    | Callback wajib didaftarkan di IdP: {APP_URL}/auth/sso/callback
    |
    */

    'enabled' => (bool) env('SSO_ENABLED', false),

    'authorize_url' => env('SSO_AUTHORIZE_URL'),

    'token_url' => env('SSO_TOKEN_URL'),

    'userinfo_url' => env('SSO_USERINFO_URL'),

    'client_id' => env('SSO_CLIENT_ID'),

    'client_secret' => env('SSO_CLIENT_SECRET'),

    'scope' => env('SSO_SCOPE', 'openid profile email'),

    /** Claim JSON untuk email (contoh: email, preferred_username) */
    'email_claim' => env('SSO_EMAIL_CLAIM', 'email'),

    /** Claim untuk nama tampilan */
    'name_claim' => env('SSO_NAME_CLAIM', 'name'),

    /**
     * Jika true, pengguna baru dari IdP dibuat otomatis (kata sandi acak).
     * Peran default opsional: SSO_DEFAULT_ROLE (nama peran Spatie yang sudah Anda buat di /admin/rbac)
     */
    'auto_provision' => (bool) env('SSO_AUTO_PROVISION', false),

    'default_role' => env('SSO_DEFAULT_ROLE'),

];
