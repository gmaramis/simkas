@extends('layouts.dashboard')

@section('title', 'Laporan Kas Kecil Bulanan')

@section('content')
<div class="relative mx-auto max-w-7xl">
    @if(!empty($closedBookWatermark))
        <div class="relative z-20 mb-4 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-950">
            <i class="fas fa-lock mr-2 text-amber-700"></i>
            Periode laporan <strong>kas kecil</strong> ini sudah <strong>tutup buku</strong>. Tampilan diberi watermark; PDF export juga.
        </div>
        <x-report-closed-book-watermark />
    @endif
    <div class="relative z-10">
    <!-- Header -->
    <div class="mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Laporan Kas Kecil Bulanan</h1>
                <p class="text-gray-600 mt-1">Laporan lengkap transaksi kas kecil per bulan</p>
            </div>
            <a href="{{ route('kas-kecil.index') }}" class="inline-flex items-center px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali
            </a>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="bg-gradient-to-r from-purple-600 to-indigo-600 rounded-xl shadow-lg p-6 mb-6 text-white">
        <h3 class="text-lg font-semibold mb-4">
            <i class="fas fa-filter mr-2"></i>
            Filter Laporan Bulanan
        </h3>
        <form method="GET" action="{{ route('kas-kecil.report') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium mb-2 opacity-90">Bulan</label>
                <select name="month" class="w-full rounded-lg border border-white/40 bg-white px-4 py-2.5 text-gray-900 shadow-sm focus:border-white focus:outline-none focus:ring-2 focus:ring-white/80">
                    @for($i = 1; $i <= 12; $i++)
                        <option value="{{ $i }}" {{ ($summary['month'] ?? now()->month) == $i ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create()->month($i)->format('F') }}
                        </option>
                    @endfor
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium mb-2 opacity-90">Tahun</label>
                <select name="year" class="w-full rounded-lg border border-white/40 bg-white px-4 py-2.5 text-gray-900 shadow-sm focus:border-white focus:outline-none focus:ring-2 focus:ring-white/80">
                    @for($y = now()->year; $y >= now()->year - 5; $y--)
                        <option value="{{ $y }}" {{ ($summary['year'] ?? now()->year) == $y ? 'selected' : '' }}>
                            {{ $y }}
                        </option>
                    @endfor
                </select>
            </div>
            
            <div class="flex items-end">
                <button type="submit" class="w-full px-4 py-2.5 bg-white text-purple-600 rounded-lg hover:bg-gray-100 transition font-semibold">
                    <i class="fas fa-search mr-2"></i>
                    Tampilkan
                </button>
            </div>
            
            <div class="flex items-end">
                <a href="{{ route('kas-kecil.export-pdf', ['month' => $summary['month'] ?? now()->month, 'year' => $summary['year'] ?? now()->year]) }}" 
                   class="w-full px-4 py-2.5 bg-green-500 text-white rounded-lg hover:bg-green-600 transition font-semibold text-center">
                    <i class="fas fa-file-pdf mr-2"></i>
                    Export PDF
                </a>
            </div>
        </form>
        
        <!-- Period Info -->
        <div class="mt-4 pt-4 border-t border-white border-opacity-20">
            <div class="flex items-center text-sm opacity-90">
                <i class="fas fa-calendar mr-2"></i>
                Periode: <strong class="ml-1">{{ $summary['month_name'] ?? \Carbon\Carbon::parse($startDate)->format('F Y') }}</strong>
                <span class="mx-2">•</span>
                {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}
            </div>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
        <!-- Saldo Awal -->
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl p-5 text-white shadow-lg">
            <div class="flex items-center justify-between mb-2">
                <div class="bg-white bg-opacity-20 rounded-lg p-2">
                    <i class="fas fa-wallet text-xl"></i>
                </div>
            </div>
            <div class="text-2xl font-bold mb-1">Rp {{ number_format($summary['balance_before'] ?? 0, 0, ',', '.') }}</div>
            <div class="text-sm opacity-90">Saldo Awal Bulan</div>
        </div>

        <!-- Total Debit -->
        <div class="bg-gradient-to-br from-red-500 to-red-600 rounded-xl p-5 text-white shadow-lg">
            <div class="flex items-center justify-between mb-2">
                <div class="bg-white bg-opacity-20 rounded-lg p-2">
                    <i class="fas fa-minus text-xl"></i>
                </div>
            </div>
            <div class="text-2xl font-bold mb-1">Rp {{ number_format($summary['total_debit'] ?? 0, 0, ',', '.') }}</div>
            <div class="text-sm opacity-90">Total Pengeluaran</div>
        </div>

        <!-- Total Credit -->
        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl p-5 text-white shadow-lg">
            <div class="flex items-center justify-between mb-2">
                <div class="bg-white bg-opacity-20 rounded-lg p-2">
                    <i class="fas fa-plus text-xl"></i>
                </div>
            </div>
            <div class="text-2xl font-bold mb-1">Rp {{ number_format($summary['total_credit'] ?? 0, 0, ',', '.') }}</div>
            <div class="text-sm opacity-90">Total Pemasukan</div>
        </div>

        <!-- Saldo Bersih -->
        <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl p-5 text-white shadow-lg">
            <div class="flex items-center justify-between mb-2">
                <div class="bg-white bg-opacity-20 rounded-lg p-2">
                    <i class="fas fa-calculator text-xl"></i>
                </div>
            </div>
            <div class="text-2xl font-bold mb-1">Rp {{ number_format($summary['net_balance'] ?? 0, 0, ',', '.') }}</div>
            <div class="text-sm opacity-90">Saldo Bersih</div>
        </div>

        <!-- Saldo Akhir -->
        <div class="bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-xl p-5 text-white shadow-lg">
            <div class="flex items-center justify-between mb-2">
                <div class="bg-white bg-opacity-20 rounded-lg p-2">
                    <i class="fas fa-coins text-xl"></i>
                </div>
            </div>
            <div class="text-2xl font-bold mb-1">Rp {{ number_format($summary['balance_after'] ?? 0, 0, ',', '.') }}</div>
            <div class="text-sm opacity-90">Saldo Akhir Bulan</div>
        </div>
    </div>

    <!-- Transactions List -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900">
                    <i class="fas fa-list mr-2 text-purple-600"></i>
                    Detail Transaksi ({{ $summary['total_transactions'] ?? 0 }} transaksi)
                </h3>
            </div>
        </div>
        
        <div class="p-6">
            @if($transactions->count() > 0)
                <div class="space-y-3">
                    @foreach($transactions as $transaction)
                    <div class="bg-gray-50 rounded-lg p-4 hover:bg-gray-100 transition border-l-4 {{ $transaction->type === 'debit' ? 'border-red-500' : 'border-green-500' }}">
                        <div class="flex items-start justify-between">
                            <!-- Left Side -->
                            <div class="flex-1">
                                <!-- Type & Category -->
                                <div class="flex items-center gap-3 mb-2">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $transaction->type === 'debit' ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                                        {{ $transaction->type_label }}
                                    </span>
                                    <span class="text-sm text-gray-600">{{ $transaction->transaction_type_label }}</span>
                                </div>
                                
                                <!-- Description -->
                                <div class="font-medium text-gray-900 mb-1">{{ $transaction->description }}</div>
                                
                                <!-- Meta Info -->
                                <div class="flex items-center gap-4 text-sm text-gray-500 mt-2">
                                    <span>
                                        <i class="fas fa-calendar mr-1"></i>
                                        {{ \Carbon\Carbon::parse($transaction->transaction_date)->format('d M Y') }}
                                    </span>
                                    <span>
                                        <i class="fas fa-user mr-1"></i>
                                        {{ $transaction->user->name }}
                                    </span>
                                    @if($transaction->approvedBy)
                                        <span>
                                            <i class="fas fa-check-circle mr-1 text-green-600"></i>
                                            Disetujui: {{ $transaction->approvedBy->name }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                            
                            <!-- Right Side -->
                            <div class="flex items-center gap-6 ml-4">
                                <!-- Amount -->
                                <div class="text-right">
                                    <div class="text-lg font-bold {{ $transaction->type === 'debit' ? 'text-red-600' : 'text-green-600' }}">
                                        {{ $transaction->type === 'debit' ? '-' : '+' }}Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                    </div>
                                </div>
                                
                                <!-- Balance After -->
                                <div class="text-right min-w-[140px]">
                                    <div class="text-xs text-gray-500 mb-1">Saldo Setelah</div>
                                    <div class="font-semibold text-gray-900">Rp {{ number_format($transaction->balance_after, 0, ',', '.') }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12">
                    <i class="fas fa-chart-bar text-gray-400 text-5xl mb-4"></i>
                    <h4 class="text-gray-700 font-medium mb-2">Tidak ada transaksi pada bulan ini</h4>
                    <p class="text-gray-500 text-sm mb-6">Coba pilih bulan lain atau tambahkan transaksi baru</p>
                    <a href="{{ route('kas-kecil.create') }}" class="inline-flex items-center px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition">
                        <i class="fas fa-plus mr-2"></i>
                        Tambah Transaksi
                    </a>
                </div>
            @endif
        </div>
    </div>
    </div>
</div>
@endsection
