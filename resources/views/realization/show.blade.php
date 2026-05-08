@extends('layouts.dashboard')

@section('title', 'Realisasi Pengeluaran - Simkas')
@section('page-title', 'Realisasi Pengeluaran')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-purple-600 via-blue-600 to-indigo-600 rounded-xl p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold mb-2">
                    <i class="fas fa-receipt mr-3"></i>Realisasi Pengeluaran
                </h1>
                <p class="text-purple-100">Lampirkan nota sesuai nominal pembelian aktual — tidak harus sama persis dengan plafon pengajuan</p>
            </div>
            <a href="{{ route('realization.index') }}" class="bg-white/20 text-white px-4 py-2 rounded-lg hover:bg-white/30 transition duration-300 flex items-center">
                <i class="fas fa-arrow-left mr-2"></i>Kembali
            </a>
        </div>
    </div>

    <!-- Expense Request Details -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-2xl font-bold text-gray-900">
                <i class="fas fa-info-circle mr-2 text-blue-500"></i>Detail Pengajuan
            </h2>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Pengajuan</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Pemohon:</span>
                            <span class="font-medium">{{ $expenseRequest->user->name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">POS:</span>
                            <span class="font-medium">{{ $expenseRequest->pos->name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Nominal disetujui (plafon):</span>
                            <span class="font-bold text-green-600">Rp {{ number_format($expenseRequest->amount, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Disetujui:</span>
                            <span class="font-medium">{{ $expenseRequest->approved_at->format('d M Y H:i') }}</span>
                        </div>
                    </div>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Deskripsi</h3>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-gray-700">{{ $expenseRequest->description }}</p>
                    </div>
                </div>
            </div>
            <div class="mt-6 rounded-xl border border-blue-100 bg-blue-50/80 p-4 text-sm text-blue-950">
                <p class="font-medium text-blue-900 mb-2"><i class="fas fa-info-circle mr-2"></i>Cara pengisian yang disarankan</p>
                <ul class="list-disc space-y-1 pl-5 text-blue-900/90">
                    <li><strong>Nominal disetujui</strong> adalah plafon yang sudah dipotong dari saldo POS. Angka di <strong>nota pembelian</strong> wajib tercermin di <strong>jumlah real</strong> di bawah.</li>
                    <li>Jika belanja <strong>lebih murah</strong> dari plafon, isi jumlah real sesuai nota. <strong>Selisihnya akan dikembalikan ke saldo POS</strong> otomatis setelah realisasi. Uang tunai sisa (bila ada) sebaiknya diserahkan kembali ke bendahara sesuai aturan internal.</li>
                    <li>Jika total pembelian <strong>melebihi</strong> plafon, pastikan kelebihan sudah disepakati dan <strong>saldo POS mencukupi</strong> untuk tambahan tersebut.</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Realization Form -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-2xl font-bold text-gray-900">
                <i class="fas fa-upload mr-2 text-blue-500"></i>Upload Nota Pembelian
            </h2>
            <p class="text-gray-600 mt-2">Nominal di nota harus sesuai dengan <strong>jumlah real pembelian</strong> yang Anda masukkan</p>
        </div>
        <form id="realizationForm" class="p-6" enctype="multipart/form-data" action="{{ route('realization.realize', $expenseRequest->id) }}" method="POST">
            @csrf
            <div class="space-y-6">
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-money-bill-wave mr-2"></i>Nominal per nota &amp; total real
                    </label>
                    <p class="text-xs text-gray-600 mb-3">Tambahkan satu baris per nota: unggah file dan isi nominal sesuai nota. <strong>Total real pembelian</strong> dihitung otomatis.</p>
                    <div id="purchaseReceiptRows" class="space-y-4"></div>
                    <button type="button" id="addPurchaseReceiptRow" class="mt-3 inline-flex items-center px-4 py-2 rounded-lg border border-blue-200 text-blue-700 bg-blue-50 text-sm font-medium hover:bg-blue-100">
                        <i class="fas fa-plus mr-2"></i>Tambah nota
                    </button>
                    <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm text-gray-600 mb-1">Jumlah yang diajukan (plafon)</label>
                            <div class="px-3 py-2 bg-gray-100 border border-gray-300 rounded-lg text-gray-700">
                                Rp {{ number_format($expenseRequest->amount, 0, ',', '.') }}
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm text-gray-600 mb-1">Total real pembelian (otomatis)</label>
                            <input type="text" id="realAmountDisplay" readonly class="w-full px-3 py-2 border border-gray-200 rounded-lg bg-gray-50 text-gray-900 font-semibold" value="Rp 0">
                            <input type="hidden" id="realAmountNumeric" value="">
                            <p class="text-xs text-gray-500 mt-1">Jumlah ini dipakai untuk koreksi saldo POS setelah disimpan.</p>
                        </div>
                    </div>
                    <div id="realizationDiffPanel" class="mt-4 hidden rounded-lg border p-4 text-sm" role="status" aria-live="polite">
                        <div class="flex items-start gap-3">
                            <span id="realizationDiffIcon" class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-gray-100 text-gray-600"><i class="fas fa-calculator text-sm"></i></span>
                            <div class="min-w-0 flex-1">
                                <p id="realizationDiffTitle" class="font-semibold text-gray-900"></p>
                                <p id="realizationDiffBody" class="mt-1 text-gray-600"></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Purchase Receipt Upload (per baris — diisi oleh JS) -->

                <!-- Realization Notes -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-sticky-note mr-2"></i>Catatan Realisasi (Opsional)
                    </label>
                    <textarea name="realization_notes" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" rows="4" placeholder="Misalnya: alasan selisih plafon, diskon, atau barang yang tidak jadi dibeli…"></textarea>
                </div>

                <!-- Submit Button -->
                <div class="flex justify-end space-x-4">
                    <a href="{{ route('realization.index') }}" class="px-6 py-3 text-gray-600 hover:text-gray-800 font-medium">Batal</a>
                    <button type="submit" class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition duration-300 flex items-center">
                        <i class="fas fa-check mr-2"></i>Realisasi Pengeluaran
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script src="{{ asset('js/receipt-image-compress.js') }}"></script>
<script>
/* Notifikasi tengah layar; opts: title?, message, variant (error|success|warning), onClose? */
function showCenterNotice(opts) {
    const title = opts.title || (opts.variant === 'success' ? 'Berhasil' : opts.variant === 'warning' ? 'Perhatian' : 'Terjadi kesalahan');
    const message = opts.message || '';
    const variant = opts.variant || 'error';
    const onClose = opts.onClose || null;

    const prev = document.getElementById('realization-center-notice-overlay');
    if (prev) prev.remove();

    const overlay = document.createElement('div');
    overlay.id = 'realization-center-notice-overlay';
    overlay.className = 'fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/50';
    overlay.setAttribute('role', 'alertdialog');
    overlay.setAttribute('aria-modal', 'true');
    overlay.setAttribute('aria-labelledby', 'realization-center-notice-title');

    const panel = document.createElement('div');
    panel.className = 'bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 border border-gray-200';
    panel.addEventListener('click', function(e) { e.stopPropagation(); });

    const iconWrapClass = variant === 'success'
        ? 'bg-green-100 text-green-600'
        : variant === 'warning'
            ? 'bg-amber-100 text-amber-700'
            : 'bg-red-100 text-red-600';
    const iconClass = variant === 'success' ? 'fa-check-circle' : variant === 'warning' ? 'fa-exclamation-circle' : 'fa-exclamation-triangle';

    const row = document.createElement('div');
    row.className = 'flex items-start gap-3';

    const iconBox = document.createElement('div');
    iconBox.className = 'flex h-12 w-12 shrink-0 items-center justify-center rounded-full ' + iconWrapClass;
    iconBox.innerHTML = '<i class="fas ' + iconClass + ' text-xl"></i>';

    const textCol = document.createElement('div');
    textCol.className = 'min-w-0 flex-1';

    const h = document.createElement('h3');
    h.id = 'realization-center-notice-title';
    h.className = 'text-lg font-semibold text-gray-900';
    h.textContent = title;

    const p = document.createElement('p');
    p.className = 'mt-2 text-sm text-gray-600 whitespace-pre-wrap';
    p.textContent = message;

    textCol.appendChild(h);
    textCol.appendChild(p);
    row.appendChild(iconBox);
    row.appendChild(textCol);

    const actions = document.createElement('div');
    actions.className = 'mt-6 flex justify-end';

    const btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'inline-flex items-center rounded-lg bg-gray-900 px-5 py-2.5 text-sm font-medium text-white hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2';
    btn.textContent = 'Tutup';

    const cleanup = function() {
        overlay.remove();
        document.removeEventListener('keydown', onEsc);
        if (typeof onClose === 'function') onClose();
    };

    function onEsc(e) {
        if (e.key === 'Escape') cleanup();
    }

    btn.addEventListener('click', cleanup);
    document.addEventListener('keydown', onEsc);

    actions.appendChild(btn);
    panel.appendChild(row);
    panel.appendChild(actions);
    overlay.appendChild(panel);
    document.body.appendChild(overlay);
    btn.focus();
}

document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('realizationForm');
    const rowsContainer = document.getElementById('purchaseReceiptRows');
    const addBtn = document.getElementById('addPurchaseReceiptRow');
    const hiddenInput = document.getElementById('realAmountNumeric');
    const displayTotal = document.getElementById('realAmountDisplay');
    const approvedAmount = @json((float) $expenseRequest->amount);
    const posName = @json($expenseRequest->pos->name);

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

    function bindPurchaseFilePreview(wrap) {
        const fileInput = wrap.querySelector('input[type=file][name="purchase_receipt_files[]"]');
        const previewBox = wrap.querySelector('.purchase-file-preview');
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
                openLink.className = 'inline-flex items-center mt-2 text-xs text-blue-600 hover:underline';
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
                showCenterNotice({ variant: 'error', title: 'Skrip gagal dimuat', message: 'Muat ulang halaman (receipt-image-compress).' });
                fileInput.value = '';
                return;
            }

            previewBox.innerHTML = '<p class="text-xs text-blue-800"><i class="fas fa-spinner fa-spin mr-1"></i>Memproses file…</p>';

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

    function formatRpId(n) {
        try {
            return new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(Math.round(Number(n)));
        } catch (e) {
            return String(Math.round(Number(n)));
        }
    }

    function updateRealizationDiffPanel() {
        const panel = document.getElementById('realizationDiffPanel');
        const titleEl = document.getElementById('realizationDiffTitle');
        const bodyEl = document.getElementById('realizationDiffBody');
        const iconWrap = document.getElementById('realizationDiffIcon');
        if (!panel || !titleEl || !bodyEl || !iconWrap || !hiddenInput) return;

        const raw = String(hiddenInput.value || '').replace(/\D/g, '');
        const real = raw === '' ? NaN : parseFloat(raw);
        if (!Number.isFinite(real) || real < 1) {
            panel.classList.add('hidden');
            return;
        }

        panel.classList.remove('hidden');
        const diff = approvedAmount - real;
        const eps = 0.5;

        if (Math.abs(diff) < eps) {
            panel.className = 'mt-4 rounded-lg border border-gray-200 bg-gray-50 p-4 text-sm';
            iconWrap.className = 'mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-gray-200 text-gray-700';
            iconWrap.innerHTML = '<i class="fas fa-equals text-sm"></i>';
            titleEl.className = 'font-semibold text-gray-900';
            titleEl.textContent = 'Sesuai plafon';
            bodyEl.className = 'mt-1 text-gray-600';
            bodyEl.textContent = 'Jumlah real sama dengan nominal disetujui. Tidak ada koreksi saldo tambahan dari selisih plafon.';
        } else if (diff > eps) {
            panel.className = 'mt-4 rounded-lg border border-emerald-200 bg-emerald-50 p-4 text-sm';
            iconWrap.className = 'mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-700';
            iconWrap.innerHTML = '<i class="fas fa-arrow-down text-sm"></i>';
            titleEl.className = 'font-semibold text-emerald-900';
            titleEl.textContent = 'Belanja lebih kecil dari plafon';
            bodyEl.className = 'mt-1 text-emerald-900/90';
            bodyEl.textContent = 'Selisih Rp ' + formatRpId(diff) + ' akan dikembalikan ke saldo POS "' + posName + '" setelah realisasi tersimpan. Uang tunai sisa (jika ada) sebaiknya diserahkan kembali ke bendahara sesuai aturan internal.';
        } else {
            const extra = real - approvedAmount;
            panel.className = 'mt-4 rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm';
            iconWrap.className = 'mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-amber-100 text-amber-800';
            iconWrap.innerHTML = '<i class="fas fa-arrow-up text-sm"></i>';
            titleEl.className = 'font-semibold text-amber-900';
            titleEl.textContent = 'Melebihi plafon';
            bodyEl.className = 'mt-1 text-amber-900/90';
            bodyEl.textContent = 'Tambahan Rp ' + formatRpId(extra) + ' akan memotong saldo POS "' + posName + '" saat realisasi (pastikan saldo mencukupi dan kelebihan sudah disepakati).';
        }
    }

    function recalcTotal() {
        if (!rowsContainer || !hiddenInput || !displayTotal) return;
        let sum = 0;
        rowsContainer.querySelectorAll('.purchase-line-amount').forEach(function(inp) {
            const v = parseFloat(String(inp.value || '').replace(',', '.')) || 0;
            if (v > 0) sum += v;
        });
        sum = Math.round(sum * 100) / 100;
        hiddenInput.value = sum > 0 ? String(sum) : '';
        displayTotal.value = sum > 0 ? ('Rp ' + formatRpId(sum)) : 'Rp 0';
        updateRealizationDiffPanel();
    }

    function addRow() {
        if (!rowsContainer) return;
        const wrap = document.createElement('div');
        wrap.className = 'purchase-receipt-row rounded-lg border border-gray-200 p-4 bg-gray-50/80';
        wrap.innerHTML =
            '<div class="flex flex-col md:flex-row md:items-end gap-4">' +
            '<div class="flex-1 min-w-0">' +
            '<label class="block text-xs font-medium text-gray-600 mb-1">File nota</label>' +
            '<input type="file" name="purchase_receipt_files[]" required accept="image/*,.pdf,application/pdf,.jpg,.jpeg,.png,.webp" class="block w-full text-sm text-gray-700 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-blue-600 file:text-white file:text-sm">' +
            '<p class="text-xs text-gray-500 mt-1">PDF atau foto (JPG/PNG/WebP), maks. <strong>2 MB</strong> per file. Foto dari HP <strong>dikompres otomatis</strong> di peramban bila perlu; PDF tidak dikompres—perkecil di HP jika terlalu besar.</p>' +
            '<div class="purchase-file-preview mt-2"></div>' +
            '</div>' +
            '<div class="w-full md:w-56">' +
            '<label class="block text-xs font-medium text-gray-600 mb-1">Nominal nota (Rp)</label>' +
            '<input type="number" name="purchase_receipt_amounts[]" min="0.01" step="0.01" required class="purchase-line-amount w-full px-3 py-2 border border-gray-300 rounded-lg" placeholder="0">' +
            '</div>' +
            '<div class="flex md:flex-col gap-2">' +
            '<button type="button" class="remove-purchase-row text-sm text-red-600 hover:text-red-800 px-2 py-2">Hapus baris</button>' +
            '</div>' +
            '</div>';
        rowsContainer.appendChild(wrap);
        bindPurchaseFilePreview(wrap);
        wrap.querySelector('.purchase-line-amount').addEventListener('input', recalcTotal);
        wrap.querySelector('.remove-purchase-row').addEventListener('click', function() {
            if (rowsContainer.querySelectorAll('.purchase-receipt-row').length <= 1) {
                showCenterNotice({ variant: 'warning', title: 'Minimal satu nota', message: 'Harus ada minimal satu baris nota.' });
                return;
            }
            revokeRowPreview(wrap);
            wrap.remove();
            recalcTotal();
        });
        recalcTotal();
    }

    if (rowsContainer && addBtn) {
        addBtn.addEventListener('click', function() { addRow(); });
        addRow();
    }

    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            recalcTotal();

            if (!hiddenInput || !hiddenInput.value || parseFloat(hiddenInput.value) < 1) {
                showCenterNotice({
                    variant: 'warning',
                    title: 'Data belum lengkap',
                    message: 'Isi nominal tiap nota sehingga total lebih dari 0.',
                });
                return;
            }

            const rows = rowsContainer ? rowsContainer.querySelectorAll('.purchase-receipt-row') : [];
            for (let i = 0; i < rows.length; i++) {
                const f = rows[i].querySelector('input[type=file]');
                const a = rows[i].querySelector('.purchase-line-amount');
                if (!f || !f.files || !f.files[0]) {
                    showCenterNotice({ variant: 'warning', title: 'File kurang', message: 'Setiap baris wajib memiliki file nota.' });
                    return;
                }
                if (!a || !(parseFloat(a.value) > 0)) {
                    showCenterNotice({ variant: 'warning', title: 'Nominal kurang', message: 'Setiap baris wajib memiliki nominal lebih dari 0.' });
                    return;
                }
            }

            const realParsed = parseFloat(hiddenInput.value) || 0;
            if (realParsed > approvedAmount + 0.01) {
                const ok = window.confirm(
                    'Total real (Rp ' + realParsed.toLocaleString('id-ID') + ') melebihi plafon (Rp ' +
                    approvedAmount.toLocaleString('id-ID') + ').\n\nPastikan kelebihan sudah disepakati dan saldo POS mencukupi. Lanjutkan?'
                );
                if (!ok) return;
            }

            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Mengupload...';
            submitBtn.disabled = true;

            const formData = new FormData(form);

            fetch('{{ route("realization.realize", $expenseRequest->id) }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                }
            })
            .then(response => {
                return response.text().then(text => {
                    let data = null;
                    try {
                        data = text ? JSON.parse(text) : null;
                    } catch (err) {
                        data = null;
                    }

                    if (!response.ok) {
                        let msg = 'Permintaan gagal (HTTP ' + response.status + ').';
                        if (data && data.message) {
                            msg = data.message;
                            if (data.errors && typeof data.errors === 'object') {
                                const first = Object.values(data.errors)[0];
                                if (Array.isArray(first) && first[0]) {
                                    msg += ' ' + first[0];
                                }
                            }
                        } else if (text && text.length < 500) {
                            msg = text;
                        }
                        throw new Error(msg);
                    }

                    if (!data) {
                        throw new Error('Respons server tidak valid (JSON).');
                    }
                    return data;
                });
            })
            .then(data => {
                if (data.success) {
                    showCenterNotice({
                        variant: 'success',
                        title: 'Realisasi berhasil',
                        message: data.message || 'Data realisasi telah disimpan.',
                        onClose: function() {
                            window.location.href = '{{ route("realization.index") }}';
                        },
                    });
                } else {
                    throw new Error(data.message || 'Permintaan tidak berhasil.');
                }
            })
            .catch(error => {
                showCenterNotice({
                    variant: 'error',
                    title: 'Realisasi tidak dapat diproses',
                    message: error.message || 'Terjadi kesalahan yang tidak diketahui.',
                });
            })
            .finally(() => {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            });
        });
    }
});
</script>
@endsection
