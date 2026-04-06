@extends('layouts.dashboard')

@section('title', 'Dashboard - Dana Sosial')
@section('page-title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <div class="rounded-xl p-6 text-white shadow-lg ring-1 ring-black/10"
         style="background: linear-gradient(90deg, #059669 0%, #0d9488 50%, #0e7490 100%);">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h1 class="text-2xl font-bold sm:text-3xl text-white">Selamat datang, {{ auth()->user()->name }}!</h1>
                <p class="mt-1.5 text-sm leading-relaxed text-white/95 max-w-xl">Anda melihat ringkasan <strong class="font-semibold text-white">Dana Sosial</strong> saja (POS <strong class="font-semibold text-white">{{ \App\Services\SocialFundService::POS_NAME }}</strong>). Menu keuangan lain disembunyikan sesuai peran koordinator sosial.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('social-fund.index') }}" class="inline-flex items-center justify-center rounded-lg px-4 py-2.5 text-sm font-semibold text-white transition hover:brightness-110"
                   style="background: rgb(255 255 255 / 0.22); box-shadow: inset 0 0 0 1px rgb(255 255 255 / 0.28);">
                    <i class="fas fa-hands-helping mr-2"></i>Buka Dana Sosial
                </a>
            </div>
        </div>
    </div>

    @if(!$socialPos)
        <div class="rounded-xl border border-amber-300 bg-amber-50 p-6 text-amber-950">
            <p class="font-semibold">POS Dana Sosial belum dikonfigurasi.</p>
            <p class="mt-2 text-sm">Hubungi administrator untuk menjalankan seeder POS atau membuat POS bernama <strong>{{ \App\Services\SocialFundService::POS_NAME }}</strong>.</p>
        </div>
    @else
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-gray-500">Saldo Dana Sosial</p>
                <p class="mt-1 text-2xl font-bold text-gray-900">Rp {{ number_format((float) $socialPos->current_balance, 0, ',', '.') }}</p>
            </div>
            <div class="rounded-xl border border-amber-200 bg-amber-50/80 p-5 shadow-sm">
                <p class="text-sm font-medium text-amber-900">Pengajuan Anda (menunggu)</p>
                <p class="mt-1 text-2xl font-bold text-amber-900">{{ $mySocialPendingExpenseCount }}</p>
            </div>
            <div class="rounded-xl border border-green-200 bg-green-50/80 p-5 shadow-sm">
                <p class="text-sm font-medium text-green-900">Pemasukan bulan ini</p>
                <p class="mt-1 text-2xl font-bold text-green-900">Rp {{ number_format($monthIncome, 0, ',', '.') }}</p>
            </div>
            <div class="rounded-xl border border-rose-200 bg-rose-50/80 p-5 shadow-sm">
                <p class="text-sm font-medium text-rose-900">Pengeluaran tercatat (bulan ini)</p>
                <p class="mt-1 text-2xl font-bold text-rose-900">Rp {{ number_format($monthExpense, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white shadow-sm overflow-hidden">
            <div class="border-b border-gray-200 px-6 py-4 flex items-center justify-between">
                <h2 class="text-lg font-bold text-gray-900">Mutasi terbaru (Dana Sosial)</h2>
                <a href="{{ route('social-fund.index') }}" class="text-sm font-medium text-emerald-700 hover:text-emerald-900">Lihat lengkap</a>
            </div>
            @if($recentTransactions->isEmpty())
                <div class="px-6 py-10 text-center text-gray-500 text-sm">Belum ada transaksi Dana Sosial.</div>
            @else
                <div class="divide-y divide-gray-100">
                    @foreach($recentTransactions->take(8) as $t)
                        <div class="flex items-center justify-between gap-4 px-6 py-3 hover:bg-gray-50/80">
                            <div class="min-w-0 flex-1">
                                <p class="font-medium text-gray-900 truncate">{{ $t->description ?: '—' }}</p>
                                <p class="text-xs text-gray-500">{{ $t->transaction_date->format('d M Y') }} ·
                                    @if($t->type === 'INCOME')<span class="text-green-700">Pemasukan</span>
                                    @elseif($t->type === 'EXPENSE')<span class="text-red-700">Pengeluaran</span>
                                    @else{{ $t->type }}
                                    @endif
                                </p>
                            </div>
                            <p class="shrink-0 font-semibold {{ $t->type === 'INCOME' ? 'text-green-600' : ($t->type === 'EXPENSE' ? 'text-red-600' : 'text-gray-800') }}">
                                {{ $t->type === 'INCOME' ? '+' : ($t->type === 'EXPENSE' ? '-' : '') }}Rp {{ number_format((float) $t->amount, 0, ',', '.') }}
                            </p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @endif
</div>
@endsection
