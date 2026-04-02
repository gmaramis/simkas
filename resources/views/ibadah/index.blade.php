@extends('layouts.dashboard')

@section('title', 'Jenis Ibadah - Simkas')
@section('page-title', 'Jenis Ibadah')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-teal-600 via-cyan-600 to-blue-600 rounded-xl p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold mb-2">
                    <i class="fas fa-church mr-3"></i>Jenis Ibadah
                </h1>
                <p class="text-teal-100">Kelola jenis ibadah (Pagi, Sore, dll.) untuk pemilihan di form pemasukan</p>
            </div>
            <div class="text-right">
                <div class="text-2xl font-bold">{{ $ibadah->total() }}</div>
                <div class="text-teal-100 text-sm">Total Jenis</div>
            </div>
        </div>
    </div>

    @if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg">
        <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">
        <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
    </div>
    @endif

    <!-- Action Buttons -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200">
        <div class="p-6">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-bold text-gray-900">Daftar Jenis Ibadah</h2>
                <div class="flex items-center gap-2">
                    <a href="{{ route('income-sources.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition duration-300 flex items-center">
                        <i class="fas fa-arrow-left mr-2"></i>Jenis Kolekte
                    </a>
                    <a href="{{ route('ibadah.create') }}" class="bg-teal-500 text-white px-4 py-2 rounded-lg hover:bg-teal-600 transition duration-300 flex items-center">
                        <i class="fas fa-plus mr-2"></i>Tambah Jenis Ibadah
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Ibadah List -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200">
        <div class="p-6">
            @if($ibadah->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($ibadah as $item)
                    <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition duration-300">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="text-lg font-semibold text-gray-900">{{ $item->name }}</h3>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($item->is_active) bg-green-100 text-green-800
                                @else bg-red-100 text-red-800 @endif">
                                @if($item->is_active)
                                    <i class="fas fa-check mr-1"></i>Aktif
                                @else
                                    <i class="fas fa-times mr-1"></i>Nonaktif
                                @endif
                            </span>
                        </div>

                        <div class="flex items-center justify-between text-sm text-gray-500 mb-3">
                            <span>Urutan: {{ $item->sort_order }}</span>
                            <span>Diupdate: {{ $item->updated_at->format('d M Y') }}</span>
                        </div>

                        <div class="flex space-x-2">
                            <a href="{{ route('ibadah.edit', $item->id) }}" class="bg-yellow-500 text-white px-3 py-1 rounded text-sm hover:bg-yellow-600 transition duration-300">
                                <i class="fas fa-edit mr-1"></i>Edit
                            </a>
                            <form action="{{ route('ibadah.toggle-status', $item->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="{{ $item->is_active ? 'bg-red-500 hover:bg-red-600' : 'bg-green-500 hover:bg-green-600' }} text-white px-3 py-1 rounded text-sm transition duration-300">
                                    <i class="fas fa-{{ $item->is_active ? 'pause' : 'play' }} mr-1"></i>{{ $item->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                            <form action="{{ route('ibadah.destroy', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus jenis ibadah ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600 transition duration-300">
                                    <i class="fas fa-trash mr-1"></i>Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-6">
                    {{ $ibadah->links() }}
                </div>
            @else
                <div class="text-center py-12">
                    <i class="fas fa-church text-6xl text-gray-400 mb-4"></i>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada jenis ibadah</h3>
                    <p class="text-gray-500 mb-4">Mulai dengan menambahkan jenis ibadah pertama (mis: Pagi, Sore)</p>
                    <a href="{{ route('ibadah.create') }}" class="bg-teal-500 text-white px-4 py-2 rounded-lg hover:bg-teal-600 transition duration-300 inline-flex items-center">
                        <i class="fas fa-plus mr-2"></i>Tambah Jenis Ibadah
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
