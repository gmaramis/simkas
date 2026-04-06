@extends('layouts.dashboard')

@section('title', 'Dana Youth - Simkas')
@section('page-title', 'Dana Youth')

@section('content')
<div class="space-y-6">
    <div class="bg-gradient-to-r from-violet-600 via-purple-600 to-indigo-600 rounded-xl p-6 text-white shadow-lg">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-2xl font-bold">Dana Youth</h1>
                <p class="mt-1 text-sm text-violet-100 max-w-2xl">
                    Anggaran pemuda/remaja pada POS <strong>{{ $youthPos->name }}</strong>. Pemasukan dari jenis kolekte (disarankan: Dana Youth); pengeluaran melalui pengajuan, persetujuan, dan realisasi seperti alur POS lainnya.
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                @if($canPostYouthTransactions ?? false)
                    <button type="button" onclick="youthOpenIncomeModal()" class="inline-flex items-center justify-center rounded-lg bg-white/20 px-4 py-2.5 text-sm font-semibold text-white ring-1 ring-white/30 hover:bg-white/30 transition">
                        <i class="fas fa-plus mr-2"></i>Tambah pemasukan
                    </button>
                    <button type="button" onclick="youthOpenExpenseModal()" class="inline-flex items-center justify-center rounded-lg bg-white/15 px-4 py-2.5 text-sm font-semibold text-white ring-1 ring-white/25 hover:bg-white/25 transition">
                        <i class="fas fa-paper-plane mr-2"></i>Ajukan pengeluaran
                    </button>
                @endif
                @if(auth()->user()->hasPermissionTo('view-all-transactions') || auth()->user()->hasPermissionTo('create-transactions'))
                    <a href="{{ route('transactions.index', ['pos_id' => $youthPos->id]) }}"
                       class="inline-flex items-center justify-center rounded-lg bg-indigo-900/40 px-4 py-2.5 text-sm font-semibold text-white ring-1 ring-white/20 hover:bg-indigo-900/55 transition">
                        <i class="fas fa-list mr-2"></i>Buka halaman Transaksi (filter Youth)
                    </a>
                @endif
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Saldo Youth (POS)</p>
            <p class="mt-1 text-2xl font-bold text-gray-900">Rp {{ number_format((float) $youthPos->current_balance, 0, ',', '.') }}</p>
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

    @if(!$youthIncomeSource && auth()->user()->hasPermissionTo('manage-income-sources'))
        <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-950">
            <p class="font-medium text-amber-900">Jenis kolekte Dana Youth belum diatur</p>
            <p class="mt-1.5 text-amber-950/90">
                Tambahkan atau aktifkan jenis kolekte bernama <strong>Dana Youth</strong>, dan arahkan ke anggaran <strong>{{ \App\Services\YouthFundService::POS_NAME }}</strong> (dana pemuda), supaya pencatatan pemasukan di sini lebih rapi.
            </p>
            <a href="{{ route('income-sources.index') }}" class="mt-3 inline-flex items-center gap-2 rounded-lg bg-amber-200/80 px-3 py-2 text-sm font-medium text-amber-950 hover:bg-amber-200 transition">
                <i class="fas fa-list-alt opacity-80" aria-hidden="true"></i>Buka Jenis Kolekte
            </a>
        </div>
    @endif

    <div class="rounded-xl border border-gray-200 bg-white shadow-sm overflow-hidden">
        <div class="border-b border-gray-200 px-6 py-4 flex items-center justify-between">
            <h2 class="text-lg font-bold text-gray-900">Mutasi terbaru (Youth)</h2>
            <span class="text-xs text-gray-500">Maks. 25 entri</span>
        </div>
        @if($recentTransactions->isEmpty())
            <div class="px-6 py-12 text-center text-gray-500">
                Belum ada transaksi untuk POS Youth.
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

@if($canPostYouthTransactions ?? false)
<!-- Modal pemasukan Dana Youth -->
<div id="youthIncomeModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-md mx-4 max-h-[90vh] overflow-y-auto">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-xl font-bold text-gray-900">Tambah Pemasukan (Youth)</h3>
        </div>
        <form id="youthIncomeForm" class="p-6">
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Kolekte</label>
                    <select name="income_source_id" id="youthIncomeSourceSelect" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-violet-500 focus:border-violet-500">
                        <option value="">Pilih Jenis Kolekte</option>
                        @foreach($incomeSources as $source)
                            <option value="{{ $source->id }}">{{ $source->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Ibadah <span class="text-red-500">*</span></label>
                    <select name="ibadah_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-violet-500 focus:border-violet-500">
                        <option value="">Pilih Ibadah</option>
                        @foreach($ibadah ?? [] as $i)
                            <option value="{{ $i->id }}">{{ $i->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Transaksi</label>
                    <input type="date" name="transaction_date" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-violet-500 focus:border-violet-500" value="{{ date('Y-m-d') }}">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah</label>
                    <input type="text" name="amount" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-violet-500 focus:border-violet-500" placeholder="Contoh: 1,000,000" id="youthIncomeAmount">
                    <input type="hidden" name="amount_numeric" id="youthIncomeAmountNumeric">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Keterangan <span class="text-gray-400 text-sm">(Opsional)</span></label>
                    <textarea name="description" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-violet-500 focus:border-violet-500" rows="3"></textarea>
                </div>
            </div>
            <div class="flex justify-end space-x-3 mt-6">
                <button type="button" onclick="youthCloseModal('youthIncomeModal')" class="px-4 py-2 text-gray-600 hover:text-gray-800">Batal</button>
                <button type="submit" class="bg-violet-600 text-white px-6 py-2 rounded-lg hover:bg-violet-700 transition duration-300">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal pengeluaran Dana Youth -->
<div id="youthExpenseModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-md mx-4 max-h-[90vh] overflow-y-auto">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-xl font-bold text-gray-900">Ajukan Pengeluaran (Youth)</h3>
        </div>
        <form id="youthExpenseForm" class="p-6">
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal</label>
                    <input type="date" name="transaction_date" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-violet-500 focus:border-violet-500" value="{{ date('Y-m-d') }}">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah</label>
                    <input type="text" name="amount" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-violet-500 focus:border-violet-500" placeholder="Contoh: 500,000">
                    <input type="hidden" name="amount_numeric" value="">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Keterangan <span class="text-red-500">*</span></label>
                    <textarea name="description" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-violet-500 focus:border-violet-500" rows="3" placeholder="Ringkas keperluan pengeluaran"></textarea>
                </div>
                @if(isset($kasKecilCategories) && $kasKecilCategories->isNotEmpty())
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kategori Kas Kecil?</label>
                    <select name="kas_kecil_category_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-violet-500 focus:border-violet-500">
                        <option value="">Tidak — dari saldo POS Youth</option>
                        @foreach($kasKecilCategories as $kkCat)
                            <option value="{{ $kkCat->id }}">Ya — {{ $kkCat->name }} (akan ditolak; gunakan menu Kas Kecil)</option>
                        @endforeach
                    </select>
                </div>
                @endif
            </div>
            <div class="flex justify-end space-x-3 mt-6">
                <button type="button" onclick="youthCloseModal('youthExpenseModal')" class="px-4 py-2 text-gray-600 hover:text-gray-800">Batal</button>
                <button type="submit" class="bg-rose-600 text-white px-6 py-2 rounded-lg hover:bg-rose-700 transition duration-300">Ajukan</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection

@if($canPostYouthTransactions ?? false)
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

    window.youthCloseModal = function (id) {
        var el = document.getElementById(id);
        if (el) { el.classList.add('hidden'); el.classList.remove('flex'); }
    };
    window.youthOpenIncomeModal = function () {
        var el = document.getElementById('youthIncomeModal');
        if (el) { el.classList.remove('hidden'); el.classList.add('flex'); }
    };
    window.youthOpenExpenseModal = function () {
        var el = document.getElementById('youthExpenseModal');
        if (el) { el.classList.remove('hidden'); el.classList.add('flex'); }
    };

    document.addEventListener('DOMContentLoaded', function () {
        @if($youthIncomeSource ?? null)
        (function preselectDanaYouth() {
            var sel = document.getElementById('youthIncomeSourceSelect');
            if (!sel) return;
            var want = '{{ $youthIncomeSource->id }}';
            for (var i = 0; i < sel.options.length; i++) {
                if (sel.options[i].value === want) { sel.selectedIndex = i; break; }
            }
        })();
        @endif

        @if(($prefillOpen ?? '') === 'income')
        youthOpenIncomeModal();
        @elseif(($prefillOpen ?? '') === 'expense')
        youthOpenExpenseModal();
        @endif

        document.querySelectorAll('#youthIncomeModal input[name="amount"], #youthExpenseModal input[name="amount"]').forEach(function (input) {
            input.addEventListener('input', function () {
                this.value = formatNumberWithCommas(this.value);
                var hidden = this.parentElement.querySelector('input[name="amount_numeric"]');
                if (hidden) hidden.value = this.value.replace(/,/g, '');
            });
        });

        var incomeForm = document.getElementById('youthIncomeForm');
        if (incomeForm) {
            incomeForm.addEventListener('submit', function (e) {
                e.preventDefault();
                var numeric = document.getElementById('youthIncomeAmountNumeric').value;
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
                fetch(@json(route('youth-fund.income')), {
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
                        youthCloseModal('youthIncomeModal');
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

        var expenseForm = document.getElementById('youthExpenseForm');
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
                fetch(@json(route('youth-fund.expense')), {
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
                        youthCloseModal('youthExpenseModal');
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
