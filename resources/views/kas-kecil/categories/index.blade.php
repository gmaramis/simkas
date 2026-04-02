@extends('layouts.dashboard')

@section('title', 'Kategori Kas Kecil')
@section('page-title', 'Kategori Kas Kecil')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Kategori Kas Kecil</h1>
            <p class="text-gray-600 text-sm mt-1">Kelola kategori untuk transaksi pengeluaran kas kecil.</p>
        </div>
        <a href="{{ route('kas-kecil.categories.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium">
            <i class="fas fa-plus mr-2"></i>Tambah Kategori
        </a>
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

    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
        <div class="p-6 border-b border-gray-200 flex items-center justify-between">
            <h2 class="text-lg font-semibold text-gray-900">
                <i class="fas fa-tags mr-2 text-indigo-600"></i>Daftar Kategori
            </h2>
            <a href="{{ route('kas-kecil.index') }}" class="text-sm text-gray-600 hover:text-gray-900">
                <i class="fas fa-arrow-left mr-1"></i>Kembali ke Kas Kecil
            </a>
        </div>

        <div class="p-6">
            @if($categories->count() === 0)
                <div class="text-center py-10">
                    <div class="text-gray-400 text-5xl mb-4"><i class="fas fa-tags"></i></div>
                    <h3 class="text-gray-800 font-semibold mb-1">Belum ada kategori</h3>
                    <p class="text-sm text-gray-500 mb-6">Tambahkan kategori pertama untuk pengeluaran kas kecil.</p>
                    <a href="{{ route('kas-kecil.categories.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                        <i class="fas fa-plus mr-2"></i>Tambah Kategori
                    </a>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr class="text-left text-xs uppercase tracking-wider text-gray-500">
                                <th class="py-3 px-4">Nama</th>
                                <th class="py-3 px-4">Urutan</th>
                                <th class="py-3 px-4">Sub-kategori</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 px-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($categories as $category)
                                <tr class="hover:bg-gray-50">
                                    <td class="py-3 px-4">
                                        <div class="font-semibold text-gray-900">{{ $category->name }}</div>
                                    </td>
                                    <td class="py-3 px-4 text-sm text-gray-700">{{ $category->sort_order }}</td>
                                    <td class="py-3 px-4 text-sm text-gray-700">{{ $category->subcategories_count }}</td>
                                    <td class="py-3 px-4">
                                        @if($category->is_active)
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                Aktif
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-700">
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="flex justify-end gap-2">
                                            <a href="{{ route('kas-kecil.categories.subcategories.index', $category) }}" class="px-3 py-2 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition text-sm">
                                                <i class="fas fa-sitemap mr-1"></i>Sub-kategori
                                            </a>
                                            <a href="{{ route('kas-kecil.categories.edit', $category) }}" class="px-3 py-2 bg-yellow-100 text-yellow-700 rounded-lg hover:bg-yellow-200 transition text-sm">
                                                <i class="fas fa-edit mr-1"></i>Edit
                                            </a>
                                            <form method="POST" action="{{ route('kas-kecil.categories.toggle', $category) }}" onsubmit="return confirm('Ubah status kategori ini?');">
                                                @csrf
                                                <button type="submit" class="px-3 py-2 {{ $category->is_active ? 'bg-red-100 text-red-700 hover:bg-red-200' : 'bg-green-100 text-green-700 hover:bg-green-200' }} rounded-lg transition text-sm">
                                                    @if($category->is_active)
                                                        <i class="fas fa-ban mr-1"></i>Nonaktifkan
                                                    @else
                                                        <i class="fas fa-check mr-1"></i>Aktifkan
                                                    @endif
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

