@extends('layouts.dashboard')

@section('title', 'Realisasi Kas Kecil')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="bg-gradient-to-r from-violet-600 via-purple-600 to-indigo-600 rounded-xl p-6 text-white shadow-lg">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold mb-1">
                    <i class="fas fa-receipt mr-2"></i>Realisasi Kas Kecil
                </h1>
                <p class="text-violet-100 text-sm">Masukkan nominal sesuai nota dan unggah bukti — saldo menyesuaikan jika berbeda dari plafon.</p>
            </div>
            <a href="{{ route('kas-kecil.index') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-white/20 hover:bg-white/30 text-white text-sm font-medium transition">
                <i class="fas fa-arrow-left mr-2"></i>Kembali
            </a>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow border border-gray-200 overflow-hidden">
        <div class="p-6 border-b border-gray-100 bg-gray-50">
            <h2 class="text-lg font-bold text-gray-900">
                <i class="fas fa-info-circle mr-2 text-violet-600"></i>Ringkasan transaksi
            </h2>
        </div>
        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
            <div class="space-y-2">
                <div class="flex justify-between gap-4">
                    <span class="text-gray-600">Referensi</span>
                    <span class="font-medium text-gray-900">{{ $transaction->reference_number }}</span>
                </div>
                <div class="flex justify-between gap-4">
                    <span class="text-gray-600">Tanggal</span>
                    <span class="font-medium text-gray-900">{{ $transaction->transaction_date->format('d M Y') }}</span>
                </div>
                <div class="flex justify-between gap-4">
                    <span class="text-gray-600">Dicatat oleh</span>
                    <span class="font-medium text-gray-900">{{ $transaction->user?->name ?? '—' }}</span>
                </div>
            </div>
            <div class="space-y-2">
                <div class="flex justify-between gap-4">
                    <span class="text-gray-600">Plafon (sudah dipotong)</span>
                    <span class="font-bold text-violet-700">Rp {{ number_format((float) $transaction->amount, 0, ',', '.') }}</span>
                </div>
                @if($transaction->category || $transaction->subcategory)
                <div class="flex justify-between gap-4">
                    <span class="text-gray-600">Kategori</span>
                    <span class="font-medium text-gray-900 text-right">
                        {{ $transaction->category?->name ?? '—' }}
                        @if($transaction->subcategory)
                            <span class="text-gray-400"> / </span>{{ $transaction->subcategory->name }}
                        @endif
                    </span>
                </div>
                @endif
            </div>
            <div class="md:col-span-2">
                <p class="text-gray-600 text-xs uppercase tracking-wide mb-1">Deskripsi</p>
                <p class="text-gray-900">{{ $transaction->description }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow border border-gray-200 overflow-hidden">
        <div class="p-6 border-b border-gray-100">
            <h2 class="text-lg font-bold text-gray-900">
                <i class="fas fa-upload mr-2 text-violet-600"></i>Data realisasi
            </h2>
            <p class="text-sm text-gray-600 mt-1">Nominal wajib sesuai total di nota. Jika lebih besar dari plafon, pastikan saldo kas kecil mencukupi selisihnya.</p>
        </div>

        <form method="POST" action="{{ route('kas-kecil.realize.store', $transaction->id) }}" enctype="multipart/form-data" class="p-6 space-y-6" id="kasKecilRealizeForm">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Plafon tercatat</label>
                    <div class="px-4 py-3 bg-violet-50 border border-violet-100 rounded-lg text-violet-900 font-semibold">
                        Rp {{ number_format((float) $transaction->amount, 0, ',', '.') }}
                    </div>
                </div>
                <div>
                    <label for="realAmountInput" class="block text-sm font-semibold text-gray-700 mb-2">
                        Nominal real (sesuai nota) <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500 font-medium">Rp</span>
                        <input type="text"
                               name="real_amount"
                               id="realAmountInput"
                               required
                               value="{{ old('real_amount') }}"
                               class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-violet-500 focus:border-violet-500"
                               placeholder="0"
                               autocomplete="off">
                        <input type="hidden" name="real_amount_numeric" id="realAmountNumeric" value="{{ old('real_amount_numeric') }}">
                    </div>
                    @error('real_amount_numeric')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Nota / bukti pembelian <span class="text-red-500">*</span>
                </label>
                <input type="file"
                       name="purchase_receipt"
                       id="purchaseReceipt"
                       accept="image/*,.pdf,application/pdf"
                       required
                       class="block w-full text-sm text-gray-700 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-violet-600 file:text-white hover:file:bg-violet-700">
                <p class="text-xs text-gray-500 mt-1">JPG, PNG, atau PDF — maks. 2 MB</p>
                @error('purchase_receipt')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="realization_notes" class="block text-sm font-semibold text-gray-700 mb-2">
                    Catatan realisasi <span class="text-gray-400 font-normal">(opsional)</span>
                </label>
                <textarea name="realization_notes"
                          id="realization_notes"
                          rows="2"
                          maxlength="500"
                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-violet-500 resize-none"
                          placeholder="Contoh: diskon toko, pembulatan, dll.">{{ old('realization_notes') }}</textarea>
                @error('realization_notes')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col sm:flex-row sm:justify-end gap-3 pt-2 border-t border-gray-100">
                <a href="{{ route('kas-kecil.index') }}" class="inline-flex justify-center items-center px-6 py-2.5 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 font-medium">
                    Batal
                </a>
                <button type="submit" class="inline-flex justify-center items-center px-6 py-2.5 bg-gradient-to-r from-violet-600 to-indigo-600 text-white rounded-lg hover:from-violet-700 hover:to-indigo-700 font-medium shadow">
                    <i class="fas fa-check mr-2"></i>Simpan realisasi
                </button>
            </div>
        </form>
    </div>
</div>

<script>
(function() {
    function formatCurrency(value) {
        const numericValue = value.toString().replace(/\D/g, '');
        if (!numericValue) return '';
        return numericValue.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }
    function parseCurrency(value) {
        return parseFloat(value.toString().replace(/\./g, '')) || 0;
    }
    document.addEventListener('DOMContentLoaded', function() {
        const input = document.getElementById('realAmountInput');
        const hidden = document.getElementById('realAmountNumeric');
        const form = document.getElementById('kasKecilRealizeForm');
        if (input && hidden) {
            input.addEventListener('input', function() {
                const f = formatCurrency(this.value);
                this.value = f;
                hidden.value = parseCurrency(f) || '';
            });
        }
        if (form && input && hidden) {
            form.addEventListener('submit', function() {
                hidden.value = parseCurrency(input.value) || '';
            });
        }
    });
})();
</script>
@endsection
