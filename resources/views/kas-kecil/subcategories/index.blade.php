@extends('layouts.dashboard')

@section('title', 'Sub-kategori Kas Kecil')
@section('page-title', 'Sub-kategori Kas Kecil')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Sub-kategori</h1>
            <p class="text-gray-600 text-sm mt-1">
                Kategori: <span class="font-semibold text-gray-900">{{ $category->name }}</span>
                @if(!$category->is_active)
                    <span class="ml-2 inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-700">Kategori Nonaktif</span>
                @endif
            </p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('kas-kecil.categories.index') }}" class="px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition font-medium">
                <i class="fas fa-arrow-left mr-2"></i>Kembali
            </a>
            <a href="{{ route('kas-kecil.categories.subcategories.create', $category) }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium">
                <i class="fas fa-plus mr-2"></i>Tambah Sub-kategori
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 rounded-lg p-4">
            <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">
                <i class="fas fa-sitemap mr-2 text-indigo-600"></i>Daftar Sub-kategori
            </h2>
        </div>

        <div class="p-6">
            @if($subcategories->count() === 0)
                <div class="text-center py-10">
                    <div class="text-gray-400 text-5xl mb-4"><i class="fas fa-sitemap"></i></div>
                    <h3 class="text-gray-800 font-semibold mb-1">Belum ada sub-kategori</h3>
                    <p class="text-sm text-gray-500 mb-6">Tambahkan sub-kategori untuk kategori ini.</p>
                    <a href="{{ route('kas-kecil.categories.subcategories.create', $category) }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                        <i class="fas fa-plus mr-2"></i>Tambah Sub-kategori
                    </a>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr class="text-left text-xs uppercase tracking-wider text-gray-500">
                                <th class="py-3 px-4">Nama</th>
                                <th class="py-3 px-4">Urutan</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 px-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($subcategories as $subcategory)
                                <tr class="hover:bg-gray-50">
                                    <td class="py-3 px-4">
                                        <div class="font-semibold text-gray-900">{{ $subcategory->name }}</div>
                                    </td>
                                    <td class="py-3 px-4 text-sm text-gray-700">{{ $subcategory->sort_order }}</td>
                                    <td class="py-3 px-4">
                                        @if($subcategory->is_active)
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
                                            <a href="{{ route('kas-kecil.categories.subcategories.edit', [$category, $subcategory]) }}" class="px-3 py-2 bg-yellow-100 text-yellow-700 rounded-lg hover:bg-yellow-200 transition text-sm">
                                                <i class="fas fa-edit mr-1"></i>Edit
                                            </a>
                                            <form method="POST" action="{{ route('kas-kecil.categories.subcategories.toggle', [$category, $subcategory]) }}" onsubmit="return confirm('Ubah status sub-kategori ini?');">
                                                @csrf
                                                <button type="submit" class="px-3 py-2 {{ $subcategory->is_active ? 'bg-red-100 text-red-700 hover:bg-red-200' : 'bg-green-100 text-green-700 hover:bg-green-200' }} rounded-lg transition text-sm">
                                                    @if($subcategory->is_active)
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

