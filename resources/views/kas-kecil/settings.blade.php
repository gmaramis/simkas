@extends('layouts.dashboard')

@section('title', 'Pengaturan Kas Kecil')
@section('page-title', 'Pengaturan Kas Kecil')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Pengaturan Kas Kecil</h1>
            <p class="text-gray-600 text-sm mt-1">Nama, deskripsi, plafon bulanan, dan status aktif. Saldo dihitung dari transaksi, bukan di sini.</p>
        </div>
        <a href="{{ route('kas-kecil.index') }}" class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
            <i class="fas fa-arrow-left mr-2"></i>Kembali ke Kas Kecil
        </a>
    </div>

    @if(session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-900">
            <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900">
            <i class="fas fa-exclamation-triangle mr-2"></i>{{ session('error') }}
        </div>
    @endif

    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <form method="POST" action="{{ route('kas-kecil.settings.update') }}" class="space-y-6" id="kasKecilSettingsForm">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="mb-1 block text-sm font-medium text-gray-700">Nama <span class="text-red-500">*</span></label>
                <input type="text" name="name" id="name" value="{{ old('name', $kasKecil->name) }}" required maxlength="255"
                    @class([
                        'w-full rounded-lg border px-3 py-2 text-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500',
                        'border-gray-300' => !$errors->has('name'),
                        'border-red-500' => $errors->has('name'),
                    ])>
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="mb-1 block text-sm font-medium text-gray-700">Deskripsi</label>
                <textarea name="description" id="description" rows="3" maxlength="2000"
                    @class([
                        'w-full rounded-lg border px-3 py-2 text-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500',
                        'border-gray-300' => !$errors->has('description'),
                        'border-red-500' => $errors->has('description'),
                    ])>{{ old('description', $kasKecil->description) }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="monthly_budget" class="mb-1 block text-sm font-medium text-gray-700">Plafon bulanan (acuan anggaran kas kecil)</label>
                <div @class([
                    'flex overflow-hidden rounded-lg border bg-white transition-shadow focus-within:border-indigo-500 focus-within:ring-2 focus-within:ring-indigo-500/25',
                    'border-gray-300' => !$errors->has('monthly_budget') && !$errors->has('monthly_budget_numeric'),
                    'border-red-500 focus-within:border-red-500 focus-within:ring-red-500/20' => $errors->has('monthly_budget') || $errors->has('monthly_budget_numeric'),
                ])>
                    <span class="inline-flex shrink-0 select-none items-center border-r border-gray-200 bg-gray-50 px-3 text-sm font-medium text-gray-600" aria-hidden="true">
                        Rp
                    </span>
                    <input type="text" name="monthly_budget" id="monthly_budget"
                        value="{{ old('monthly_budget', ((float) $kasKecil->monthly_budget > 0) ? number_format((float) $kasKecil->monthly_budget, 0, ',', '.') : '') }}"
                        class="min-w-0 flex-1 border-0 bg-transparent py-2.5 pl-3 pr-3 text-sm text-gray-900 outline-none ring-0 placeholder:text-gray-400 focus:border-0 focus:outline-none focus:ring-0"
                        inputmode="numeric" autocomplete="off" placeholder="Masukkan nominal plafon (contoh: 3.000.000)">
                    <input type="hidden" name="monthly_budget_numeric" id="monthly_budget_numeric" value="{{ old('monthly_budget_numeric', $kasKecil->monthly_budget) }}">
                </div>
                <p class="mt-1 text-xs text-gray-500">Angka ini dipakai sebagai acuan/sisa anggaran di laporan kas kecil. Transfer uang dari Persembahan ke kas kecil dilakukan manual oleh bendahara lewat tombol transfer di halaman Kas Kecil.</p>
                @error('monthly_budget')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                @error('monthly_budget_numeric')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-start gap-3 rounded-lg border border-gray-100 bg-gray-50 p-4">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" id="is_active" value="1"
                    class="mt-1 h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                    {{ old('is_active', $kasKecil->is_active) ? 'checked' : '' }}>
                <div>
                    <label for="is_active" class="text-sm font-medium text-gray-900">Kas kecil aktif</label>
                    <p class="text-xs text-gray-600 mt-0.5">Nonaktifkan jika tidak dipakai sementara (tetap bisa diubah lagi).</p>
                </div>
            </div>

            <div class="rounded-lg border border-amber-100 bg-amber-50/80 px-4 py-3 text-xs text-amber-950">
                <strong>Saldo saat ini:</strong> Rp {{ number_format((float) $kasKecil->current_balance, 0, ',', '.') }}
                — dihitung dari transaksi. Untuk koreksi saldo gunakan penyesuaian di daftar transaksi kas kecil.
            </div>

            <div class="flex flex-wrap gap-3">
                <button type="submit" class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">
                    <i class="fas fa-save mr-2"></i>Simpan
                </button>
                <a href="{{ route('kas-kecil.index') }}" class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
(function () {
    const form = document.getElementById('kasKecilSettingsForm');
    const input = document.getElementById('monthly_budget');
    const hidden = document.getElementById('monthly_budget_numeric');
    if (!form || !input || !hidden) return;

    function digitsFromFormatted(str) {
        return String(str || '').replace(/\D/g, '');
    }

    function formatIdRupiah(digits) {
        if (!digits) return '';
        return digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function syncHidden() {
        const d = digitsFromFormatted(input.value);
        hidden.value = d === '' ? '0' : String(parseInt(d, 10));
    }

    input.addEventListener('input', function () {
        const caret = input.selectionStart;
        const oldLen = input.value.length;
        const d = digitsFromFormatted(input.value);
        input.value = formatIdRupiah(d);
        syncHidden();
        const newLen = input.value.length;
        try { input.setSelectionRange(caret + (newLen - oldLen), caret + (newLen - oldLen)); } catch (e) {}
    });

    form.addEventListener('submit', function () {
        syncHidden();
    });

    syncHidden();
})();
</script>
@endsection
