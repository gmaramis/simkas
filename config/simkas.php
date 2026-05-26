<?php

return [

    'name' => 'Simkas',

    /*
    |--------------------------------------------------------------------------
    | Versi aplikasi (semver: MAJOR.MINOR.PATCH)
    |--------------------------------------------------------------------------
    |
    | Nilai default di-commit ke repo; naikkan dengan:
    |   php artisan simkas:bump patch|minor|major --notes="Ringkasan perubahan"
    |
    | Di server, bisa dioverride tanpa ubah file: SIMKAS_VERSION=x.y.z di .env
    |
    */
    'version' => env('SIMKAS_VERSION', '1.0.1'),

];
