@extends('layouts.dashboard')

@section('title', isset($subcategory) ? 'Edit Sub-kategori' : 'Tambah Sub-kategori')
@section('page-title', 'Sub-kategori Kas Kecil')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">
                {{ isset($subcategory) ? 'Edit Sub-kategori' : 'Tambah Sub-kategori' }}
            </h1>
            <p class="text-gray-600 text-sm mt-1">
                Kategori: <span class="font-semibold text-gray-900">{{ $category->name }}</span>
            </p>
        </div>
        <a href="{{ route('kas-kecil.categories.subcategories.index', $category) }}" class="text-sm text-gray-600 hover:text-gray-900">
            <i class="fas fa-arrow-left mr-1"></i>Kembali
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
        <form method="POST" action="{{ isset($subcategory) ? route('kas-kecil.categories.subcategories.update', [$category, $subcategory]) : route('kas-kecil.categories.subcategories.store', $category) }}">
            @csrf
            @if(isset($subcategory))
                @method('PUT')
            @endif

            <div class="p-6 space-y-5">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Sub-kategori <span class="text-red-500">*</span></label>
                    <input type="text"
                           name="name"
                           value="{{ old('name', $subcategory->name ?? '') }}"
                           required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    @error('name')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Urutan</label>
                        <input type="number"
                               name="sort_order"
                               min="0"
                               value="{{ old('sort_order', $subcategory->sort_order ?? 0) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        @error('sort_order')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center">
                        <label class="inline-flex items-center mt-6">
                            <input type="checkbox" name="is_active" value="1"
                                   {{ old('is_active', $subcategory->is_active ?? true) ? 'checked' : '' }}
                                   class="h-5 w-5 text-indigo-600 border-gray-300 rounded">
                            <span class="ml-2 text-sm font-medium text-gray-700">Aktif</span>
                        </label>
                        <p class="text-xs text-gray-500 ml-4 mt-6">Jika dinonaktifkan, tidak akan muncul di form transaksi.</p>
                    </div>
                </div>
            </div>

            <div class="p-6 bg-gray-50 border-t border-gray-200 flex justify-end gap-3">
                <a href="{{ route('kas-kecil.categories.subcategories.index', $category) }}" class="px-5 py-2.5 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-semibold">
                    <i class="fas fa-save mr-2"></i>Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

