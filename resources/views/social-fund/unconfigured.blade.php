@extends('layouts.dashboard')

@section('title', 'Dana Sosial - Simkas')
@section('page-title', 'Dana Sosial')

@section('content')
<div class="mx-auto max-w-2xl space-y-6">
    <div class="rounded-xl border border-amber-300 bg-amber-50 p-6 shadow-sm">
        <h1 class="text-xl font-bold text-amber-950">POS Dana Sosial belum tersedia</h1>
        <p class="mt-2 text-sm text-amber-900">
            Fitur Dana Sosial membutuhkan POS aktif bernama <strong>{{ $socialPosName }}</strong>.
            Jalankan seeder POS atau buat POS tersebut di pengaturan.
        </p>
        <ul class="mt-3 list-inside list-disc text-sm text-amber-900 space-y-1">
            <li><code class="rounded bg-amber-100 px-1">php artisan db:seed --class=PosSeeder</code></li>
            @if(auth()->user()->hasRole('admin') || auth()->user()->hasPermissionTo('manage-pos'))
                <li>Atau kelola lewat <a href="{{ route('pos.index') }}" class="font-semibold underline hover:no-underline">Kelola POS</a></li>
            @endif
        </ul>
    </div>
</div>
@endsection
