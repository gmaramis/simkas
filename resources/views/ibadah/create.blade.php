@extends('layouts.dashboard')

@section('title', 'Tambah Jenis Ibadah - Simkas')
@section('page-title', 'Tambah Jenis Ibadah')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-teal-600 via-cyan-600 to-blue-600 rounded-xl p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold mb-2">
                    <i class="fas fa-plus mr-3"></i>Tambah Jenis Ibadah
                </h1>
                <p class="text-teal-100">Tambahkan jenis ibadah baru (mis: Malam, Siang, dll.)</p>
            </div>
            <a href="{{ route('ibadah.index') }}" class="bg-white/20 text-white px-4 py-2 rounded-lg hover:bg-white/30 transition duration-300 flex items-center">
                <i class="fas fa-arrow-left mr-2"></i>Kembali
            </a>
        </div>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200">
        <div class="p-6">
            <form action="{{ route('ibadah.store') }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-church mr-2"></i>Nama Jenis Ibadah
                        </label>
                        <input type="text" name="name" value="{{ old('name') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 @error('name') border-red-500 @enderror"
                               placeholder="Contoh: Malam, Siang" required>
                        @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-sort mr-2"></i>Urutan Tampilan
                        </label>
                        <input type="number" name="sort_order" value="{{ old('sort_order') }}" min="0"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 @error('sort_order') border-red-500 @enderror"
                               placeholder="0 = otomatis di akhir">
                        @error('sort_order')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-xs text-gray-500 mt-1">Kosongkan untuk menempatkan di akhir daftar</p>
                    </div>

                    <div class="md:col-span-2">
                        <div class="flex items-center">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                                   class="h-4 w-4 text-teal-600 focus:ring-teal-500 border-gray-300 rounded">
                            <label class="ml-2 block text-sm text-gray-700">
                                <i class="fas fa-check-circle mr-1"></i>Aktifkan jenis ibadah ini
                            </label>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Jenis ibadah yang tidak aktif tidak akan muncul di form pemasukan</p>
                    </div>
                </div>

                <div class="flex items-center justify-end space-x-4 mt-8">
                    <a href="{{ route('ibadah.index') }}" class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600 transition duration-300">
                        <i class="fas fa-times mr-2"></i>Batal
                    </a>
                    <button type="submit" class="bg-teal-500 text-white px-6 py-2 rounded-lg hover:bg-teal-600 transition duration-300">
                        <i class="fas fa-save mr-2"></i>Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
