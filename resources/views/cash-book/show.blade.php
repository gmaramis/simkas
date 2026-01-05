@extends('layouts.dashboard')

@section('title', 'Detail Transaksi - Simkas')
@section('page-title', 'Detail Transaksi')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-600 via-purple-600 to-indigo-600 rounded-xl p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold mb-2">
                    <i class="fas fa-receipt mr-3"></i>Detail Transaksi
                </h1>
                <p class="text-blue-100">Informasi lengkap transaksi keuangan</p>
            </div>
            <a href="{{ route('cash-book.index') }}" class="bg-white/20 text-white px-4 py-2 rounded-lg hover:bg-white/30 transition duration-300 flex items-center">
                <i class="fas fa-arrow-left mr-2"></i>Kembali
            </a>
        </div>
    </div>

    <!-- Transaction Details -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-2xl font-bold text-gray-900">
                <i class="fas fa-info-circle mr-2 text-blue-500"></i>Informasi Transaksi
            </h2>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Basic Information -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Dasar</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm font-medium text-gray-600">ID Transaksi:</span>
                            <span class="font-bold text-gray-900">#{{ $transaction->id }}</span>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm font-medium text-gray-600">Tanggal:</span>
                            <span class="font-medium text-gray-900">{{ $transaction->created_at->format('d M Y H:i') }}</span>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm font-medium text-gray-600">Jenis:</span>
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $transaction->type === 'INCOME' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $transaction->type === 'INCOME' ? 'Pemasukan' : 'Pengeluaran' }}
                            </span>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm font-medium text-gray-600">POS:</span>
                            <span class="font-medium text-gray-900">{{ $transaction->pos->name }}</span>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm font-medium text-gray-600">Jumlah:</span>
                            <span class="text-lg font-bold {{ $transaction->type === 'INCOME' ? 'text-green-600' : 'text-red-600' }}">
                                Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Deskripsi</h3>
                    <div class="bg-gray-50 rounded-lg p-4">
                        <p class="text-gray-700">{{ $transaction->description }}</p>
                    </div>

                    @if($transaction->expenseRequest)
                    <div class="mt-4">
                        <h4 class="text-md font-semibold text-gray-900 mb-2">Informasi Pengajuan</h4>
                        <div class="bg-blue-50 rounded-lg p-4">
                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">ID Pengajuan:</span>
                                    <span class="text-sm font-medium">#{{ $transaction->expenseRequest->id }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">User:</span>
                                    <span class="text-sm font-medium">{{ $transaction->expenseRequest->user->name }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Jumlah Pengajuan:</span>
                                    <span class="text-sm font-medium">Rp {{ number_format($transaction->expenseRequest->amount, 0, ',', '.') }}</span>
                                </div>
                                @if($transaction->expenseRequest->real_amount)
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Jumlah Real:</span>
                                    <span class="text-sm font-medium">Rp {{ number_format($transaction->expenseRequest->real_amount, 0, ',', '.') }}</span>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Related Transactions -->
    @if($relatedTransactions->count() > 0)
    <div class="bg-white rounded-xl shadow-lg border border-gray-200">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-2xl font-bold text-gray-900">
                <i class="fas fa-history mr-2 text-purple-500"></i>Transaksi Terkait
            </h2>
            <p class="text-gray-600 mt-2">Transaksi lain dalam periode yang sama</p>
        </div>
        <div class="p-6">
            <div class="space-y-4">
                @foreach($relatedTransactions as $related)
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                    <div class="flex items-center justify-between">
                        <div class="flex-1">
                            <div class="flex items-center mb-2">
                                <div class="w-8 h-8 {{ $related->type === 'INCOME' ? 'bg-green-100' : 'bg-red-100' }} rounded-full flex items-center justify-center mr-3">
                                    <i class="fas {{ $related->type === 'INCOME' ? 'fa-arrow-up text-green-600' : 'fa-arrow-down text-red-600' }} text-sm"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900">{{ $related->description }}</h4>
                                    <p class="text-sm text-gray-500">
                                        {{ $related->pos->name }} • {{ $related->created_at->format('d M Y H:i') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-semibold {{ $related->type === 'INCOME' ? 'text-green-600' : 'text-red-600' }}">
                                {{ $related->type === 'INCOME' ? '+' : '-' }} Rp {{ number_format($related->amount, 0, ',', '.') }}
                            </p>
                            <a href="{{ route('cash-book.show', $related->id) }}" class="text-blue-600 hover:text-blue-800 text-sm">
                                <i class="fas fa-eye mr-1"></i>Detail
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- Quick Actions -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200">
        <div class="p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">
                <i class="fas fa-tools mr-2 text-orange-500"></i>Aksi Cepat
            </h2>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('cash-book.index') }}" 
                   class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition duration-300 flex items-center">
                    <i class="fas fa-list mr-2"></i>Semua Transaksi
                </a>
                <a href="{{ route('cash-book.index', ['pos_id' => $transaction->pos_id]) }}" 
                   class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition duration-300 flex items-center">
                    <i class="fas fa-filter mr-2"></i>Filter POS {{ $transaction->pos->name }}
                </a>
                <a href="{{ route('cash-book.index', ['type' => $transaction->type]) }}" 
                   class="bg-purple-500 text-white px-4 py-2 rounded-lg hover:bg-purple-600 transition duration-300 flex items-center">
                    <i class="fas fa-filter mr-2"></i>Filter {{ $transaction->type === 'INCOME' ? 'Pemasukan' : 'Pengeluaran' }}
                </a>
                @if($transaction->expenseRequest)
                <a href="{{ route('realization.detail', $transaction->expenseRequest->id) }}" 
                   class="bg-orange-500 text-white px-4 py-2 rounded-lg hover:bg-orange-600 transition duration-300 flex items-center">
                    <i class="fas fa-eye mr-2"></i>Detail Realisasi
                </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
