@extends('layouts.dashboard')

@section('title', 'Kelola POS - Simkas')
@section('page-title', 'Kelola POS')

@section('content')
@if(session('success'))
    <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-green-800">{{ session('success') }}</div>
@endif
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-yellow-600 via-orange-600 to-red-600 rounded-xl p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold mb-2">
                    <i class="fas fa-coins mr-3"></i>Kelola POS Keuangan
                </h1>
                <p class="text-yellow-100">Manajemen pos-pos keuangan gereja</p>
            </div>
            <button onclick="addPos()" class="bg-white/20 text-white px-6 py-3 rounded-lg hover:bg-white/30 transition duration-300 flex items-center">
                <i class="fas fa-plus mr-2"></i>Tambah POS
            </button>
        </div>
    </div>

    <!-- POS List -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-2xl font-bold text-gray-900">
                <i class="fas fa-list mr-2 text-blue-500"></i>Daftar POS Keuangan
            </h2>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($positions as $pos)
                <div class="bg-gradient-to-br from-white to-gray-50 p-6 rounded-2xl shadow-lg border border-gray-200 hover:shadow-xl transition duration-300">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl flex items-center justify-center text-white text-xl">
                                <i class="fas fa-coins"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">{{ $pos->name }}</h3>
                                <p class="text-sm text-gray-500">{{ $pos->description }}</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $pos->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $pos->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="text-center mb-4">
                        <div class="text-3xl font-bold text-green-600 mb-2">
                            Rp {{ number_format($pos->current_balance, 0, ',', '.') }}
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2 mb-2">
                            <div class="bg-gradient-to-r from-blue-500 to-green-500 h-2 rounded-full" style="width: {{ min(100, ($pos->current_balance / 10000000) * 100) }}%"></div>
                        </div>
                        <div class="text-xs text-gray-500">Target: Rp 10,000,000</div>
                    </div>
                    
                    <div class="flex space-x-2">
                        <button onclick="editPos({{ $pos->id }})" class="flex-1 bg-blue-100 text-blue-600 px-3 py-2 rounded-lg text-sm hover:bg-blue-200 transition duration-300 flex items-center justify-center">
                            <i class="fas fa-edit mr-1"></i>Edit
                        </button>
                        <button onclick="togglePos({{ $pos->id }}, {{ $pos->is_active ? 'false' : 'true' }})" class="flex-1 {{ $pos->is_active ? 'bg-red-100 text-red-600 hover:bg-red-200' : 'bg-green-100 text-green-600 hover:bg-green-200' }} px-3 py-2 rounded-lg text-sm transition duration-300 flex items-center justify-center">
                            <i class="fas {{ $pos->is_active ? 'fa-pause' : 'fa-play' }} mr-1"></i>{{ $pos->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                        </button>
                    </div>
                </div>
                @empty
                <p class="col-span-full text-center text-gray-500 py-8">Belum ada POS. Klik <strong>Tambah POS</strong> untuk menambahkan.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Add/Edit POS Modal -->
<div id="posModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-md mx-4">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-xl font-bold text-gray-900" id="modalTitle">Tambah POS</h3>
        </div>
        <form id="posForm" class="p-6">
            <input type="hidden" id="posId" name="pos_id">
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama POS</label>
                    <input type="text" name="name" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Masukkan nama POS">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                    <textarea name="description" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" rows="3" placeholder="Masukkan deskripsi POS"></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Saldo Awal</label>
                    <input type="number" name="current_balance" min="0" step="0.01" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="0">
                </div>
                <div class="flex items-center">
                    <input type="checkbox" name="is_active" id="is_active" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded" checked>
                    <label for="is_active" class="ml-2 block text-sm text-gray-900">POS Aktif</label>
                </div>
            </div>
            
            <div class="flex justify-end space-x-3 mt-6">
                <button type="button" onclick="closeModal('posModal')" class="px-4 py-2 text-gray-600 hover:text-gray-800">Batal</button>
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition duration-300">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
const posUrls = {
    store: @json(route('pos.store')),
    show: (id) => @json(url('/pos')).replace(/\/$/, '') + '/' + id,
    update: (id) => @json(url('/pos')).replace(/\/$/, '') + '/' + id,
    toggle: (id) => @json(url('/pos')).replace(/\/$/, '') + '/' + id + '/toggle-active',
};

function jsonHeaders() {
    const t = document.querySelector('meta[name="csrf-token"]');
    return {
        'X-CSRF-TOKEN': t ? t.content : '',
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
    };
}

function showValidationError(data) {
    if (data.errors) {
        const lines = Object.values(data.errors).flat();
        alert(lines.join('\n'));
        return;
    }
    alert(data.message || 'Terjadi kesalahan.');
}

function addPos() {
    document.getElementById('modalTitle').textContent = 'Tambah POS';
    document.getElementById('posForm').reset();
    document.getElementById('posId').value = '';
    document.getElementById('is_active').checked = true;
    document.getElementById('posModal').classList.remove('hidden');
    document.getElementById('posModal').classList.add('flex');
}

async function editPos(id) {
    document.getElementById('modalTitle').textContent = 'Edit POS';
    document.getElementById('posId').value = id;
    const form = document.getElementById('posForm');
    try {
        const res = await fetch(posUrls.show(id), { headers: jsonHeaders() });
        const data = await res.json();
        if (!res.ok) {
            showValidationError(data);
            return;
        }
        form.querySelector('[name="name"]').value = data.name || '';
        form.querySelector('[name="description"]').value = data.description || '';
        form.querySelector('[name="current_balance"]').value = data.current_balance ?? '';
        document.getElementById('is_active').checked = !!data.is_active;
        document.getElementById('posModal').classList.remove('hidden');
        document.getElementById('posModal').classList.add('flex');
    } catch (e) {
        alert('Gagal memuat data POS.');
    }
}

async function togglePos(id, status) {
    const action = status ? 'mengaktifkan' : 'menonaktifkan';
    if (!confirm(`Apakah Anda yakin ingin ${action} POS ini?`)) return;
    try {
        const res = await fetch(posUrls.toggle(id), {
            method: 'POST',
            headers: {
                ...jsonHeaders(),
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ is_active: status }),
        });
        const data = await res.json();
        if (!res.ok) {
            showValidationError(data);
            return;
        }
        alert(data.message || 'Status POS diperbarui.');
        window.location.reload();
    } catch (e) {
        alert('Gagal memperbarui status POS.');
    }
}

function closeModal(modalId) {
    document.getElementById(modalId).classList.add('hidden');
    document.getElementById(modalId).classList.remove('flex');
}

document.getElementById('posForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    const formData = new FormData(this);
    const id = document.getElementById('posId').value.trim();
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.textContent;

    submitBtn.textContent = 'Menyimpan...';
    submitBtn.disabled = true;

    try {
        let res;
        if (id) {
            formData.append('_method', 'PUT');
            res = await fetch(posUrls.update(id), {
                method: 'POST',
                body: formData,
                headers: jsonHeaders(),
            });
        } else {
            res = await fetch(posUrls.store, {
                method: 'POST',
                body: formData,
                headers: jsonHeaders(),
            });
        }
        const data = await res.json().catch(() => ({}));
        if (!res.ok) {
            showValidationError(data);
            return;
        }
        alert(data.message || 'POS berhasil disimpan.');
        closeModal('posModal');
        this.reset();
        window.location.reload();
    } catch (err) {
        alert('Gagal menyimpan POS.');
    } finally {
        submitBtn.textContent = originalText;
        submitBtn.disabled = false;
    }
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
