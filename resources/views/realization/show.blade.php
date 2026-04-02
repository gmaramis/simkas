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
                        <i class="fas fa-money-bill-wave mr-2"></i>Jumlah Real Pembelian
                    </label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm text-gray-600 mb-1">Jumlah yang diajukan</label>
                            <div class="px-3 py-2 bg-gray-100 border border-gray-300 rounded-lg text-gray-700">
                                Rp {{ number_format($expenseRequest->amount, 0, ',', '.') }}
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm text-gray-600 mb-1">Jumlah real pembelian</label>
                            <input type="text" name="real_amount" id="realAmountInput" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Masukkan jumlah real (contoh: 1,000,000)" value="{{ $expenseRequest->real_amount ? number_format($expenseRequest->real_amount, 0, ',', '.') : '' }}">
                            <input type="hidden" name="real_amount_numeric" id="realAmountNumeric">
                            <p class="text-xs text-gray-500 mt-1">Sesuai total di nota / bukti pembayaran (boleh lebih kecil atau sama dengan plafon)</p>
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

                <!-- Purchase Receipt Upload -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-file-upload mr-2"></i>Nota Pembelian
                    </label>
                    <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-blue-400 transition duration-300" id="dropZone">
                        <div class="space-y-1 text-center">
                            <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-4"></i>
                            <div class="flex text-sm text-gray-600">
                                <label for="purchase_receipt_file" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500">
                                    <span>Upload file</span>
                                    <input id="purchase_receipt_file" name="purchase_receipt_file" type="file" class="sr-only" accept=".pdf,.jpg,.jpeg,.png" required>
                                </label>
                                <p class="pl-1">atau drag and drop</p>
                            </div>
                            <p class="text-xs text-gray-500">PDF, JPG, PNG hingga 2MB</p>
                        </div>
                    </div>
                    <div id="fileInfo" class="hidden mt-2 p-3 bg-blue-50 border border-blue-200 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-file text-blue-600 mr-2"></i>
                            <span class="text-blue-800 font-medium" id="fileName"></span>
                            <button type="button" onclick="removeFile()" class="ml-auto text-blue-600 hover:text-blue-800">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                </div>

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
    const fileInput = document.getElementById('purchase_receipt_file');
    const form = document.getElementById('realizationForm');

    if (fileInput) {
        fileInput.addEventListener('change', function(e) {
            // Show file info
            const file = e.target.files[0];
            const fileName = document.getElementById('fileName');
            const fileInfo = document.getElementById('fileInfo');
            const dropZone = document.getElementById('dropZone');
            
            if (fileName && fileInfo && dropZone) {
                fileName.textContent = file.name;
                fileInfo.classList.remove('hidden');
                dropZone.classList.add('hidden');
            }
        });
    }
    
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            const realInput = document.getElementById('realAmountInput');
            const hiddenNumeric = document.getElementById('realAmountNumeric');
            if (realInput && hiddenNumeric) {
                hiddenNumeric.value = String(realInput.value || '').replace(/\D/g, '');
            }

            const fileInput = document.getElementById('purchase_receipt_file');

            if (!hiddenNumeric || !hiddenNumeric.value || parseInt(hiddenNumeric.value, 10) < 1) {
                showCenterNotice({
                    variant: 'warning',
                    title: 'Data belum lengkap',
                    message: 'Jumlah real pembelian harus lebih dari 0.',
                });
                return;
            }

            const approvedAmt = @json((float) $expenseRequest->amount);
            const realParsed = parseFloat(String(hiddenNumeric.value).replace(/\D/g, '')) || 0;
            if (realParsed > approvedAmt + 0.01) {
                const ok = window.confirm(
                    'Jumlah real (Rp ' + realParsed.toLocaleString('id-ID') + ') melebihi plafon disetujui (Rp ' +
                    approvedAmt.toLocaleString('id-ID') + ').\n\nPastikan kelebihan sudah disepakati dan saldo POS mencukupi. Lanjutkan realisasi?'
                );
                if (!ok) {
                    return;
                }
            }

            if (!fileInput.files[0]) {
                showCenterNotice({
                    variant: 'warning',
                    title: 'Data belum lengkap',
                    message: 'Harap upload nota pembelian terlebih dahulu.',
                });
                return;
            }

            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Mengupload...';
            submitBtn.disabled = true;

            const fileInfo = document.getElementById('fileInfo');
            const fileName = document.getElementById('fileName');
            if (fileInfo && fileName) {
                fileInfo.classList.add('bg-blue-100', 'border-blue-300');
                fileName.innerHTML = '<i class="fas fa-upload mr-2"></i>' + fileName.textContent + ' <span class="text-blue-600">(Sedang diupload...)</span>';
            }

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
                    } catch (e) {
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
                    const fileInfo = document.getElementById('fileInfo');
                    const fileName = document.getElementById('fileName');
                    if (fileInfo && fileName) {
                        fileInfo.classList.remove('bg-blue-100', 'border-blue-300');
                        fileInfo.classList.add('bg-green-100', 'border-green-300');
                        fileName.innerHTML = '<i class="fas fa-check mr-2 text-green-600"></i>' + fileName.textContent.replace(/\(Sedang diupload\.\.\.\)/, '') + ' <span class="text-green-600">(Berhasil!)</span>';
                    }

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
                const fileInfo = document.getElementById('fileInfo');
                const fileName = document.getElementById('fileName');
                if (fileInfo && fileName) {
                    fileInfo.classList.remove('bg-blue-100', 'border-blue-300');
                    fileInfo.classList.add('bg-red-100', 'border-red-300');
                    fileName.innerHTML = '<i class="fas fa-exclamation-triangle mr-2 text-red-600"></i>' + fileName.textContent.replace(/\(Sedang diupload\.\.\.\)/, '') + ' <span class="text-red-600">(Gagal!)</span>';
                }

                showCenterNotice({
                    variant: 'error',
                    title: 'Realisasi tidak dapat diproses',
                    message: error.message || 'Terjadi kesalahan yang tidak diketahui.',
                });
            })
            .finally(() => {
                // Reset button state
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            });
        });
    }
});

// Format number with comma delimiter
function formatNumberWithCommas(value) {
    const numericValue = value.replace(/\D/g, '');
    return numericValue.replace(/\B(?=(\d{3})+(?!\d))/g, ',');
}

// Format jumlah + sinkron ke real_amount_numeric + panel selisih (termasuk nilai awal halaman)
document.addEventListener('DOMContentLoaded', function() {
    const realAmountInput = document.getElementById('realAmountInput');
    const hiddenInput = document.getElementById('realAmountNumeric');
    const approvedAmount = @json((float) $expenseRequest->amount);
    const posName = @json($expenseRequest->pos->name);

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

    if (realAmountInput && hiddenInput) {
        const syncHidden = () => {
            const numericValue = String(realAmountInput.value || '').replace(/\D/g, '');
            hiddenInput.value = numericValue;
            updateRealizationDiffPanel();
        };
        syncHidden();
        realAmountInput.addEventListener('input', function() {
            const formattedValue = formatNumberWithCommas(this.value);
            this.value = formattedValue;
            syncHidden();
        });
        realAmountInput.addEventListener('blur', syncHidden);
    }
});

function removeFile() {
    const fileInput = document.getElementById('purchase_receipt_file');
    const fileInfo = document.getElementById('fileInfo');
    const dropZone = document.getElementById('dropZone');
    
    if (fileInput) fileInput.value = '';
    if (fileInfo) fileInfo.classList.add('hidden');
    if (dropZone) dropZone.classList.remove('hidden');
}
</script>
@endsection