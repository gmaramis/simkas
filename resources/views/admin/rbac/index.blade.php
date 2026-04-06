@extends('layouts.dashboard')

@section('title', 'Jabatan & Hak Akses')
@section('page-title', 'Jabatan & Hak Akses')

@section('content')
<div class="mx-auto max-w-2xl space-y-6 pb-8">
    <div>
        <p class="text-sm text-gray-600">Pilih jabatan, centang izin yang diperlukan, lalu simpan. Nama teknis setiap izin muncul saat Anda mengarahkan kursor ke label.</p>
    </div>

    @if(session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-900">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900">
            {{ session('error') }}
        </div>
    @endif

    @if($selectedRole)
        {{-- Jabatan: pilih & ubah nama --}}
        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
            <h2 class="text-base font-semibold text-gray-900">Jabatan</h2>

            <form method="get" action="{{ route('admin.rbac.index') }}" class="mt-4">
                <label for="role-picker" class="block text-sm font-medium text-gray-700">Pilih jabatan</label>
                <div class="mt-1 flex flex-wrap items-center gap-3">
                    <select id="role-picker" name="role"
                            class="min-w-[12rem] flex-1 rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                            onchange="this.form.submit()">
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}" @selected($selectedRole->id === $role->id)>
                                {{ $role->name }}@if($role->users_count > 0) ({{ $role->users_count }} pengguna)@endif
                            </option>
                        @endforeach
                    </select>
                    <noscript><button type="submit" class="text-sm text-blue-600 underline">Muat</button></noscript>
                </div>
            </form>

            <form method="POST" action="{{ route('admin.rbac.roles.update', $selectedRole) }}" class="mt-4 flex flex-col gap-2 sm:flex-row sm:items-end">
                @csrf
                @method('PUT')
                <div class="min-w-0 flex-1">
                    <label for="role-name" class="block text-sm font-medium text-gray-700">Nama jabatan</label>
                    <input id="role-name" type="text" name="name" value="{{ $selectedRole->name }}" required autocomplete="off"
                           class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                </div>
                <button type="submit" class="rounded-md bg-gray-100 px-4 py-2 text-sm font-medium text-gray-900 hover:bg-gray-200">
                    Simpan nama
                </button>
            </form>
        </div>

        {{-- Izin --}}
        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
            <h2 class="text-base font-semibold text-gray-900">Izin untuk jabatan ini</h2>

            @if($selectedRole->name === 'admin')
                <p class="mt-2 rounded-md bg-amber-50 px-3 py-2 text-xs text-amber-950">
                    <strong>admin</strong> di Simkas selalu punya akses penuh. Centang di bawah tetap disimpan, tetapi tidak membatasi admin.
                </p>
            @endif

            @php
                $rbacGroups = [
                    ['title' => 'Dana Youth', 'hint' => 'Koordinator pemuda: ringkas Youth, tanpa transaksi gereja penuh.', 'names' => ['manage-youth-fund-transactions', 'view-youth-fund']],
                    ['title' => 'Dana Sosial', 'hint' => 'Koordinator sosial: ringkas Dana Sosial, tanpa transaksi gereja penuh.', 'names' => ['manage-social-fund-transactions', 'view-social-fund']],
                    ['title' => 'Staf Kas Kecil', 'hint' => 'Staf kantor: kas kecil & kategori saja.', 'names' => ['access-kas-kecil', 'manage-kas-kecil-categories']],
                    ['title' => 'Transaksi & data master', 'hint' => 'Transaksi umum, POS, jenis kolekte.', 'names' => ['view-all-transactions', 'create-transactions', 'manage-pos', 'manage-income-sources']],
                    ['title' => 'Persetujuan & realisasi', 'hint' => 'Setujui pengeluaran & realisasi.', 'names' => ['approve-expenses', 'approve-expense-request', 'realize-expenses']],
                    ['title' => 'Reimbursement', 'hint' => null, 'names' => ['manage-reimbursements']],
                    ['title' => 'Laporan', 'hint' => 'Lihat & ekspor laporan.', 'names' => ['view-reports', 'export-reports']],
                    ['title' => 'Kas kecil (bendahara)', 'hint' => 'Plafon kas kecil & transfer dari persembahan.', 'names' => ['manage-kas-kecil', 'transfer-kas-kecil-from-offering']],
                    ['title' => 'Pengguna', 'hint' => null, 'names' => ['manage-users']],
                    ['title' => 'Setup & tutup buku', 'hint' => 'Setup, saldo awal, periode buku.', 'names' => ['manage-setup', 'view-setup', 'setup-initial-balance', 'manage-book-periods']],
                ];
                $allGroupedNames = [];
                foreach ($rbacGroups as $g) {
                    $allGroupedNames = array_merge($allGroupedNames, $g['names']);
                }
                $allGroupedNames = array_values(array_unique($allGroupedNames));
                $otherPermissions = $permissions->whereNotIn('name', $allGroupedNames)->sortBy(fn ($p) => permission_label($p->name))->values();
            @endphp

            <form method="POST" action="{{ route('admin.rbac.roles.sync-permissions', $selectedRole) }}" class="mt-4">
                @csrf
                <div class="space-y-5">
                    @foreach($rbacGroups as $group)
                        @php
                            $groupItems = $permissions->whereIn('name', $group['names'])->sortBy(fn ($p) => array_search($p->name, $group['names'], true))->values();
                        @endphp
                        @if($groupItems->isNotEmpty())
                            <section>
                                <h3 class="text-sm font-semibold text-gray-900">{{ $group['title'] }}</h3>
                                @if(! empty($group['hint']))
                                    <p class="mt-0.5 text-xs text-gray-500">{{ $group['hint'] }}</p>
                                @endif
                                <div class="mt-2 divide-y divide-gray-100 overflow-hidden rounded-md border border-gray-200 bg-white">
                                    @foreach($groupItems as $permission)
                                        <label class="flex cursor-pointer items-center gap-3 px-3 py-2 hover:bg-gray-50" title="{{ $permission->name }}">
                                            <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                                                   class="h-4 w-4 shrink-0 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                                                   {{ $selectedRole->permissions->contains('id', $permission->id) ? 'checked' : '' }}>
                                            <span class="text-sm leading-snug text-gray-900">{{ permission_label($permission->name) }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </section>
                        @endif
                    @endforeach
                    @if($otherPermissions->isNotEmpty())
                        <section>
                            <h3 class="text-sm font-semibold text-gray-900">Lainnya</h3>
                            <p class="mt-0.5 text-xs text-gray-500">Permission di luar daftar standar (misalnya ditambah manual).</p>
                            <div class="mt-2 max-h-72 divide-y divide-gray-100 overflow-y-auto rounded-md border border-gray-200 bg-white">
                                @foreach($otherPermissions as $permission)
                                    <label class="flex cursor-pointer items-center gap-3 px-3 py-2 hover:bg-gray-50" title="{{ $permission->name }}">
                                        <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                                               class="h-4 w-4 shrink-0 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                                               {{ $selectedRole->permissions->contains('id', $permission->id) ? 'checked' : '' }}>
                                        <span class="text-sm leading-snug text-gray-900">{{ permission_label($permission->name) }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </section>
                    @endif
                </div>
                <button type="submit" class="mt-6 rounded-md bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    Simpan izin
                </button>
            </form>
        </div>
    @else
        <p class="rounded-lg border border-gray-200 bg-white p-6 text-center text-sm text-gray-600">Belum ada jabatan. Tambahkan di bawah.</p>
    @endif

    <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
        <h2 class="text-base font-semibold text-gray-900">Tambah jabatan</h2>
        <p class="mt-1 text-xs text-gray-500">Contoh nama: <span class="font-mono text-gray-700">bendahara</span>, <span class="font-mono text-gray-700">koordinator-sosial</span></p>
        <form method="POST" action="{{ route('admin.rbac.roles.store') }}" class="mt-3 flex flex-col gap-2 sm:flex-row">
            @csrf
            <input type="text" name="name" placeholder="nama-jabatan" required
                   class="min-w-0 flex-1 rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
            <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                Tambah
            </button>
        </form>
    </div>

    <details class="group rounded-lg border border-gray-200 bg-white shadow-sm">
        <summary class="cursor-pointer list-none px-4 py-3 text-sm font-medium text-gray-700 hover:bg-gray-50 [&::-webkit-details-marker]:hidden">
            <span class="flex items-center justify-between gap-2">
                Pengaturan lanjutan (ubah nama permission teknis)
                <i class="fas fa-chevron-down text-xs text-gray-400 transition group-open:rotate-180" aria-hidden="true"></i>
            </span>
        </summary>
        <div class="border-t border-gray-200 px-4 py-4">
            <p class="text-xs text-gray-500">Hanya ubah jika Anda paham dampaknya terhadap kode aplikasi.</p>
            <div class="mt-3 max-h-56 space-y-2 overflow-y-auto">
                @foreach($permissions as $permission)
                    <form method="POST" action="{{ route('admin.rbac.permissions.update', $permission) }}"
                          class="flex flex-col gap-2 rounded-md border border-gray-100 bg-gray-50 p-2 sm:flex-row sm:items-center">
                        @csrf
                        @method('PUT')
                        <span class="shrink-0 font-mono text-xs text-gray-500 sm:w-36">{{ Str::limit($permission->name, 26) }}</span>
                        <input type="text" name="name" value="{{ $permission->name }}" required
                               class="min-w-0 flex-1 rounded border border-gray-200 px-2 py-1.5 font-mono text-xs focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                        <button type="submit" class="shrink-0 rounded bg-gray-200 px-3 py-1.5 text-xs font-medium text-gray-800 hover:bg-gray-300">Simpan</button>
                    </form>
                @endforeach
            </div>
            <form method="POST" action="{{ route('admin.rbac.permissions.store') }}" class="mt-4 flex flex-col gap-2 border-t border-gray-100 pt-4 sm:flex-row">
                @csrf
                <input type="text" name="name" placeholder="permission-baru" required
                       class="min-w-0 flex-1 rounded-md border border-gray-300 px-3 py-2 font-mono text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                <button type="submit" class="rounded-md bg-gray-800 px-4 py-2 text-sm font-medium text-white hover:bg-gray-900">Tambah permission</button>
            </form>
        </div>
    </details>
</div>
@endsection