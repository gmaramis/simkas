@extends('layouts.dashboard')

@section('title', 'Kas Kecil')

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
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h4 class="mb-1">
                            <i class="fas fa-wallet me-2"></i>
                            Kas Kecil Gereja
                        </h4>
                        <p class="mb-0 opacity-75">Pengelolaan kas kecil untuk biaya operasional gereja</p>
                    </div>
                    <div class="text-end">
                        <h5 class="mb-0">Rp {{ number_format($kasKecil->current_balance, 0, ',', '.') }}</h5>
                        <small class="opacity-75">Saldo Saat Ini</small>
                    </div>
                </div>
            </div>
            
            <!-- Stats Cards - Compact -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-content">
                        <div class="stat-icon primary">
                            <i class="fas fa-wallet"></i>
                        </div>
                        <div class="stat-info">
                            <div class="stat-value">Rp {{ number_format($stats['current_balance'], 0, ',', '.') }}</div>
                            <div class="stat-label">Saldo Kas Kecil</div>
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
                <div class="stat-card pending">
                    <div class="stat-content">
                        <div class="stat-icon pending">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stat-info">
                            <div class="stat-value">{{ $stats['pending_transactions'] }}</div>
                            <div class="stat-label">Menunggu Persetujuan</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="action-card">
                <h6 class="mb-2">
                    <i class="fas fa-tools me-2"></i>
                    Aksi Kas Kecil
                </h6>
                <div class="d-flex flex-wrap">
                    <a href="{{ route('kas-kecil.create') }}" class="btn-action">
                        <i class="fas fa-plus me-1"></i>
                        Tambah Transaksi
                    </a>
                    <button type="button" class="btn-action" onclick="if(typeof openTransferModal === 'function') { openTransferModal(); } else { alert('Fungsi belum dimuat. Silakan refresh halaman.'); } return false;">
                        <i class="fas fa-exchange-alt me-1"></i>
                        Transfer dari Persembahan
                    </button>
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
                                        <div class="flex items-center gap-3 mb-2">
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $transaction->type === 'debit' ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                                                {{ $transaction->type_label }}
                                            </span>
                                            <span class="text-sm text-gray-600">{{ $transaction->transaction_type_label }}</span>
                                        </div>
                                        
                                        <!-- Description -->
                                        <div class="font-medium text-gray-900 mb-1">{{ $transaction->description }}</div>
                                        
                                        <!-- Date & Amount Row -->
                                        <div class="flex items-center gap-4 mt-2">
                                            <span class="text-sm text-gray-500">
                                                <i class="fas fa-calendar mr-1"></i>
                                                {{ \Carbon\Carbon::parse($transaction->transaction_date)->format('d M Y') }}
                                            </span>
                                            <span class="text-sm font-semibold {{ $transaction->type === 'debit' ? 'text-red-600' : 'text-green-600' }}">
                                                {{ $transaction->type === 'debit' ? '-' : '+' }}Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <!-- Right Side - Balance & Actions -->
                                    <div class="flex items-start gap-4">
                                        <!-- Saldo Setelah -->
                                        <div class="text-right">
                                            <div class="text-xs text-gray-500 mb-1">Saldo Setelah</div>
                                            <div class="font-semibold text-gray-900">Rp {{ number_format($transaction->balance_after, 0, ',', '.') }}</div>
                                        </div>
                                        
                                        <!-- Status & Actions -->
                                        <div class="flex items-center gap-2">
                                            @php
                                                $transactionDate = \Carbon\Carbon::parse($transaction->transaction_date);
                                                $isPastMonth = $transactionDate->lt(now()->startOfMonth());
                                                $canManage = !$isPastMonth && !$transaction->is_approved;
                                            @endphp
                                            
                                            @if(!$transaction->is_approved)
                                                <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-medium">
                                                    Menunggu
                                                </span>
                                                @if($isPastMonth)
                                                    <span class="px-2 py-1 bg-gray-100 text-gray-600 rounded-full text-xs font-medium" title="Transaksi dari bulan yang sudah lewat tidak dapat dikelola">
                                                        <i class="fas fa-lock mr-1"></i>Bulan Lalu
                                                    </span>
                                                @elseif(auth()->user()->hasRole('gembala-sidang'))
                                                    <div class="flex gap-1">
                                                        <form method="POST" action="{{ route('kas-kecil.approve', $transaction->id) }}" class="inline">
                                                            @csrf
                                                            <button type="submit" class="p-1.5 bg-green-500 text-white rounded hover:bg-green-600 transition" title="Setujui">
                                                                <i class="fas fa-check text-xs"></i>
                                                            </button>
                                                        </form>
                                                        <form method="POST" action="{{ route('kas-kecil.reject', $transaction->id) }}" class="inline">
                                                            @csrf
                                                            <button type="submit" class="p-1.5 bg-red-500 text-white rounded hover:bg-red-600 transition" title="Tolak">
                                                                <i class="fas fa-times text-xs"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                @endif
                                            @else
                                                <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-medium">
                                                    Disetujui
                                                </span>
                                                @if($isPastMonth)
                                                    <span class="px-2 py-1 bg-gray-100 text-gray-600 rounded-full text-xs font-medium" title="Transaksi dari bulan yang sudah lewat">
                                                        <i class="fas fa-calendar-minus mr-1"></i>{{ $transactionDate->format('M Y') }}
                                                    </span>
                                                @endif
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
                            <a href="{{ route('kas-kecil.create') }}" class="inline-flex items-center px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition">
                                <i class="fas fa-plus mr-2"></i>
                                Tambah Transaksi Pertama
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Transfer Modal - Clean & Modern Design -->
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
</script>
@endsection