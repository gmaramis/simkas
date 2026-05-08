@extends('layouts.dashboard')

@section('title', 'Detail Reimbursement - Simkas')
@section('page-title', 'Detail Reimbursement')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-green-600 via-blue-600 to-indigo-600 rounded-xl p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold mb-2">
                    <i class="fas fa-money-bill-wave mr-3"></i>Detail Reimbursement
                </h1>
                <p class="text-green-100">Informasi lengkap reimbursement request</p>
            </div>
            <a href="{{ route('reimbursement.index') }}" class="bg-white/20 text-white px-4 py-2 rounded-lg hover:bg-white/30 transition duration-300 flex items-center">
                <i class="fas fa-arrow-left mr-2"></i>Kembali
            </a>
        </div>
    </div>

    <!-- Reimbursement Details -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-2xl font-bold text-gray-900">Informasi Reimbursement</h2>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Detail Request</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">User:</span>
                            <span class="font-medium">{{ $reimbursement->user->name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">POS:</span>
                            <span class="font-medium">{{ $reimbursement->expenseRequest->pos->name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Status:</span>
                            @if($reimbursement->status == 'pending')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    <i class="fas fa-clock mr-1"></i>Pending
                                </span>
                            @elseif($reimbursement->status == 'approved')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-check mr-1"></i>Approved
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    <i class="fas fa-times mr-1"></i>Rejected
                                </span>
                            @endif
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Dibuat:</span>
                            <span class="font-medium">{{ $reimbursement->created_at->format('d M Y H:i') }}</span>
                        </div>
                        @if($reimbursement->approved_at)
                        <div class="flex justify-between">
                            <span class="text-gray-600">Diproses:</span>
                            <span class="font-medium">{{ $reimbursement->approved_at->format('d M Y H:i') }}</span>
                        </div>
                        @endif
                        @if($reimbursement->approvedBy)
                        <div class="flex justify-between">
                            <span class="text-gray-600">Diproses oleh:</span>
                            <span class="font-medium">{{ $reimbursement->approvedBy->name }}</span>
                        </div>
                        @endif
                        @if($reimbursement->transfer_proof_file)
                        <div class="flex justify-between">
                            <span class="text-gray-600">Bukti Transfer:</span>
                            <div class="flex space-x-2">
                                <a href="{{ route('reimbursement.preview-transfer-proof', $reimbursement->id) }}" target="_blank" class="text-blue-600 hover:text-blue-800 text-sm">
                                    <i class="fas fa-eye mr-1"></i>Preview
                                </a>
                                <a href="{{ route('reimbursement.download-transfer-proof', $reimbursement->id) }}" class="text-green-600 hover:text-green-800 text-sm">
                                    <i class="fas fa-download mr-1"></i>Download
                                </a>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Deskripsi Pengajuan</h3>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-gray-700">{{ $reimbursement->expenseRequest->description }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Financial Summary -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-2xl font-bold text-gray-900">
                <i class="fas fa-money-bill-wave mr-2 text-green-500"></i>Ringkasan Keuangan
            </h2>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                    <p class="text-sm text-gray-600 mb-1">Jumlah Pengajuan Asli</p>
                    <p class="text-2xl font-bold text-gray-700">Rp {{ number_format($reimbursement->expenseRequest->amount, 0, ',', '.') }}</p>
                </div>
                <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                    <p class="text-sm text-gray-600 mb-1">Jumlah Real Pembelian</p>
                    <p class="text-2xl font-bold text-blue-600">Rp {{ number_format($reimbursement->expenseRequest->real_amount, 0, ',', '.') }}</p>
                </div>
                <div class="bg-green-50 p-4 rounded-lg border border-green-200">
                    <p class="text-sm text-gray-600 mb-1">Total Reimbursement</p>
                    <p class="text-2xl font-bold text-green-600">Rp {{ number_format($reimbursement->amount, 0, ',', '.') }}</p>
                </div>
            </div>

            <!-- Reimbursement Items -->
            <div class="space-y-4">
                <h3 class="text-lg font-semibold text-gray-900">Detail Reimbursement</h3>
                <div class="space-y-3">
                    @foreach($reimbursement->items as $item)
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div class="flex items-center">
                            @if($item->type == 'original')
                                <div class="w-8 h-8 rounded-full flex items-center justify-center mr-3 bg-blue-100 text-blue-600">
                                    <i class="fas fa-file-invoice"></i>
                                </div>
                            @else
                                <div class="w-8 h-8 rounded-full flex items-center justify-center mr-3 bg-red-100 text-red-600">
                                    <i class="fas fa-plus"></i>
                                </div>
                            @endif
                            <div>
                                <p class="font-medium text-gray-900">{{ $item->description }}</p>
                                <p class="text-sm text-gray-600">
                                    @if($item->type == 'original')
                                        Pengajuan Asli
                                    @else
                                        Pembelian Tambahan
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-gray-900">Rp {{ number_format($item->amount, 0, ',', '.') }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Detailed Information Section -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-2xl font-bold text-gray-900">
                <i class="fas fa-info-circle mr-2 text-blue-500"></i>Informasi Detail
            </h2>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Expense Request Details -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-file-invoice-dollar mr-2 text-green-600"></i>
                        Detail Pengajuan
                    </h3>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center p-3 bg-green-50 rounded-lg border border-green-200">
                            <span class="text-sm font-medium text-gray-600">ID Pengajuan:</span>
                            <span class="font-bold text-green-700">#{{ $reimbursement->expenseRequest->id }}</span>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-blue-50 rounded-lg border border-blue-200">
                            <span class="text-sm font-medium text-gray-600">Tanggal Pengajuan:</span>
                            <span class="font-medium text-blue-700">{{ $reimbursement->expenseRequest->created_at->format('d M Y H:i') }}</span>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-purple-50 rounded-lg border border-purple-200">
                            <span class="text-sm font-medium text-gray-600">Tanggal Disetujui:</span>
                            <span class="font-medium text-purple-700">{{ $reimbursement->expenseRequest->approved_at ? $reimbursement->expenseRequest->approved_at->format('d M Y H:i') : 'Belum disetujui' }}</span>
                        </div>
                        <div class="p-3 bg-gray-50 rounded-lg border border-gray-200">
                            <span class="text-sm font-medium text-gray-600 block mb-2">Deskripsi:</span>
                            <p class="text-gray-700">{{ $reimbursement->expenseRequest->description }}</p>
                        </div>
                        @if($reimbursement->expenseRequest->notes)
                        <div class="p-3 bg-yellow-50 rounded-lg border border-yellow-200">
                            <span class="text-sm font-medium text-gray-600 block mb-2">Catatan Pengajuan:</span>
                            <p class="text-yellow-800">{{ $reimbursement->expenseRequest->notes }}</p>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Realization Details -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-check-circle mr-2 text-orange-600"></i>
                        Detail Realisasi
                    </h3>
                    <div class="space-y-3">
                        @if($reimbursement->expenseRequest->realized_at)
                            <div class="flex justify-between items-center p-3 bg-green-50 rounded-lg border border-green-200">
                                <span class="text-sm font-medium text-gray-600">Tanggal Realisasi:</span>
                                <span class="font-medium text-green-700">{{ $reimbursement->expenseRequest->realized_at->format('d M Y H:i') }}</span>
                            </div>
                            <div class="flex justify-between items-center p-3 bg-blue-50 rounded-lg border border-blue-200">
                                <span class="text-sm font-medium text-gray-600">Jumlah Real:</span>
                                <span class="font-bold text-blue-700">Rp {{ number_format($reimbursement->expenseRequest->real_amount, 0, ',', '.') }}</span>
                            </div>
                            @if($reimbursement->expenseRequest->excess_amount && $reimbursement->expenseRequest->excess_amount > 0)
                            <div class="flex justify-between items-center p-3 bg-red-50 rounded-lg border border-red-200">
                                <span class="text-sm font-medium text-gray-600">Excess Amount:</span>
                                <span class="font-bold text-red-700">Rp {{ number_format($reimbursement->expenseRequest->excess_amount, 0, ',', '.') }}</span>
                            </div>
                            @endif
                            @if($reimbursement->expenseRequest->remaining_amount && $reimbursement->expenseRequest->remaining_amount > 0)
                            <div class="flex justify-between items-center p-3 bg-green-50 rounded-lg border border-green-200">
                                <span class="text-sm font-medium text-gray-600">Sisa Kembalian:</span>
                                <span class="font-bold text-green-700">Rp {{ number_format($reimbursement->expenseRequest->remaining_amount, 0, ',', '.') }}</span>
                            </div>
                            @endif
                            @if($reimbursement->expenseRequest->realization_notes)
                            <div class="p-3 bg-orange-50 rounded-lg border border-orange-200">
                                <span class="text-sm font-medium text-gray-600 block mb-2">Catatan Realisasi:</span>
                                <p class="text-orange-800">{{ $reimbursement->expenseRequest->realization_notes }}</p>
                            </div>
                            @endif
                        @else
                            <div class="p-3 bg-yellow-50 rounded-lg border border-yellow-200">
                                <div class="flex items-center">
                                    <i class="fas fa-exclamation-triangle text-yellow-500 mr-2"></i>
                                    <span class="text-yellow-800 font-medium">Belum direalisasi</span>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Receipt Files Section -->
            <div class="mt-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-receipt mr-2 text-indigo-600"></i>
                    File Kwitansi & Bukti
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <!-- Purchase Receipt -->
                    @if($reimbursement->expenseRequest->purchaseReceipts->isNotEmpty())
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 md:col-span-2">
                        <div class="font-medium text-blue-900 mb-2">Kwitansi pembelian ({{ $reimbursement->expenseRequest->purchaseReceipts->count() }} nota)</div>
                        <ul class="text-sm space-y-1">
                            @foreach($reimbursement->expenseRequest->purchaseReceipts as $pr)
                            <li class="flex flex-wrap items-center gap-2">
                                <span>Rp {{ number_format((float) $pr->amount, 0, ',', '.') }}</span>
                                <a href="{{ route('realization.download-purchase-line', [$reimbursement->expenseRequest->id, $pr->id]) }}" class="text-blue-600 hover:underline">Unduh</a>
                                <a href="{{ route('realization.preview-purchase-line', [$reimbursement->expenseRequest->id, $pr->id]) }}" target="_blank" class="text-green-600 hover:underline">Preview</a>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    @elseif($reimbursement->expenseRequest->purchase_receipt_file)
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-file-invoice text-blue-600 mr-2"></i>
                            <span class="font-medium text-blue-900">Kwitansi Pembelian</span>
                        </div>
                        <div class="flex space-x-2">
                            <a href="{{ route('realization.download', ['id' => $reimbursement->expenseRequest->id, 'type' => 'purchase']) }}" 
                               class="text-blue-600 hover:text-blue-800 text-sm">
                                <i class="fas fa-download mr-1"></i>Download
                            </a>
                            <a href="{{ route('realization.preview', ['id' => $reimbursement->expenseRequest->id, 'type' => 'purchase']) }}" 
                               target="_blank" class="text-green-600 hover:text-green-800 text-sm">
                                <i class="fas fa-eye mr-1"></i>Preview
                            </a>
                        </div>
                    </div>
                    @endif

                    <!-- Return Receipt -->
                    @if($reimbursement->expenseRequest->return_receipt_file)
                    <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-undo text-green-600 mr-2"></i>
                            <span class="font-medium text-green-900">Kwitansi Pengembalian</span>
                        </div>
                        <div class="flex space-x-2">
                            <a href="{{ route('realization.download', ['id' => $reimbursement->expenseRequest->id, 'type' => 'return']) }}" 
                               class="text-blue-600 hover:text-blue-800 text-sm">
                                <i class="fas fa-download mr-1"></i>Download
                            </a>
                            <a href="{{ route('realization.preview', ['id' => $reimbursement->expenseRequest->id, 'type' => 'return']) }}" 
                               target="_blank" class="text-green-600 hover:text-green-800 text-sm">
                                <i class="fas fa-eye mr-1"></i>Preview
                            </a>
                        </div>
                    </div>
                    @endif

                    <!-- Excess Receipt -->
                    @if($reimbursement->expenseRequest->excess_receipt_file)
                    <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-plus-circle text-red-600 mr-2"></i>
                            <span class="font-medium text-red-900">Kwitansi Excess</span>
                        </div>
                        <div class="flex space-x-2">
                            <a href="{{ route('realization.download', ['id' => $reimbursement->expenseRequest->id, 'type' => 'excess']) }}" 
                               class="text-blue-600 hover:text-blue-800 text-sm">
                                <i class="fas fa-download mr-1"></i>Download
                            </a>
                            <a href="{{ route('realization.preview', ['id' => $reimbursement->expenseRequest->id, 'type' => 'excess']) }}" 
                               target="_blank" class="text-green-600 hover:text-green-800 text-sm">
                                <i class="fas fa-eye mr-1"></i>Preview
                            </a>
                        </div>
                    </div>
                    @endif

                    <!-- Transfer Proof -->
                    @if($reimbursement->transfer_proof_file)
                    <div class="bg-purple-50 border border-purple-200 rounded-lg p-4">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-money-bill-wave text-purple-600 mr-2"></i>
                            <span class="font-medium text-purple-900">Bukti Transfer</span>
                        </div>
                        <div class="flex space-x-2">
                            <a href="{{ route('reimbursement.download-transfer-proof', $reimbursement->id) }}" 
                               class="text-blue-600 hover:text-blue-800 text-sm">
                                <i class="fas fa-download mr-1"></i>Download
                            </a>
                            <a href="{{ route('reimbursement.preview-transfer-proof', $reimbursement->id) }}" 
                               target="_blank" class="text-green-600 hover:text-green-800 text-sm">
                                <i class="fas fa-eye mr-1"></i>Preview
                            </a>
                        </div>
                    </div>
                    @endif

                    <!-- No Files Message -->
                    @if(!$reimbursement->expenseRequest->purchaseReceipts->isNotEmpty() && !$reimbursement->expenseRequest->purchase_receipt_file && !$reimbursement->expenseRequest->return_receipt_file && !$reimbursement->expenseRequest->excess_receipt_file && !$reimbursement->transfer_proof_file)
                    <div class="col-span-full bg-gray-50 border border-gray-200 rounded-lg p-4">
                        <div class="flex items-center justify-center">
                            <i class="fas fa-file-slash text-gray-400 mr-2"></i>
                            <span class="text-gray-500">Tidak ada file kwitansi atau bukti transfer</span>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('realization.detail', $reimbursement->expenseRequest->id) }}" 
                   class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition duration-300 flex items-center">
                    <i class="fas fa-eye mr-2"></i>Lihat Detail Realisasi
                </a>
                <a href="{{ route('approval.index') }}" 
                   class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition duration-300 flex items-center">
                    <i class="fas fa-list mr-2"></i>Lihat Semua Pengajuan
                </a>
                <a href="{{ route('transactions.index') }}" 
                   class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition duration-300 flex items-center">
                    <i class="fas fa-exchange-alt mr-2"></i>Lihat Transaksi
                </a>
            </div>
        </div>
    </div>

    <!-- Notes -->
    @if($reimbursement->notes)
    <div class="bg-white rounded-xl shadow-lg border border-gray-200">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-2xl font-bold text-gray-900">
                <i class="fas fa-sticky-note mr-2 text-yellow-500"></i>Catatan
            </h2>
        </div>
        <div class="p-6 bg-yellow-50 border border-yellow-200 rounded-b-xl">
            <p class="text-yellow-800">{{ $reimbursement->notes }}</p>
        </div>
    </div>
    @endif

    <!-- Transfer Proof Upload Section -->
    @if($reimbursement->status == 'pending')
    <div id="transferProofSection" class="bg-white rounded-xl shadow-lg border border-gray-200">
        <div class="p-6">
            <h2 class="text-2xl font-bold text-gray-900 mb-4">
                <i class="fas fa-file-upload mr-2 text-blue-500"></i>Bukti Transfer/Kwitansi
            </h2>
            
            @if($reimbursement->transfer_proof_file)
                <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-lg">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-2"></i>
                            <span class="text-green-800 font-medium">Bukti transfer sudah diupload</span>
                        </div>
                        <div class="flex space-x-2">
                            <a href="{{ route('reimbursement.preview-transfer-proof', $reimbursement->id) }}" target="_blank" class="text-blue-600 hover:text-blue-800 text-sm">
                                <i class="fas fa-eye mr-1"></i>Preview
                            </a>
                            <a href="{{ route('reimbursement.download-transfer-proof', $reimbursement->id) }}" class="text-green-600 hover:text-green-800 text-sm">
                                <i class="fas fa-download mr-1"></i>Download
                            </a>
                        </div>
                    </div>
                </div>
            @else
                <div class="mb-4 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-triangle text-yellow-500 mr-2"></i>
                        <span class="text-yellow-800">Belum ada bukti transfer yang diupload</span>
                    </div>
                </div>
            @endif

            <form id="transferProofForm" enctype="multipart/form-data" class="mb-4">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Upload Bukti Transfer/Kwitansi</label>
                    <input type="file" name="transfer_proof_file" id="transfer_proof_file" 
                           accept=".pdf,.jpg,.jpeg,.png" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           onchange="handleFileSelect(this)">
                </div>
                <div class="flex space-x-3">
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition duration-300 flex items-center">
                        <i class="fas fa-upload mr-2"></i>Upload Bukti
                    </button>
                    @if($reimbursement->transfer_proof_file)
                    <button type="button" onclick="removeTransferProof()" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition duration-300 flex items-center">
                        <i class="fas fa-trash mr-2"></i>Hapus File
                    </button>
                    @endif
                </div>
            </form>
        </div>
    </div>
    @endif

    <!-- Action Buttons -->
    @if($reimbursement->status == 'pending')
    <div id="actionButtonsSection" class="bg-white rounded-xl shadow-lg border border-gray-200">
        <div class="p-6">
            <h2 class="text-2xl font-bold text-gray-900 mb-4">Aksi</h2>
            <div class="flex space-x-4">
                @if($reimbursement->transfer_proof_file)
                    <button onclick="approveReimbursement({{ $reimbursement->id }})" class="bg-green-500 text-white px-6 py-3 rounded-lg hover:bg-green-600 transition duration-300 flex items-center">
                        <i class="fas fa-check mr-2"></i>Approve Reimbursement
                    </button>
                @else
                    <button onclick="approveReimbursement({{ $reimbursement->id }})" class="bg-yellow-500 text-white px-6 py-3 rounded-lg hover:bg-yellow-600 transition duration-300 flex items-center" title="Bukti transfer wajib diupload terlebih dahulu">
                        <i class="fas fa-exclamation-triangle mr-2"></i>Approve (Butuh Bukti Transfer)
                    </button>
                @endif
                <button onclick="rejectReimbursement({{ $reimbursement->id }})" class="bg-red-500 text-white px-6 py-3 rounded-lg hover:bg-red-600 transition duration-300 flex items-center">
                    <i class="fas fa-times mr-2"></i>Reject Reimbursement
                </button>
            </div>
            
            @if(!$reimbursement->transfer_proof_file)
            <div class="mt-4 p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                <div class="flex items-center">
                    <i class="fas fa-info-circle text-yellow-500 mr-2"></i>
                    <span class="text-yellow-800 text-sm">
                        <strong>Perhatian:</strong> Bukti transfer/kwitansi wajib diupload sebelum melakukan approval.
                    </span>
                </div>
            </div>
            @endif
        </div>
    </div>
    @endif
</div>

<!-- Approval Modal -->
<div id="approvalModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-lg mx-4">
        <div class="p-6">
            <h3 class="text-xl font-bold text-gray-900 mb-4">Approve Reimbursement</h3>
            <form id="approvalForm" enctype="multipart/form-data">
                @csrf
                <div class="mb-4">
                    @if($reimbursement->transfer_proof_file)
                        <div class="mb-3 p-3 bg-green-50 border border-green-200 rounded-lg">
                            <div class="flex items-center">
                                <i class="fas fa-check-circle text-green-500 mr-2"></i>
                                <span class="text-green-800 text-sm font-medium">Bukti transfer sudah ada</span>
                                <div class="ml-auto flex space-x-2">
                                    <a href="{{ route('reimbursement.preview-transfer-proof', $reimbursement->id) }}" target="_blank" class="text-blue-600 hover:text-blue-800 text-xs">
                                        <i class="fas fa-eye mr-1"></i>Preview
                                    </a>
                                    <a href="{{ route('reimbursement.download-transfer-proof', $reimbursement->id) }}" class="text-green-600 hover:text-green-800 text-xs">
                                        <i class="fas fa-download mr-1"></i>Download
                                    </a>
                                </div>
                            </div>
                        </div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Upload Bukti Transfer/Kwitansi Baru (Opsional)</label>
                    @else
                        <div class="mb-3 p-3 bg-red-50 border border-red-200 rounded-lg">
                            <div class="flex items-center">
                                <i class="fas fa-exclamation-triangle text-red-500 mr-2"></i>
                                <span class="text-red-800 text-sm font-medium">Bukti transfer belum ada - WAJIB diupload!</span>
                            </div>
                        </div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Bukti Transfer/Kwitansi <span class="text-red-500">*</span></label>
                    @endif
                    <input type="file" name="transfer_proof_file" accept=".pdf,.jpg,.jpeg,.png" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <p class="text-xs text-gray-500 mt-1">Format yang didukung: PDF, JPG, JPEG, PNG (maks 2MB)</p>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Catatan (Opsional)</label>
                    <textarea name="notes" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Tambahkan catatan jika diperlukan..."></textarea>
                </div>
                <div class="flex space-x-3">
                    <button type="submit" class="flex-1 bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition duration-300">
                        <i class="fas fa-check mr-2"></i>Approve
                    </button>
                    <button type="button" onclick="closeApprovalModal()" class="flex-1 bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition duration-300">
                        <i class="fas fa-times mr-2"></i>Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Rejection Modal -->
<div id="rejectionModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-md mx-4">
        <div class="p-6">
            <h3 class="text-xl font-bold text-gray-900 mb-4">Reject Reimbursement</h3>
            <form id="rejectionForm">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Alasan Penolakan</label>
                    <textarea name="notes" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500" placeholder="Berikan alasan penolakan..." required></textarea>
                </div>
                <div class="flex space-x-3">
                    <button type="submit" class="flex-1 bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition duration-300">
                        <i class="fas fa-times mr-2"></i>Reject
                    </button>
                    <button type="button" onclick="closeRejectionModal()" class="flex-1 bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition duration-300">
                        <i class="fas fa-times mr-2"></i>Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
let currentReimbursementId = {{ $reimbursement->id }};

function approveReimbursement(id) {
    currentReimbursementId = id;
    
    // Check if transfer proof exists
    const hasTransferProof = {{ $reimbursement->transfer_proof_file ? 'true' : 'false' }};
    
    if (!hasTransferProof) {
        showToast('Bukti transfer/kwitansi belum ada. Anda akan diarahkan ke section upload.', 'warning', 4000, () => {
            // Scroll to transfer proof upload section
            const uploadSection = document.getElementById('transferProofSection');
            if (uploadSection) {
                uploadSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                // Highlight the section briefly
                uploadSection.style.backgroundColor = '#fef3c7';
                uploadSection.style.borderColor = '#f59e0b';
                uploadSection.style.borderWidth = '2px';
                
                // Focus on file input after scroll
                setTimeout(() => {
                    const fileInput = document.getElementById('transfer_proof_file');
                    if (fileInput) {
                        fileInput.focus();
                        fileInput.click();
                    }
                }, 1000);
                
                // Remove highlight after 3 seconds
                setTimeout(() => {
                    uploadSection.style.backgroundColor = '';
                    uploadSection.style.borderColor = '';
                    uploadSection.style.borderWidth = '';
                }, 3000);
            }
        });
        return;
    }
    
    document.getElementById('approvalModal').classList.remove('hidden');
    document.getElementById('approvalModal').classList.add('flex');
}

function handleFileSelect(input) {
    const file = input.files[0];
    if (file) {
        // Validate file size (2MB max)
        if (file.size > 2 * 1024 * 1024) {
            showToast('File terlalu besar. Maksimal 2MB.', 'error', 3000);
            input.value = '';
            return;
        }
        
        // Validate file type
        const allowedTypes = ['application/pdf', 'image/jpeg', 'image/jpg', 'image/png'];
        if (!allowedTypes.includes(file.type)) {
            showToast('Format file tidak didukung. Gunakan PDF, JPG, JPEG, atau PNG.', 'error', 3000);
            input.value = '';
            return;
        }
        
        // Show success message for valid file
        showToast(`File "${file.name}" siap untuk diupload.`, 'success', 2000);
    }
}

function removeTransferProof() {
    showToast('Apakah Anda yakin ingin menghapus bukti transfer?', 'warning', 5000, () => {
        // This would need to be implemented in the controller
        showToast('Fitur hapus file belum diimplementasi', 'info', 3000);
    });
}

function rejectReimbursement(id) {
    currentReimbursementId = id;
    document.getElementById('rejectionModal').classList.remove('hidden');
    document.getElementById('rejectionModal').classList.add('flex');
}

function closeApprovalModal() {
    document.getElementById('approvalModal').classList.add('hidden');
    document.getElementById('approvalModal').classList.remove('flex');
    document.getElementById('approvalForm').reset();
}

function closeRejectionModal() {
    document.getElementById('rejectionModal').classList.add('hidden');
    document.getElementById('rejectionModal').classList.remove('flex');
    document.getElementById('rejectionForm').reset();
}

// Handle transfer proof form submission
document.getElementById('transferProofForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const submitButton = this.querySelector('button[type="submit"]');
    const originalText = submitButton.innerHTML;
    
    // Show loading state
    submitButton.disabled = true;
    submitButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Uploading...';
    
    fetch(`/reimbursement/${currentReimbursementId}/upload-transfer-proof`, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            // Show success message with auto-close
            showToast(data.message, 'success', 3000);
            
            // Auto-scroll to action buttons section after upload
            setTimeout(() => {
                const actionSection = document.getElementById('actionButtonsSection');
                if (actionSection) {
                    actionSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
                location.reload();
            }, 1500);
        } else {
            showToast(data.message, 'error', 4000);
            submitButton.disabled = false;
            submitButton.innerHTML = originalText;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Terjadi kesalahan saat mengupload file. Silakan coba lagi.', 'error', 4000);
        submitButton.disabled = false;
        submitButton.innerHTML = originalText;
    });
});

// Enhanced Toast Notification System
function showToast(message, type = 'info', duration = 3000, callback = null) {
    // Remove existing toasts to prevent stacking
    const existingToasts = document.querySelectorAll('.toast-notification');
    existingToasts.forEach(toast => toast.remove());
    
    const toast = document.createElement('div');
    toast.className = 'toast-notification fixed top-4 right-4 z-50 max-w-sm transform transition-all duration-300 ease-in-out translate-x-full opacity-0';
    
    // Toast styling based on type
    const typeConfig = {
        success: {
            bg: 'bg-green-500',
            icon: 'fa-check-circle',
            iconBg: 'bg-green-100',
            iconColor: 'text-green-500',
            border: 'border-green-200'
        },
        error: {
            bg: 'bg-red-500',
            icon: 'fa-exclamation-circle',
            iconBg: 'bg-red-100',
            iconColor: 'text-red-500',
            border: 'border-red-200'
        },
        warning: {
            bg: 'bg-yellow-500',
            icon: 'fa-exclamation-triangle',
            iconBg: 'bg-yellow-100',
            iconColor: 'text-yellow-500',
            border: 'border-yellow-200'
        },
        info: {
            bg: 'bg-blue-500',
            icon: 'fa-info-circle',
            iconBg: 'bg-blue-100',
            iconColor: 'text-blue-500',
            border: 'border-blue-200'
        }
    };
    
    const config = typeConfig[type] || typeConfig.info;
    
    toast.innerHTML = `
        <div class="bg-white rounded-xl shadow-xl border ${config.border} p-4 flex items-start space-x-3">
            <div class="flex-shrink-0">
                <div class="w-8 h-8 ${config.iconBg} rounded-full flex items-center justify-center">
                    <i class="fas ${config.icon} ${config.iconColor} text-sm"></i>
                </div>
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-medium text-gray-900">${message}</p>
                <div class="mt-2 flex items-center space-x-2">
                    <button onclick="closeToast(this)" class="text-gray-400 hover:text-gray-600 text-xs">
                        <i class="fas fa-times"></i>
                    </button>
                    ${callback ? `<button onclick="executeCallback(this)" class="text-blue-600 hover:text-blue-800 text-xs font-medium">
                        Lanjutkan
                    </button>` : ''}
                </div>
            </div>
        </div>
        <div class="toast-progress absolute bottom-0 left-0 h-1 ${config.bg} rounded-b-xl transition-all duration-300 ease-linear" style="width: 100%"></div>
    `;
    
    document.body.appendChild(toast);
    
    // Animate in
    setTimeout(() => {
        toast.classList.remove('translate-x-full', 'opacity-0');
    }, 10);
    
    // Progress bar animation
    const progressBar = toast.querySelector('.toast-progress');
    setTimeout(() => {
        progressBar.style.width = '0%';
    }, 100);
    
    // Auto remove
    const removeToast = () => {
        toast.classList.add('translate-x-full', 'opacity-0');
        setTimeout(() => {
            if (toast.parentNode) {
                toast.remove();
            }
        }, 300);
    };
    
    // Set up auto-remove timer
    const timer = setTimeout(removeToast, duration);
    
    // Store callback and timer in toast element
    toast._callback = callback;
    toast._timer = timer;
    
    // Add close functionality
    window.closeToast = function(button) {
        const toastElement = button.closest('.toast-notification');
        clearTimeout(toastElement._timer);
        removeToast();
    };
    
    // Add callback execution
    window.executeCallback = function(button) {
        const toastElement = button.closest('.toast-notification');
        clearTimeout(toastElement._timer);
        removeToast();
        if (toastElement._callback) {
            toastElement._callback();
        }
    };
    
    // Pause timer on hover
    toast.addEventListener('mouseenter', () => {
        clearTimeout(timer);
        progressBar.style.animationPlayState = 'paused';
    });
    
    toast.addEventListener('mouseleave', () => {
        const newTimer = setTimeout(removeToast, duration * 0.5); // Resume with half duration
        toast._timer = newTimer;
        progressBar.style.animationPlayState = 'running';
    });
}

// Handle approval form submission
document.getElementById('approvalForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch(`/reimbursement/${currentReimbursementId}/approve`, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success', 3000);
            setTimeout(() => location.reload(), 1500);
        } else {
            showToast(data.message, 'error', 4000);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Terjadi kesalahan saat memproses approval. Silakan coba lagi.', 'error', 4000);
    });
});

// Handle rejection form submission
document.getElementById('rejectionForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch(`/reimbursement/${currentReimbursementId}/reject`, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success', 3000);
            setTimeout(() => location.reload(), 1500);
        } else {
            showToast(data.message, 'error', 4000);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Terjadi kesalahan saat memproses rejection. Silakan coba lagi.', 'error', 4000);
    });
});
</script>
@endsection



