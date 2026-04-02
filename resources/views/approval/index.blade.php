@extends('layouts.dashboard')

@section('title', 'Persetujuan - Simkas')
@section('page-title', 'Persetujuan')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-purple-600 via-blue-600 to-indigo-600 rounded-xl p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold mb-2">
                    <i class="fas fa-check-circle mr-3"></i>Sistem Persetujuan
                </h1>
                <p class="text-purple-100">Kelola persetujuan pengeluaran gereja</p>
            </div>
            <div class="text-right">
                <div class="text-4xl font-bold">{{ $pendingRequests->total() }}</div>
                <div class="text-purple-100">Menunggu Persetujuan</div>
                @if(request()->filled('pos_id') || request()->filled('date_from') || request()->filled('date_to'))
                    <p class="mt-1 text-xs text-purple-200/90">Menurut filter</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-gradient-to-r from-yellow-400 to-orange-500 rounded-2xl p-6 text-white shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-orange-100 text-sm font-medium">Menunggu Persetujuan</p>
                    <p class="text-3xl font-bold">{{ $pendingRequests->total() }}</p>
                </div>
                <div class="text-4xl opacity-80">
                    <i class="fas fa-clock"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-green-400 to-green-500 rounded-2xl p-6 text-white shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm font-medium">Disetujui</p>
                    <p class="text-3xl font-bold">{{ $approvedRequests->total() }}</p>
                </div>
                <div class="text-4xl opacity-80">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-red-400 to-red-500 rounded-2xl p-6 text-white shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-red-100 text-sm font-medium">Ditolak</p>
                    <p class="text-3xl font-bold">{{ $rejectedRequests->total() }}</p>
                </div>
                <div class="text-4xl opacity-80">
                    <i class="fas fa-times-circle"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="rounded-xl border border-indigo-100 bg-indigo-50/90 p-4 text-sm text-indigo-950 shadow-sm">
        <p class="font-medium text-indigo-900"><i class="fas fa-info-circle mr-2 text-indigo-600"></i>Tentang nominal yang disetujui</p>
        <p class="mt-2 leading-relaxed text-indigo-900/90">
            Jumlah yang Anda setujui bertindak sebagai <strong>plafon</strong> (saldo POS dipotong sesuai itu). Setelah pemohon belanja, mereka menyelesaikan <strong>realisasi</strong> dengan nota dan <strong>jumlah pembelian aktual</strong>.
            Jika belanja lebih murah dari plafon, selisihnya dikembalikan ke saldo POS saat realisasi.
        </p>
    </div>

    <!-- Filter -->
    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <h2 class="mb-4 text-lg font-semibold text-gray-900">
            <i class="fas fa-filter mr-2 text-indigo-600"></i>Filter daftar
        </h2>
        <form method="GET" action="{{ route('approval.index') }}" class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-12 lg:items-end">
            <div class="lg:col-span-3">
                <label class="mb-1 block text-sm font-medium text-gray-700">POS</label>
                <select name="pos_id" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">Semua POS</option>
                    @foreach($posList as $pos)
                        <option value="{{ $pos->id }}" @selected((string) ($posId ?? '') === (string) $pos->id)>{{ $pos->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="lg:col-span-2">
                <label class="mb-1 block text-sm font-medium text-gray-700">Tanggal pengajuan dari</label>
                <input type="date" name="date_from" value="{{ $dateFrom }}" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>
            <div class="lg:col-span-2">
                <label class="mb-1 block text-sm font-medium text-gray-700">sampai</label>
                <input type="date" name="date_to" value="{{ $dateTo }}" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>
            <div class="lg:col-span-2">
                <label class="mb-1 block text-sm font-medium text-gray-700">Per halaman</label>
                <select name="per_page" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @foreach([10, 15, 25, 50] as $n)
                        <option value="{{ $n }}" @selected((int) ($perPage ?? 15) === $n)>{{ $n }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex flex-wrap gap-2 lg:col-span-3">
                <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                    <i class="fas fa-search mr-1"></i>Terapkan
                </button>
                <a href="{{ route('approval.index') }}" class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Reset
                </a>
            </div>
        </form>
        <p class="mt-3 text-xs text-gray-500">Tanggal mengacu pada waktu <strong>pengajuan</strong> dibuat. Tiap bagian (menunggu / disetujui / ditolak) memiliki halaman sendiri.</p>
    </div>

    <!-- Pending Requests -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-2xl font-bold text-gray-900">
                <i class="fas fa-clock mr-2 text-yellow-500"></i>Menunggu Persetujuan
            </h2>
        </div>
        <div class="p-6">
            @if($pendingRequests->total() > 0)
                <div class="space-y-4">
                    @foreach($pendingRequests as $request)
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <div class="flex items-center mb-2">
                                    <div class="w-10 h-10 bg-yellow-100 rounded-full flex items-center justify-center mr-4">
                                        <i class="fas fa-user text-yellow-600"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-semibold text-gray-900">{{ $request->user->name }}</h3>
                                        <p class="text-sm text-gray-500">{{ $request->pos->name }} • {{ $request->created_at->format('d M Y H:i') }}</p>
                                    </div>
                                </div>
                                <div class="ml-14">
                                    <p class="text-gray-700 mb-2">{{ $request->description }}</p>
                                    <div class="flex items-center space-x-4">
                                        <span class="text-2xl font-bold text-yellow-600">Rp {{ number_format($request->amount, 0, ',', '.') }}</span>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                            <i class="fas fa-clock mr-1"></i>Pending
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="flex space-x-2">
                                <button onclick="approveRequest({{ $request->id }})" class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition duration-300 flex items-center">
                                    <i class="fas fa-check mr-2"></i>Setujui
                                </button>
                                <button onclick="rejectRequest({{ $request->id }})" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition duration-300 flex items-center">
                                    <i class="fas fa-times mr-2"></i>Tolak
                                </button>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <x-pagination-info :paginator="$pendingRequests" />
            @else
                <div class="text-center py-12">
                    <i class="fas fa-check-circle text-gray-400 text-6xl mb-4"></i>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak ada pengajuan yang menunggu</h3>
                    <p class="text-gray-500">{{ request()->hasAny(['pos_id', 'date_from', 'date_to']) ? 'Coba ubah filter atau reset.' : 'Semua pengajuan sudah diproses' }}</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Approved Requests -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-2xl font-bold text-gray-900">
                <i class="fas fa-check-circle mr-2 text-green-500"></i>Disetujui
            </h2>
        </div>
        <div class="p-6">
            @if($approvedRequests->total() > 0)
                <div class="space-y-4">
                    @foreach($approvedRequests as $request)
                    <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <div class="flex items-center mb-2">
                                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center mr-3">
                                        <i class="fas fa-user text-green-600 text-sm"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-medium text-gray-900">{{ $request->user->name }}</h3>
                                        <p class="text-sm text-gray-500">{{ $request->pos->name }} • {{ $request->approved_at->format('d M Y H:i') }}</p>
                                    </div>
                                </div>
                                <div class="ml-11">
                                    <p class="text-gray-700 text-sm">{{ $request->description }}</p>
                                    <div class="flex items-center space-x-4 mt-2">
                                        <span class="text-lg font-semibold text-green-600">Rp {{ number_format($request->amount, 0, ',', '.') }}</span>
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            <i class="fas fa-check mr-1"></i>Disetujui
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <x-pagination-info :paginator="$approvedRequests" />
            @else
                <div class="text-center py-8">
                    <i class="fas fa-check-circle text-gray-400 text-4xl mb-4"></i>
                    <p class="text-gray-500">{{ request()->hasAny(['pos_id', 'date_from', 'date_to']) ? 'Tidak ada data sesuai filter.' : 'Belum ada pengajuan yang disetujui' }}</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Rejected Requests -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-2xl font-bold text-gray-900">
                <i class="fas fa-times-circle mr-2 text-red-500"></i>Ditolak
            </h2>
        </div>
        <div class="p-6">
            @if($rejectedRequests->total() > 0)
                <div class="space-y-4">
                    @foreach($rejectedRequests as $request)
                    <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <div class="flex items-center mb-2">
                                    <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center mr-3">
                                        <i class="fas fa-user text-red-600 text-sm"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-medium text-gray-900">{{ $request->user->name }}</h3>
                                        <p class="text-sm text-gray-500">{{ $request->pos->name }} • {{ $request->rejected_at->format('d M Y H:i') }}</p>
                                    </div>
                                </div>
                                <div class="ml-11">
                                    <p class="text-gray-700 text-sm">{{ $request->description }}</p>
                                    @if($request->notes)
                                        <p class="text-red-600 text-sm mt-1"><strong>Alasan:</strong> {{ $request->notes }}</p>
                                    @endif
                                    <div class="flex items-center space-x-4 mt-2">
                                        <span class="text-lg font-semibold text-red-600">Rp {{ number_format($request->amount, 0, ',', '.') }}</span>
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            <i class="fas fa-times mr-1"></i>Ditolak
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <x-pagination-info :paginator="$rejectedRequests" />
            @else
                <div class="text-center py-8">
                    <i class="fas fa-times-circle text-gray-400 text-4xl mb-4"></i>
                    <p class="text-gray-500">{{ request()->hasAny(['pos_id', 'date_from', 'date_to']) ? 'Tidak ada data sesuai filter.' : 'Belum ada pengajuan yang ditolak' }}</p>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Approval Modal -->
<div id="approvalModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-md mx-4">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-xl font-bold text-gray-900">Konfirmasi Persetujuan</h3>
        </div>
        <form id="approvalForm" class="p-6">
            <input type="hidden" id="requestId" name="request_id">
            <input type="hidden" id="actionType" name="action_type">
            
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Catatan (Opsional)</label>
                <textarea name="notes" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" rows="3" placeholder="Tambahkan catatan..."></textarea>
            </div>
            
            <div class="flex justify-end space-x-3">
                <button type="button" onclick="closeModal('approvalModal')" class="px-4 py-2 text-gray-600 hover:text-gray-800">Batal</button>
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition duration-300">Konfirmasi</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
function approveRequest(id) {
    document.getElementById('requestId').value = id;
    document.getElementById('actionType').value = 'approve';
    document.getElementById('approvalModal').classList.remove('hidden');
    document.getElementById('approvalModal').classList.add('flex');
}

function rejectRequest(id) {
    document.getElementById('requestId').value = id;
    document.getElementById('actionType').value = 'reject';
    document.getElementById('approvalModal').classList.remove('hidden');
    document.getElementById('approvalModal').classList.add('flex');
}

function closeModal(modalId) {
    document.getElementById(modalId).classList.add('hidden');
    document.getElementById(modalId).classList.remove('flex');
}

// Form submission
document.getElementById('approvalForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const requestId = formData.get('request_id');
    const actionType = formData.get('action_type');
    
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.textContent;
    submitBtn.textContent = 'Memproses...';
    submitBtn.disabled = true;
    
    const url = actionType === 'approve' 
        ? `/approval/approve/${requestId}`
        : `/approval/reject/${requestId}`;
    
    fetch(url, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            closeModal('approvalModal');
            this.reset();
            window.location.reload();
        } else {
            alert('Terjadi kesalahan: ' + (data.message || 'Unknown error'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat memproses');
    })
    .finally(() => {
        submitBtn.textContent = originalText;
        submitBtn.disabled = false;
    });
});

// Close modal when clicking outside
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('fixed')) {
        e.target.classList.add('hidden');
        e.target.classList.remove('flex');
    }
});
</script>
@endsection