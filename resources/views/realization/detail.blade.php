@extends('layouts.dashboard')

@section('title', 'Detail Realisasi - Simkas')
@section('page-title', 'Detail Realisasi')

@php
use Illuminate\Support\Facades\Storage;
@endphp

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-green-600 via-blue-600 to-indigo-600 rounded-xl p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold mb-2">
                    <i class="fas fa-receipt mr-3"></i>Detail Realisasi
                </h1>
                <p class="text-green-100">Detail lengkap realisasi pengeluaran</p>
            </div>
            <a href="{{ route('realization.index') }}" class="bg-white/20 text-white px-4 py-2 rounded-lg hover:bg-white/30 transition duration-300 flex items-center">
                <i class="fas fa-arrow-left mr-2"></i>Kembali
            </a>
        </div>
    </div>

    <!-- Request Details -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-2xl font-bold text-gray-900">Informasi Pengajuan</h2>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Detail Pengajuan</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Pengaju:</span>
                            <span class="font-medium">{{ $expenseRequest->user->name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">POS:</span>
                            <span class="font-medium">{{ $expenseRequest->pos->name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Deskripsi:</span>
                            <span class="font-medium">{{ $expenseRequest->description }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Status:</span>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                <i class="fas fa-check mr-1"></i>Direalisasi
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Direalisasi:</span>
                            <span class="font-medium">{{ $expenseRequest->realized_at->format('d M Y H:i') }}</span>
                        </div>
                    </div>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Jumlah Keuangan</h3>
                    <div class="space-y-4">
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <p class="text-sm text-gray-600 mb-1">Nominal disetujui (plafon)</p>
                            <p class="text-2xl font-bold text-gray-800">Rp {{ number_format($expenseRequest->amount, 0, ',', '.') }}</p>
                        </div>
                        @if($expenseRequest->real_amount)
                        <div class="bg-green-50 p-4 rounded-lg border border-green-200">
                            <p class="text-sm text-gray-600 mb-1">Jumlah Real Pembelian</p>
                            <p class="text-2xl font-bold text-green-600">Rp {{ number_format($expenseRequest->real_amount, 0, ',', '.') }}</p>
                        </div>
                        @if((float) $expenseRequest->real_amount + 0.0001 < (float) $expenseRequest->amount)
                        <p class="text-xs text-emerald-800 bg-emerald-50 border border-emerald-100 rounded-lg p-3">
                            Selisih plafon <strong>Rp {{ number_format((float) $expenseRequest->amount - (float) $expenseRequest->real_amount, 0, ',', '.') }}</strong>
                            telah dikoreksi ke saldo POS <strong>{{ $expenseRequest->pos->name }}</strong> melalui proses realisasi.
                        </p>
                        @elseif((float) $expenseRequest->real_amount > (float) $expenseRequest->amount + 0.0001)
                        <p class="text-xs text-amber-900 bg-amber-50 border border-amber-100 rounded-lg p-3">
                            Real pembelian melebihi plafon sebesar
                            <strong>Rp {{ number_format((float) $expenseRequest->real_amount - (float) $expenseRequest->amount, 0, ',', '.') }}</strong>;
                            tambahan tersebut telah diperhitungkan terhadap saldo POS saat realisasi.
                        </p>
                        @endif
                        @endif
                        @if($expenseRequest->remaining_amount && $expenseRequest->remaining_amount > 0)
                        <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                            <p class="text-sm text-gray-600 mb-1">Sisa Uang</p>
                            <p class="text-2xl font-bold text-blue-600">Rp {{ number_format($expenseRequest->remaining_amount, 0, ',', '.') }}</p>
                        </div>
                        @endif
                        @if($expenseRequest->excess_amount && $expenseRequest->excess_amount > 0)
                        <div class="bg-red-50 p-4 rounded-lg border border-red-200">
                            <p class="text-sm text-gray-600 mb-1">Pembelian Tambahan</p>
                            <p class="text-2xl font-bold text-red-600">Rp {{ number_format($expenseRequest->excess_amount, 0, ',', '.') }}</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Realization Notes -->
    @if($expenseRequest->realization_notes)
    <div class="bg-white rounded-xl shadow-lg border border-gray-200">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-2xl font-bold text-gray-900">
                <i class="fas fa-sticky-note mr-2 text-yellow-500"></i>Catatan Realisasi
            </h2>
        </div>
        <div class="p-6">
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                <p class="text-yellow-800">{{ $expenseRequest->realization_notes }}</p>
            </div>
        </div>
    </div>
    @endif

    <!-- Receipt Files -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-2xl font-bold text-gray-900">
                <i class="fas fa-file-invoice mr-2 text-blue-500"></i>Bukti Realisasi
            </h2>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Purchase receipts (multi-nota + rincian nominal) -->
                @if($expenseRequest->purchaseReceipts->isNotEmpty())
                <div class="md:col-span-2 space-y-4">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">
                        <i class="fas fa-file-invoice mr-2 text-blue-500"></i>Nota pembelian (per nota)
                    </h3>
                    <div class="overflow-x-auto border border-gray-200 rounded-lg">
                        <table class="min-w-full text-sm">
                            <thead class="bg-gray-50 text-gray-700">
                                <tr>
                                    <th class="text-left px-4 py-2 font-semibold">#</th>
                                    <th class="text-left px-4 py-2 font-semibold">Nominal</th>
                                    <th class="text-left px-4 py-2 font-semibold">Bukti</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($expenseRequest->purchaseReceipts as $idx => $pr)
                                <tr class="border-t border-gray-100">
                                    <td class="px-4 py-2">{{ $idx + 1 }}</td>
                                    <td class="px-4 py-2 font-medium">Rp {{ number_format((float) $pr->amount, 0, ',', '.') }}</td>
                                    <td class="px-4 py-2">
                                        <button type="button" onclick="previewReceipt('{{ Storage::url($pr->file_path) }}')" class="text-green-600 hover:underline mr-3">Pratinjau</button>
                                        <a href="{{ route('realization.download-purchase-line', [$expenseRequest->id, $pr->id]) }}" target="_blank" rel="noopener" class="text-blue-600 hover:underline">Unduh</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @elseif($expenseRequest->purchase_receipt_file)
                <div class="border border-gray-200 rounded-lg p-4">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">
                        <i class="fas fa-file-invoice mr-2 text-blue-500"></i>Nota Pembelian
                    </h3>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">File:</span>
                            <span class="text-sm font-medium text-gray-900">{{ basename($expenseRequest->purchase_receipt_file) }}</span>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <button type="button" onclick="previewReceipt('{{ Storage::url($expenseRequest->purchase_receipt_file) }}')" class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition duration-300 flex items-center">
                                <i class="fas fa-eye mr-2"></i>Pratinjau
                            </button>
                            <a href="{{ route('realization.download', [$expenseRequest->id, 'purchase']) }}" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition duration-300 flex items-center border border-blue-600">
                                <i class="fas fa-download mr-2"></i>Unduh
                            </a>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Return Receipt -->
                @if($expenseRequest->return_receipt_file)
                <div class="border border-gray-200 rounded-lg p-4">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">
                        <i class="fas fa-undo mr-2 text-green-500"></i>Bukti Pengembalian
                    </h3>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">File:</span>
                            <span class="text-sm font-medium text-gray-900">{{ basename($expenseRequest->return_receipt_file) }}</span>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <button type="button" onclick="previewReceipt('{{ Storage::url($expenseRequest->return_receipt_file) }}')" class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition duration-300 flex items-center">
                                <i class="fas fa-eye mr-2"></i>Pratinjau
                            </button>
                            <a href="{{ route('realization.download', [$expenseRequest->id, 'return']) }}" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition duration-300 flex items-center border border-blue-600">
                                <i class="fas fa-download mr-2"></i>Unduh
                            </a>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Excess Receipt -->
                @if($expenseRequest->excess_receipt_file)
                <div class="border border-gray-200 rounded-lg p-4">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">
                        <i class="fas fa-plus mr-2 text-red-500"></i>Bukti Pembelian Tambahan
                    </h3>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">File:</span>
                            <span class="text-sm font-medium text-gray-900">{{ basename($expenseRequest->excess_receipt_file) }}</span>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <button type="button" onclick="previewReceipt('{{ Storage::url($expenseRequest->excess_receipt_file) }}')" class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition duration-300 flex items-center">
                                <i class="fas fa-eye mr-2"></i>Pratinjau
                            </button>
                            <a href="{{ route('realization.download', [$expenseRequest->id, 'excess']) }}" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition duration-300 flex items-center border border-blue-600">
                                <i class="fas fa-download mr-2"></i>Unduh
                            </a>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Preview Modal -->
<div id="previewModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-6xl mx-4 max-h-[90vh] overflow-hidden">
        <div class="p-6 border-b border-gray-200 flex items-center justify-between">
            <h3 class="text-xl font-bold text-gray-900">Preview Bukti</h3>
            <button onclick="closePreviewModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <div class="p-6 overflow-auto max-h-[70vh] flex items-center justify-center">
            <div id="previewContent" class="w-full">
                <!-- Content will be loaded here -->
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function previewReceipt(url) {
    const modal = document.getElementById('previewModal');
    const content = document.getElementById('previewContent');
    
    // Show loading
    content.innerHTML = `
        <div class="flex items-center justify-center">
            <div class="text-center">
                <i class="fas fa-spinner fa-spin text-4xl text-blue-500 mb-4"></i>
                <p class="text-gray-600">Memuat preview...</p>
            </div>
        </div>
    `;
    
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    
    // Check file extension to determine how to display
    const fileExtension = url.split('.').pop().toLowerCase();
    const imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'];
    const pdfExtensions = ['pdf'];
    
    if (imageExtensions.includes(fileExtension)) {
        // Display as image
        const img = new Image();
        img.onload = function() {
            content.innerHTML = `
                <div class="text-center">
                    <img src="${url}" alt="Preview Bukti" class="max-w-full max-h-96 mx-auto rounded-lg shadow-lg border border-gray-300">
                    <p class="text-sm text-gray-500 mt-2">Klik kanan untuk download atau save</p>
                </div>
            `;
        };
        img.onerror = function() {
            content.innerHTML = `
                <div class="text-center">
                    <i class="fas fa-image text-6xl text-gray-400 mb-4"></i>
                    <p class="text-gray-600 mb-4">Gambar tidak dapat dimuat</p>
                    <a href="${url}" target="_blank" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition duration-300 inline-flex items-center">
                        <i class="fas fa-download mr-2"></i>Download File
                    </a>
                </div>
            `;
        };
        img.src = url;
    } else if (pdfExtensions.includes(fileExtension)) {
        // Display as PDF
        content.innerHTML = `
            <div class="text-center">
                <iframe src="${url}" class="w-full h-96 border border-gray-300 rounded-lg" frameborder="0"></iframe>
                <p class="text-sm text-gray-500 mt-2">PDF Preview - Klik kanan untuk download</p>
            </div>
        `;
    } else {
        // Unknown file type
        content.innerHTML = `
            <div class="text-center">
                <i class="fas fa-file text-6xl text-gray-400 mb-4"></i>
                <p class="text-gray-600 mb-4">File tidak dapat ditampilkan sebagai preview</p>
                <p class="text-sm text-gray-500 mb-4">Jenis file: ${fileExtension.toUpperCase()}</p>
                <a href="${url}" target="_blank" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition duration-300 inline-flex items-center">
                    <i class="fas fa-download mr-2"></i>Download File
                </a>
            </div>
        `;
    }
}

function closePreviewModal() {
    const modal = document.getElementById('previewModal');
    const content = document.getElementById('previewContent');
    
    content.innerHTML = '';
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

// Close modal when clicking outside
document.getElementById('previewModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closePreviewModal();
    }
});
</script>
@endsection
