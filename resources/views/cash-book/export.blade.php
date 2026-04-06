@extends('layouts.dashboard')

@section('title', 'Ekspor Buku Kas - Simkas')
@section('page-title', 'Ekspor Buku Kas')

@section('content')
<div class="mx-auto max-w-7xl space-y-6">
    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <p class="text-sm text-gray-600">
            Ringkasan untuk dicetak / dibagikan. Filter:
            @if(!empty($filters['date_from']) || !empty($filters['date_to']))
                {{ $filters['date_from'] ?? '—' }} s/d {{ $filters['date_to'] ?? '—' }}
            @else
                semua tanggal
            @endif
        </p>
        <div class="mt-4 grid gap-4 sm:grid-cols-3 text-sm">
            <div>
                <span class="text-gray-500">Pemasukan</span>
                <p class="font-semibold text-gray-900">Rp {{ number_format((float) ($summary['total_income'] ?? 0), 0, ',', '.') }}</p>
            </div>
            <div>
                <span class="text-gray-500">Pengeluaran</span>
                <p class="font-semibold text-gray-900">Rp {{ number_format((float) ($summary['total_expense'] ?? 0), 0, ',', '.') }}</p>
            </div>
            <div>
                <span class="text-gray-500">Bersih</span>
                <p class="font-semibold text-gray-900">Rp {{ number_format((float) ($summary['net_balance'] ?? 0), 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left font-medium text-gray-700">Tanggal</th>
                    <th class="px-4 py-2 text-left font-medium text-gray-700">POS</th>
                    <th class="px-4 py-2 text-left font-medium text-gray-700">Jenis</th>
                    <th class="px-4 py-2 text-right font-medium text-gray-700">Jumlah</th>
                    <th class="px-4 py-2 text-right font-medium text-gray-700">Saldo berjalan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($transactions as $tx)
                    <tr>
                        <td class="px-4 py-2 text-gray-800">{{ $tx->created_at?->format('d/m/Y H:i') }}</td>
                        <td class="px-4 py-2 text-gray-800">{{ $tx->pos?->name ?? '—' }}</td>
                        <td class="px-4 py-2 text-gray-800">{{ $tx->type }}</td>
                        <td class="px-4 py-2 text-right text-gray-900">Rp {{ number_format((float) $tx->amount, 0, ',', '.') }}</td>
                        <td class="px-4 py-2 text-right text-gray-900">Rp {{ number_format((float) ($tx->running_balance ?? 0), 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-gray-500">Tidak ada transaksi untuk filter ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
