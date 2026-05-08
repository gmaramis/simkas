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
                <p class="text-violet-100 text-sm">Satu baris per nota: unggah file dan isi nominal. Total real dihitung otomatis.</p>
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
            <p class="text-sm text-gray-600 mt-1">Minimal satu nota. Jika total melebihi plafon, pastikan saldo kas kecil mencukupi selisihnya.</p>
        </div>

        <form method="POST" action="{{ route('kas-kecil.realize.store', $transaction->id) }}" enctype="multipart/form-data" class="p-6 space-y-6" id="kasKecilRealizeForm">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Baris nota</label>
                <div id="kkPurchaseReceiptRows" class="space-y-4"></div>
                <button type="button" id="kkAddPurchaseRow" class="mt-3 inline-flex items-center px-4 py-2 rounded-lg border border-violet-200 text-violet-800 bg-violet-50 text-sm font-medium hover:bg-violet-100">
                    <i class="fas fa-plus mr-2"></i>Tambah nota
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Plafon tercatat</label>
                    <div class="px-4 py-3 bg-violet-50 border border-violet-100 rounded-lg text-violet-900 font-semibold">
                        Rp {{ number_format((float) $transaction->amount, 0, ',', '.') }}
                    </div>
                </div>
                <div>
                    <label for="kkRealTotalDisplay" class="block text-sm font-semibold text-gray-700 mb-2">Total real (otomatis)</label>
                    <input type="text" id="kkRealTotalDisplay" readonly class="w-full px-4 py-3 border border-gray-200 rounded-lg bg-gray-50 font-semibold text-gray-900" value="Rp 0">
                    <input type="hidden" id="kkRealTotalNumeric" value="">
                </div>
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

            @if ($errors->any())
                <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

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

<script src="{{ asset('js/receipt-image-compress.js') }}"></script>
<script>
(function() {
    function formatRp(n) {
        try {
            return new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(Math.round(Number(n)));
        } catch (e) {
            return String(Math.round(Number(n)));
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const rowsContainer = document.getElementById('kkPurchaseReceiptRows');
        const addBtn = document.getElementById('kkAddPurchaseRow');
        const display = document.getElementById('kkRealTotalDisplay');
        const hidden = document.getElementById('kkRealTotalNumeric');
        const form = document.getElementById('kasKecilRealizeForm');
        const plafon = @json((float) $transaction->amount);

        function revokeRowPreview(wrap) {
            if (!wrap) return;
            const u = wrap.getAttribute('data-preview-url');
            if (u) {
                URL.revokeObjectURL(u);
                wrap.removeAttribute('data-preview-url');
            }
        }

        function escapeHtml(str) {
            const d = document.createElement('div');
            d.textContent = str;
            return d.innerHTML;
        }

        function bindKkFilePreview(wrap) {
            const fileInput = wrap.querySelector('input[type=file][name="purchase_receipt_files[]"]');
            const previewBox = wrap.querySelector('.kk-file-preview');
            if (!fileInput || !previewBox) return;

            function renderPreview(displayFile, compressionNoteHtml) {
                revokeRowPreview(wrap);
                previewBox.innerHTML = '';
                const url = URL.createObjectURL(displayFile);
                wrap.setAttribute('data-preview-url', url);
                const type = displayFile.type || '';
                const lower = (displayFile.name || '').toLowerCase();
                const hint = document.createElement('p');
                hint.className = 'text-xs text-gray-500 mt-2';
                hint.innerHTML = escapeHtml(displayFile.name) + ' (' + (displayFile.size / 1024).toFixed(1) + ' KB)' + (compressionNoteHtml || '');

                if (type.startsWith('image/')) {
                    const img = document.createElement('img');
                    img.src = url;
                    img.alt = 'Pratinjau ' + displayFile.name;
                    img.className = 'max-h-56 max-w-full rounded-lg border border-gray-200 mt-2 object-contain bg-white shadow-sm';
                    previewBox.appendChild(img);
                } else if (type === 'application/pdf' || lower.endsWith('.pdf')) {
                    const frame = document.createElement('iframe');
                    frame.src = url;
                    frame.className = 'w-full h-64 sm:h-80 mt-2 rounded-lg border border-gray-200 bg-gray-50';
                    frame.title = 'Pratinjau PDF';
                    previewBox.appendChild(frame);
                    const openLink = document.createElement('a');
                    openLink.href = url;
                    openLink.target = '_blank';
                    openLink.rel = 'noopener';
                    openLink.className = 'inline-flex items-center mt-2 text-xs text-violet-600 hover:underline';
                    openLink.innerHTML = '<i class="fas fa-external-link-alt mr-1"></i>Buka PDF di tab baru';
                    previewBox.appendChild(openLink);
                } else {
                    const p = document.createElement('p');
                    p.className = 'text-xs text-gray-600 mt-2';
                    p.innerHTML = 'File: <span class="font-medium">' + escapeHtml(displayFile.name) + '</span> — format ini tidak dipratinjau di sini.';
                    previewBox.appendChild(p);
                }
                previewBox.appendChild(hint);
            }

            fileInput.addEventListener('change', function() {
                revokeRowPreview(wrap);
                previewBox.innerHTML = '';
                const raw = fileInput.files && fileInput.files[0];
                if (!raw) return;

                if (!window.SimkasReceiptImageCompress) {
                    alert('Skrip kompresi gagal dimuat. Muat ulang halaman.');
                    fileInput.value = '';
                    return;
                }

                previewBox.innerHTML = '<p class="text-xs text-violet-800"><i class="fas fa-spinner fa-spin mr-1"></i>Memproses file…</p>';

                (async function() {
                    try {
                        const prep = await window.SimkasReceiptImageCompress.prepare(raw);
                        if (!prep.ok) {
                            revokeRowPreview(wrap);
                            previewBox.innerHTML = '<p class="text-xs text-red-600">' + escapeHtml(prep.message) + '</p>';
                            fileInput.value = '';
                            return;
                        }
                        if (prep.compressed) {
                            window.SimkasReceiptImageCompress.setInputFile(fileInput, prep.file);
                        }
                        let noteExtra = '';
                        if (prep.compressed && prep.originalSize && prep.newSize) {
                            noteExtra = ' <span class="text-emerald-700 font-medium">Dikompres otomatis: ' + (prep.originalSize / 1024).toFixed(0) + ' → ' + (prep.newSize / 1024).toFixed(0) + ' KB</span>';
                        }
                        renderPreview(prep.file, noteExtra);
                    } catch (err) {
                        revokeRowPreview(wrap);
                        previewBox.innerHTML = '<p class="text-xs text-red-600">Gagal memproses file. Coba file lain.</p>';
                        fileInput.value = '';
                    }
                })();
            });
        }

        function recalc() {
            let sum = 0;
            rowsContainer.querySelectorAll('.kk-line-amount').forEach(function(inp) {
                const v = parseFloat(String(inp.value || '').replace(',', '.')) || 0;
                if (v > 0) sum += v;
            });
            sum = Math.round(sum * 100) / 100;
            hidden.value = sum > 0 ? String(sum) : '';
            display.value = sum > 0 ? ('Rp ' + formatRp(sum)) : 'Rp 0';
        }

        function addRow() {
            const wrap = document.createElement('div');
            wrap.className = 'kk-receipt-row rounded-lg border border-gray-200 p-4 bg-gray-50/80';
            wrap.innerHTML =
                '<div class="flex flex-col md:flex-row md:items-end gap-4">' +
                '<div class="flex-1 min-w-0">' +
                '<label class="block text-xs font-medium text-gray-600 mb-1">File nota</label>' +
                '<input type="file" name="purchase_receipt_files[]" required accept="image/*,.pdf,application/pdf,.webp" class="block w-full text-sm">' +
                '<p class="text-xs text-gray-500 mt-1">JPG, PNG, WebP, atau PDF — maks. <strong>2 MB</strong> per file. Foto <strong>dikompres otomatis</strong> di peramban bila perlu; PDF tidak dikompres.</p>' +
                '<div class="kk-file-preview mt-2"></div>' +
                '</div>' +
                '<div class="w-full md:w-56">' +
                '<label class="block text-xs font-medium text-gray-600 mb-1">Nominal nota (Rp)</label>' +
                '<input type="number" name="purchase_receipt_amounts[]" min="0.01" step="0.01" required class="kk-line-amount w-full px-3 py-2 border border-gray-300 rounded-lg">' +
                '</div>' +
                '<div><button type="button" class="kk-remove-row text-sm text-red-600 hover:text-red-800 px-2 py-2">Hapus</button></div>' +
                '</div>';
            rowsContainer.appendChild(wrap);
            bindKkFilePreview(wrap);
            wrap.querySelector('.kk-line-amount').addEventListener('input', recalc);
            wrap.querySelector('.kk-remove-row').addEventListener('click', function() {
                if (rowsContainer.querySelectorAll('.kk-receipt-row').length <= 1) return;
                revokeRowPreview(wrap);
                wrap.remove();
                recalc();
            });
            recalc();
        }

        addBtn.addEventListener('click', addRow);
        addRow();

        form.addEventListener('submit', function(e) {
            recalc();
            const total = parseFloat(hidden.value) || 0;
            if (total < 0.01) {
                e.preventDefault();
                alert('Isi nominal per nota sehingga total lebih dari 0.');
                return;
            }
            const rowEls = rowsContainer.querySelectorAll('.kk-receipt-row');
            for (let i = 0; i < rowEls.length; i++) {
                const f = rowEls[i].querySelector('input[type=file]');
                const a = rowEls[i].querySelector('.kk-line-amount');
                if (!f || !f.files || !f.files[0]) {
                    e.preventDefault();
                    alert('Setiap baris wajib punya file nota.');
                    return;
                }
                if (!a || !(parseFloat(a.value) > 0)) {
                    e.preventDefault();
                    alert('Setiap baris wajib punya nominal.');
                    return;
                }
            }
            if (total > plafon + 0.01) {
                const ok = window.confirm('Total real melebihi plafon. Pastikan saldo kas kecil cukup. Lanjutkan?');
                if (!ok) e.preventDefault();
            }
        });
    });
})();
</script>
@endsection
