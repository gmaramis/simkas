@extends('layouts.dashboard')

@section('title', 'Kelola User - Simkas')
@section('page-title', 'Kelola User')

@section('content')
<div class="mx-auto max-w-6xl space-y-3">
    <div class="flex flex-wrap items-start justify-between gap-2 border-b border-gray-200 pb-3">
        <div>
            <p class="text-base font-semibold text-gray-900">Pengguna</p>
            <p class="text-xs text-gray-500">Multi-role per akun; izin hanya lewat peran.</p>
        </div>
        <a href="{{ route('admin.rbac.index') }}" class="inline-flex items-center gap-1.5 rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 shadow-sm hover:bg-gray-50">
            <i class="fas fa-user-shield text-gray-500" aria-hidden="true"></i>
            Peran &amp; hak akses
        </a>
    </div>

    @if(session('success'))
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-sm text-emerald-900">
            <i class="fas fa-check-circle mr-1.5 opacity-80" aria-hidden="true"></i>{{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-900">
            <i class="fas fa-triangle-exclamation mr-1.5 opacity-80" aria-hidden="true"></i>{{ session('error') }}
        </div>
    @endif

    <details class="group rounded-lg border border-gray-200 bg-white shadow-sm" @if($errors->any()) open @endif>
        <summary class="cursor-pointer list-none rounded-lg px-3 py-2 text-sm font-medium text-gray-800 hover:bg-gray-50 [&::-webkit-details-marker]:hidden">
            <span class="inline-flex w-full items-center justify-between gap-2">
                <span class="inline-flex items-center gap-2">
                    <i class="fas fa-user-plus text-blue-600 text-xs" aria-hidden="true"></i>
                    Tambah pengguna
                </span>
                <i class="fas fa-chevron-down text-xs text-gray-400 transition group-open:rotate-180" aria-hidden="true"></i>
            </span>
        </summary>
        <div class="border-t border-gray-100 p-3">
            <form method="POST" action="{{ route('users.store') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3 lg:gap-x-4 lg:gap-y-2">
                @csrf
                <div class="lg:col-span-1">
                    <label class="mb-0.5 block text-xs font-medium text-gray-600">Nama <span class="text-red-500">*</span></label>
                    <input name="name" value="{{ old('name') }}" required autocomplete="name" class="w-full rounded-md border border-gray-300 px-2.5 py-1.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                </div>
                <div class="lg:col-span-1">
                    <label class="mb-0.5 block text-xs font-medium text-gray-600">Email <span class="text-red-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email" class="w-full rounded-md border border-gray-300 px-2.5 py-1.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                </div>
                <div class="lg:col-span-1">
                    <label class="mb-0.5 block text-xs font-medium text-gray-600">No. HP</label>
                    <input name="phone" value="{{ old('phone') }}" autocomplete="tel" class="w-full rounded-md border border-gray-300 px-2.5 py-1.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                </div>
                <div class="lg:col-span-1">
                    <label class="mb-0.5 block text-xs font-medium text-gray-600">Password <span class="text-red-500">*</span></label>
                    <input type="password" name="password" required autocomplete="new-password" class="w-full rounded-md border border-gray-300 px-2.5 py-1.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                </div>
                <div class="sm:col-span-2 lg:col-span-2">
                    <label class="mb-0.5 block text-xs font-medium text-gray-600">Peran <span class="text-red-500">*</span></label>
                    <select name="roles[]" multiple required size="4" class="w-full max-w-xl rounded-md border border-gray-300 bg-white px-2.5 py-1.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                        @foreach($roles as $role)
                            <option value="{{ $role->name }}">{{ $role->name }}</option>
                        @endforeach
                    </select>
                    <p class="mt-0.5 text-[11px] text-gray-500">Ctrl/Cmd + klik untuk beberapa peran.</p>
                </div>
                <div class="flex items-end sm:col-span-2 lg:col-span-3">
        <button type="submit" class="inline-flex items-center gap-1.5 rounded-md bg-blue-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-blue-700">
                        <i class="fas fa-save text-xs opacity-90" aria-hidden="true"></i>
                        Simpan
                    </button>
                </div>
            </form>

            @if($errors->any())
                <div class="mt-3 rounded-md border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-900">
                    <p class="mb-1 font-medium">Periksa input:</p>
                    <ul class="list-inside list-disc space-y-0.5 text-xs">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </details>

    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <p class="border-b border-gray-100 bg-gray-50 px-3 py-2 text-xs font-semibold uppercase tracking-wide text-gray-600">Daftar pengguna ({{ $users->count() }})</p>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100 text-sm">
                <thead>
                    <tr class="text-left text-[11px] font-semibold uppercase tracking-wide text-gray-500">
                        <th class="px-3 py-2">Pengguna</th>
                        <th class="hidden px-3 py-2 sm:table-cell">HP</th>
                        <th class="px-3 py-2">Peran</th>
                        <th class="px-3 py-2 text-right">Aksi</th>
                    </tr>
                </thead>
                @foreach($users as $user)
                    <tbody class="border-t border-gray-100" x-data="{ open: false }">
                        <tr class="hover:bg-gray-50/80">
                            <td class="px-3 py-2 align-top">
                                <div class="flex items-start gap-2">
                                    @if($user->profile_photo_url)
                                        <img src="{{ $user->profile_photo_url }}" alt="" class="h-8 w-8 shrink-0 rounded-full border border-gray-200 object-cover">
                                    @else
                                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-indigo-500 to-blue-600 text-xs text-white" aria-hidden="true">
                                            <i class="fas fa-user"></i>
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <div class="truncate font-medium text-gray-900">{{ $user->name }}</div>
                                        <div class="truncate text-xs text-gray-500">{{ $user->email }}</div>
                                        @if($user->phone)
                                            <div class="text-xs text-gray-500 sm:hidden">{{ $user->phone }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="hidden px-3 py-2 align-top text-gray-600 sm:table-cell">
                                {{ $user->phone ?: '—' }}
                            </td>
                            <td class="px-3 py-2 align-top">
                                <div class="flex max-w-[14rem] flex-wrap gap-1">
                                    @forelse($user->roles as $role)
                                        <span class="inline-flex rounded-md bg-blue-50 px-1.5 py-0.5 text-[11px] font-medium text-blue-800 ring-1 ring-blue-100">
                                            {{ ucfirst(str_replace('-', ' ', $role->name)) }}
                                        </span>
                                    @empty
                                        <span class="text-xs text-gray-400">—</span>
                                    @endforelse
                                </div>
                            </td>
                            <td class="px-3 py-2 align-top text-right">
                                <div class="flex flex-wrap items-center justify-end gap-1">
                                    <button type="button" @click="open = !open" class="inline-flex items-center gap-1 rounded-md border border-gray-200 bg-white px-2 py-1 text-xs font-medium text-gray-700 hover:bg-gray-50" :aria-expanded="open">
                                        <i class="fas fa-pen text-[10px] opacity-70" aria-hidden="true"></i>
                                        Ubah
                                    </button>
                                    @if($user->id !== auth()->id())
                                        <form method="POST" action="{{ route('users.destroy', $user) }}" class="inline" onsubmit="return confirm('Hapus user ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center gap-1 rounded-md border border-red-200 bg-white px-2 py-1 text-xs font-medium text-red-700 hover:bg-red-50">
                                                <i class="fas fa-trash text-[10px] opacity-70" aria-hidden="true"></i>
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        <tr x-show="open" x-cloak class="bg-slate-50/90">
                            <td colspan="4" class="px-3 py-3">
                                <div class="grid gap-3 md:grid-cols-2">
                                    <div class="rounded-md border border-gray-200 bg-white p-3">
                                        <p class="mb-2 text-xs font-semibold text-gray-700">Data &amp; peran</p>
                                        <form method="POST" action="{{ route('users.update', $user) }}" class="space-y-2">
                                            @csrf
                                            @method('PUT')
                                            <div>
                                                <label class="mb-0.5 block text-[11px] font-medium text-gray-600">Nama</label>
                                                <input name="name" value="{{ $user->name }}" required class="w-full rounded-md border border-gray-300 px-2.5 py-1.5 text-sm">
                                            </div>
                                            <div>
                                                <label class="mb-0.5 block text-[11px] font-medium text-gray-600">Email</label>
                                                <input type="email" name="email" value="{{ $user->email }}" required class="w-full rounded-md border border-gray-300 px-2.5 py-1.5 text-sm">
                                            </div>
                                            <div>
                                                <label class="mb-0.5 block text-[11px] font-medium text-gray-600">No. HP</label>
                                                <input name="phone" value="{{ $user->phone }}" class="w-full rounded-md border border-gray-300 px-2.5 py-1.5 text-sm">
                                            </div>
                                            <div>
                                                <label class="mb-0.5 block text-[11px] font-medium text-gray-600">Peran <span class="text-red-500">*</span></label>
                                                <select name="roles[]" multiple required size="4" class="w-full rounded-md border border-gray-300 bg-white px-2.5 py-1.5 text-sm">
                                                    @foreach($roles as $role)
                                                        <option value="{{ $role->name }}" {{ $user->roles->contains('name', $role->name) ? 'selected' : '' }}>
                                                            {{ $role->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <p class="mt-0.5 text-[11px] text-gray-500">Ctrl/Cmd + klik untuk beberapa peran.</p>
                                            </div>
                                            <div class="flex justify-end pt-1">
                                                <button type="submit" class="rounded-md bg-amber-500 px-3 py-1.5 text-xs font-medium text-white hover:bg-amber-600">
                                                    Simpan data
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="rounded-md border border-gray-200 bg-white p-3">
                                        <p class="mb-2 text-xs font-semibold text-gray-700">Password</p>
                                        <form method="POST" action="{{ route('users.update-password', $user) }}" class="space-y-2">
                                            @csrf
                                            <div>
                                                <label class="mb-0.5 block text-[11px] font-medium text-gray-600">Password baru</label>
                                                <input type="password" name="password" required autocomplete="new-password" class="w-full rounded-md border border-gray-300 px-2.5 py-1.5 text-sm">
                                            </div>
                                            <div>
                                                <label class="mb-0.5 block text-[11px] font-medium text-gray-600">Konfirmasi</label>
                                                <input type="password" name="password_confirmation" required autocomplete="new-password" class="w-full rounded-md border border-gray-300 px-2.5 py-1.5 text-sm">
                                            </div>
                                            <div class="flex justify-end pt-1">
                                                <button type="submit" class="rounded-md bg-indigo-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-indigo-700">
                                                    Update password
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                @endforeach
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<style>
    [x-cloak] { display: none !important; }
</style>
@endsection
