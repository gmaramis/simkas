@extends('layouts.dashboard')

@section('title', 'Dashboard - Dana Youth & Sosial')
@section('page-title', 'Dashboard')

@php
    $youth = $youthSummary;
    $social = $socialSummary;
@endphp

@section('content')
<div class="space-y-6">
    <div class="rounded-xl p-6 text-white shadow-lg ring-1 ring-black/10"
         style="background: linear-gradient(90deg, #7c3aed 0%, #059669 52%, #0f766e 100%);">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h1 class="text-2xl font-bold sm:text-3xl text-white">Selamat datang, {{ auth()->user()->name }}!</h1>
                <p class="mt-1.5 text-sm leading-relaxed text-white/95">Ringkasan <strong class="font-semibold text-white">Dana Youth</strong> dan <strong class="font-semibold text-white">Dana Sosial</strong>. Modul keuangan lain disembunyikan sesuai peran Anda.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                @if($youth['youthPos'] ?? null)
                    <a href="{{ route('youth-fund.index') }}" class="inline-flex items-center justify-center rounded-lg px-4 py-2.5 text-sm font-semibold text-white transition hover:brightness-110"
                       style="background: rgb(255 255 255 / 0.22); box-shadow: inset 0 0 0 1px rgb(255 255 255 / 0.28);">
                        <i class="fas fa-child mr-2"></i>Dana Youth
                    </a>
                @endif
                @if($social['socialPos'] ?? null)
                    <a href="{{ route('social-fund.index') }}" class="inline-flex items-center justify-center rounded-lg px-4 py-2.5 text-sm font-semibold text-white transition hover:brightness-110"
                       style="background: rgb(255 255 255 / 0.22); box-shadow: inset 0 0 0 1px rgb(255 255 255 / 0.28);">
                        <i class="fas fa-hands-helping mr-2"></i>Dana Sosial
                    </a>
                @endif
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
        <div class="space-y-4">
            <h2 class="text-lg font-bold text-slate-900">Dana Youth</h2>
            @if(!($youth['youthPos'] ?? null))
                <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-950">POS Youth belum dikonfigurasi.</div>
            @else
                <div class="grid grid-cols-2 gap-3">
                    <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                        <p class="text-xs font-medium text-gray-500">Saldo</p>
                        <p class="mt-1 text-lg font-bold text-gray-900">Rp {{ number_format((float) $youth['youthPos']->current_balance, 0, ',', '.') }}</p>
                    </div>
                    <div class="rounded-xl border border-amber-200 bg-amber-50/80 p-4 shadow-sm">
                        <p class="text-xs font-medium text-amber-900">Pengajuan tunggu</p>
                        <p class="mt-1 text-lg font-bold text-amber-900">{{ $youth['myYouthPendingExpenseCount'] }}</p>
                    </div>
                </div>
                <a href="{{ route('youth-fund.index') }}" class="text-sm font-medium text-violet-700 hover:text-violet-900">Detail Dana Youth →</a>
            @endif
        </div>

        <div class="space-y-4">
            <h2 class="text-lg font-bold text-slate-900">Dana Sosial</h2>
            @if(!($social['socialPos'] ?? null))
                <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-950">POS Dana Sosial belum dikonfigurasi.</div>
            @else
                <div class="grid grid-cols-2 gap-3">
                    <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                        <p class="text-xs font-medium text-gray-500">Saldo</p>
                        <p class="mt-1 text-lg font-bold text-gray-900">Rp {{ number_format((float) $social['socialPos']->current_balance, 0, ',', '.') }}</p>
                    </div>
                    <div class="rounded-xl border border-amber-200 bg-amber-50/80 p-4 shadow-sm">
                        <p class="text-xs font-medium text-amber-900">Pengajuan tunggu</p>
                        <p class="mt-1 text-lg font-bold text-amber-900">{{ $social['mySocialPendingExpenseCount'] }}</p>
                    </div>
                </div>
                <a href="{{ route('social-fund.index') }}" class="text-sm font-medium text-emerald-700 hover:text-emerald-900">Detail Dana Sosial →</a>
            @endif
        </div>
    </div>
</div>
@endsection
