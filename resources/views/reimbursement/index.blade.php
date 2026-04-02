@extends('layouts.dashboard')

@section('title', 'Reimbursement - Simkas')
@section('page-title', 'Reimbursement')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-green-600 via-blue-600 to-indigo-600 rounded-xl p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold mb-2">
                    <i class="fas fa-money-bill-wave mr-3"></i>Reimbursement
                </h1>
                <p class="text-green-100">Kelola pengembalian dana untuk pengeluaran yang dibayar pribadi</p>
            </div>
            <div class="text-right">
                <div class="text-2xl font-bold">{{ $reimbursements->total() }}</div>
                <div class="text-green-100 text-sm">Total request</div>
                @if(request()->hasAny(['status', 'start_date', 'end_date', 'pos_id', 'search']))
                    <p class="mt-1 text-xs text-green-200/90">Termasuk filter kolom di bawah</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200">
        <div class="p-6">
            <form method="GET" action="{{ route('reimbursement.index') }}" class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-12 lg:items-end">
                <div class="lg:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Semua Status</option>
                        <option value="pending" @selected(($filters['status'] ?? '') === 'pending')>Pending</option>
                        <option value="approved" @selected(($filters['status'] ?? '') === 'approved')>Approved</option>
                        <option value="rejected" @selected(($filters['status'] ?? '') === 'rejected')>Rejected</option>
                    </select>
                </div>
                <div class="lg:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">POS (dari pengajuan)</label>
                    <select name="pos_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Semua POS</option>
                        @foreach($posList as $pos)
                            <option value="{{ $pos->id }}" @selected((string) ($filters['pos_id'] ?? '') === (string) $pos->id)>{{ $pos->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="lg:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal mulai</label>
                    <input type="date" name="start_date" value="{{ $filters['start_date'] ?? '' }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div class="lg:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal akhir</label>
                    <input type="date" name="end_date" value="{{ $filters['end_date'] ?? '' }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div class="lg:col-span-3">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Pencarian</label>
                    <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Nama pemohon atau deskripsi pengajuan…"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div class="lg:col-span-1">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Per hal.</label>
                    <select name="per_page" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        @foreach([10, 15, 25, 50] as $n)
                            <option value="{{ $n }}" @selected((int) ($filters['per_page'] ?? 15) === $n)>{{ $n }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex flex-wrap gap-2 lg:col-span-12">
                    <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700 transition duration-300">
                        <i class="fas fa-search mr-2"></i>Terapkan
                    </button>
                    <a href="{{ route('reimbursement.index') }}" class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-700 hover:bg-gray-50">
                        Reset
                    </a>
                </div>
            </form>
            <p class="mt-3 text-xs text-gray-500">Tanggal mengacu pada <strong>tanggal dibuatnya</strong> reimbursement. Statistik di atas mengikuti filter.</p>
        </div>
    </div>

    <!-- Reimbursement List -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200">
        <div class="p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Daftar Reimbursement</h2>
            
            @if($reimbursements->total() > 0)
                <div class="space-y-4">
                    @foreach($reimbursements as $reimbursement)
                    <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition duration-300">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <div class="flex items-center justify-between mb-2">
                                    <h3 class="text-lg font-semibold text-gray-900">
                                        {{ $reimbursement->user->name }}
                                    </h3>
                                    @if($reimbursement->status == 'pending')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    @elseif($reimbursement->status == 'approved')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    @endif
                                        @if($reimbursement->status == 'pending')
                                            <i class="fas fa-clock mr-1"></i>Pending
                                        @elseif($reimbursement->status == 'approved')
                                            <i class="fas fa-check mr-1"></i>Approved
                                        @else
                                            <i class="fas fa-times mr-1"></i>Rejected
                                        @endif
                                    </span>
                                </div>
                                
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-3">
                                    <div>
                                        <p class="text-sm text-gray-600">POS</p>
                                        <p class="font-medium">{{ $reimbursement->expenseRequest->pos->name }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">Jumlah Reimbursement</p>
                                        <p class="font-medium text-green-600">Rp {{ number_format($reimbursement->amount, 0, ',', '.') }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">Tanggal</p>
                                        <p class="font-medium">{{ $reimbursement->created_at->format('d M Y H:i') }}</p>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <p class="text-sm text-gray-600">Deskripsi</p>
                                    <p class="text-gray-900">{{ $reimbursement->expenseRequest->description }}</p>
                                </div>

                                @if($reimbursement->notes)
                                <div class="mb-3">
                                    <p class="text-sm text-gray-600">Catatan</p>
                                    <p class="text-gray-900">{{ $reimbursement->notes }}</p>
                                </div>
                                @endif
                            </div>
                            
                            <div class="flex flex-col space-y-2 ml-4">
                                <a href="{{ route('reimbursement.show', $reimbursement->id) }}" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition duration-300 text-center">
                                    <i class="fas fa-eye mr-1"></i>Detail
                                </a>
                                
                                @if($reimbursement->status == 'pending')
                                <button onclick="approveReimbursement({{ $reimbursement->id }})" class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition duration-300">
                                    <i class="fas fa-check mr-1"></i>Approve
                                </button>
                                <button onclick="rejectReimbursement({{ $reimbursement->id }})" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition duration-300">
                                    <i class="fas fa-times mr-1"></i>Reject
                                </button>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <x-pagination-info :paginator="$reimbursements" />
            @else
                <div class="text-center py-12">
                    <i class="fas fa-money-bill-wave text-6xl text-gray-400 mb-4"></i>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak ada reimbursement</h3>
                    <p class="text-gray-500">{{ request()->hasAny(['status', 'start_date', 'end_date', 'pos_id', 'search']) ? 'Coba ubah filter atau reset.' : 'Reimbursement akan muncul ketika ada pengeluaran dengan excess amount' }}</p>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Approval Modal -->
<div id="approvalModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-md mx-4">
        <div class="p-6">
            <h3 class="text-xl font-bold text-gray-900 mb-4">Approve Reimbursement</h3>
            <form id="approvalForm">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Catatan (Opsional)</label>
                    <textarea name="notes" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Tambahkan catatan jika diperlukan..."></textarea>
                </div>
                <div class="flex space-x-3">
                    <button type="submit" class="flex-1 bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition duration-300">
                        <i class="fas fa-check mr-2"></i>Approve
                    </button>
                    <button type="button" onclick="closeApprovalModal()" class="flex-1 bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition duration-300">
                        <i class="fas fa-times mr-2"></i>Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Rejection Modal -->
<div id="rejectionModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-md mx-4">
        <div class="p-6">
            <h3 class="text-xl font-bold text-gray-900 mb-4">Reject Reimbursement</h3>
            <form id="rejectionForm">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Alasan Penolakan</label>
                    <textarea name="notes" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500" placeholder="Berikan alasan penolakan..." required></textarea>
                </div>
                <div class="flex space-x-3">
                    <button type="submit" class="flex-1 bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition duration-300">
                        <i class="fas fa-times mr-2"></i>Reject
                    </button>
                    <button type="button" onclick="closeRejectionModal()" class="flex-1 bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition duration-300">
                        <i class="fas fa-times mr-2"></i>Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
let currentReimbursementId = null;

// Enhanced Toast Notification System
function showToast(message, type = 'info', duration = 3000, callback = null) {
    // Remove existing toasts to prevent stacking
    const existingToasts = document.querySelectorAll('.toast-notification');
    existingToasts.forEach(toast => toast.remove());
    
    const toast = document.createElement('div');
    toast.className = 'toast-notification fixed top-4 right-4 z-50 max-w-sm transform transition-all duration-300 ease-in-out translate-x-full opacity-0';
    
    // Toast styling based on type
    const typeConfig = {
        success: {
            bg: 'bg-green-500',
            icon: 'fa-check-circle',
            iconBg: 'bg-green-100',
            iconColor: 'text-green-500',
            border: 'border-green-200'
        },
        error: {
            bg: 'bg-red-500',
            icon: 'fa-exclamation-circle',
            iconBg: 'bg-red-100',
            iconColor: 'text-red-500',
            border: 'border-red-200'
        },
        warning: {
            bg: 'bg-yellow-500',
            icon: 'fa-exclamation-triangle',
            iconBg: 'bg-yellow-100',
            iconColor: 'text-yellow-500',
            border: 'border-yellow-200'
        },
        info: {
            bg: 'bg-blue-500',
            icon: 'fa-info-circle',
            iconBg: 'bg-blue-100',
            iconColor: 'text-blue-500',
            border: 'border-blue-200'
        }
    };
    
    const config = typeConfig[type] || typeConfig.info;
    
    toast.innerHTML = `
        <div class="bg-white rounded-xl shadow-xl border ${config.border} p-4 flex items-start space-x-3">
            <div class="flex-shrink-0">
                <div class="w-8 h-8 ${config.iconBg} rounded-full flex items-center justify-center">
                    <i class="fas ${config.icon} ${config.iconColor} text-sm"></i>
                </div>
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-medium text-gray-900">${message}</p>
                <div class="mt-2 flex items-center space-x-2">
                    <button onclick="closeToast(this)" class="text-gray-400 hover:text-gray-600 text-xs">
                        <i class="fas fa-times"></i>
                    </button>
                    ${callback ? `<button onclick="executeCallback(this)" class="text-blue-600 hover:text-blue-800 text-xs font-medium">
                        Lanjutkan
                    </button>` : ''}
                </div>
            </div>
        </div>
        <div class="toast-progress absolute bottom-0 left-0 h-1 ${config.bg} rounded-b-xl transition-all duration-300 ease-linear" style="width: 100%"></div>
    `;
    
    document.body.appendChild(toast);
    
    // Animate in
    setTimeout(() => {
        toast.classList.remove('translate-x-full', 'opacity-0');
    }, 10);
    
    // Progress bar animation
    const progressBar = toast.querySelector('.toast-progress');
    setTimeout(() => {
        progressBar.style.width = '0%';
    }, 100);
    
    // Auto remove
    const removeToast = () => {
        toast.classList.add('translate-x-full', 'opacity-0');
        setTimeout(() => {
            if (toast.parentNode) {
                toast.remove();
            }
        }, 300);
    };
    
    // Set up auto-remove timer
    const timer = setTimeout(removeToast, duration);
    
    // Store callback and timer in toast element
    toast._callback = callback;
    toast._timer = timer;
    
    // Add close functionality
    window.closeToast = function(button) {
        const toastElement = button.closest('.toast-notification');
        clearTimeout(toastElement._timer);
        removeToast();
    };
    
    // Add callback execution
    window.executeCallback = function(button) {
        const toastElement = button.closest('.toast-notification');
        clearTimeout(toastElement._timer);
        removeToast();
        if (toastElement._callback) {
            toastElement._callback();
        }
    };
    
    // Pause timer on hover
    toast.addEventListener('mouseenter', () => {
        clearTimeout(timer);
        progressBar.style.animationPlayState = 'paused';
    });
    
    toast.addEventListener('mouseleave', () => {
        const newTimer = setTimeout(removeToast, duration * 0.5); // Resume with half duration
        toast._timer = newTimer;
        progressBar.style.animationPlayState = 'running';
    });
}

function approveReimbursement(id) {
    currentReimbursementId = id;
    document.getElementById('approvalModal').classList.remove('hidden');
    document.getElementById('approvalModal').classList.add('flex');
}

function rejectReimbursement(id) {
    currentReimbursementId = id;
    document.getElementById('rejectionModal').classList.remove('hidden');
    document.getElementById('rejectionModal').classList.add('flex');
}

function closeApprovalModal() {
    document.getElementById('approvalModal').classList.add('hidden');
    document.getElementById('approvalModal').classList.remove('flex');
    document.getElementById('approvalForm').reset();
}

function closeRejectionModal() {
    document.getElementById('rejectionModal').classList.add('hidden');
    document.getElementById('rejectionModal').classList.remove('flex');
    document.getElementById('rejectionForm').reset();
}

// Handle approval form submission
document.getElementById('approvalForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch(`/reimbursement/${currentReimbursementId}/approve`, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success', 3000);
            setTimeout(() => location.reload(), 1500);
        } else {
            showToast(data.message, 'error', 4000);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Terjadi kesalahan saat memproses approval. Silakan coba lagi.', 'error', 4000);
    });
});

// Handle rejection form submission
document.getElementById('rejectionForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch(`/reimbursement/${currentReimbursementId}/reject`, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success', 3000);
            setTimeout(() => location.reload(), 1500);
        } else {
            showToast(data.message, 'error', 4000);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Terjadi kesalahan saat memproses rejection. Silakan coba lagi.', 'error', 4000);
    });
});
</script>
@endsection




