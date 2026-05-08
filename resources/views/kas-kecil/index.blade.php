@extends('layouts.dashboard')

@section('title', 'Kas Kecil')
@section('page-title', 'Kas Kecil')

@section('content')
<style>
    .kas-kecil-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 15px;
        padding: 1.5rem;
        color: white;
        margin-bottom: 1.5rem;
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
    }
    
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-bottom: 1.5rem;
    }
    
    .stat-card {
        background: white;
        border-radius: 12px;
        padding: 1rem;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        border-left: 4px solid #667eea;
        transition: all 0.3s ease;
    }
    
    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }
    
    .stat-card.budget {
        border-left-color: #4facfe;
    }
    
    .stat-card.expenses {
        border-left-color: #43e97b;
    }
    
    .stat-card.pending {
        border-left-color: #fa709a;
    }
    
    .stat-content {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .stat-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    
    .stat-icon.primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }
    
    .stat-icon.budget {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        color: white;
    }
    
    .stat-icon.expenses {
        background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        color: white;
    }
    
    .stat-icon.pending {
        background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        color: white;
    }
    
    .stat-info {
        flex: 1;
        min-width: 0;
    }
    
    .stat-value {
        font-size: 1.1rem;
        font-weight: 700;
        color: #1f2937;
        margin: 0;
        line-height: 1.2;
    }
    
    .stat-label {
        font-size: 0.8rem;
        color: #6b7280;
        margin: 0;
        line-height: 1.2;
    }
    
    .action-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 12px;
        padding: 1rem;
        color: white;
        margin-bottom: 1.5rem;
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
    }
    
    .btn-action {
        background: rgba(255, 255, 255, 0.2);
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-radius: 8px;
        padding: 0.5rem 1rem;
        color: white;
        font-weight: 500;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
        margin: 0.25rem;
    }
    
    .btn-action:hover {
        background: rgba(255, 255, 255, 0.3);
        border-color: rgba(255, 255, 255, 0.5);
        color: white;
        transform: translateY(-1px);
    }

    /* Disabled state untuk tombol aksi */
    .btn-action:disabled,
    .btn-action.disabled {
        opacity: 0.55;
        cursor: not-allowed;
        pointer-events: none;
        transform: none;
    }
    
    /* Transaction styles sudah menggunakan Tailwind, tidak perlu custom CSS tambahan */
    
    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
        
        .stat-content {
            flex-direction: column;
            text-align: center;
        }
        
        .stat-icon {
            margin: 0 auto;
        }
    }
</style>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="kas-kecil-header">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div>
                        <h4 class="mb-1">
                            <i class="fas fa-wallet me-2"></i>
                            Kas Kecil Gereja
                        </h4>
                        <p class="mb-0 opacity-75">Pengelolaan kas kecil untuk biaya operasional gereja</p>
                    </div>
                    <div class="d-flex align-items-center gap-2 ms-auto">
                        @if(auth()->user() && (auth()->user()->hasRole('admin') || auth()->user()->hasAnyPermission(['manage-kas-kecil', 'manage-kas-kecil-categories'])))
                            <a href="{{ route('kas-kecil.categories.index') }}" class="btn-action text-decoration-none" style="margin:0;">
                                <i class="fas fa-tags me-1"></i>Kategori
                            </a>
                        @endif
                        @if(auth()->user() && (auth()->user()->hasRole('admin') || auth()->user()->hasPermissionTo('manage-kas-kecil')))
                            <a href="{{ route('kas-kecil.settings') }}" class="btn-action text-decoration-none" style="margin:0;">
                                <i class="fas fa-cog me-1"></i>Pengaturan
                            </a>
                        @endif
                        <div class="text-end">
                            <h5 class="mb-0">Rp {{ number_format($stats['effective_balance'], 0, ',', '.') }}</h5>
                            <small class="opacity-75 d-block">Saldo saat ini</small>
                        </div>
                    </div>
                </div>
            </div>

            @if(session('success'))
                <div class="rounded-xl border border-green-200 bg-green-50 text-green-900 px-4 py-3 mb-3 flex items-start gap-2">
                    <i class="fas fa-check-circle mt-0.5"></i>
                    <span class="text-sm">{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="rounded-xl border border-red-200 bg-red-50 text-red-900 px-4 py-3 mb-3 flex items-start gap-2">
                    <i class="fas fa-exclamation-circle mt-0.5"></i>
                    <span class="text-sm">{{ session('error') }}</span>
                </div>
            @endif
            @if(session('info'))
                <div class="rounded-xl border border-blue-200 bg-blue-50 text-blue-900 px-4 py-3 mb-3 flex items-start gap-2">
                    <i class="fas fa-info-circle mt-0.5"></i>
                    <span class="text-sm">{{ session('info') }}</span>
                </div>
            @endif

            @php
                $bulanIndoKk = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                $kasKecilAlertMonthLabel = $bulanIndoKk[(int) now()->month] . ' ' . now()->year;
                $kasKecilCanManage = auth()->user() && (auth()->user()->hasRole('admin') || auth()->user()->hasPermissionTo('manage-kas-kecil'));
                $canTransferFromOffering = auth()->user() && auth()->user()->canTransferKasKecilFromOffering();
            @endphp
            @if(($kasKecilPendingRealizationCount ?? 0) > 0 && $kasKecilCanManage)
            <div class="rounded-2xl border-2 border-violet-300 bg-gradient-to-br from-violet-50 via-white to-indigo-50 p-4 shadow-md ring-1 ring-violet-200/60 mb-3">
                <div class="d-flex flex-column flex-md-row align-items-start gap-3">
                    <div class="flex-shrink-0 d-flex align-items-center justify-content-center rounded-3 bg-violet-200 text-violet-900" style="width: 3rem; height: 3rem;">
                        <i class="fas fa-hourglass-half"></i>
                    </div>
                    <div class="flex-grow-1 min-w-0">
                        <h3 class="h6 fw-bold text-violet-950 mb-1">Realisasi kas kecil menunggu</h3>
                        <p class="small text-violet-900 mb-2 mb-md-0">Pengeluaran yang tercatat plafon belum dilengkapi dengan nominal sesuai nota.</p>
                        <div class="rounded-xl border border-violet-200 bg-white p-3 mt-2">
                            <p class="mb-0 small text-secondary">Ada <strong>{{ $kasKecilPendingRealizationCount }}</strong> transaksi di <strong>{{ $kasKecilAlertMonthLabel }}</strong> dalam status <strong>menunggu realisasi</strong>. Gunakan tombol <strong>Realisasi</strong> pada baris terkait.</p>
                        </div>
                    </div>
                </div>
            </div>
            @endif
            @if(($kasKecilMissingReceiptCount ?? 0) > 0 && $kasKecilCanManage)
            <div class="rounded-2xl border-2 border-rose-300 bg-gradient-to-br from-rose-50 via-white to-amber-50 p-4 shadow-md ring-1 ring-rose-200/60 mb-3">
                <div class="d-flex flex-column flex-md-row align-items-start gap-3">
                    <div class="flex-shrink-0 d-flex align-items-center justify-content-center rounded-3 bg-rose-200 text-rose-900" style="width: 3rem; height: 3rem;">
                        <i class="fas fa-bullhorn"></i>
                    </div>
                    <div class="flex-grow-1 min-w-0">
                        <h3 class="h6 fw-bold text-rose-950 mb-1">Perhatian utama — dokumentasi kas kecil</h3>
                        <p class="small text-rose-900 mb-2 mb-md-0" style="--bs-text-opacity: .85;">Prioritas untuk tim yang mencatat pengeluaran operasional: lampirkan nota dan sesuaikan nominal agar saldo sesuai fakta.</p>
                        <div class="rounded-xl border border-rose-200 bg-white p-3 mt-2">
                            <p class="fw-semibold text-dark mb-1 small text-uppercase text-muted">Bukti pembelian belum dilampirkan</p>
                            <p class="mb-0 small text-secondary" style="line-height: 1.5;">Ada <strong>{{ $kasKecilMissingReceiptCount }}</strong> pengeluaran di <strong>{{ $kasKecilAlertMonthLabel }}</strong> yang belum memiliki lampiran nota. <strong>Ubah transaksi</strong> yang bersangkutan di bawah, unggah bukti, dan <strong>sesuaikan nominal sesuai nota</strong> bila perlu.</p>
                        </div>
                    </div>
                </div>
            </div>
            @endif
            
            <!-- Stats Cards - Compact -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-content">
                        <div class="stat-icon primary">
                            <i class="fas fa-wallet"></i>
                        </div>
                        <div class="stat-info">
                            <div class="stat-value">Rp {{ number_format($stats['current_balance'], 0, ',', '.') }}</div>
                            <div class="stat-label">Saldo kas kecil</div>
                        </div>
                    </div>
                </div>
                <div class="stat-card budget">
                    <div class="stat-content">
                        <div class="stat-icon budget">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="stat-info">
                            <div class="stat-value">Rp {{ number_format($stats['monthly_budget'], 0, ',', '.') }}</div>
                            <div class="stat-label">Anggaran Bulanan</div>
                        </div>
                    </div>
                </div>
                <div class="stat-card expenses">
                    <div class="stat-content">
                        <div class="stat-icon expenses">
                            <i class="fas fa-receipt"></i>
                        </div>
                        <div class="stat-info">
                            <div class="stat-value">Rp {{ number_format($stats['current_month_expenses'], 0, ',', '.') }}</div>
                            <div class="stat-label">Pengeluaran Bulan Ini</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Action Buttons -->
            @php
                $canAddExpense = (float) ($stats['effective_balance'] ?? $kasKecil->current_balance) > 0;
            @endphp
            <div class="action-card">
                <h6 class="mb-2">
                    <i class="fas fa-tools me-2"></i>
                    Aksi Kas Kecil
                </h6>
                <div class="d-flex flex-wrap">
                    @if($canAddExpense)
                        <a href="{{ route('kas-kecil.create') }}" class="btn-action">
                            <i class="fas fa-plus me-1"></i>
                            Tambah Transaksi
                        </a>
                    @else
                        <button type="button" class="btn-action" disabled title="Saldo kas kecil masih kosong. Silakan transfer dulu dari persembahan.">
                            <i class="fas fa-plus me-1"></i>
                            Tambah Transaksi
                        </button>
                    @endif
                    @if($canTransferFromOffering)
                        <button type="button" class="btn-action" onclick="if(typeof openTransferModal === 'function') { openTransferModal(); } else { alert('Fungsi belum dimuat. Silakan refresh halaman.'); } return false;">
                            <i class="fas fa-exchange-alt me-1"></i>
                            Transfer dari Persembahan
                        </button>
                    @endif
                    <a href="{{ route('kas-kecil.report') }}" class="btn-action">
                        <i class="fas fa-chart-bar me-1"></i>
                        Laporan
                    </a>
                    <a href="{{ route('kas-kecil.export-pdf') }}" class="btn-action">
                        <i class="fas fa-file-pdf me-1"></i>
                        Export PDF
                    </a>
                </div>
            </div>
            
            <!-- Transactions -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                <div class="p-6 border-b border-gray-200">
                    <h6 class="text-lg font-semibold text-gray-800">
                        <i class="fas fa-list mr-2 text-purple-600"></i>
                        Transaksi Terbaru
                    </h6>
                    <p class="mt-2 text-xs text-gray-500 leading-relaxed">
                        <span class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2 py-0.5 font-medium text-emerald-800">Ada bukti</span> pengeluaran sudah punya lampiran nota.
                        <span class="inline-flex items-center gap-1 rounded-full bg-violet-100 px-2 py-0.5 font-medium text-violet-900 ms-1">Menunggu realisasi</span> plafon tercatat; nominal &amp; nota dilengkapi lewat tombol Realisasi.
                        <span class="inline-flex items-center gap-1 rounded-full bg-amber-100 px-2 py-0.5 font-medium text-amber-900 ms-1">Belum bukti</span> pengeluaran bulan berjalan tanpa file (sebaiknya dilengkapi).
                    </p>
                </div>
                <div class="p-6">
                    @if($transactions->count() > 0)
                        <div class="space-y-3">
                            @foreach($transactions as $transaction)
                            <div class="bg-gray-50 rounded-lg p-4 hover:bg-gray-100 transition border-l-4 {{ $transaction->type === 'debit' ? 'border-red-500' : 'border-green-500' }}">
                                <div class="flex items-start justify-between">
                                    <!-- Left Side - Main Info -->
                                    <div class="flex-1">
                                        <!-- Type & Category -->
                                        @php
                                            $hasReceipt = ! empty($transaction->receipt_path) || $transaction->receiptItems->isNotEmpty();
                                            $expenseDebitNeedsProof = $transaction->transaction_type === 'expense' && $transaction->type === 'debit';
                                            $pendingKkRealization = $transaction->isPendingKasKecilRealization();
                                        @endphp
                                        <div class="flex flex-wrap items-center gap-2 mb-2">
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $transaction->type === 'debit' ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                                                {{ $transaction->type_label }}
                                            </span>
                                            <span class="text-sm text-gray-600">{{ $transaction->transaction_type_label }}</span>
                                            @if($pendingKkRealization)
                                                <span class="inline-flex items-center gap-1 rounded-full bg-violet-100 px-2.5 py-0.5 text-[0.7rem] font-semibold text-violet-950 ring-1 ring-violet-200" title="Lengkapi lewat Realisasi">
                                                    <i class="fas fa-hourglass-half text-[0.65rem]"></i>
                                                    Menunggu realisasi
                                                </span>
                                            @elseif($expenseDebitNeedsProof)
                                                @if($hasReceipt)
                                                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2.5 py-0.5 text-[0.7rem] font-semibold text-emerald-900" title="Nota / bukti sudah diunggah">
                                                        <svg class="h-3.5 w-3.5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                                        Ada bukti
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center gap-1 rounded-full bg-amber-100 px-2.5 py-0.5 text-[0.7rem] font-semibold text-amber-950 ring-1 ring-amber-200" title="Unggah nota lewat Edit">
                                                        <svg class="h-3.5 w-3.5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                                        Belum ada bukti
                                                    </span>
                                                @endif
                                            @elseif($hasReceipt)
                                                <span class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-2.5 py-0.5 text-[0.7rem] font-medium text-slate-700" title="File lampiran tersimpan">
                                                    <svg class="h-3.5 w-3.5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                                                    Ada lampiran
                                                </span>
                                            @endif
                                        </div>
                                        @if($hasReceipt)
                                        <div class="mb-2 flex flex-wrap gap-x-4 gap-y-1">
                                            @if($transaction->receiptItems->isNotEmpty())
                                                @foreach($transaction->receiptItems as $ri)
                                                    <a href="{{ route('kas-kecil.receipt-line.download', [$transaction->id, $ri->id]) }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-xs font-medium text-indigo-600 hover:text-indigo-800">
                                                        <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                                        Nota {{ $loop->iteration }} (Rp {{ number_format((float) $ri->amount, 0, ',', '.') }})
                                                    </a>
                                                @endforeach
                                            @elseif($transaction->receipt_path)
                                                <a href="{{ Storage::url($transaction->receipt_path) }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-xs font-medium text-indigo-600 hover:text-indigo-800">
                                                    <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                                    Lihat file bukti
                                                </a>
                                            @endif
                                        </div>
                                        @endif
                                        
                                        <!-- Description -->
                                        <div class="font-medium text-gray-900 mb-1">{{ $transaction->description }}</div>

                                        @if($transaction->transaction_type === 'expense' && ($transaction->category || $transaction->subcategory))
                                            <div class="text-sm text-gray-600">
                                                <i class="fas fa-tags mr-1"></i>
                                                {{ $transaction->category?->name ?? '-' }}
                                                <span class="text-gray-400 mx-1">/</span>
                                                {{ $transaction->subcategory?->name ?? '-' }}
                                            </div>
                                        @endif
                                        
                                        <!-- Date & Amount Row -->
                                        <div class="flex flex-wrap items-center gap-4 mt-2">
                                            <span class="text-sm text-gray-500">
                                                <i class="fas fa-calendar mr-1"></i>
                                                {{ \Carbon\Carbon::parse($transaction->transaction_date)->format('d M Y') }}
                                            </span>
                                            <span class="text-sm font-semibold {{ $transaction->type === 'debit' ? 'text-red-600' : 'text-green-600' }}">
                                                {{ $transaction->type === 'debit' ? '-' : '+' }}Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                            </span>
                                            @if($pendingKkRealization)
                                                <span class="text-xs text-violet-700 font-medium">Plafon — selesaikan di Realisasi</span>
                                            @endif
                                        </div>
                                    </div>
                                    
                                    <!-- Right Side - Balance & Actions -->
                                    <div class="flex flex-col gap-3 w-full min-w-0 sm:w-auto sm:flex-row sm:items-start sm:gap-4">
                                        @php
                                            $transactionDate = \Carbon\Carbon::parse($transaction->transaction_date);
                                            $isPastMonth = $transactionDate->lt(now()->startOfMonth());
                                        @endphp
                                        <!-- Saldo berjalan setelah transaksi ini (urutan tanggal & waktu input) -->
                                        <div class="text-right sm:max-w-[9rem] shrink-0">
                                            <div class="text-xs text-gray-500 mb-1">Saldo berjalan</div>
                                            <div class="font-semibold text-gray-900">Rp {{ number_format($transaction->balance_after, 0, ',', '.') }}</div>
                                        </div>
                                        
                                        <!-- Aksi -->
                                        <div class="flex flex-col items-stretch gap-2 min-w-0 sm:items-end sm:shrink-0">
                                            @if($isPastMonth)
                                                <span class="px-2 py-1 bg-gray-100 text-gray-600 rounded-full text-xs font-medium self-end" title="Transaksi dari bulan yang sudah lewat tidak dapat diubah dari sini">
                                                    <i class="fas fa-lock mr-1"></i>Bulan lalu
                                                </span>
                                            @else
                                                <div class="flex flex-wrap items-center justify-end gap-1.5">
                                                    @if($pendingKkRealization)
                                                        <a href="{{ route('kas-kecil.realize', $transaction->id) }}"
                                                           class="inline-flex h-9 shrink-0 items-center justify-center rounded-lg bg-violet-600 px-3 text-white text-xs font-semibold shadow-sm transition hover:bg-violet-700"
                                                           title="Realisasi">
                                                            <i class="fas fa-receipt mr-1.5"></i>Realisasi
                                                        </a>
                                                    @endif
                                                    <a href="{{ route('kas-kecil.edit', $transaction->id) }}"
                                                       class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-blue-600 text-white shadow-sm transition hover:bg-blue-700"
                                                       title="{{ $pendingKkRealization ? 'Detail / alur realisasi' : 'Edit' }}">
                                                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Zm0 0L19.5 7.125"/></svg>
                                                    </a>
                                                    <form method="POST"
                                                          action="{{ route('kas-kecil.destroy', $transaction->id) }}"
                                                          class="inline shrink-0"
                                                          onsubmit="return confirm('Hapus transaksi ini?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                                class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-red-600 text-white shadow-sm transition hover:bg-red-700"
                                                                title="Hapus">
                                                            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/></svg>
                                                        </button>
                                                    </form>
                                                    @if(!$pendingKkRealization)
                                                    <button type="button" onclick="openAdjustmentModal({{ $transaction->id }}, @json($transaction->reference_number), {{ $transaction->amount }}, @json($transaction->description), @json($transaction->type), {{ $kasKecil->current_balance }})"
                                                            class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-purple-600 text-white shadow-sm transition hover:bg-purple-700"
                                                            title="Adjustment">
                                                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21 3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5"/></svg>
                                                    </button>
                                                    @endif
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        
                        <!-- Pagination -->
                        <div class="mt-6 flex justify-center">
                            {{ $transactions->links() }}
                        </div>
                    @else
                        <div class="text-center py-12">
                            <i class="fas fa-wallet text-gray-400 text-5xl mb-4"></i>
                            <h5 class="text-gray-700 font-medium mb-2">Belum ada transaksi kas kecil</h5>
                            <p class="text-gray-500 text-sm mb-6">Mulai dengan menambahkan transaksi pertama</p>
                            <div class="flex flex-col items-center gap-3">
                                @if($canAddExpense)
                                    <a href="{{ route('kas-kecil.create') }}" class="inline-flex items-center px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition">
                                        <i class="fas fa-plus mr-2"></i>
                                        Tambah Transaksi Pertama
                                    </a>
                                @else
                                    <button type="button" class="inline-flex items-center px-4 py-2 bg-purple-600 text-white rounded-lg transition disabled:opacity-60" disabled title="Saldo kas kecil masih kosong. Isi saldo dulu untuk bisa mencatat pengeluaran.">
                                        <i class="fas fa-plus mr-2"></i>
                                        Tambah Transaksi Pertama
                                    </button>
                                    @if($canTransferFromOffering)
                                        <button type="button" onclick="openTransferModal()" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                                            <i class="fas fa-exchange-alt mr-2"></i>
                                            Isi Saldo Pertama (Transfer dari Persembahan)
                                        </button>
                                    @else
                                        <p class="text-xs text-amber-800 text-center max-w-md">Untuk mengisi saldo dari persembahan, akun Anda harus memiliki peran <strong>bendahara</strong> atau <strong>gembala-sidang</strong> (atau <strong>admin</strong>). Minta administrator menyesuaikan peran di menu Peran &amp; Hak Akses.</p>
                                    @endif
                                    <p class="text-xs text-gray-500">Pengeluaran kas kecil hanya bisa dibuat jika saldo sudah terisi.</p>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Transfer Modal - Clean & Modern Design -->
@if($canTransferFromOffering)
<div id="transferModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black bg-opacity-50">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl mx-4 max-h-[90vh] overflow-hidden flex flex-col">
        <!-- Modal Header -->
        <div class="bg-gradient-to-r from-purple-600 to-indigo-600 text-white rounded-t-2xl p-6 flex-shrink-0">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center mr-4">
                        <i class="fas fa-exchange-alt text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold">Transfer dari Persembahan</h3>
                        <p class="text-white text-opacity-90 text-sm">Transfer dana ke kas kecil gereja</p>
                    </div>
                </div>
                <button type="button" onclick="closeTransferModal()" class="text-white hover:bg-white hover:bg-opacity-20 rounded-lg p-2 transition">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
        </div>
        
        <!-- Modal Body - Scrollable -->
        <form method="POST" action="{{ route('kas-kecil.transfer-from-offering') }}" id="transferForm" class="flex flex-col flex-1 overflow-hidden">
            @csrf
            <div class="flex-1 overflow-y-auto p-6 bg-gray-50">
                <!-- Saldo Info -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div class="balance-card balance-card-out">
                        <div class="flex items-center">
                            <div class="balance-icon balance-icon-out">
                                <i class="fas fa-hand-holding-usd"></i>
                            </div>
                            <div class="ml-3">
                                <div class="balance-label">Saldo Persembahan</div>
                                <div class="balance-amount text-red-500">
                                    Rp <span id="currentPersembahanBalance">{{ number_format($persembahanBalance ?? 0, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="balance-card balance-card-in">
                        <div class="flex items-center">
                            <div class="balance-icon balance-icon-in">
                                <i class="fas fa-wallet"></i>
                            </div>
                            <div class="ml-3">
                                <div class="balance-label">Saldo Kas Kecil</div>
                                <div class="balance-amount text-green-500">
                                    Rp <span id="currentKasKecilBalance">{{ number_format($kasKecil->current_balance, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                    <!-- Form Fields -->
                <div class="transfer-form-section mb-4">
                    <!-- Jumlah Transfer -->
                    <div class="form-group-custom mb-4">
                        <label class="form-label-custom">
                            <i class="fas fa-money-bill-wave mr-2"></i>
                            Jumlah Transfer
                        </label>
                        <div class="input-group-custom">
                            <span class="input-group-text-custom">Rp</span>
                            <input type="text" 
                                   class="form-control-custom" 
                                   name="amount" 
                                   id="transferAmount"
                                   required 
                                   placeholder="Masukkan jumlah">
                            <input type="hidden" name="amount_numeric" id="amountNumeric">
                        </div>
                        <div class="form-help-text">
                            Saldo tersedia: <strong>Rp <span id="availableBalance">{{ number_format($persembahanBalance ?? 0, 0, ',', '.') }}</span></strong>
                        </div>
                        <div id="amountError" class="form-error-text hidden"></div>
                    </div>

                    <!-- Tanggal -->
                    <div class="form-group-custom">
                        <label class="form-label-custom">
                            <i class="fas fa-calendar mr-2"></i>
                            Tanggal Transfer
                        </label>
                        <input type="date" 
                               class="form-control-custom" 
                               name="transaction_date" 
                               id="transactionDate"
                               value="{{ now()->format('Y-m-d') }}"
                               min="{{ now()->startOfMonth()->format('Y-m-d') }}"
                               max="{{ now()->endOfMonth()->format('Y-m-d') }}"
                               required>
                        <div class="form-help-text">
                            <i class="fas fa-info-circle mr-1"></i>
                            Hanya bisa transfer untuk bulan berjalan ({{ now()->format('F Y') }})
                        </div>
                    </div>
                </div>

                <!-- Preview Section -->
                <div id="previewSection" class="preview-card hidden">
                    <div class="preview-header">
                        <i class="fas fa-eye mr-2"></i>
                        Preview Setelah Transfer
                    </div>
                    <div class="grid grid-cols-2 gap-4 mt-3">
                        <div class="preview-item text-center">
                            <div class="preview-label">Saldo Persembahan</div>
                            <div class="preview-value text-red-500 font-bold" id="previewPersembahan">-</div>
                        </div>
                        <div class="preview-item text-center">
                            <div class="preview-label">Saldo Kas Kecil</div>
                            <div class="preview-value text-green-500 font-bold" id="previewKasKecil">-</div>
                        </div>
                    </div>
                </div>

                <!-- Info Box -->
                <div class="info-box">
                    <div class="info-box-header">
                        <i class="fas fa-info-circle mr-2"></i>
                        Informasi
                    </div>
                    <ul class="info-list">
                        <li>
                            <i class="fas fa-arrow-down text-red-500"></i>
                            Transfer akan mengurangi saldo POS Persembahan
                        </li>
                        <li>
                            <i class="fas fa-arrow-up text-green-500"></i>
                            Saldo Kas Kecil akan bertambah sesuai jumlah transfer
                        </li>
                        <li>
                            <i class="fas fa-file-alt text-blue-500"></i>
                            Transaksi akan tercatat dalam laporan keuangan
                        </li>
                    </ul>
                </div>
            </div>
            
            <!-- Modal Footer -->
            <div class="bg-white border-t border-gray-200 rounded-b-2xl p-6 flex justify-end space-x-3 flex-shrink-0">
                <button type="button" onclick="closeTransferModal()" class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-medium">
                    <i class="fas fa-times mr-2"></i>Batal
                </button>
                <button type="submit" class="px-6 py-2 bg-gradient-to-r from-purple-600 to-indigo-600 text-white rounded-lg hover:from-purple-700 hover:to-indigo-700 transition font-medium shadow-lg" id="submitBtn">
                    <i class="fas fa-exchange-alt mr-2"></i>
                    <span id="submitBtnText">Transfer Sekarang</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endif

<style>
    /* Transfer Modal Styles */
    /* Modal overlay and backdrop */
    #transferModal {
        backdrop-filter: blur(4px);
        transition: opacity 0.3s ease;
    }
    
    #transferModal:not(.hidden) {
        animation: fadeIn 0.3s ease;
        display: flex !important;
    }
    
    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }

    .transfer-icon-wrapper {
        width: 50px;
        height: 50px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.25rem;
    }

    .transfer-modal-body {
        background: #f8fafc;
        padding: 1.5rem;
    }

    /* Balance Cards */
    .balance-card {
        background: white;
        border-radius: 12px;
        padding: 1.25rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        border-left: 4px solid;
    }

    .balance-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.12);
    }

    .balance-card-out {
        border-left-color: #ef4444;
    }

    .balance-card-in {
        border-left-color: #10b981;
    }

    .balance-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        flex-shrink: 0;
    }

    .balance-icon-out {
        background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
        color: #ef4444;
    }

    .balance-icon-in {
        background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
        color: #10b981;
    }

    .balance-label {
        font-size: 0.85rem;
        color: #6b7280;
        margin-bottom: 0.25rem;
    }

    .balance-amount {
        font-size: 1.1rem;
        font-weight: 700;
        line-height: 1.2;
    }

    /* Form Styles */
    .transfer-form-section {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    
    #transferModal > div {
        max-height: 90vh;
    }
    
    #transferForm {
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .form-group-custom {
        position: relative;
    }

    .form-label-custom {
        display: block;
        font-weight: 600;
        color: #374151;
        margin-bottom: 0.5rem;
        font-size: 0.95rem;
    }

    .form-label-custom i {
        color: #667eea;
    }

    .input-group-custom {
        display: flex;
        align-items: stretch;
        background: #f9fafb;
        border: 2px solid #e5e7eb;
        border-radius: 10px;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .input-group-custom:focus-within {
        border-color: #667eea;
        background: white;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .input-group-text-custom {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 0.75rem 1rem;
        font-weight: 600;
        border: none;
        font-size: 1rem;
        display: flex;
        align-items: center;
        flex-shrink: 0;
    }

    .form-control-custom {
        flex: 1;
        border: none;
        padding: 0.75rem 1rem;
        background: transparent;
        font-size: 1rem;
        font-weight: 500;
        color: #1f2937;
        width: 100%;
    }
    
    input[type="date"].form-control-custom {
        width: 100%;
        padding: 0.75rem 1rem;
        background: #f9fafb;
        border: 2px solid #e5e7eb;
        border-radius: 10px;
        font-size: 1rem;
        font-weight: 500;
        color: #1f2937;
        transition: all 0.3s ease;
    }
    
    input[type="date"].form-control-custom:focus {
        outline: none;
        border-color: #667eea;
        background: white;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .form-control-custom:focus {
        outline: none;
        box-shadow: none;
    }

    .form-control-custom::placeholder {
        color: #9ca3af;
    }

    .form-help-text {
        font-size: 0.85rem;
        color: #6b7280;
        margin-top: 0.5rem;
    }

    .form-error-text {
        font-size: 0.85rem;
        color: #ef4444;
        margin-top: 0.5rem;
        font-weight: 500;
    }
    
    .hidden {
        display: none !important;
    }

    /* Preview Card */
    .preview-card {
        background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
        border: 2px solid #3b82f6;
        border-radius: 12px;
        padding: 1.25rem;
        margin-bottom: 1rem;
    }

    .preview-header {
        font-weight: 600;
        color: #1e40af;
        margin-bottom: 0.5rem;
    }

    .preview-item {
        text-align: center;
    }

    .preview-label {
        font-size: 0.8rem;
        color: #6b7280;
        margin-bottom: 0.25rem;
    }

    .preview-value {
        font-size: 1rem;
        font-weight: 700;
    }

    /* Info Box */
    .info-box {
        background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
        border-left: 4px solid #0ea5e9;
        border-radius: 12px;
        padding: 1.25rem;
        margin-top: 0;
    }

    .info-box-header {
        font-weight: 600;
        color: #0369a1;
        margin-bottom: 0.75rem;
    }

    .info-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .info-list li {
        padding: 0.5rem 0;
        font-size: 0.9rem;
        color: #374151;
        display: flex;
        align-items: center;
    }

    .info-list li i {
        margin-right: 0.75rem;
        width: 20px;
    }

    /* Footer */
    .transfer-modal-footer {
        background: white;
        border-top: 1px solid #e5e7eb;
        padding: 1.25rem 1.5rem;
    }

    .btn-primary-transfer {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        border-radius: 10px;
        padding: 0.625rem 1.5rem;
        font-weight: 600;
        color: white;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
    }

    .btn-primary-transfer:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        color: white;
    }

    .btn-primary-transfer:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }

    @media (max-width: 768px) {
        #transferModal > div {
            max-width: calc(100% - 1rem);
            margin: 0.5rem;
        }
        
        .transfer-form-section {
            padding: 1rem;
        }

        .balance-amount {
            font-size: 1rem;
        }
        
        #transferModal .p-6 {
            padding: 1rem;
        }
    }
</style>

<script>
// Global variables - must be available globally
window.currentPersembahanBalance = {{ $persembahanBalance ?? 0 }};
window.currentKasKecilBalance = {{ $kasKecil->current_balance }};

// Function to open transfer modal - must be global
window.openTransferModal = function() {
    console.log('openTransferModal called');
    const modal = document.getElementById('transferModal');
    console.log('Modal found:', !!modal);
    if (modal) {
        console.log('Opening modal...');
        modal.classList.remove('hidden');
        modal.style.display = 'flex';
        modal.style.visibility = 'visible';
        document.body.style.overflow = 'hidden';
        console.log('Modal should be visible');
    } else {
        console.error('Modal element not found!');
        alert('Modal tidak ditemukan. Pastikan halaman sudah dimuat dengan benar.');
    }
    return false;
};

// Function to close transfer modal - must be global
window.closeTransferModal = function() {
    const modal = document.getElementById('transferModal');
    if (modal) {
        modal.classList.add('hidden');
        modal.style.display = 'none';
        document.body.style.overflow = '';
        
        // Reset form
        const transferForm = document.getElementById('transferForm');
        if (transferForm) {
            transferForm.reset();
        }
        
        // Reset preview and errors
        const transferAmount = document.getElementById('transferAmount');
        const amountError = document.getElementById('amountError');
        const previewSection = document.getElementById('previewSection');
        const submitBtn = document.getElementById('submitBtn');
        
        if (transferAmount) transferAmount.value = '';
        if (amountError) amountError.classList.add('hidden');
        if (previewSection) previewSection.classList.add('hidden');
        if (submitBtn) submitBtn.disabled = false;
        
        // Reset transaction date
        const transactionDate = document.getElementById('transactionDate');
        if (transactionDate) {
            transactionDate.value = '{{ now()->format("Y-m-d") }}';
        }
    }
};

// Close modal when clicking outside
document.addEventListener('click', function(e) {
    const modal = document.getElementById('transferModal');
    if (modal && e.target === modal) {
        closeTransferModal();
    }
});

// Format number with thousand separators
function formatCurrency(value) {
    const numericValue = value.toString().replace(/\D/g, '');
    if (!numericValue) return '';
    return numericValue.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

// Parse formatted currency to numeric
function parseCurrency(value) {
    return parseFloat(value.toString().replace(/\./g, '')) || 0;
}

document.addEventListener('DOMContentLoaded', function() {
    const transferModal = document.getElementById('transferModal');
    const transferAmount = document.getElementById('transferAmount');
    const amountNumeric = document.getElementById('amountNumeric');
    const amountError = document.getElementById('amountError');
    const previewSection = document.getElementById('previewSection');
    const submitBtn = document.getElementById('submitBtn');
    const submitBtnText = document.getElementById('submitBtnText');
    const transferForm = document.getElementById('transferForm');
    
    if (!transferModal || !transferAmount || !transferForm) {
        console.error('Required elements not found:', {
            modal: !!transferModal,
            amount: !!transferAmount,
            form: !!transferForm
        });
        return;
    }
    
    // Use global variables
    const currentPersembahanBalance = window.currentPersembahanBalance;
    const currentKasKecilBalance = window.currentKasKecilBalance;

    // Update preview
    function updatePreview() {
        const amount = parseCurrency(transferAmount.value);
        
        if (amount > 0) {
            // Validate amount
            if (amount > window.currentPersembahanBalance) {
                amountError.textContent = 'Jumlah melebihi saldo persembahan yang tersedia';
                amountError.classList.remove('hidden');
                previewSection.classList.add('hidden');
                submitBtn.disabled = true;
                return;
            } else if (amount < 1) {
                amountError.textContent = 'Jumlah minimum adalah Rp 1';
                amountError.classList.remove('hidden');
                previewSection.classList.add('hidden');
                submitBtn.disabled = true;
                return;
            } else {
                amountError.classList.add('hidden');
                previewSection.classList.remove('hidden');
                submitBtn.disabled = false;
            }
            
            const newPersembahan = window.currentPersembahanBalance - amount;
            const newKasKecil = window.currentKasKecilBalance + amount;
            
            document.getElementById('previewPersembahan').textContent = 'Rp ' + formatCurrency(newPersembahan);
            document.getElementById('previewKasKecil').textContent = 'Rp ' + formatCurrency(newKasKecil);
        } else {
            previewSection.classList.add('hidden');
            amountError.classList.add('hidden');
            submitBtn.disabled = true;
        }
    }

    // Handle input formatting
    transferAmount.addEventListener('input', function(e) {
        const formatted = formatCurrency(this.value);
        this.value = formatted;
        amountNumeric.value = parseCurrency(formatted);
        updatePreview();
    });

    // Form submission
    if (transferForm) {
        transferForm.addEventListener('submit', function(e) {
            if (!transferAmount || !submitBtn || !submitBtnText) return;
            
            const amount = parseCurrency(transferAmount.value);
            
            if (amount < 1) {
                e.preventDefault();
                if (amountError) {
                    amountError.textContent = 'Jumlah minimum adalah Rp 1';
                    amountError.classList.remove('hidden');
                }
                return false;
            }
            
            if (amount > window.currentPersembahanBalance) {
                e.preventDefault();
                if (amountError) {
                    amountError.textContent = 'Jumlah melebihi saldo persembahan yang tersedia';
                    amountError.classList.remove('hidden');
                }
                return false;
            }

            // Set loading state
            submitBtn.disabled = true;
            if (submitBtnText) {
                submitBtnText.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Memproses...';
            }
        });
    }
});

// Function to close adjustment modal
window.closeAdjustmentModal = function() {
    document.getElementById('adjustmentModal').classList.add('hidden');
    document.getElementById('adjustmentModal').style.display = 'none';
    document.body.style.overflow = '';
    document.getElementById('adjustmentForm').reset();
};

// Close adjustment modal when clicking outside
document.addEventListener('click', function(e) {
    const modal = document.getElementById('adjustmentModal');
    if (modal && e.target === modal) {
        closeAdjustmentModal();
    }
});

// Format adjustment amount input
document.addEventListener('DOMContentLoaded', function() {
    const adjustmentAmount = document.getElementById('adjustmentAmount');
    const adjustmentAmountNumeric = document.getElementById('adjustmentAmountNumeric');
    const adjustmentForm = document.getElementById('adjustmentForm');
    
    if (adjustmentAmount && adjustmentAmountNumeric) {
        adjustmentAmount.addEventListener('input', function(e) {
            // Preserve negative sign if exists
            let value = this.value;
            const isNegative = value.startsWith('-');
            
            // Remove all non-digit characters (termasuk titik dan koma yang sudah ada)
            let numericValue = value.replace(/[^\d]/g, '');
            
            if (numericValue) {
                // Format dengan titik sebagai pemisah ribuan
                const formatted = numericValue.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                this.value = isNegative ? '-' + formatted : formatted;
                
                // Simpan nilai numeric tanpa format (dengan tanda minus jika ada)
                // Pastikan nilai numeric selalu berupa string angka murni
                adjustmentAmountNumeric.value = isNegative ? '-' + numericValue : numericValue;
                
                // Update preview
                updateAdjustmentPreview(parseFloat(numericValue), isNegative);
            } else {
                this.value = '';
                adjustmentAmountNumeric.value = '';
                document.getElementById('adjustmentPreview').classList.add('hidden');
            }
        });
        
        // Function to update adjustment preview
        function updateAdjustmentPreview(amount, isNegative) {
            const currentBalance = window.currentKasKecilBalanceForAdjustment || 0;
            const previewDiv = document.getElementById('adjustmentPreview');
            const newBalanceSpan = document.getElementById('adjustmentNewBalance');
            const changeSpan = document.getElementById('adjustmentChange');
            
            if (amount > 0) {
                let newBalance;
                let changeText;
                let changeColor;
                
                if (isNegative) {
                    newBalance = currentBalance - amount;
                    changeText = 'Saldo akan berkurang sebesar Rp ' + formatCurrency(amount);
                    changeColor = 'text-red-600';
                } else {
                    newBalance = currentBalance + amount;
                    changeText = 'Saldo akan bertambah sebesar Rp ' + formatCurrency(amount);
                    changeColor = 'text-green-600';
                }
                
                newBalanceSpan.textContent = 'Rp ' + formatCurrency(newBalance);
                changeSpan.textContent = changeText;
                changeSpan.className = 'font-medium ' + changeColor;
                previewDiv.classList.remove('hidden');
            } else {
                previewDiv.classList.add('hidden');
            }
        }
        
        // Juga update saat blur untuk memastikan nilai terisi
        adjustmentAmount.addEventListener('blur', function(e) {
            let value = this.value;
            const isNegative = value.startsWith('-');
            let numericValue = value.replace(/[^\d]/g, '');
            
            if (numericValue && numericValue !== '0') {
                adjustmentAmountNumeric.value = isNegative ? '-' + numericValue : numericValue;
                updateAdjustmentPreview(parseFloat(numericValue), isNegative);
            } else {
                document.getElementById('adjustmentPreview').classList.add('hidden');
            }
        });
        
        // Ensure numeric value is set on form submit
        if (adjustmentForm) {
            adjustmentForm.addEventListener('submit', function(e) {
                // Pastikan nilai numeric selalu diisi sebelum submit
                let value = adjustmentAmount.value;
                const isNegative = value.startsWith('-');
                
                // Remove all non-digit characters (termasuk titik dan koma)
                let numericValue = value.replace(/[^\d]/g, '');
                
                if (!numericValue || numericValue === '0') {
                    e.preventDefault();
                    alert('Jumlah adjustment harus lebih dari 0');
                    adjustmentAmount.focus();
                    return false;
                }
                
                // Pastikan nilai numeric terisi dengan benar (tanpa format titik, hanya angka)
                const finalNumericValue = isNegative ? '-' + numericValue : numericValue;
                
                // Set nilai ke hidden input - PASTIKAN nilai terisi sebelum submit
                adjustmentAmountNumeric.value = finalNumericValue;
                
                // Validasi: pastikan nilai numeric tidak kosong dan valid
                if (!adjustmentAmountNumeric.value || adjustmentAmountNumeric.value === '0' || adjustmentAmountNumeric.value === '-0') {
                    e.preventDefault();
                    alert('Terjadi kesalahan dalam format jumlah. Silakan coba lagi.');
                    adjustmentAmount.focus();
                    return false;
                }
                
                // Debug log untuk troubleshooting
                console.log('=== Adjustment Form Submit ===');
                console.log('Formatted Amount (display):', adjustmentAmount.value);
                console.log('Numeric Value (extracted):', numericValue);
                console.log('Final Numeric Value:', finalNumericValue);
                console.log('Hidden Input Value:', adjustmentAmountNumeric.value);
                console.log('Hidden Input Element:', adjustmentAmountNumeric);
                
                // Double check: pastikan nilai numeric adalah angka valid
                const numericCheck = parseFloat(finalNumericValue.replace(/[^\d-]/g, ''));
                if (isNaN(numericCheck) || numericCheck === 0) {
                    e.preventDefault();
                    alert('Jumlah adjustment tidak valid. Silakan coba lagi.');
                    adjustmentAmount.focus();
                    return false;
                }
                
                // Final validation: pastikan hidden input benar-benar terisi
                if (!adjustmentAmountNumeric.value || adjustmentAmountNumeric.value.trim() === '') {
                    e.preventDefault();
                    console.error('ERROR: Hidden input is empty!');
                    alert('Terjadi kesalahan: nilai tidak terisi. Silakan refresh halaman dan coba lagi.');
                    return false;
                }
            });
        }
    }
});
</script>

<!-- Adjustment Modal -->
<div id="adjustmentModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black bg-opacity-50">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl mx-4 max-h-[90vh] overflow-hidden flex flex-col">
        <!-- Modal Header -->
        <div class="bg-gradient-to-r from-purple-600 to-indigo-600 text-white rounded-t-2xl p-6 flex-shrink-0">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-2xl font-bold">Buat Adjustment</h3>
                    <p class="text-purple-100 mt-1">Koreksi transaksi yang sudah disetujui</p>
                </div>
                <button onclick="closeAdjustmentModal()" class="text-white hover:text-purple-200 transition">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>
        </div>

        <!-- Modal Body -->
        <form method="POST" id="adjustmentForm" action="" class="flex flex-col flex-1 overflow-hidden">
            @csrf
            <input type="hidden" name="adjustment_transaction_id" id="adjustmentTransactionId">
            
            <div class="flex-1 overflow-y-auto p-6 bg-gray-50">
                <!-- Original Transaction Info -->
                <div class="bg-white rounded-lg p-4 mb-6 border border-gray-200">
                    <h4 class="font-semibold text-gray-900 mb-3">Informasi Transaksi Asli</h4>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Nomor Referensi:</span>
                            <span class="font-medium text-gray-900" id="adjustmentReferenceNumber"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Tipe Transaksi:</span>
                            <span class="font-medium text-gray-900" id="adjustmentOriginalType"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Jumlah Asli:</span>
                            <span class="font-medium text-gray-900" id="adjustmentOriginalAmount"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Deskripsi:</span>
                            <span class="font-medium text-gray-900 text-right" id="adjustmentOriginalDescription"></span>
                        </div>
                    </div>
                </div>
                
                <!-- Current Balance Info -->
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                    <div class="flex justify-between items-center">
                        <span class="text-sm font-semibold text-gray-700">Saldo Kas Kecil Saat Ini:</span>
                        <span class="text-lg font-bold text-blue-600" id="adjustmentCurrentBalance"></span>
                    </div>
                </div>

                <!-- Adjustment Amount -->
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-money-bill-wave mr-2 text-green-600"></i>
                        Jumlah Adjustment <span class="text-red-500">*</span>
                    </label>
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3 mb-3">
                        <p class="text-sm text-yellow-800 mb-2">
                            <i class="fas fa-info-circle mr-2"></i>
                            <strong>Cara Kerja Adjustment:</strong>
                        </p>
                        <ul class="text-sm text-yellow-800 space-y-1 ml-6 list-disc">
                            <li><strong>Nilai Positif</strong> = Menambah saldo kas kecil (untuk koreksi jika transaksi debit terlalu besar atau credit terlalu kecil)</li>
                            <li><strong>Nilai Negatif</strong> = Mengurangi saldo kas kecil (untuk koreksi jika transaksi debit terlalu kecil atau credit terlalu besar)</li>
                        </ul>
                        <div class="mt-3 pt-3 border-t border-yellow-300">
                            <p class="text-xs text-yellow-700">
                                <strong>Contoh:</strong> Jika transaksi pengeluaran (debit) seharusnya Rp 100.000 tapi terinput Rp 300.000, 
                                masukkan <strong>-200.000</strong> untuk mengoreksi.
                            </p>
                        </div>
                    </div>
                    <div class="relative">
                        <input type="text" 
                               name="adjustment_amount" 
                               id="adjustmentAmount"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                               placeholder="0"
                               required>
                        <input type="hidden" name="adjustment_amount_numeric" id="adjustmentAmountNumeric">
                        <div class="absolute inset-y-0 right-0 flex items-center pr-4">
                            <span class="text-gray-500 font-medium">Rp</span>
                        </div>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Gunakan tanda minus (-) di depan angka untuk mengurangi saldo</p>
                    
                    <!-- Preview Saldo Setelah Adjustment -->
                    <div id="adjustmentPreview" class="hidden mt-4 bg-green-50 border border-green-200 rounded-lg p-4">
                        <div class="flex justify-between items-center">
                            <span class="text-sm font-semibold text-gray-700">Saldo Setelah Adjustment:</span>
                            <span class="text-lg font-bold text-green-600" id="adjustmentNewBalance">-</span>
                        </div>
                        <div class="mt-2 text-xs text-gray-600">
                            <span id="adjustmentChange" class="font-medium"></span>
                        </div>
                    </div>
                </div>

                <!-- Adjustment Description -->
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-align-left mr-2 text-purple-600"></i>
                        Keterangan Adjustment <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="adjustment_description" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                           placeholder="Contoh: Koreksi jumlah yang salah input"
                           required>
                </div>

                <!-- Adjustment Notes -->
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-sticky-note mr-2 text-yellow-600"></i>
                        Catatan (Opsional)
                    </label>
                    <textarea name="adjustment_notes" 
                              rows="3"
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                              placeholder="Tambahkan catatan tambahan jika diperlukan"></textarea>
                </div>

                <!-- Adjustment Date -->
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-calendar-alt mr-2 text-blue-600"></i>
                        Tanggal Adjustment <span class="text-red-500">*</span>
                    </label>
                    <input type="date" 
                           name="adjustment_date" 
                           value="{{ now()->format('Y-m-d') }}"
                           min="{{ now()->startOfMonth()->format('Y-m-d') }}"
                           max="{{ now()->endOfMonth()->format('Y-m-d') }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                           required>
                    <p class="text-xs text-gray-500 mt-1">Hanya bisa membuat adjustment untuk bulan berjalan</p>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="p-6 bg-white border-t border-gray-200 flex items-center justify-between">
                <button type="button" onclick="closeAdjustmentModal()" class="px-6 py-3 text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                    Batal
                </button>
                <button type="submit" id="submitAdjustmentBtn" class="px-6 py-3 bg-gradient-to-r from-purple-600 to-indigo-600 text-white rounded-lg hover:from-purple-700 hover:to-indigo-700 transition font-semibold">
                    <i class="fas fa-save mr-2"></i>Buat Adjustment
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Override openAdjustmentModal function to set form action
window.openAdjustmentModal = function(transactionId, referenceNumber, originalAmount, originalDescription, originalType, currentBalance) {
    document.getElementById('adjustmentTransactionId').value = transactionId;
    document.getElementById('adjustmentReferenceNumber').textContent = referenceNumber;
    
    // Set type label
    const typeLabel = originalType === 'debit' ? 'Pengeluaran (Debit)' : 'Pemasukan (Credit)';
    const typeColor = originalType === 'debit' ? 'text-red-600' : 'text-green-600';
    document.getElementById('adjustmentOriginalType').innerHTML = '<span class="' + typeColor + ' font-semibold">' + typeLabel + '</span>';
    
    document.getElementById('adjustmentOriginalAmount').textContent = 'Rp ' + formatCurrency(originalAmount);
    document.getElementById('adjustmentOriginalDescription').textContent = originalDescription;
    document.getElementById('adjustmentCurrentBalance').textContent = 'Rp ' + formatCurrency(currentBalance);
    
    // Store current balance for preview calculation
    window.currentKasKecilBalanceForAdjustment = currentBalance;
    
    document.getElementById('adjustmentForm').action = '{{ url("kas-kecil") }}/' + transactionId + '/adjustment';
    document.getElementById('adjustmentModal').classList.remove('hidden');
    document.getElementById('adjustmentModal').style.display = 'flex';
    document.body.style.overflow = 'hidden';
    
    // Reset preview
    document.getElementById('adjustmentPreview').classList.add('hidden');
    document.getElementById('adjustmentAmount').value = '';
    document.getElementById('adjustmentAmountNumeric').value = '';
};
</script>
@endsection