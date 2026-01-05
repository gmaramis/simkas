@extends('layouts.dashboard')

@section('title', 'Detail Sumber Pemasukan - Simkas')
@section('page-title', 'Detail Sumber Pemasukan')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-purple-600 via-blue-600 to-indigo-600 rounded-xl p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold mb-2">
                    <i class="fas fa-info-circle mr-3"></i>Detail Sumber Pemasukan
                </h1>
                <p class="text-purple-100">{{ $incomeSource->name }}</p>
            </div>
            <a href="{{ route('income-sources.index') }}" class="bg-white/20 text-white px-4 py-2 rounded-lg hover:bg-white/30 transition duration-300 flex items-center">
                <i class="fas fa-arrow-left mr-2"></i>Kembali
            </a>
        </div>
    </div>

    <!-- Income Source Details -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-2xl font-bold text-gray-900">Informasi Sumber Pemasukan</h2>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Detail</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Nama:</span>
                            <span class="font-medium">{{ $incomeSource->name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Status:</span>
                            @if($incomeSource->is_active)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-check mr-1"></i>Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    <i class="fas fa-times mr-1"></i>Nonaktif
                                </span>
                            @endif
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Dibuat:</span>
                            <span class="font-medium">{{ $incomeSource->created_at->format('d M Y H:i') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Diupdate:</span>
                            <span class="font-medium">{{ $incomeSource->updated_at->format('d M Y H:i') }}</span>
                        </div>
                    </div>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Deskripsi</h3>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        @if($incomeSource->description)
                            <p class="text-gray-700">{{ $incomeSource->description }}</p>
                        @else
                            <p class="text-gray-500 italic">Tidak ada deskripsi</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200">
        <div class="p-6">
            <h2 class="text-2xl font-bold text-gray-900 mb-4">Aksi</h2>
            <div class="flex space-x-4">
                <a href="{{ route('income-sources.edit', $incomeSource->id) }}" class="bg-yellow-500 text-white px-6 py-3 rounded-lg hover:bg-yellow-600 transition duration-300 flex items-center">
                    <i class="fas fa-edit mr-2"></i>Edit Sumber Pemasukan
                </a>
                <form action="{{ route('income-sources.toggle-status', $incomeSource->id) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-{{ $incomeSource->is_active ? 'red' : 'green' }}-500 text-white px-6 py-3 rounded-lg hover:bg-{{ $incomeSource->is_active ? 'red' : 'green' }}-600 transition duration-300 flex items-center">
                        <i class="fas fa-{{ $incomeSource->is_active ? 'pause' : 'play' }} mr-2"></i>{{ $incomeSource->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                    </button>
                </form>
                <form action="{{ route('income-sources.destroy', $incomeSource->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus sumber pemasukan ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-500 text-white px-6 py-3 rounded-lg hover:bg-red-600 transition duration-300 flex items-center">
                        <i class="fas fa-trash mr-2"></i>Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

