@extends('layouts.dashboard')

@section('title', 'Setup Saldo Awal')
@section('page-title', 'Setup Saldo Awal')

@section('content')
<div class="mx-auto max-w-5xl pt-1 pb-8 sm:pt-2 sm:pb-10">
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        {{-- Header --}}
        <div class="border-b border-white/10 bg-gradient-to-r from-purple-600 via-indigo-600 to-blue-600 px-5 py-5 text-white sm:px-6">
            <div class="flex items-start gap-4">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-white/20">
                    <i class="fas fa-coins text-lg" aria-hidden="true"></i>
                </div>
                <div class="min-w-0 flex-1">
                    <h1 class="text-lg font-semibold leading-tight sm:text-xl">Setup saldo awal per POS</h1>
                    <p class="mt-1 text-sm text-white/90 leading-snug">
                        Isi saldo akhir sumber Anda (misalnya Excel) per POS aktif, pilih tanggal pencatatan, lalu simpan. Sistem akan memperbarui saldo POS dan membuat transaksi pemasukan saldo awal.
                    </p>
                </div>
                @if(($initialBalanceConfigured ?? false) && ($canEditInitialBalance ?? false))
                    <div class="shrink-0">
                        @if($initialBalanceLocked ?? false)
                            <button type="button" id="unlock-initial-balance-edit"
                                    class="inline-flex items-center gap-2 rounded-lg bg-white/20 px-4 py-2 text-sm font-semibold text-white ring-1 ring-white/30 transition hover:bg-white/30">
                                <i class="fas fa-pen" aria-hidden="true"></i>
                                Ubah saldo awal
                            </button>
                        @else
                            <span class="inline-flex items-center gap-2 rounded-lg bg-amber-400/25 px-3 py-2 text-sm font-medium text-white ring-1 ring-amber-200/40">
                                <i class="fas fa-unlock" aria-hidden="true"></i>
                                Mode ubah aktif
                            </span>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <div class="space-y-5 p-5 sm:p-6">
            @if(session('success'))
                <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-900" role="status">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900" role="alert">
                    <p class="font-medium">Periksa isian berikut:</p>
                    <ul class="mt-2 list-inside list-disc space-y-1">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if($initialBalanceLocked ?? false)
                <div id="initial-balance-locked-notice" class="rounded-lg border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-900" role="status">
                    <p class="font-medium">Saldo awal sudah tercatat</p>
                    @if($canEditInitialBalance ?? false)
                        <p class="mt-1 text-blue-800/90">Kolom isian dikunci agar tidak terubah tanpa sengaja. Klik <strong>Ubah saldo awal</strong> di kanan atas untuk mengoreksi nilai.</p>
                    @else
                        <p class="mt-1 text-blue-800/90">Kolom isian hanya dapat dilihat. Untuk mengoreksi nilai, hubungi <strong>bendahara</strong> atau administrator.</p>
                    @endif
                </div>
            @endif

            <form action="{{ route('setup.store-initial-balance') }}" method="POST" id="initial-balance-form" class="space-y-6" data-locked="{{ ($initialBalanceLocked ?? false) ? '1' : '0' }}">
                @csrf

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="setup_date" class="mb-1 block text-xs font-medium uppercase tracking-wide text-gray-600">Tanggal setup</label>
                        <input type="date"
                               id="setup_date"
                               name="setup_date"
                               value="{{ old('setup_date', now()->format('Y-m-d')) }}"
                               required
                               @disabled($initialBalanceLocked ?? false)
                               class="setup-lockable w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm text-gray-900 shadow-sm focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-500/20 disabled:cursor-not-allowed disabled:bg-gray-100 disabled:text-gray-600 @error('setup_date') border-red-400 @enderror">
                        @error('setup_date')
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1.5 text-xs text-gray-500">Dipakai sebagai tanggal transaksi saldo awal.</p>
                    </div>
                    <div>
                        <label for="notes" class="mb-1 block text-xs font-medium uppercase tracking-wide text-gray-600">Catatan (opsional)</label>
                        <input type="text"
                               id="notes"
                               name="notes"
                               value="{{ old('notes') }}"
                               placeholder="Contoh: Migrasi dari Excel September 2024"
                               @disabled($initialBalanceLocked ?? false)
                               class="setup-lockable w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm text-gray-900 shadow-sm focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-500/20 disabled:cursor-not-allowed disabled:bg-gray-100 disabled:text-gray-600 @error('notes') border-red-400 @enderror">
                        @error('notes')
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <h2 class="mb-3 text-sm font-semibold text-gray-900">Rincian saldo per POS</h2>
                    <div class="overflow-x-auto rounded-lg border border-gray-200">
                        <table class="w-full min-w-[640px] border-collapse text-sm">
                            <thead>
                                <tr class="border-b border-gray-200 bg-gray-50 text-left">
                                    <th class="px-4 py-3 font-semibold text-gray-700">POS</th>
                                    <th class="hidden px-4 py-3 font-semibold text-gray-700 sm:table-cell w-[11rem]">Saldo sekarang</th>
                                    <th class="px-4 py-3 font-semibold text-gray-700 w-[12rem] sm:w-[14rem]">Saldo awal (input)</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 bg-white">
                                @forelse($pos as $posItem)
                                    <tr class="align-top hover:bg-gray-50/80">
                                        <td class="px-4 py-3">
                                            <p class="font-medium text-gray-900">{{ $posItem->name }}</p>
                                            @if($posItem->description)
                                                <p class="mt-0.5 text-xs text-gray-500 leading-snug">{{ $posItem->description }}</p>
                                            @endif
                                            <p class="mt-2 text-xs text-gray-500 sm:hidden">
                                                Sekarang:
                                                <span class="font-medium text-gray-800 tabular-nums">
                                                    @if((float) $posItem->current_balance > 0)
                                                        Rp {{ number_format((float) $posItem->current_balance, 0, ',', '.') }}
                                                    @else
                                                        —
                                                    @endif
                                                </span>
                                            </p>
                                        </td>
                                        <td class="hidden px-4 py-3 text-right tabular-nums text-gray-800 sm:table-cell">
                                            @if((float) $posItem->current_balance > 0)
                                                Rp {{ number_format((float) $posItem->current_balance, 0, ',', '.') }}
                                            @else
                                                <span class="text-gray-400">—</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3">
                                            @php
                                                $__rawBal = old('pos_balances.' . $posItem->id);
                                                if ($__rawBal === null || $__rawBal === '') {
                                                    $__rawBal = ($initialBalanceConfigured ?? false)
                                                        ? (int) round((float) $posItem->current_balance)
                                                        : 0;
                                                }
                                                $__rawBal = (int) (is_numeric($__rawBal) ? $__rawBal : 0);
                                            @endphp
                                            <label for="pos_balance_{{ $posItem->id }}" class="sr-only">Saldo awal {{ $posItem->name }} dalam rupiah</label>
                                            <input type="hidden" name="pos_balances[{{ $posItem->id }}]" class="balance-raw" id="pos_balance_raw_{{ $posItem->id }}" value="{{ $__rawBal }}">
                                            <div class="balance-field-wrap flex min-w-[10rem] overflow-hidden rounded-lg border bg-white shadow-sm focus-within:border-purple-500 focus-within:ring-2 focus-within:ring-purple-500/20 @error('pos_balances.' . $posItem->id) border-red-400 @else border-gray-300 @enderror {{ ($initialBalanceLocked ?? false) ? 'opacity-90' : '' }}">
                                                <span class="flex shrink-0 items-center border-r border-gray-200 bg-gray-50 px-3 text-sm font-medium text-gray-600" aria-hidden="true">Rp</span>
                                                <input type="text"
                                                       id="pos_balance_{{ $posItem->id }}"
                                                       data-raw-id="pos_balance_raw_{{ $posItem->id }}"
                                                       value="{{ number_format($__rawBal, 0, ',', '.') }}"
                                                       @disabled($initialBalanceLocked ?? false)
                                                       class="balance-field-display setup-lockable min-w-0 flex-1 border-0 bg-transparent py-2 pl-3 pr-3 text-sm tabular-nums text-gray-900 focus:outline-none focus:ring-0 disabled:cursor-not-allowed disabled:bg-gray-100 disabled:text-gray-600"
                                                       inputmode="numeric"
                                                       autocomplete="off">
                                            </div>
                                            @error('pos_balances.' . $posItem->id)
                                                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                                            @enderror
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-4 py-10 text-center text-gray-500">
                                            Tidak ada POS aktif. Tambahkan atau aktifkan POS di <strong>Kelola POS</strong> terlebih dahulu.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                            @if($pos->isNotEmpty())
                                <tfoot>
                                    <tr class="border-t-2 border-gray-200 bg-gray-50/90">
                                        <td colspan="2" class="px-4 py-3 text-right text-sm font-semibold text-gray-800">
                                            Total dari input
                                        </td>
                                        <td class="px-4 py-3 text-sm font-semibold text-gray-900 tabular-nums">
                                            <span id="balance-total">Rp 0</span>
                                        </td>
                                    </tr>
                                </tfoot>
                            @endif
                        </table>
                    </div>
                    <p class="mt-2 text-xs text-gray-500">Pemisah ribuan (titik) muncul otomatis saat Anda mengetik.</p>
                </div>

                <div class="mt-2 flex flex-col-reverse gap-4 border-t border-gray-200 pt-8 sm:flex-row sm:items-center sm:justify-end sm:gap-4 sm:pt-10">
                    <a href="{{ route('dashboard') }}" class="inline-flex justify-center rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-sm transition hover:bg-gray-50 sm:mr-auto">
                        Kembali ke dashboard
                    </a>
                    <button type="submit" id="initial-balance-submit" @disabled($pos->isEmpty() || ($initialBalanceLocked ?? false))
                            class="inline-flex justify-center rounded-lg bg-purple-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-purple-700 disabled:cursor-not-allowed disabled:opacity-50">
                        {{ ($initialBalanceConfigured ?? false) ? 'Simpan perubahan saldo awal' : 'Simpan saldo awal' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
(function () {
    var form = document.getElementById('initial-balance-form');
    if (!form) return;

    var rawFields = form.querySelectorAll('.balance-raw');
    var totalEl = document.getElementById('balance-total');
    var submitBtn = document.getElementById('initial-balance-submit');
    var unlockBtn = document.getElementById('unlock-initial-balance-edit');

    function setFormLocked(locked) {
        form.setAttribute('data-locked', locked ? '1' : '0');
        form.querySelectorAll('.setup-lockable').forEach(function (el) {
            el.disabled = locked;
        });
        if (submitBtn) {
            submitBtn.disabled = locked || {{ $pos->isEmpty() ? 'true' : 'false' }};
        }
        form.querySelectorAll('.balance-field-wrap').forEach(function (wrap) {
            wrap.classList.toggle('opacity-90', locked);
        });
    }

    if (unlockBtn) {
        unlockBtn.addEventListener('click', function () {
            setFormLocked(false);
            unlockBtn.replaceWith((function () {
                var span = document.createElement('span');
                span.className = 'inline-flex items-center gap-2 rounded-lg bg-amber-400/25 px-3 py-2 text-sm font-medium text-white ring-1 ring-amber-200/40';
                span.innerHTML = '<i class="fas fa-unlock" aria-hidden="true"></i> Mode ubah aktif';
                return span;
            })());
            var notice = document.getElementById('initial-balance-locked-notice');
            if (notice) {
                notice.remove();
            }
            var firstField = form.querySelector('.balance-field-display:not([disabled])');
            if (firstField) {
                firstField.focus();
            }
        });
    }

    if (form.getAttribute('data-locked') === '1') {
        setFormLocked(true);
    }

    function formatSepInt(n) {
        return new Intl.NumberFormat('id-ID').format(n);
    }

    function digitsOnlyToInt(s) {
        var digits = String(s || '').replace(/\D/g, '');
        if (digits === '') return 0;
        var n = parseInt(digits, 10);
        return isNaN(n) ? 0 : n;
    }

    function recalc() {
        var sum = 0;
        rawFields.forEach(function (h) {
            var v = parseInt(h.value, 10);
            if (!isNaN(v)) sum += v;
        });
        if (totalEl) totalEl.textContent = 'Rp ' + formatSepInt(sum);
    }

    form.querySelectorAll('.balance-field-display').forEach(function (vis) {
        vis.addEventListener('input', function () {
            var rawId = vis.getAttribute('data-raw-id');
            var hidden = rawId ? document.getElementById(rawId) : null;
            if (!hidden) return;
            var n = digitsOnlyToInt(vis.value);
            hidden.value = String(n);
            vis.value = formatSepInt(n);
            recalc();
        });
        vis.addEventListener('blur', function () {
            var rawId = vis.getAttribute('data-raw-id');
            var hidden = rawId ? document.getElementById(rawId) : null;
            if (!hidden) return;
            var n = digitsOnlyToInt(vis.value);
            hidden.value = String(n);
            vis.value = formatSepInt(n);
            recalc();
        });
        vis.addEventListener('focus', function () {
            vis.select();
        });
    });

    recalc();

    form.addEventListener('submit', function () {
        rawFields.forEach(function (h) {
            var v = parseInt(h.value, 10);
            if (isNaN(v) || v < 0) {
                h.value = '0';
            } else {
                h.value = String(v);
            }
        });
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.textContent = 'Memproses…';
        }
    });
})();
</script>
@endsection
