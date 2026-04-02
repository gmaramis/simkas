@extends('layouts.dashboard')

@section('title', 'Edit Transaksi Kas Kecil')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Header -->
    <div class="mb-6">
        <div class="flex items-center justify-between mb-2">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Edit Transaksi Kas Kecil</h1>
                <p class="text-gray-600 mt-1">Ubah data transaksi yang belum disetujui</p>
            </div>
            <a href="{{ route('kas-kecil.index') }}" class="inline-flex items-center px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali
            </a>
        </div>
    </div>

    <!-- Warning Alert -->
    <div class="mb-6 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
        <div class="flex items-center">
            <i class="fas fa-exclamation-triangle text-yellow-600 mr-3"></i>
            <div>
                <p class="font-semibold text-yellow-900">Perhatian</p>
                <p class="text-sm text-yellow-700">Hanya transaksi yang belum disetujui yang dapat diedit. Transaksi yang sudah disetujui memerlukan Adjustment untuk koreksi.</p>
            </div>
        </div>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
        <form method="POST" action="{{ route('kas-kecil.update', $transaction->id) }}" enctype="multipart/form-data" id="transactionForm">
            @csrf
            @method('PUT')
            
            <!-- Info: Transaction Details -->
            <div class="p-6 border-b border-gray-200 bg-blue-50">
                <div class="flex items-center gap-3">
                    <div class="bg-blue-500 rounded-lg p-3">
                        <i class="fas fa-info-circle text-white text-xl"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-1">Informasi Transaksi</h4>
                        <p class="text-sm text-gray-600">
                            Nomor Referensi: <strong>{{ $transaction->reference_number }}</strong><br>
                            Dibuat oleh: <strong>{{ $transaction->user->name }}</strong> pada {{ $transaction->created_at->format('d M Y H:i') }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Form Fields -->
            <div class="p-6 space-y-6">
                <!-- Amount & Date Row -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Amount -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-money-bill-wave mr-2 text-green-600"></i>
                            Jumlah <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="text" 
                                   name="amount" 
                                   id="amount" 
                                   value="{{ old('amount', number_format($transaction->amount, 0, ',', '.')) }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   placeholder="0"
                                   required>
                            <input type="hidden" name="amount_numeric" id="amount_numeric" value="{{ old('amount_numeric', $transaction->amount) }}">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-4">
                                <span class="text-gray-500 font-medium">Rp</span>
                            </div>
                        </div>
                        @error('amount')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        @if($transaction->transaction_type === 'expense' && $transaction->type === 'debit')
                            <p class="mt-2 text-xs text-gray-600 leading-relaxed">
                                <i class="fas fa-info-circle text-indigo-500 mr-1"></i>
                                Sesuaikan jumlah dengan total pembelian yang sama persis dengan kwitansi, nota, atau bukti pembelian yang dilampirkan, agar pencatatan dan dokumentasi selaras.
                            </p>
                        @endif
                    </div>

                    <!-- Transaction Date -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-calendar-alt mr-2 text-blue-600"></i>
                            Tanggal Transaksi <span class="text-red-500">*</span>
                        </label>
                        <input type="date" 
                               name="transaction_date" 
                               value="{{ old('transaction_date', $transaction->transaction_date->format('Y-m-d')) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               required>
                        @error('transaction_date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-align-left mr-2 text-purple-600"></i>
                        Keterangan <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="description" 
                           value="{{ old('description', $transaction->description) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="Contoh: Pembelian ATK untuk kegiatan gereja"
                           required>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Notes -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-sticky-note mr-2 text-yellow-600"></i>
                        Catatan (Opsional)
                    </label>
                    <textarea name="notes" 
                              rows="3"
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                              placeholder="Tambahkan catatan tambahan jika diperlukan">{{ old('notes', $transaction->notes) }}</textarea>
                    @error('notes')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Receipt Upload -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-file-upload mr-2 text-indigo-600"></i>
                        Upload Nota/Kwitansi (Opsional)
                    </label>
                    <div class="space-y-3">
                        @if($transaction->receipt_path)
                            <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <i class="fas fa-file-pdf text-red-500 text-xl mr-3"></i>
                                        <div>
                                            <p class="font-medium text-gray-900">Nota saat ini</p>
                                            <p class="text-sm text-gray-500">{{ basename($transaction->receipt_path) }}</p>
                                        </div>
                                    </div>
                                    <a href="{{ Storage::url($transaction->receipt_path) }}" target="_blank" class="text-blue-600 hover:text-blue-800">
                                        <i class="fas fa-eye mr-1"></i>Lihat
                                    </a>
                                </div>
                            </div>
                            <p class="text-sm text-gray-600">Upload file baru untuk mengganti nota yang ada</p>
                        @endif
                        <input type="file" 
                               name="receipt" 
                               accept=".jpg,.jpeg,.png,.pdf"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <p class="text-xs text-gray-500">Format yang didukung: JPG, PNG, PDF (Maks. 2MB)</p>
                        @error('receipt')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="p-6 bg-gray-50 border-t border-gray-200 flex items-center justify-between">
                <a href="{{ route('kas-kecil.index') }}" class="px-6 py-3 text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-semibold">
                    <i class="fas fa-save mr-2"></i>Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const amountInput = document.getElementById('amount');
    const amountNumericInput = document.getElementById('amount_numeric');
    
    // Format amount input
    amountInput.addEventListener('input', function(e) {
        let value = e.target.value.replace(/[^\d]/g, '');
        if (value) {
            amountNumericInput.value = value;
            e.target.value = parseInt(value).toLocaleString('id-ID');
        } else {
            amountNumericInput.value = '';
            e.target.value = '';
        }
    });
});
</script>
@endsection

