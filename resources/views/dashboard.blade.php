@extends('layouts.dashboard')

@section('title', 'Dashboard - Simkas')
@section('page-title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Welcome Section -->
    <div class="bg-gradient-to-r from-purple-600 via-blue-600 to-indigo-600 rounded-xl p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold mb-2">Selamat Datang, {{ auth()->user()->name }}!</h1>
                <p class="text-blue-100">Dashboard Sistem Keuangan Gereja - {{ now()->format('d F Y') }}</p>
            </div>
            <div class="text-right">
                <div class="text-4xl font-bold">{{ $pendingRequests }}</div>
                <div class="text-blue-100">Pengajuan Menunggu</div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Balance -->
        <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-200 hover:shadow-xl transition duration-300">
            <div class="flex items-center">
                <div class="p-3 bg-green-100 rounded-lg">
                    <i class="fas fa-wallet text-green-600 text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Saldo</p>
                    <p class="text-2xl font-bold text-gray-900">Rp {{ number_format($totalBalance, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>

        <!-- Pending Requests -->
        <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-200 hover:shadow-xl transition duration-300">
            <div class="flex items-center">
                <div class="p-3 bg-yellow-100 rounded-lg">
                    <i class="fas fa-clock text-yellow-600 text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Menunggu Persetujuan</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $pendingRequests }}</p>
                </div>
            </div>
        </div>

        <!-- Kas Kecil -->
        <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-200 hover:shadow-xl transition duration-300">
            <div class="flex items-center">
                <div class="p-3 bg-blue-100 rounded-lg">
                    <i class="fas fa-piggy-bank text-blue-600 text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Kas Kecil</p>
                    <p class="text-2xl font-bold text-gray-900">
                        @if($kasKecil)
                            Rp {{ number_format($kasKecil->current_balance, 0, ',', '.') }}
                        @else
                            Rp 0
                        @endif
                    </p>
                </div>
            </div>
        </div>

        <!-- Active POS -->
        <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-200 hover:shadow-xl transition duration-300">
            <div class="flex items-center">
                <div class="p-3 bg-purple-100 rounded-lg">
                    <i class="fas fa-coins text-purple-600 text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">POS Aktif</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $pos->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- POS Balance Cards -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200">
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h2 class="text-2xl font-bold text-gray-900">Saldo POS Keuangan</h2>
                <a href="{{ route('transactions.index') }}" class="bg-blue-100 text-blue-600 px-4 py-2 rounded-lg hover:bg-blue-200 transition duration-300 flex items-center">
                    <i class="fas fa-eye mr-2"></i>Lihat Semua Transaksi
                </a>
            </div>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($pos as $posItem)
                <div class="group bg-gradient-to-br from-white to-gray-50 p-6 rounded-2xl shadow-lg border border-gray-200 hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 hover:scale-105">
                    <!-- Header dengan Icon -->
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl flex items-center justify-center text-white text-xl">
                                <i class="fas fa-coins"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">{{ $posItem->name }}</h3>
                                <p class="text-sm text-gray-500">{{ $posItem->description }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-xs text-gray-500 mb-1">Saldo</div>
                            <div class="text-2xl font-bold text-green-600">
                                Rp {{ number_format($posItem->current_balance, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>

                    <!-- Progress Bar -->
                    <div class="mb-4">
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-gradient-to-r from-blue-500 to-green-500 h-2 rounded-full" style="width: {{ min(100, ($posItem->current_balance / 10000000) * 100) }}%"></div>
                        </div>
                        <div class="text-xs text-gray-500 mt-1">Target: Rp 10,000,000</div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex space-x-2">
                        <a href="{{ route('transactions.index') }}?pos_id={{ $posItem->id }}" class="flex-1 bg-blue-100 text-blue-600 px-3 py-2 rounded-lg text-sm hover:bg-blue-200 transition duration-300 flex items-center justify-center">
                            <i class="fas fa-eye mr-1"></i>Detail
                        </a>
                        <a href="{{ route('transactions.index') }}" class="flex-1 bg-green-100 text-green-600 px-3 py-2 rounded-lg text-sm hover:bg-green-200 transition duration-300 flex items-center justify-center">
                            <i class="fas fa-plus mr-1"></i>Tambah
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <a href="{{ route('transactions.index') }}" class="bg-gradient-to-br from-green-50 to-green-100 p-6 rounded-xl shadow-lg border border-green-200 hover:shadow-xl transition duration-300 text-center group">
            <div class="text-green-600 text-4xl mb-3 group-hover:animate-bounce">
                <i class="fas fa-plus-circle"></i>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Tambah Pemasukan</h3>
            <p class="text-gray-600 text-sm">Catat pemasukan baru ke POS</p>
        </a>

        <a href="{{ route('transactions.index') }}" class="bg-gradient-to-br from-red-50 to-red-100 p-6 rounded-xl shadow-lg border border-red-200 hover:shadow-xl transition duration-300 text-center group">
            <div class="text-red-600 text-4xl mb-3 group-hover:animate-bounce">
                <i class="fas fa-minus-circle"></i>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Ajukan Pengeluaran</h3>
            <p class="text-gray-600 text-sm">Ajukan pengeluaran untuk persetujuan</p>
        </a>

        @if(auth()->user()->hasRole('gembala-sidang'))
        <a href="{{ route('approval.index') }}" class="bg-gradient-to-br from-purple-50 to-purple-100 p-6 rounded-xl shadow-lg border border-purple-200 hover:shadow-xl transition duration-300 text-center group">
            <div class="text-purple-600 text-4xl mb-3 group-hover:animate-bounce">
                <i class="fas fa-check-circle"></i>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Persetujuan</h3>
            <p class="text-gray-600 text-sm">Setujui atau tolak pengajuan</p>
        </a>
        @endif

        <a href="{{ route('realization.index') }}" class="bg-gradient-to-br from-orange-50 to-orange-100 p-6 rounded-xl shadow-lg border border-orange-200 hover:shadow-xl transition duration-300 text-center group">
            <div class="text-orange-600 text-4xl mb-3 group-hover:animate-bounce">
                <i class="fas fa-receipt"></i>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Realisasi</h3>
            <p class="text-gray-600 text-sm">Upload nota pembelian</p>
        </a>
    </div>

    <!-- Recent Transactions Summary -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200">
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h2 class="text-2xl font-bold text-gray-900">Transaksi Terbaru</h2>
                <a href="{{ route('transactions.index') }}" class="bg-blue-100 text-blue-600 px-4 py-2 rounded-lg hover:bg-blue-200 transition duration-300 flex items-center">
                    <i class="fas fa-eye mr-2"></i>Lihat Semua
                </a>
            </div>
        </div>
        <div class="p-6">
            @if($recentTransactions->count() > 0)
                <div class="space-y-4">
                    @foreach($recentTransactions->take(5) as $transaction)
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition duration-300">
                        <div class="flex items-center">
                            <div class="p-2 bg-blue-100 rounded-lg mr-4">
                                @if($transaction->type == 'INCOME')
                                    <i class="fas fa-arrow-up text-green-600"></i>
                                @elseif($transaction->type == 'EXPENSE')
                                    <i class="fas fa-arrow-down text-red-600"></i>
                                @else
                                    <i class="fas fa-exchange-alt text-blue-600"></i>
                                @endif
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">{{ $transaction->description }}</p>
                                <p class="text-sm text-gray-500">{{ $transaction->pos->name }} • {{ $transaction->created_at->format('d M Y H:i') }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-semibold {{ $transaction->type == 'INCOME' ? 'text-green-600' : 'text-red-600' }}">
                                {{ $transaction->type == 'INCOME' ? '+' : '-' }}Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8">
                    <i class="fas fa-receipt text-gray-400 text-4xl mb-4"></i>
                    <p class="text-gray-500">Belum ada transaksi</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection