@extends('layouts.dashboard')

@section('title', 'Laporan Buku Kas')

@section('content')
<div class="relative">
    @if(!empty($closedBookWatermark))
        <div class="relative z-20 mb-4 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-950">
            <i class="fas fa-lock mr-2 text-amber-700"></i>
            Laporan ini mencakup periode <strong>transaksi umum</strong> yang sudah <strong>tutup buku</strong>. Tabel diberi watermark; PDF juga.
        </div>
        <x-report-closed-book-watermark />
    @endif
    <div class="relative z-10 space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">
                    <i class="fas fa-book text-blue-600 mr-3"></i>
                    Laporan Buku Kas
                </h1>
                <p class="text-gray-600 mt-2">Laporan keuangan dalam format buku kas</p>
                @if($selectedPos)
                <div class="mt-3 p-3 bg-blue-50 border border-blue-200 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-coins text-blue-600 mr-2"></i>
                        <div>
                            <p class="text-sm font-medium text-blue-800">POS Keuangan: {{ $selectedPos->name }}</p>
                            <p class="text-xs text-blue-600">{{ $selectedPos->description }}</p>
                        </div>
                    </div>
                </div>
                @else
                <div class="mt-3 p-3 bg-green-50 border border-green-200 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-list text-green-600 mr-2"></i>
                        <div>
                            <p class="text-sm font-medium text-green-800">Semua POS Keuangan</p>
                            <p class="text-xs text-green-600">Laporan gabungan dari semua POS</p>
                        </div>
                    </div>
                </div>
                @endif
            </div>
            <div class="text-right">
                <p class="text-sm text-gray-500">Periode Laporan</p>
                <p class="font-semibold text-gray-800">
                    {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} - 
                    {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}
                </p>
            </div>
        </div>
    </div>

    <!-- Filter Form -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-semibold text-gray-800 mb-4">
            <i class="fas fa-filter text-blue-600 mr-2"></i>Filter Laporan
        </h2>
        
        <form id="reportFilterForm" method="GET" action="{{ route('reports.index') }}" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Date Range -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Mulai</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Akhir</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>

            <!-- POS Filter -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">POS Keuangan</label>
                <select name="pos_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Semua POS</option>
                    @foreach($allPos as $posItem)
                        <option value="{{ $posItem->id }}" {{ $posId == $posItem->id ? 'selected' : '' }}>
                            {{ $posItem->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col justify-end space-y-2">
                <button type="submit" id="generateBtn" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition duration-300 flex items-center justify-center">
                    <i class="fas fa-sync-alt mr-2"></i>Generate Laporan
                </button>
                <button type="button" onclick="exportReport()" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition duration-300 flex items-center justify-center">
                    <i class="fas fa-file-pdf mr-2"></i>Export PDF
                </button>
            </div>
        </form>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-lg shadow-md p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm font-medium">Total Debit</p>
                    <p class="text-3xl font-bold">Rp {{ number_format($totalDebit, 0, ',', '.') }}</p>
                </div>
                <div class="bg-green-400 bg-opacity-30 rounded-full p-3">
                    <i class="fas fa-arrow-up text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-red-500 to-red-600 rounded-lg shadow-md p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-red-100 text-sm font-medium">Total Credit</p>
                    <p class="text-3xl font-bold">Rp {{ number_format($totalCredit, 0, ',', '.') }}</p>
                </div>
                <div class="bg-red-400 bg-opacity-30 rounded-full p-3">
                    <i class="fas fa-arrow-down text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg shadow-md p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm font-medium">Saldo Bersih</p>
                    <p class="text-3xl font-bold">Rp {{ number_format($totalSaldo, 0, ',', '.') }}</p>
                </div>
                <div class="bg-blue-400 bg-opacity-30 rounded-full p-3">
                    <i class="fas fa-balance-scale text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    @if(!empty($incomeBySource) && count($incomeBySource) > 0)
    <!-- Ringkasan Pemasukan per Jenis Kolekte -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            <i class="fas fa-chart-pie text-blue-600 mr-2"></i>Pemasukan per Jenis Kolekte
        </h3>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Jenis Kolekte</th>
                        <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($incomeBySource as $row)
                    <tr>
                        <td class="px-4 py-2 text-sm text-gray-900">{{ $row['name'] }}</td>
                        <td class="px-4 py-2 text-sm text-right font-medium text-green-600">Rp {{ number_format($row['total'], 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    @if(!empty($incomeByIbadah) && count($incomeByIbadah) > 0)
    <!-- Ringkasan Pemasukan per Ibadah -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            <i class="fas fa-church text-blue-600 mr-2"></i>Pemasukan per Ibadah
        </h3>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Ibadah</th>
                        <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($incomeByIbadah as $row)
                    <tr>
                        <td class="px-4 py-2 text-sm text-gray-900">{{ $row['name'] }}</td>
                        <td class="px-4 py-2 text-sm text-right font-medium text-green-600">Rp {{ number_format($row['total'], 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <!-- Buku Kas Table -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">
                        <i class="fas fa-book text-blue-600 mr-2"></i>
                        Buku Kas
                        @if($selectedPos)
                        <span class="text-sm font-normal text-blue-600 ml-2">- {{ $selectedPos->name }}</span>
                        @endif
                    </h3>
                    <p class="text-sm text-gray-600 mt-1">{{ count($reportData) }} transaksi ditemukan</p>
                </div>
                @if($selectedPos)
                <div class="text-right">
                    <div class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                        <i class="fas fa-coins mr-1"></i>
                        {{ $selectedPos->name }}
                    </div>
                </div>
                @endif
            </div>
        </div>

        @if(count($reportData) > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Uraian</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Debit</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Credit</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Saldo</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Bukti</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($reportData as $row)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $row['tanggal'] }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">
                            <div class="flex items-center">
                                @if($row['type'] == 'INCOME')
                                    <i class="fas fa-arrow-up text-green-500 mr-2"></i>
                                @else
                                    <i class="fas fa-arrow-down text-red-500 mr-2"></i>
                                @endif
                                <span>{{ $row['uraian'] }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-medium text-green-600">
                            @if($row['debit'] > 0)
                                Rp {{ number_format($row['debit'], 0, ',', '.') }}
                            @else
                                -
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-medium text-red-600">
                            @if($row['credit'] > 0)
                                Rp {{ number_format($row['credit'], 0, ',', '.') }}
                            @else
                                -
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-bold {{ $row['saldo'] >= 0 ? 'text-blue-600' : 'text-red-600' }}">
                            Rp {{ number_format($row['saldo'], 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            @if($row['type'] == 'EXPENSE' && isset($row['receipt_file']) && $row['receipt_file'])
                                <button onclick="previewProof('{{ $row['receipt_file'] }}')" class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-green-100 text-green-800 hover:bg-green-200 transition duration-200">
                                    <i class="fas fa-eye mr-1"></i>
                                    Lihat
                                </button>
                            @else
                                <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-gray-100 text-gray-500">
                                    <i class="fas fa-minus mr-1"></i>
                                    -
                                </span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-gray-50">
                    <tr class="font-bold">
                        <td class="px-6 py-4 text-sm text-gray-900" colspan="2">TOTAL</td>
                        <td class="px-6 py-4 text-sm text-right text-green-600">
                            Rp {{ number_format($totalDebit, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 text-sm text-right text-red-600">
                            Rp {{ number_format($totalCredit, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 text-sm text-right text-blue-600">
                            Rp {{ number_format($totalSaldo, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 text-center text-sm text-gray-500">
                            -
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
        @else
        <div class="text-center py-12">
            <i class="fas fa-inbox text-gray-400 text-4xl mb-4"></i>
            <p class="text-gray-500 text-lg">Tidak ada transaksi dalam periode ini</p>
            <p class="text-gray-400 text-sm">Transaksi akan muncul setelah ada aktivitas keuangan</p>
        </div>
        @endif
    </div>
    </div>
</div>

<!-- Modal Preview Bukti -->
<div id="proofModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 hidden">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">
                    <i class="fas fa-receipt text-blue-600 mr-2"></i>
                    Preview Bukti Transaksi
                </h3>
                <button onclick="closeProofModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <div class="text-center">
                <div id="proofContent" class="space-y-4">
                    <!-- Content will be loaded here -->
                </div>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('reportFilterForm');
    const generateBtn = document.getElementById('generateBtn');

    if (form && generateBtn) {
        form.addEventListener('submit', function(e) {
            generateBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Generating...';
            generateBtn.disabled = true;
        });
    }
});

function exportReport() {
    const form = document.getElementById('reportFilterForm');
    const formData = new FormData(form);

    const exportBtn = document.querySelector('button[onclick="exportReport()"]');
    const originalText = exportBtn.textContent;
    exportBtn.textContent = 'Mengekspor...';
    exportBtn.disabled = true;

    fetch('{{ route("reports.export") }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => {
        if (response.ok) {
            return response.blob();
        }
        throw new Error('Network response was not ok');
    })
    .then(blob => {
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.style.display = 'none';
        a.href = url;
        a.download = 'laporan_keuangan_{{ $startDate }}_to_{{ $endDate }}.pdf';
        document.body.appendChild(a);
        a.click();
        window.URL.revokeObjectURL(url);
        alert('Laporan PDF berhasil di-download!');
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat mengekspor laporan');
    })
    .finally(() => {
        exportBtn.textContent = originalText;
        exportBtn.disabled = false;
    });
}

function previewProof(receiptFile) {
    const modal = document.getElementById('proofModal');
    const content = document.getElementById('proofContent');
    
    // Show loading
    content.innerHTML = `
        <div class="flex items-center justify-center py-8">
            <i class="fas fa-spinner fa-spin text-2xl text-blue-600 mr-2"></i>
            <span class="text-gray-600">Memuat bukti transaksi...</span>
        </div>
    `;
    
    modal.classList.remove('hidden');
    
    // Load proof content
    content.innerHTML = `
        <div class="space-y-4">
            <div class="bg-gray-50 p-4 rounded-lg">
                <h4 class="font-medium text-gray-800 mb-2">Bukti Transaksi</h4>
                <p class="text-sm text-gray-600">File: ${receiptFile}</p>
            </div>
            <div class="flex justify-center">
                <img src="/storage/receipts/${receiptFile}" 
                     alt="Bukti Transaksi" 
                     class="max-w-full h-auto rounded-lg shadow-md"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                <div style="display: none;" class="text-center py-8">
                    <i class="fas fa-file-image text-4xl text-gray-400 mb-4"></i>
                    <p class="text-gray-500">Gambar tidak dapat dimuat</p>
                    <a href="/storage/receipts/${receiptFile}" 
                       target="_blank" 
                       class="inline-flex items-center px-4 py-2 mt-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-200">
                        <i class="fas fa-download mr-2"></i>
                        Download File
                    </a>
                </div>
            </div>
        </div>
    `;
}

function closeProofModal() {
    const modal = document.getElementById('proofModal');
    modal.classList.add('hidden');
}
</script>
@endsection
@endsection