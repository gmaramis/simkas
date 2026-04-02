@extends('layouts.dashboard')

@section('title', 'Tambah Transaksi Kas Kecil')

@section('content')
@php
    /** @var \Illuminate\Support\Collection $cats */
    $cats = collect($categories ?? []);
@endphp
<div class="max-w-4xl mx-auto">
    <!-- Header -->
    <div class="mb-6">
        <div class="flex items-center justify-between mb-2">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Tambah Transaksi Kas Kecil</h1>
                <p class="text-gray-600 mt-1">Catat pengeluaran kas kecil</p>
            </div>
            <a href="{{ route('kas-kecil.index') }}" class="inline-flex items-center px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali
            </a>
        </div>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
        <form method="POST" action="{{ route('kas-kecil.store') }}" enctype="multipart/form-data" id="transactionForm">
            @csrf
            
            <!-- Info: Kas kecil hanya untuk pengeluaran -->
            <div class="p-6 border-b border-gray-200 bg-blue-50">
                <div class="flex items-center gap-3">
                    <div class="bg-blue-500 rounded-lg p-3">
                        <i class="fas fa-info-circle text-white text-xl"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-1">Transaksi Pengeluaran Kas Kecil</h4>
                        <p class="text-sm text-gray-600">Kas kecil hanya untuk mencatat pengeluaran. Penambahan saldo hanya melalui transfer dari persembahan.</p>
                    </div>
                </div>
                <input type="hidden" name="type" value="debit">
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
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <span class="text-gray-500 font-medium">Rp</span>
                            </div>
                            <input type="text" 
                                   name="amount" 
                                   id="amount"
                                   required 
                                   placeholder="0"
                                   class="pl-12 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 text-gray-900 font-medium"
                                   value="{{ old('amount') }}">
                            <input type="hidden" name="amount_numeric" id="amountNumeric">
                        </div>
                        @error('amount')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Date -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-calendar mr-2 text-blue-600"></i>
                            Tanggal Transaksi <span class="text-red-500">*</span>
                        </label>
                        <input type="date" 
                               name="transaction_date" 
                               value="{{ old('transaction_date', now()->format('Y-m-d')) }}"
                               required
                               min="{{ now()->startOfMonth()->format('Y-m-d') }}"
                               max="{{ now()->endOfMonth()->format('Y-m-d') }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 text-gray-900">
                        <p class="text-xs text-gray-500 mt-1">
                            <i class="fas fa-info-circle mr-1"></i>
                            Hanya bisa menambahkan transaksi untuk bulan berjalan ({{ now()->format('F Y') }})
                        </p>
                        @error('transaction_date')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-file-text mr-2 text-purple-600"></i>
                        Deskripsi <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="description" 
                           value="{{ old('description') }}"
                           required
                           placeholder="Contoh: Pembelian ATK untuk kantor"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 text-gray-900"
                           value="{{ old('description') }}">
                    @error('description')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Transaction Category -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-tag mr-2 text-indigo-600"></i>
                        Jenis Transaksi <span class="text-red-500">*</span>
                    </label>
                    <select name="transaction_type" 
                            id="transactionType"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 text-gray-900 bg-white">
                        <option value="">Pilih Kategori</option>
                        <option value="expense" {{ old('transaction_type') == 'expense' ? 'selected' : '' }}>Pengeluaran</option>
                        <option value="reimbursement" {{ old('transaction_type') == 'reimbursement' ? 'selected' : '' }}>Reimbursement</option>
                        <option value="adjustment" {{ old('transaction_type') == 'adjustment' ? 'selected' : '' }}>Penyesuaian</option>
                    </select>
                    @error('transaction_type')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Kategori & Sub-kategori Pengeluaran (wajib untuk expense) -->
                <div id="expenseCategorySection" class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-tags mr-2 text-purple-600"></i>
                            Kategori Pengeluaran <span class="text-red-500">*</span>
                        </label>
                        <select name="kas_kecil_category_id"
                                id="kasKecilCategoryId"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 text-gray-900 bg-white">
                            <option value="">Pilih Kategori</option>
                            @foreach($cats as $cat)
                                <option value="{{ $cat->id }}" {{ (string) old('kas_kecil_category_id') === (string) $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('kas_kecil_category_id')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-xs text-gray-500 mt-1">
                            Tidak menemukan kategori? <a href="{{ route('kas-kecil.categories.index') }}" class="text-indigo-600 hover:text-indigo-800">Kelola kategori kas kecil</a>.
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-sitemap mr-2 text-indigo-600"></i>
                            Sub-kategori <span class="text-red-500">*</span>
                        </label>
                        <select name="kas_kecil_subcategory_id"
                                id="kasKecilSubcategoryId"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 text-gray-900 bg-white">
                            <option value="">Pilih Sub-kategori</option>
                        </select>
                        @error('kas_kecil_subcategory_id')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div id="deferRealizationWrap" class="rounded-lg border border-violet-200 bg-violet-50/80 p-4 hidden">
                        <label class="flex items-start gap-3 cursor-pointer">
                            <input type="checkbox"
                                   name="defer_realization"
                                   id="deferRealization"
                                   value="1"
                                   class="mt-1 rounded border-violet-300 text-violet-600 focus:ring-violet-500"
                                   {{ old('defer_realization') ? 'checked' : '' }}>
                            <span>
                                <span class="font-semibold text-gray-900">Catat plafon dulu — realisasi nominal &amp; nota nanti</span>
                                <span class="block text-sm text-gray-600 mt-0.5">Saldo dipotong sesuai jumlah di atas (plafon). Setelah belanja selesai, buka <strong>Realisasi</strong> di daftar transaksi untuk menyesuaikan nominal sesuai nota dan mengunggah bukti.</span>
                            </span>
                        </label>
                    </div>
                </div>

                <!-- Notes -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-sticky-note mr-2 text-yellow-600"></i>
                        Catatan <span class="text-gray-400 text-xs font-normal">(Opsional)</span>
                    </label>
                    <textarea name="notes" 
                              rows="3"
                              placeholder="Tambahkan catatan tambahan jika diperlukan"
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 text-gray-900 resize-none">{{ old('notes') }}</textarea>
                    @error('notes')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Receipt Upload -->
                <div id="receiptUploadSection">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-file-upload mr-2 text-blue-600"></i>
                        Bukti Transaksi <span id="receiptOptionalLabel" class="text-gray-400 text-xs font-normal">(Opsional)</span>
                    </label>
                    <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-purple-400 transition">
                        <div class="space-y-1 text-center">
                            <i class="fas fa-cloud-upload-alt text-gray-400 text-4xl"></i>
                            <div class="flex text-sm text-gray-600">
                                <label for="receipt" class="relative cursor-pointer bg-white rounded-md font-medium text-purple-600 hover:text-purple-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-purple-500">
                                    <span>Upload file</span>
                                    <input id="receipt" name="receipt" type="file" accept="image/*,.pdf" class="sr-only">
                                </label>
                                <p class="pl-1">atau drag and drop</p>
                            </div>
                            <p class="text-xs text-gray-500">PNG, JPG, PDF (Max: 2MB)</p>
                        </div>
                    </div>
                    @error('receipt')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Footer Actions -->
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-between items-center">
                <a href="{{ route('kas-kecil.index') }}" class="px-6 py-2.5 text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition font-medium">
                    <i class="fas fa-times mr-2"></i>Batal
                </a>
                <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-purple-600 to-indigo-600 text-white rounded-lg hover:from-purple-700 hover:to-indigo-700 transition font-medium shadow-lg">
                    <i class="fas fa-save mr-2"></i>Simpan Transaksi
                </button>
            </div>
        </form>
    </div>
</div>

<style>
    input[type="text"]:focus,
    input[type="date"]:focus,
    select:focus,
    textarea:focus {
        outline: none;
    }
</style>

<script>
// Format number with thousand separators
function formatCurrency(value) {
    const numericValue = value.toString().replace(/\D/g, '');
    if (!numericValue) return '';
    return numericValue.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

// Parse formatted currency to numeric
function parseCurrency(value) {
    return parseFloat(value.toString().replace(/\./g, '')) || 0;
}

document.addEventListener('DOMContentLoaded', function() {
    const amountInput = document.getElementById('amount');
    const amountNumeric = document.getElementById('amountNumeric');
    const form = document.getElementById('transactionForm');

    const transactionType = document.getElementById('transactionType');
    const expenseCategorySection = document.getElementById('expenseCategorySection');
    const categorySelect = document.getElementById('kasKecilCategoryId');
    const subcategorySelect = document.getElementById('kasKecilSubcategoryId');
    const categoriesData = @json($categoriesData ?? []);
    const oldSubcategoryId = @json(old('kas_kecil_subcategory_id'));
    const deferRealizationWrap = document.getElementById('deferRealizationWrap');
    const deferRealizationCheckbox = document.getElementById('deferRealization');
    const receiptOptionalLabel = document.getElementById('receiptOptionalLabel');

    function syncDeferRealizationUi() {
        const isExpense = transactionType && transactionType.value === 'expense';
        if (deferRealizationWrap) {
            deferRealizationWrap.classList.toggle('hidden', !isExpense);
        }
        if (!isExpense && deferRealizationCheckbox) {
            deferRealizationCheckbox.checked = false;
        }
        const deferOn = !!(deferRealizationCheckbox && deferRealizationCheckbox.checked);
        if (receiptOptionalLabel) {
            if (isExpense && deferOn) {
                receiptOptionalLabel.textContent = '(Diunggah nanti saat realisasi)';
            } else {
                receiptOptionalLabel.textContent = '(Opsional)';
            }
        }
    }

    if (deferRealizationCheckbox) {
        deferRealizationCheckbox.addEventListener('change', syncDeferRealizationUi);
    }
    
    // Handle amount input formatting
    if (amountInput) {
        amountInput.addEventListener('input', function(e) {
            const formatted = formatCurrency(this.value);
            this.value = formatted;
            if (amountNumeric) {
                amountNumeric.value = parseCurrency(formatted);
            }
        });
    }

    // Form validation
    if (form) {
        form.addEventListener('submit', function(e) {
            // Ensure amount_numeric is set
            if (amountInput && amountNumeric) {
                const numericValue = parseCurrency(amountInput.value);
                if (numericValue <= 0) {
                    e.preventDefault();
                    alert('Jumlah harus lebih dari 0');
                    return false;
                }
                amountNumeric.value = numericValue;
            }
        });
    }

    function setExpenseFieldsEnabled(isExpense) {
        if (!expenseCategorySection) return;

        // tampil/sembunyi section
        expenseCategorySection.style.display = isExpense ? '' : 'none';

        if (categorySelect) {
            categorySelect.required = isExpense;
            if (!isExpense) categorySelect.value = '';
        }
        if (subcategorySelect) {
            subcategorySelect.required = isExpense;
            if (!isExpense) subcategorySelect.value = '';
        }
        syncDeferRealizationUi();
    }

    function populateSubcategories() {
        if (!categorySelect || !subcategorySelect) return;

        const selectedCategoryId = categorySelect.value;
        const category = categoriesData.find(c => String(c.id) === String(selectedCategoryId));
        const subs = category ? category.subcategories : [];

        // reset options
        subcategorySelect.innerHTML = '<option value=\"\">Pilih Sub-kategori</option>';

        subs.forEach(s => {
            const opt = document.createElement('option');
            opt.value = s.id;
            opt.textContent = s.name;
            subcategorySelect.appendChild(opt);
        });

        // restore old selection (mis. setelah validation error)
        if (oldSubcategoryId) {
            subcategorySelect.value = String(oldSubcategoryId);
        }
    }

    if (transactionType) {
        transactionType.addEventListener('change', function() {
            const isExpense = this.value === 'expense';
            setExpenseFieldsEnabled(isExpense);
            if (isExpense) {
                populateSubcategories();
            }
        });
    }

    if (categorySelect) {
        categorySelect.addEventListener('change', function() {
            populateSubcategories();
        });
    }

    // initial state
    const initialIsExpense = transactionType && transactionType.value === 'expense';
    setExpenseFieldsEnabled(!!initialIsExpense);
    if (initialIsExpense) {
        populateSubcategories();
    }
    syncDeferRealizationUi();
    
    // File upload preview
    const receiptInput = document.getElementById('receipt');
    if (receiptInput) {
        receiptInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const fileName = file.name;
                const fileSize = (file.size / 1024 / 1024).toFixed(2); // MB
                
                // Update UI to show selected file
                const label = receiptInput.nextElementSibling;
                if (label) {
                    label.querySelector('span').textContent = fileName + ' (' + fileSize + ' MB)';
                }
            }
        });
    }
});
</script>
@endsection
