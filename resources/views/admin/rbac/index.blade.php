@extends('layouts.dashboard')

@section('title', 'Kelola Peran & Hak Akses')
@section('page-title', 'Peran & Hak Akses')

@section('content')
<div class="space-y-6">
    <div class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 rounded-xl p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold mb-2">
                    <i class="fas fa-user-shield mr-3"></i>Kelola Peran & Hak Akses
                </h1>
                <p class="text-indigo-100">Atur jabatan pengguna dan hak akses untuk setiap jabatan.</p>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 rounded-lg p-4">
            <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-800 rounded-lg p-4">
            <i class="fas fa-exclamation-triangle mr-2"></i>{{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Peran / Jabatan -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
            <div class="p-6 border-b border-gray-200 flex items-center justify-between">
                <h2 class="text-xl font-bold text-gray-900">
                    <i class="fas fa-user-tag mr-2 text-green-600"></i>Jabatan
                </h2>
                <form method="POST" action="{{ route('admin.rbac.roles.store') }}" class="flex items-center gap-2">
                    @csrf
                    <input type="text" name="name" placeholder="Contoh: bendahara" required class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    <button type="submit" class="px-3 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition text-sm font-medium">
                        <i class="fas fa-plus mr-1"></i>Tambah
                    </button>
                </form>
            </div>

            <div class="p-6 space-y-4">
                @foreach($roles as $role)
                    <div class="border border-gray-200 rounded-xl p-4">
                        <div class="flex items-start justify-between gap-4">
                            <div class="min-w-0">
                                <div class="text-lg font-semibold text-gray-900">{{ $role->name }}</div>
                                <div class="text-sm text-gray-500">{{ $role->users_count }} pengguna</div>
                            </div>
                            <form method="POST" action="{{ route('admin.rbac.roles.update', $role) }}" class="flex items-center gap-2">
                                @csrf
                                @method('PUT')
                                <input type="text" name="name" value="{{ $role->name }}" required class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500">
                                <button type="submit" class="px-3 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition text-sm font-medium">
                                    <i class="fas fa-save mr-1"></i>Simpan
                                </button>
                            </form>
                        </div>

                        <div class="mt-4">
                            <form method="POST" action="{{ route('admin.rbac.roles.sync-permissions', $role) }}">
                                @csrf
                                <div class="text-sm font-semibold text-gray-700 mb-2">Hak akses untuk jabatan ini:</div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                                    @foreach($permissions as $permission)
                                        <label class="flex items-center gap-2 text-sm text-gray-700">
                                            <input type="checkbox"
                                                   name="permissions[]"
                                                   value="{{ $permission->id }}"
                                                   {{ $role->permissions->contains('id', $permission->id) ? 'checked' : '' }}
                                                   class="h-4 w-4 text-indigo-600 border-gray-300 rounded">
                                            <span class="truncate" title="{{ $permission->name }}">{{ permission_label($permission->name) }}</span>
                                        </label>
                                    @endforeach
                                </div>
                                <div class="mt-3 flex justify-end">
                                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition text-sm font-medium">
                                        <i class="fas fa-check mr-1"></i>Simpan Hak Akses
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Hak Akses -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
            <div class="p-6 border-b border-gray-200 flex items-center justify-between">
                <h2 class="text-xl font-bold text-gray-900">
                    <i class="fas fa-key mr-2 text-indigo-600"></i>Daftar Hak Akses
                </h2>
                <form method="POST" action="{{ route('admin.rbac.permissions.store') }}" class="flex items-center gap-2">
                    @csrf
                    <input type="text" name="name" placeholder="Contoh: kelola-transaksi" required class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    <button type="submit" class="px-3 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition text-sm font-medium">
                        <i class="fas fa-plus mr-1"></i>Tambah
                    </button>
                </form>
            </div>

            <div class="p-6">
                <div class="space-y-3">
                    @foreach($permissions as $permission)
                        <div class="flex items-center justify-between gap-4 border border-gray-200 rounded-xl p-3">
                            <div class="min-w-0">
                                <div class="font-semibold text-gray-900 truncate" title="{{ $permission->name }}">{{ permission_label($permission->name) }}</div>
                                <div class="text-xs text-gray-500">{{ $permission->name }}</div>
                            </div>
                            <form method="POST" action="{{ route('admin.rbac.permissions.update', $permission) }}" class="flex items-center gap-2">
                                @csrf
                                @method('PUT')
                                <input type="text" name="name" value="{{ $permission->name }}" required class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                <button type="submit" class="px-3 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition text-sm font-medium">
                                    <i class="fas fa-save mr-1"></i>Simpan
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-lg border border-gray-200 p-6">
        <div class="flex items-start gap-3">
            <div class="w-10 h-10 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center">
                <i class="fas fa-info-circle"></i>
            </div>
            <div>
                <div class="font-semibold text-gray-900">Catatan</div>
                <ul class="text-sm text-gray-600 mt-1 list-disc ml-5 space-y-1">
                    <li>Hak akses hanya diberikan melalui jabatan (tidak langsung ke pengguna).</li>
                    <li>Pengguna dengan jabatan <span class="font-semibold">admin</span> otomatis memiliki semua hak akses.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

