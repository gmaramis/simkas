@extends('layouts.dashboard')

@section('title', 'Laporan Buku Kas - Simkas')
@section('page-title', 'Laporan Buku Kas')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-green-600 via-blue-600 to-indigo-600 rounded-xl p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold mb-2">
                    <i class="fas fa-book mr-3"></i>Laporan Buku Kas
                </h1>
                <p class="text-green-100">Laporan transaksi keuangan dalam format buku kas</p>
            </div>
            <div class="text-right">
                <div class="text-4xl font-bold">{{ $summary['transaction_count'] }}</div>
                <div class="text-green-100">Total Transaksi</div>
            </div>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-gradient-to-r from-green-400 to-green-500 rounded-2xl p-6 text-white shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm font-medium">Total Pemasukan</p>
                    <p class="text-3xl font-bold">Rp {{ number_format($summary['total_income'], 0, ',', '.') }}</p>
                </div>
                <div class="w-12 h-12 bg-green-300 rounded-full flex items-center justify-center">
                    <i class="fas fa-arrow-up text-green-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-red-400 to-red-500 rounded-2xl p-6 text-white shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-red-100 text-sm font-medium">Total Pengeluaran</p>
                    <p class="text-3xl font-bold">Rp {{ number_format($summary['total_expense'], 0, ',', '.') }}</p>
                </div>
                <div class="w-12 h-12 bg-red-300 rounded-full flex items-center justify-center">
                    <i class="fas fa-arrow-down text-red-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-blue-400 to-blue-500 rounded-2xl p-6 text-white shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm font-medium">Saldo Bersih</p>
                    <p class="text-3xl font-bold {{ $summary['net_balance'] >= 0 ? 'text-green-200' : 'text-red-200' }}">
                        Rp {{ number_format($summary['net_balance'], 0, ',', '.') }}
                    </p>
                </div>
                <div class="w-12 h-12 bg-blue-300 rounded-full flex items-center justify-center">
                    <i class="fas fa-balance-scale text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200">
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-bold text-gray-900">
                    <i class="fas fa-filter mr-2 text-blue-500"></i>Filter Laporan
                </h2>
                <button onclick="toggleFilters()" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition duration-200 flex items-center">
                    <i class="fas fa-filter mr-2"></i>Filter
                </button>
            </div>
        </div>

        <div id="filterSection" class="hidden border-b border-gray-200 bg-gray-50">
            <form method="GET" action="{{ route('cash-book.index') }}" class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- POS Filter -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">POS</label>
                        <select name="pos_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Semua POS</option>
                            @foreach($posList as $pos)
                                <option value="{{ $pos->id }}" {{ $filters['pos_id'] == $pos->id ? 'selected' : '' }}>
                                    {{ $pos->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Date From -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Dari</label>
                        <input type="date" name="date_from" value="{{ $filters['date_from'] }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <!-- Date To -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Sampai</label>
                        <input type="date" name="date_to" value="{{ $filters['date_to'] }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <!-- Type Filter -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jenis</label>
                        <select name="type" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Semua Jenis</option>
                            <option value="INCOME" {{ $filters['type'] == 'INCOME' ? 'selected' : '' }}>Pemasukan</option>
                            <option value="EXPENSE" {{ $filters['type'] == 'EXPENSE' ? 'selected' : '' }}>Pengeluaran</option>
                        </select>
                    </div>

                    <!-- Per Page -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tampilkan</label>
                        <select name="per_page" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="10" {{ $filters['per_page'] == 10 ? 'selected' : '' }}>10 per halaman</option>
                            <option value="20" {{ $filters['per_page'] == 20 ? 'selected' : '' }}>20 per halaman</option>
                            <option value="50" {{ $filters['per_page'] == 50 ? 'selected' : '' }}>50 per halaman</option>
                            <option value="100" {{ $filters['per_page'] == 100 ? 'selected' : '' }}>100 per halaman</option>
                        </select>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-end space-x-2">
                        <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition duration-200 flex items-center">
                            <i class="fas fa-search mr-2"></i>Filter
                        </button>
                        <a href="{{ route('cash-book.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition duration-200 flex items-center">
                            <i class="fas fa-times mr-2"></i>Reset
                        </a>
                        <a href="{{ route('cash-book.export', request()->query()) }}" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition duration-200 flex items-center">
                            <i class="fas fa-download mr-2"></i>Export
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Cash Book Table -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-xl font-bold text-gray-900">
                <i class="fas fa-table mr-2 text-green-500"></i>Buku Kas
            </h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Keterangan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">POS</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Pemasukan</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Pengeluaran</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Saldo</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($transactions as $transaction)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $transaction->created_at->format('d M Y') }}
                            <div class="text-xs text-gray-500">{{ $transaction->created_at->format('H:i') }}</div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">
                            <div class="font-medium">{{ $transaction->description }}</div>
                            @if($transaction->expenseRequest)
                                <div class="text-xs text-gray-500">
                                    Pengajuan #{{ $transaction->expenseRequest->id }} - {{ $transaction->expenseRequest->user->name }}
                                </div>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $transaction->pos->name }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right">
                            @if($transaction->type === 'INCOME')
                                <span class="text-green-600 font-semibold">
                                    Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                </span>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right">
                            @if($transaction->type === 'EXPENSE')
                                <span class="text-red-600 font-semibold">
                                    Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                </span>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right">
                            <span class="font-semibold {{ $transaction->running_balance >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                Rp {{ number_format($transaction->running_balance, 0, ',', '.') }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm">
                            <a href="{{ route('cash-book.show', $transaction->id) }}" 
                               class="text-blue-600 hover:text-blue-800 font-medium">
                                <i class="fas fa-eye mr-1"></i>Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                            <i class="fas fa-inbox text-4xl mb-4"></i>
                            <p>Tidak ada transaksi ditemukan</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($transactions->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $transactions->appends(request()->query())->links() }}
            </div>
        @endif
    </div>
</div>

<script>
function toggleFilters() {
    const filterSection = document.getElementById('filterSection');
    if (filterSection.classList.contains('hidden')) {
        filterSection.classList.remove('hidden');
    } else {
        filterSection.classList.add('hidden');
    }
}

// Show filters if any filter is active
document.addEventListener('DOMContentLoaded', function() {
    const filters = @json($filters);
    const hasActiveFilters = Object.values(filters).some(value => value !== null && value !== '' && value !== undefined);
    
    if (hasActiveFilters) {
        document.getElementById('filterSection').classList.remove('hidden');
    }
});
</script>
@endsection
