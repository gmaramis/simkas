@extends('layouts.dashboard')

@section('title', 'Jabatan & Hak Akses')
@section('page-title', 'Jabatan & Hak Akses')

@section('content')
<div class="mx-auto max-w-2xl space-y-5 pb-8">
    {{-- Judul visual --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-800 px-6 py-8 text-white shadow-lg shadow-blue-900/20">
        <div class="absolute -right-8 -top-8 h-32 w-32 rounded-full bg-white/10 blur-2xl"></div>
        <div class="relative flex items-start gap-4">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-white/15 ring-2 ring-white/25">
                <i class="fas fa-user-shield text-xl text-blue-100" aria-hidden="true"></i>
            </div>
            <div>
                <h1 class="text-lg font-semibold tracking-tight sm:text-xl">Hak akses jabatan</h1>
                <p class="mt-1 max-w-md text-sm leading-relaxed text-blue-100/95">
                    Satu jabatan dipilih → centang izin → simpan. Semudah itu.
                </p>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900 shadow-sm">
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-100 text-emerald-600"><i class="fas fa-check" aria-hidden="true"></i></span>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900 shadow-sm">
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-red-100 text-red-600"><i class="fas fa-triangle-exclamation" aria-hidden="true"></i></span>
            {{ session('error') }}
        </div>
    @endif

    @if($selectedRole)
        <form method="get" action="{{ route('admin.rbac.index') }}" class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-md shadow-slate-200/40 ring-1 ring-slate-900/5">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Langkah 1</span>
                @if($roles->isNotEmpty())
                    <span class="rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-medium text-blue-700">
                        {{ $selectedRole->users_count }} pengguna
                    </span>
                @endif
            </div>
            <label for="role-picker" class="mt-2 block text-base font-semibold text-slate-900">Pilih jabatan</label>
            <select id="role-picker" name="role"
                    class="mt-2 w-full cursor-pointer appearance-none rounded-xl border border-slate-200 bg-slate-50/80 py-3 pl-4 pr-10 text-sm font-medium text-slate-900 transition focus:border-blue-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20"
                    style="background-image: url('data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 fill=%27none%27 viewBox=%270 0 24 24%27 stroke=%27%2364748b%27%3E%3Cpath stroke-linecap=%27round%27 stroke-linejoin=%27round%27 stroke-width=%272%27 d=%27M19 9l-7 7-7-7%27/%3E%3C/svg%3E'); background-position: right 0.75rem center; background-repeat: no-repeat; background-size: 1.25rem;"
                    onchange="this.form.submit()">
                @foreach($roles as $role)
                    <option value="{{ $role->id }}" @selected($selectedRole->id === $role->id)>
                        {{ $role->name }}
                    </option>
                @endforeach
            </select>
            <noscript><button type="submit" class="mt-2 text-sm text-blue-600 underline">Tampilkan</button></noscript>
        </form>

        {{-- Nama jabatan --}}
        <div class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-md shadow-slate-200/40 ring-1 ring-slate-900/5">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Nama jabatan</span>
            <form method="POST" action="{{ route('admin.rbac.roles.update', $selectedRole) }}" class="mt-3 flex flex-col gap-3 sm:flex-row sm:items-stretch">
                @csrf
                @method('PUT')
                <input type="text" name="name" value="{{ $selectedRole->name }}" required
                       class="min-w-0 flex-1 rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
                       autocomplete="off">
                <button type="submit" class="rounded-xl bg-slate-100 px-5 py-2.5 text-sm font-semibold text-slate-800 transition hover:bg-slate-200">
                    Simpan nama
                </button>
            </form>
        </div>

        {{-- Izin --}}
        <div class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-md shadow-slate-200/40 ring-1 ring-slate-900/5">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Langkah 2</span>
                    <h2 class="mt-1 text-base font-semibold text-slate-900">Izin untuk jabatan ini</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Arahkan kursor ke label untuk melihat nama teknis.</p>
                </div>
            </div>

            @if($selectedRole->name === 'admin')
                <div class="mt-4 flex gap-3 rounded-xl bg-amber-50/90 px-4 py-3 text-xs leading-relaxed text-amber-950 ring-1 ring-amber-200/80">
                    <i class="fas fa-lightbulb mt-0.5 text-amber-600" aria-hidden="true"></i>
                    <p>Jabatan <strong>admin</strong> di Simkas selalu boleh semua hal. Centang di bawah tetap disimpan di basis data, tapi tidak membatasi admin.</p>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.rbac.roles.sync-permissions', $selectedRole) }}" class="mt-5">
                @csrf
                <div class="grid gap-2 sm:grid-cols-1">
                    @foreach($permissions as $permission)
                        <label class="group flex cursor-pointer items-center gap-3 rounded-xl border border-slate-100 bg-slate-50/50 px-3 py-3 transition hover:border-blue-200/80 hover:bg-white hover:shadow-sm"
                               title="{{ $permission->name }}">
                            <input type="checkbox"
                                   name="permissions[]"
                                   value="{{ $permission->id }}"
                                   {{ $selectedRole->permissions->contains('id', $permission->id) ? 'checked' : '' }}
                                   class="h-4 w-4 shrink-0 rounded border-slate-300 text-blue-600 focus:ring-blue-500/40">
                            <span class="text-sm font-medium text-slate-800">{{ permission_label($permission->name) }}</span>
                        </label>
                    @endforeach
                </div>
                <button type="submit"
                        class="mt-6 w-full rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 py-3.5 text-sm font-semibold text-white shadow-lg shadow-blue-600/25 transition hover:from-blue-700 hover:to-indigo-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto sm:px-8">
                    Simpan semua izin
                </button>
            </form>
        </div>
    @else
        <p class="rounded-xl border border-slate-200 bg-white p-6 text-center text-sm text-slate-600">Belum ada jabatan. Tambah di bawah.</p>
    @endif

    {{-- Tambah jabatan --}}
    <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50/80 p-5">
        <h3 class="text-sm font-semibold text-slate-800">Jabatan baru</h3>
        <p class="mt-1 text-xs text-slate-500">Gunakan huruf kecil dan tanda hubung, misalnya <span class="font-mono text-slate-700">bendahara</span> atau <span class="font-mono text-slate-700">sekretariat</span>.</p>
        <form method="POST" action="{{ route('admin.rbac.roles.store') }}" class="mt-3 flex flex-col gap-2 sm:flex-row">
            @csrf
            <input type="text" name="name" placeholder="nama-jabatan" required
                   class="min-w-0 flex-1 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
            <button type="submit" class="rounded-xl border-2 border-blue-600 bg-white px-5 py-2.5 text-sm font-semibold text-blue-700 hover:bg-blue-50">
                Tambah
            </button>
        </form>
    </div>

    <details class="group rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-900/5">
        <summary class="cursor-pointer list-none rounded-2xl px-5 py-4 text-sm font-medium text-slate-600 transition hover:bg-slate-50 [&::-webkit-details-marker]:hidden">
            <span class="flex items-center justify-between gap-2">
                <span>Pengaturan lanjutan (programmer)</span>
                <i class="fas fa-chevron-down text-xs text-slate-400 transition group-open:rotate-180" aria-hidden="true"></i>
            </span>
        </summary>
        <div class="border-t border-slate-100 px-5 py-4">
            <p class="text-xs text-slate-500">Ubah nama permission teknis hanya jika Anda mengerti dampaknya ke kode.</p>
            <div class="mt-3 max-h-56 space-y-2 overflow-y-auto pr-1">
                @foreach($permissions as $permission)
                    <form method="POST" action="{{ route('admin.rbac.permissions.update', $permission) }}"
                          class="flex flex-col gap-2 rounded-lg border border-slate-100 bg-slate-50 p-3 sm:flex-row sm:items-center">
                        @csrf
                        @method('PUT')
                        <span class="shrink-0 font-mono text-xs text-slate-500 sm:w-40">{{ Str::limit($permission->name, 28) }}</span>
                        <input type="text" name="name" value="{{ $permission->name }}" required
                               class="min-w-0 flex-1 rounded-lg border border-slate-200 px-2 py-1.5 font-mono text-xs focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500/30">
                        <button type="submit" class="shrink-0 rounded-lg bg-slate-200 px-3 py-1.5 text-xs font-medium text-slate-800 hover:bg-slate-300">Simpan</button>
                    </form>
                @endforeach
            </div>
            <form method="POST" action="{{ route('admin.rbac.permissions.store') }}" class="mt-4 flex flex-col gap-2 border-t border-slate-100 pt-4 sm:flex-row">
                @csrf
                <input type="text" name="name" placeholder="permission-baru" required
                       class="min-w-0 flex-1 rounded-xl border border-slate-200 px-3 py-2 font-mono text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                <button type="submit" class="rounded-xl bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-900">Tambah permission</button>
            </form>
        </div>
    </details>
</div>
@endsection
