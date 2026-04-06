@extends('layouts.dashboard')

@section('title', 'Dana Sosial - Simkas')
@section('page-title', 'Dana Sosial')

@section('content')
<div class="space-y-6">
    {{-- Latar pakai inline gradient: utilitas Tailwind from-emerald/via-teal di v4 sering tidak ter-build jika bundle lama → teks putih di atas area putih --}}
    <div class="rounded-xl p-6 text-white shadow-lg ring-1 ring-black/10"
         style="background: linear-gradient(90deg, #059669 0%, #0d9488 50%, #0e7490 100%);">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-white">Dana Sosial</h1>
                <p class="mt-1.5 text-sm leading-relaxed text-white/95 max-w-2xl">
                    Anggaran sosial pada POS <strong class="font-semibold text-white">{{ $socialPos->name }}</strong>. Pemasukan dari jenis kolekte (disarankan: <strong class="font-semibold text-white">{{ \App\Services\SocialFundService::INCOME_SOURCE_NAME }}</strong>); pengeluaran melalui pengajuan, persetujuan, dan realisasi seperti alur POS lainnya.
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                @if($canPostSocialTransactions ?? false)
                    <button type="button" onclick="socialOpenIncomeModal()" class="inline-flex items-center justify-center rounded-lg px-4 py-2.5 text-sm font-semibold text-white ring-1 transition hover:brightness-110"
                        style="background: rgb(255 255 255 / 0.22); box-shadow: inset 0 0 0 1px rgb(255 255 255 / 0.28);">
                        <i class="fas fa-plus mr-2"></i>Tambah pemasukan
                    </button>
                    <button type="button" onclick="socialOpenExpenseModal()" class="inline-flex items-center justify-center rounded-lg px-4 py-2.5 text-sm font-semibold text-white ring-1 transition hover:brightness-110"
                        style="background: rgb(255 255 255 / 0.16); box-shadow: inset 0 0 0 1px rgb(255 255 255 / 0.22);">
                        <i class="fas fa-paper-plane mr-2"></i>Ajukan pengeluaran
                    </button>
                @endif
                @if(auth()->user()->hasPermissionTo('view-all-transactions') || auth()->user()->hasPermissionTo('create-transactions'))
                    <a href="{{ route('transactions.index', ['pos_id' => $socialPos->id]) }}"
                       class="inline-flex items-center justify-center rounded-lg px-4 py-2.5 text-sm font-semibold text-white ring-1 transition hover:brightness-110"
                       style="background: rgb(19 78 74 / 0.55); box-shadow: inset 0 0 0 1px rgb(255 255 255 / 0.18);">
                        <i class="fas fa-list mr-2"></i>Buka halaman Transaksi (filter Dana Sosial)
                    </a>
                @endif
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Saldo Dana Sosial (POS)</p>
            <p class="mt-1 text-2xl font-bold text-gray-900">Rp {{ number_format((float) $socialPos->current_balance, 0, ',', '.') }}</p>
        </div>
        <div class="rounded-xl border border-amber-200 bg-amber-50/80 p-5 shadow-sm">
            <p class="text-sm font-medium text-amber-900">Menunggu persetujuan</p>
            <p class="mt-1 text-2xl font-bold text-amber-900">Rp {{ number_format($pendingTotal, 0, ',', '.') }}</p>
            <p class="mt-0.5 text-xs text-amber-800">{{ $pendingExpenses->count() }} pengajuan</p>
        </div>
        <div class="rounded-xl border border-green-200 bg-green-50/80 p-5 shadow-sm">
            <p class="text-sm font-medium text-green-900">Pemasukan bulan ini</p>
            <p class="mt-1 text-2xl font-bold text-green-900">Rp {{ number_format($monthIncome, 0, ',', '.') }}</p>
        </div>
        <div class="rounded-xl border border-rose-200 bg-rose-50/80 p-5 shadow-sm">
            <p class="text-sm font-medium text-rose-900">Pengeluaran tercatat (bulan ini)</p>
            <p class="mt-1 text-2xl font-bold text-rose-900">Rp {{ number_format($monthExpense, 0, ',', '.') }}</p>
        </div>
    </div>

    @if(!$socialIncomeSource && auth()->user()->hasPermissionTo('manage-income-sources'))
        <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-950">
            <p class="font-medium text-amber-900">Jenis kolekte Dana Sosial belum diatur</p>
            <p class="mt-1.5 text-amber-950/90">
                Tambahkan atau aktifkan jenis kolekte bernama <strong>{{ \App\Services\SocialFundService::INCOME_SOURCE_NAME }}</strong>, dan arahkan ke anggaran <strong>{{ \App\Services\SocialFundService::POS_NAME }}</strong>, supaya pencatatan pemasukan di sini lebih rapi.
            </p>
            <a href="{{ route('income-sources.index') }}" class="mt-3 inline-flex items-center gap-2 rounded-lg bg-amber-200/80 px-3 py-2 text-sm font-medium text-amber-950 hover:bg-amber-200 transition">
                <i class="fas fa-list-alt opacity-80" aria-hidden="true"></i>Buka Jenis Kolekte
            </a>
        </div>
    @endif

    <div class="rounded-xl border border-gray-200 bg-white shadow-sm overflow-hidden">
        <div class="border-b border-gray-200 px-6 py-4 flex items-center justify-between">
            <h2 class="text-lg font-bold text-gray-900">Mutasi terbaru (Dana Sosial)</h2>
            <span class="text-xs text-gray-500">Maks. 25 entri</span>
        </div>
        @if($recentTransactions->isEmpty())
            <div class="px-6 py-12 text-center text-gray-500">
                Belum ada transaksi untuk POS Dana Sosial.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left font-semibold text-gray-700">Tanggal</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-700">Jenis</th>
                            <th class="px-4 py-3 text-right font-semibold text-gray-700">Jumlah</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-700">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($recentTransactions as $t)
                            <tr class="hover:bg-gray-50/80">
                                <td class="px-4 py-3 whitespace-nowrap text-gray-800">{{ $t->transaction_date->format('d M Y') }}</td>
                                <td class="px-4 py-3">
                                    @if($t->type === 'INCOME')
                                        <span class="inline-flex rounded-full bg-green-100 px-2 py-0.5 text-xs font-semibold text-green-800">Pemasukan</span>
                                    @elseif($t->type === 'EXPENSE')
                                        <span class="inline-flex rounded-full bg-red-100 px-2 py-0.5 text-xs font-semibold text-red-800">Pengeluaran</span>
                                    @else
                                        <span class="inline-flex rounded-full bg-blue-100 px-2 py-0.5 text-xs font-semibold text-blue-800">{{ $t->type }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right font-medium text-gray-900">Rp {{ number_format((float) $t->amount, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-gray-700 max-w-md truncate" title="{{ $t->description }}">{{ $t->description ?: '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

@if($canPostSocialTransactions ?? false)
<!-- Modal pemasukan Dana Sosial -->
<div id="socialIncomeModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-md mx-4 max-h-[90vh] overflow-y-auto">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-xl font-bold text-gray-900">Tambah Pemasukan (Dana Sosial)</h3>
        </div>
        <form id="socialIncomeForm" class="p-6">
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Kolekte</label>
                    <select name="income_source_id" id="socialIncomeSourceSelect" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                        <option value="">Pilih Jenis Kolekte</option>
                        @foreach($incomeSources as $source)
                            <option value="{{ $source->id }}">{{ $source->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Ibadah <span class="text-red-500">*</span></label>
                    <select name="ibadah_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                        <option value="">Pilih Ibadah</option>
                        @foreach($ibadah ?? [] as $i)
                            <option value="{{ $i->id }}">{{ $i->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Transaksi</label>
                    <input type="date" name="transaction_date" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500" value="{{ date('Y-m-d') }}">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah</label>
                    <input type="text" name="amount" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500" placeholder="Contoh: 1,000,000" id="socialIncomeAmount">
                    <input type="hidden" name="amount_numeric" id="socialIncomeAmountNumeric">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Keterangan <span class="text-gray-400 text-sm">(Opsional)</span></label>
                    <textarea name="description" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500" rows="3"></textarea>
                </div>
            </div>
            <div class="flex justify-end space-x-3 mt-6">
                <button type="button" onclick="socialCloseModal('socialIncomeModal')" class="px-4 py-2 text-gray-600 hover:text-gray-800">Batal</button>
                <button type="submit" class="bg-emerald-600 text-white px-6 py-2 rounded-lg hover:bg-emerald-700 transition duration-300">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal pengeluaran Dana Sosial -->
<div id="socialExpenseModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-md mx-4 max-h-[90vh] overflow-y-auto">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-xl font-bold text-gray-900">Ajukan Pengeluaran (Dana Sosial)</h3>
        </div>
        <form id="socialExpenseForm" class="p-6">
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal</label>
                    <input type="date" name="transaction_date" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500" value="{{ date('Y-m-d') }}">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah</label>
                    <input type="text" name="amount" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500" placeholder="Contoh: 500,000">
                    <input type="hidden" name="amount_numeric" value="">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Keterangan <span class="text-red-500">*</span></label>
                    <textarea name="description" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500" rows="3" placeholder="Ringkas keperluan pengeluaran"></textarea>
                </div>
                @if(isset($kasKecilCategories) && $kasKecilCategories->isNotEmpty())
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kategori Kas Kecil?</label>
                    <select name="kas_kecil_category_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                        <option value="">Tidak — dari saldo POS Dana Sosial</option>
                        @foreach($kasKecilCategories as $kkCat)
                            <option value="{{ $kkCat->id }}">Ya — {{ $kkCat->name }} (akan ditolak; gunakan menu Kas Kecil)</option>
                        @endforeach
                    </select>
                </div>
                @endif
            </div>
            <div class="flex justify-end space-x-3 mt-6">
                <button type="button" onclick="socialCloseModal('socialExpenseModal')" class="px-4 py-2 text-gray-600 hover:text-gray-800">Batal</button>
                <button type="submit" class="bg-rose-600 text-white px-6 py-2 rounded-lg hover:bg-rose-700 transition duration-300">Ajukan</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection

@if($canPostSocialTransactions ?? false)
@section('scripts')
<script>
(function () {
    function formatNumberWithCommas(value) {
        const numericValue = String(value).replace(/\D/g, '');
        return numericValue.replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    }

    function showToast(message, type) {
        type = type || 'info';
        if (typeof window.showToast === 'function') {
            window.showToast(message, type, 4000);
            return;
        }
        alert(message);
    }

    function parseFetchJson(text) {
        try { return text ? JSON.parse(text) : null; } catch (e) { return null; }
    }

    window.socialCloseModal = function (id) {
        var el = document.getElementById(id);
        if (el) { el.classList.add('hidden'); el.classList.remove('flex'); }
    };
    window.socialOpenIncomeModal = function () {
        var el = document.getElementById('socialIncomeModal');
        if (el) { el.classList.remove('hidden'); el.classList.add('flex'); }
    };
    window.socialOpenExpenseModal = function () {
        var el = document.getElementById('socialExpenseModal');
        if (el) { el.classList.remove('hidden'); el.classList.add('flex'); }
    };

    document.addEventListener('DOMContentLoaded', function () {
        @if($socialIncomeSource ?? null)
        (function preselectDanaSosial() {
            var sel = document.getElementById('socialIncomeSourceSelect');
            if (!sel) return;
            var want = '{{ $socialIncomeSource->id }}';
            for (var i = 0; i < sel.options.length; i++) {
                if (sel.options[i].value === want) { sel.selectedIndex = i; break; }
            }
        })();
        @endif

        @if(($prefillOpen ?? '') === 'income')
        socialOpenIncomeModal();
        @elseif(($prefillOpen ?? '') === 'expense')
        socialOpenExpenseModal();
        @endif

        document.querySelectorAll('#socialIncomeModal input[name="amount"], #socialExpenseModal input[name="amount"]').forEach(function (input) {
            input.addEventListener('input', function () {
                this.value = formatNumberWithCommas(this.value);
                var hidden = this.parentElement.querySelector('input[name="amount_numeric"]');
                if (hidden) hidden.value = this.value.replace(/,/g, '');
            });
        });

        var incomeForm = document.getElementById('socialIncomeForm');
        if (incomeForm) {
            incomeForm.addEventListener('submit', function (e) {
                e.preventDefault();
                var numeric = document.getElementById('socialIncomeAmountNumeric').value;
                if (!numeric || parseInt(numeric, 10) < 1) {
                    showToast('Jumlah harus lebih dari 0.', 'warning');
                    return;
                }
                var fd = new FormData(incomeForm);
                fd.set('amount', numeric);
                var btn = incomeForm.querySelector('button[type="submit"]');
                var ot = btn.textContent;
                btn.textContent = 'Menyimpan...';
                btn.disabled = true;
                fetch(@json(route('social-fund.income')), {
                    method: 'POST',
                    body: fd,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                    }
                }).then(function (r) {
                    return r.text().then(function (text) {
                        return { ok: r.ok, data: parseFetchJson(text) };
                    });
                }).then(function (res) {
                    if (res.ok && res.data && res.data.success) {
                        showToast(res.data.message || 'Berhasil.', 'success');
                        socialCloseModal('socialIncomeModal');
                        setTimeout(function () { window.location.reload(); }, 900);
                    } else {
                        var msg = (res.data && res.data.message) ? res.data.message : 'Gagal menyimpan.';
                        showToast(msg, 'error');
                    }
                }).catch(function () {
                    showToast('Kesalahan jaringan.', 'error');
                }).finally(function () {
                    btn.textContent = ot;
                    btn.disabled = false;
                });
            });
        }

        var expenseForm = document.getElementById('socialExpenseForm');
        if (expenseForm) {
            expenseForm.addEventListener('submit', function (e) {
                e.preventDefault();
                var hidden = expenseForm.querySelector('input[name="amount_numeric"]');
                var numeric = hidden ? hidden.value : '';
                if (!numeric || parseInt(numeric, 10) < 1) {
                    showToast('Jumlah harus lebih dari 0.', 'warning');
                    return;
                }
                var fd = new FormData(expenseForm);
                fd.set('amount', numeric);
                var btn = expenseForm.querySelector('button[type="submit"]');
                var ot = btn.textContent;
                btn.textContent = 'Mengirim...';
                btn.disabled = true;
                fetch(@json(route('social-fund.expense')), {
                    method: 'POST',
                    body: fd,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                    }
                }).then(function (r) {
                    return r.text().then(function (text) {
                        return { ok: r.ok, data: parseFetchJson(text) };
                    });
                }).then(function (res) {
                    if (res.ok && res.data && res.data.success) {
                        showToast(res.data.message || 'Berhasil.', 'success');
                        socialCloseModal('socialExpenseModal');
                        setTimeout(function () { window.location.reload(); }, 900);
                    } else {
                        var msg = (res.data && res.data.message) ? res.data.message : 'Gagal mengajukan.';
                        showToast(msg, 'error');
                    }
                }).catch(function () {
                    showToast('Kesalahan jaringan.', 'error');
                }).finally(function () {
                    btn.textContent = ot;
                    btn.disabled = false;
                });
            });
        }
    });
})();
</script>
@endsection
@endif
