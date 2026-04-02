@extends('layouts.dashboard')

@section('title', 'Jenis Kolekte - Simkas')
@section('page-title', 'Jenis Kolekte')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-purple-600 via-blue-600 to-indigo-600 rounded-xl p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold mb-2">
                    <i class="fas fa-list-alt mr-3"></i>Jenis Kolekte
                </h1>
                <p class="text-purple-100">Tambah, ubah, hapus, dan aktif/nonaktif jenis kolekte (muncul di form pemasukan)</p>
            </div>
            <div class="text-right">
                <div class="text-2xl font-bold">{{ $incomeSources->total() }}</div>
                <div class="text-purple-100 text-sm">Total Jenis</div>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200">
        <div class="p-6">
            <div class="flex items-center justify-between flex-wrap gap-3">
                <h2 class="text-xl font-bold text-gray-900">Daftar Jenis Kolekte</h2>
                <div class="flex items-center gap-2">
                    <a href="{{ route('ibadah.index') }}" class="bg-teal-500 text-white px-4 py-2 rounded-lg hover:bg-teal-600 transition duration-300 flex items-center">
                        <i class="fas fa-church mr-2"></i>Jenis Ibadah
                    </a>
                    <a href="{{ route('income-sources.create') }}" class="bg-purple-500 text-white px-4 py-2 rounded-lg hover:bg-purple-600 transition duration-300 flex items-center">
                        <i class="fas fa-plus mr-2"></i>Tambah Jenis
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Income Sources List -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200">
        <div class="p-6">
            @if($incomeSources->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($incomeSources as $incomeSource)
                    <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition duration-300">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="text-lg font-semibold text-gray-900">{{ $incomeSource->name }}</h3>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($incomeSource->is_active) bg-green-100 text-green-800
                                @else bg-red-100 text-red-800 @endif">
                                @if($incomeSource->is_active)
                                    <i class="fas fa-check mr-1"></i>Aktif
                                @else
                                    <i class="fas fa-times mr-1"></i>Nonaktif
                                @endif
                            </span>
                        </div>
                        
                        @if($incomeSource->description)
                        <p class="text-gray-600 text-sm mb-3">{{ $incomeSource->description }}</p>
                        @endif

                        <div class="flex items-center justify-between text-sm text-gray-500 mb-3">
                            <span>Dibuat: {{ $incomeSource->created_at->format('d M Y') }}</span>
                            <span>Diupdate: {{ $incomeSource->updated_at->format('d M Y') }}</span>
                        </div>

                        <div class="flex space-x-2">
                            <a href="{{ route('income-sources.show', $incomeSource->id) }}" class="bg-blue-500 text-white px-3 py-1 rounded text-sm hover:bg-blue-600 transition duration-300">
                                <i class="fas fa-eye mr-1"></i>Detail
                            </a>
                            <a href="{{ route('income-sources.edit', $incomeSource->id) }}" class="bg-yellow-500 text-white px-3 py-1 rounded text-sm hover:bg-yellow-600 transition duration-300">
                                <i class="fas fa-edit mr-1"></i>Edit
                            </a>
                            <form action="{{ route('income-sources.toggle-status', $incomeSource->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="bg-{{ $incomeSource->is_active ? 'red' : 'green' }}-500 text-white px-3 py-1 rounded text-sm hover:bg-{{ $incomeSource->is_active ? 'red' : 'green' }}-600 transition duration-300">
                                    <i class="fas fa-{{ $incomeSource->is_active ? 'pause' : 'play' }} mr-1"></i>{{ $incomeSource->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                            <form action="{{ route('income-sources.destroy', $incomeSource->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus jenis kolekte ini? (Tidak bisa jika sudah dipakai di transaksi.)')">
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
                    {{ $incomeSources->links() }}
                </div>
            @else
                <div class="text-center py-12">
                    <i class="fas fa-list-alt text-6xl text-gray-400 mb-4"></i>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada jenis kolekte</h3>
                    <p class="text-gray-500 mb-4">Tambahkan jenis pertama untuk dipilih saat input pemasukan</p>
                    <a href="{{ route('income-sources.create') }}" class="bg-purple-500 text-white px-4 py-2 rounded-lg hover:bg-purple-600 transition duration-300 inline-flex items-center">
                        <i class="fas fa-plus mr-2"></i>Tambah Jenis Kolekte
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

