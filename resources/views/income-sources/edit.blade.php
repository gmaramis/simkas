@extends('layouts.dashboard')

@section('title', 'Edit Jenis Kolekte - Simkas')
@section('page-title', 'Edit Jenis Kolekte')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-purple-600 via-blue-600 to-indigo-600 rounded-xl p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold mb-2">
                    <i class="fas fa-edit mr-3"></i>Edit Jenis Kolekte
                </h1>
                <p class="text-purple-100">{{ $incomeSource->name }}</p>
            </div>
            <a href="{{ route('income-sources.index') }}" class="bg-white/20 text-white px-4 py-2 rounded-lg hover:bg-white/30 transition duration-300 flex items-center">
                <i class="fas fa-arrow-left mr-2"></i>Kembali
            </a>
        </div>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200">
        <div class="p-6">
            <form action="{{ route('income-sources.update', $incomeSource->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-tag mr-2"></i>Nama Jenis Kolekte
                        </label>
                        <input type="text" name="name" value="{{ old('name', $incomeSource->name) }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 @error('name') border-red-500 @enderror" 
                               placeholder="Contoh: Ibadah Raya Minggu" required>
                        @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-align-left mr-2"></i>Deskripsi (Opsional)
                        </label>
                        <textarea name="description" rows="3" 
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 @error('description') border-red-500 @enderror" 
                                  placeholder="Deskripsi singkat (opsional)...">{{ old('description', $incomeSource->description) }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-coins mr-2"></i>POS Default (Opsional)
                        </label>
                        <select name="default_pos_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                            <option value="">— Pilih di form pemasukan —</option>
                            @foreach($pos ?? [] as $p)
                                <option value="{{ $p->id }}" {{ old('default_pos_id', $incomeSource->default_pos_id) == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                            @endforeach
                        </select>
                        <p class="text-xs text-gray-500 mt-1">Pilihan awal di form Tambah Pemasukan; saat input, POS bisa diubah.</p>
                    </div>

                    <div class="md:col-span-2">
                        <div class="flex items-center">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $incomeSource->is_active) ? 'checked' : '' }} 
                                   class="h-4 w-4 text-purple-600 focus:ring-purple-500 border-gray-300 rounded">
                            <label class="ml-2 block text-sm text-gray-700">
                                <i class="fas fa-check-circle mr-1"></i>Aktifkan (tampil di form pemasukan)
                            </label>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Yang nonaktif disembunyikan dari dropdown jenis kolekte</p>
                    </div>
                </div>

                <div class="flex items-center justify-end space-x-4 mt-8">
                    <a href="{{ route('income-sources.index') }}" class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600 transition duration-300">
                        <i class="fas fa-times mr-2"></i>Batal
                    </a>
                    <button type="submit" class="bg-purple-500 text-white px-6 py-2 rounded-lg hover:bg-purple-600 transition duration-300">
                        <i class="fas fa-save mr-2"></i>Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

