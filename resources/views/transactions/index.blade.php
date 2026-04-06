@extends('layouts.dashboard')

@section('title', 'Transaksi - Simkas')
@section('page-title', 'Transaksi')

@section('content')
<div class="space-y-6">
    <!-- Header with Actions -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Transaksi Keuangan</h1>
            <p class="text-gray-600 mt-2">Kelola pemasukan dan pengeluaran. Pengeluaran melalui pengajuan: nominal disetujui = plafon; setelah belanja, selesaikan realisasi (nota + jumlah aktual) di menu Realisasi — selisih lebih murah dikembalikan ke saldo POS.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <button onclick="addIncome()" class="bg-gradient-to-r from-green-500 to-green-600 text-white px-6 py-3 rounded-lg hover:from-green-600 hover:to-green-700 transition duration-300 flex items-center shadow-lg">
                <i class="fas fa-plus mr-2"></i>Tambah Pemasukan
            </button>
            <button onclick="addExpense()" type="button" class="bg-gradient-to-r from-red-500 to-red-600 text-white px-6 py-3 rounded-lg hover:from-red-600 hover:to-red-700 transition duration-300 flex items-center shadow-lg">
                <i class="fas fa-minus mr-2"></i>Ajukan Pengeluaran
            </button>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200">
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-bold text-gray-900">Filter Transaksi</h2>
                <button onclick="toggleFilter()" id="filterToggle" class="bg-blue-100 text-blue-600 px-4 py-2 rounded-lg hover:bg-blue-200 transition duration-300 flex items-center">
                    <i class="fas fa-filter mr-2"></i>Filter
                </button>
            </div>
            
            <!-- Active Filters Display -->
            @if(request()->hasAny(['start_date', 'end_date', 'month', 'year', 'pos_id', 'type']))
            <div class="mt-4 p-3 bg-blue-50 border border-blue-200 rounded-lg">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <i class="fas fa-info-circle text-blue-600 mr-2"></i>
                        <span class="text-sm font-medium text-blue-800">Filter Aktif:</span>
                    </div>
                    <a href="{{ route('transactions.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                        <i class="fas fa-times mr-1"></i>Hapus Semua Filter
                    </a>
                </div>
                <div class="mt-2 flex flex-wrap gap-2">
                    @if(request('start_date'))
                        <span class="inline-flex items-center px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">
                            <i class="fas fa-calendar-start mr-1"></i>Dari: {{ request('start_date') }}
                        </span>
                    @endif
                    @if(request('end_date'))
                        <span class="inline-flex items-center px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">
                            <i class="fas fa-calendar-end mr-1"></i>Sampai: {{ request('end_date') }}
                        </span>
                    @endif
                    @if(request('month'))
                        <span class="inline-flex items-center px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">
                            <i class="fas fa-calendar mr-1"></i>Bulan: {{ \Carbon\Carbon::create()->month((int)request('month'))->format('F') }}
                        </span>
                    @endif
                    @if(request('year'))
                        <span class="inline-flex items-center px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">
                            <i class="fas fa-calendar mr-1"></i>Tahun: {{ request('year') }}
                        </span>
                    @endif
                    @if(request('pos_id'))
                        <span class="inline-flex items-center px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">
                            <i class="fas fa-building mr-1"></i>POS: {{ $pos->where('id', request('pos_id'))->first()->name ?? 'Unknown' }}
                        </span>
                    @endif
                    @if(request('type'))
                        <span class="inline-flex items-center px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">
                            <i class="fas fa-tag mr-1"></i>Jenis: {{ request('type') == 'INCOME' ? 'Pemasukan' : (request('type') == 'EXPENSE' ? 'Pengeluaran' : 'Transfer') }}
                        </span>
                    @endif
                </div>
            </div>
            @endif
            
            <!-- Filter Form -->
            <div id="filterForm" class="mt-4 p-4 bg-gray-50 rounded-lg">
                <form method="GET" action="{{ route('transactions.index') }}" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- Date Range -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Mulai</label>
                        <input type="date" name="start_date" value="{{ request('start_date') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Akhir</label>
                        <input type="date" name="end_date" value="{{ request('end_date') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    
                    <!-- Month Filter -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Bulan</label>
                        <select name="month" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Semua Bulan</option>
                            @for($i = 1; $i <= 12; $i++)
                                <option value="{{ $i }}" {{ request('month') == $i ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::create()->month((int)$i)->format('F') }}
                                </option>
                            @endfor
                        </select>
                    </div>
                    
                    <!-- Year Filter -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tahun</label>
                        <select name="year" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Semua Tahun</option>
                            @for($year = now()->year; $year >= now()->year - 5; $year--)
                                <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>{{ $year }}</option>
                            @endfor
                        </select>
                    </div>
                    
                    <!-- POS Filter -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">POS</label>
                        <select name="pos_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Semua POS</option>
                            @foreach($pos as $posItem)
                                <option value="{{ $posItem->id }}" {{ request('pos_id') == $posItem->id ? 'selected' : '' }}>
                                    {{ $posItem->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <!-- Type Filter -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Transaksi</label>
                        <select name="type" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Semua Jenis</option>
                            <option value="INCOME" {{ request('type') == 'INCOME' ? 'selected' : '' }}>Pemasukan</option>
                            <option value="EXPENSE" {{ request('type') == 'EXPENSE' ? 'selected' : '' }}>Pengeluaran</option>
                            <option value="TRANSFER" {{ request('type') == 'TRANSFER' ? 'selected' : '' }}>Transfer</option>
                        </select>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="flex space-x-2">
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition duration-300 flex items-center">
                            <i class="fas fa-search mr-2"></i>Filter
                        </button>
                        <a href="{{ route('transactions.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition duration-300 flex items-center">
                            <i class="fas fa-times mr-2"></i>Reset
                        </a>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Transactions List -->
        <div class="p-6">
            @if($transactions->count() > 0)
                <div class="space-y-4">
                    @foreach($transactions as $transaction)
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition duration-300">
                        <div class="flex items-center">
                            <div class="p-3 bg-blue-100 rounded-lg mr-4">
                                @if($transaction->type == 'INCOME')
                                    <i class="fas fa-arrow-up text-green-600 text-lg"></i>
                                @elseif($transaction->type == 'EXPENSE')
                                    <i class="fas fa-arrow-down text-red-600 text-lg"></i>
                                @else
                                    <i class="fas fa-exchange-alt text-blue-600 text-lg"></i>
                                @endif
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">{{ $transaction->description }}</p>
                                <p class="text-sm text-gray-500">
                                    {{ $transaction->pos->name }}
                                    @if($transaction->type == 'INCOME' && $transaction->incomeSource)
                                        • {{ $transaction->incomeSource->name }}
                                        @if($transaction->ibadah)
                                            ({{ $transaction->ibadah->name }})
                                        @endif
                                    @endif
                                    • {{ $transaction->created_at->format('d M Y H:i') }}
                                </p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-semibold {{ $transaction->type == 'INCOME' ? 'text-green-600' : 'text-red-600' }}">
                                {{ $transaction->type == 'INCOME' ? '+' : '-' }}Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                            </p>
                            @if($transaction->type == 'INCOME')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            @elseif($transaction->type == 'EXPENSE')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                            @endif
                                {{ $transaction->type == 'INCOME' ? 'Pemasukan' : ($transaction->type == 'EXPENSE' ? 'Pengeluaran' : 'Transfer') }}
                            </span>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <!-- Enhanced Pagination -->
                <div class="mt-6">
                    <div class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm">
                        <div class="flex flex-col sm:flex-row items-center justify-between space-y-3 sm:space-y-0">
                            <!-- Pagination Info -->
                            <div class="flex items-center text-sm text-gray-700">
                                <i class="fas fa-info-circle mr-2 text-blue-500"></i>
                                <span>
                                    Menampilkan 
                                    <span class="font-semibold">{{ $transactions->firstItem() ?? 0 }}</span>
                                    sampai 
                                    <span class="font-semibold">{{ $transactions->lastItem() ?? 0 }}</span>
                                    dari 
                                    <span class="font-semibold">{{ $transactions->total() }}</span>
                                    transaksi
                                </span>
                            </div>
                            
                            <!-- Pagination Controls -->
                            <div class="flex items-center space-x-2">
                                <!-- Previous Button -->
                                @if($transactions->onFirstPage())
                                    <span class="px-3 py-2 text-gray-400 bg-gray-100 rounded-lg cursor-not-allowed">
                                        <i class="fas fa-chevron-left mr-1"></i>Sebelumnya
                                    </span>
                                @else
                                    <a href="{{ $transactions->previousPageUrl() }}" class="px-3 py-2 text-gray-600 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 hover:border-gray-400 transition duration-200 pagination-link">
                                        <i class="fas fa-chevron-left mr-1"></i>Sebelumnya
                                    </a>
                                @endif
                                
                                <!-- Page Numbers -->
                                <div class="flex items-center space-x-1">
                                    @php
                                        $start = max(1, $transactions->currentPage() - 2);
                                        $end = min($transactions->lastPage(), $transactions->currentPage() + 2);
                                        
                                        // Show first page if not in range
                                        if ($start > 1) {
                                            echo '<a href="' . $transactions->url(1) . '" class="px-3 py-2 text-gray-600 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 hover:border-gray-400 transition duration-200">1</a>';
                                            if ($start > 2) {
                                                echo '<span class="px-2 text-gray-400">...</span>';
                                            }
                                        }
                                        
                                        // Show pages in range
                                        for ($i = $start; $i <= $end; $i++) {
                                            if ($i == $transactions->currentPage()) {
                                                echo '<span class="px-3 py-2 text-white bg-blue-600 rounded-lg font-semibold">' . $i . '</span>';
                                            } else {
                                                echo '<a href="' . $transactions->url($i) . '" class="px-3 py-2 text-gray-600 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 hover:border-gray-400 transition duration-200">' . $i . '</a>';
                                            }
                                        }
                                        
                                        // Show last page if not in range
                                        if ($end < $transactions->lastPage()) {
                                            if ($end < $transactions->lastPage() - 1) {
                                                echo '<span class="px-2 text-gray-400">...</span>';
                                            }
                                            echo '<a href="' . $transactions->url($transactions->lastPage()) . '" class="px-3 py-2 text-gray-600 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 hover:border-gray-400 transition duration-200">' . $transactions->lastPage() . '</a>';
                                        }
                                    @endphp
                                </div>
                                
                                <!-- Next Button -->
                                @if($transactions->hasMorePages())
                                    <a href="{{ $transactions->nextPageUrl() }}" class="px-3 py-2 text-gray-600 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 hover:border-gray-400 transition duration-200 pagination-link">
                                        Selanjutnya<i class="fas fa-chevron-right ml-1"></i>
                                    </a>
                                @else
                                    <span class="px-3 py-2 text-gray-400 bg-gray-100 rounded-lg cursor-not-allowed">
                                        Selanjutnya<i class="fas fa-chevron-right ml-1"></i>
                                    </span>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Quick Jump & Items Per Page -->
                        <div class="mt-4 pt-4 border-t border-gray-200">
                            <div class="flex flex-col sm:flex-row items-center justify-between space-y-3 sm:space-y-0">
                                <!-- Quick Jump -->
                                @if($transactions->lastPage() > 5)
                                <div class="flex items-center space-x-2">
                                    <span class="text-sm text-gray-600">Lompat ke halaman:</span>
                                    <select onchange="jumpToPage(this.value)" class="px-3 py-1 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                        @for($i = 1; $i <= $transactions->lastPage(); $i++)
                                            <option value="{{ $i }}" {{ $i == $transactions->currentPage() ? 'selected' : '' }}>
                                                Halaman {{ $i }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>
                                @endif
                                
                                <!-- Items Per Page -->
                                <div class="flex items-center space-x-2">
                                    <span class="text-sm text-gray-600">Tampilkan:</span>
                                    <select onchange="changeItemsPerPage(this.value)" class="px-3 py-1 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                        <option value="10" {{ request('per_page', 15) == 10 ? 'selected' : '' }}>10 per halaman</option>
                                        <option value="15" {{ request('per_page', 15) == 15 ? 'selected' : '' }}>15 per halaman</option>
                                        <option value="25" {{ request('per_page', 15) == 25 ? 'selected' : '' }}>25 per halaman</option>
                                        <option value="50" {{ request('per_page', 15) == 50 ? 'selected' : '' }}>50 per halaman</option>
                                        <option value="100" {{ request('per_page', 15) == 100 ? 'selected' : '' }}>100 per halaman</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="text-center py-12">
                    <i class="fas fa-receipt text-gray-400 text-6xl mb-4"></i>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada transaksi</h3>
                    <p class="text-gray-500 mb-6">Mulai dengan menambahkan pemasukan atau mengajukan pengeluaran</p>
                    <div class="flex flex-wrap justify-center gap-4">
                        <button onclick="addIncome()" class="bg-green-500 text-white px-6 py-3 rounded-lg hover:bg-green-600 transition duration-300 flex items-center">
                            <i class="fas fa-plus mr-2"></i>Tambah Pemasukan
                        </button>
                        <button onclick="addExpense()" type="button" class="bg-red-500 text-white px-6 py-3 rounded-lg hover:bg-red-600 transition duration-300 flex items-center">
                            <i class="fas fa-minus mr-2"></i>Ajukan Pengeluaran
                        </button>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Add Income Modal -->
<div id="incomeModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-md mx-4">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-xl font-bold text-gray-900">Tambah Pemasukan</h3>
        </div>
        <form id="incomeForm" class="p-6">
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Kolekte</label>
                    <select name="income_source_id" id="incomeSourceSelect" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Pilih Jenis Kolekte</option>
                        @foreach($incomeSources as $source)
                            <option value="{{ $source->id }}" data-default-pos="{{ $source->default_pos_id ?? '' }}">
                                {{ $source->name }}
                            </option>
                        @endforeach
                    </select>
                    @if(auth()->user()->hasPermissionTo('manage-income-sources'))
                    <p class="mt-1.5 text-xs text-gray-500">
                        Kelola daftar jenis (tambah / edit / hapus):
                        <a href="{{ route('income-sources.index') }}" class="font-medium text-green-700 hover:text-green-900 underline">buka Jenis Kolekte</a>.
                    </p>
                    @endif
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tujuan POS</label>
                    <select name="pos_id" id="posIdForIncome" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Pilih POS</option>
                        @foreach($pos as $posItem)
                            <option value="{{ $posItem->id }}" @selected((string) request('pos_id') === (string) $posItem->id)>{{ $posItem->name }}</option>
                        @endforeach
                    </select>
                    <p class="text-xs text-gray-500 mt-1">Otomatis terisi sesuai POS default jenis kolekte (boleh diubah).</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Ibadah <span class="text-red-500">*</span></label>
                    <select name="ibadah_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Pilih Ibadah</option>
                        @foreach($ibadah ?? collect() as $i)
                            <option value="{{ $i->id }}">{{ $i->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Transaksi</label>
                    <input type="date" name="transaction_date" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" value="{{ date('Y-m-d') }}">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah</label>
                    <input type="text" name="amount" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Masukkan jumlah (contoh: 1,000,000)" id="amountInput">
                    <input type="hidden" name="amount_numeric" id="amountNumeric">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Keterangan <span class="text-gray-400 text-sm">(Opsional)</span></label>
                    <textarea name="description" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" rows="3" placeholder="Masukkan keterangan (opsional)"></textarea>
                </div>
            </div>
            <div class="flex justify-end space-x-3 mt-6">
                <button type="button" onclick="closeModal('incomeModal')" class="px-4 py-2 text-gray-600 hover:text-gray-800">Batal</button>
                <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition duration-300">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Add Expense Modal -->
<div id="expenseModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-md mx-4">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-xl font-bold text-gray-900">Ajukan Pengeluaran</h3>
        </div>
        <form id="expenseForm" class="p-6">
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">POS Keuangan</label>
                    <select name="pos_id" id="posIdForExpense" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Pilih POS</option>
                        @foreach($pos as $posItem)
                            <option value="{{ $posItem->id }}" @selected((string) request('pos_id') === (string) $posItem->id)>{{ $posItem->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Transaksi</label>
                    <input type="date" name="transaction_date" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" value="{{ date('Y-m-d') }}">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah</label>
                    <input type="text" name="amount" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Masukkan jumlah (contoh: 1,000,000)">
                    <input type="hidden" name="amount_numeric" value="">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Keterangan Pengeluaran <span class="text-red-500">*</span></label>
                    <textarea name="description" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" rows="3" placeholder="Masukkan keterangan pengeluaran (wajib diisi)"></textarea>
                </div>
                @if(isset($kasKecilCategories) && $kasKecilCategories->isNotEmpty())
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Apakah ini termasuk kategori Kas Kecil?</label>
                    <select name="kas_kecil_category_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Tidak — pengeluaran dari saldo POS (diajukan di sini)</option>
                        @foreach($kasKecilCategories as $kkCat)
                            <option value="{{ $kkCat->id }}">Ya — {{ $kkCat->name }} (akan ditolak di halaman ini)</option>
                        @endforeach
                    </select>
                    <p class="mt-1.5 text-xs text-gray-500">Jika pengeluaran Anda sesuai anggaran/rutinitas Kas Kecil, pilih kategori di atas. Sistem hanya menampilkan pemberitahuan penolakan dan tidak menyimpan pengajuan; gunakan menu <strong>Kas Kecil</strong> untuk mengajukan.</p>
                </div>
                @endif
            </div>
            <div class="flex justify-end space-x-3 mt-6">
                <button type="button" onclick="closeModal('expenseModal')" class="px-4 py-2 text-gray-600 hover:text-gray-800">Batal</button>
                <button type="submit" class="bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700 transition duration-300">Ajukan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
window.__transactionPrefill = @json([
    'posId' => request('pos_id'),
    'open' => request('open'),
]);

// Format number with comma delimiter
function formatNumberWithCommas(value) {
    // Remove all non-digit characters
    const numericValue = value.replace(/\D/g, '');
    // Add commas as thousand separators
    return numericValue.replace(/\B(?=(\d{3})+(?!\d))/g, ',');
}

/** Notifikasi toast — fixed + z-index pakai inline style (hindari konflik Tailwind fixed vs relative). */
function showToast(message, type = 'info', duration = 3000, callback = null) {
    document.querySelectorAll('.toast-notification').forEach(function(t) { t.remove(); });

    const typeConfig = {
        success: { bar: '#22c55e', icon: 'fa-check-circle', iconBg: 'bg-green-100', iconColor: 'text-green-600', border: 'border-green-200' },
        error: { bar: '#ef4444', icon: 'fa-exclamation-circle', iconBg: 'bg-red-100', iconColor: 'text-red-600', border: 'border-red-200' },
        warning: { bar: '#eab308', icon: 'fa-exclamation-triangle', iconBg: 'bg-yellow-100', iconColor: 'text-yellow-600', border: 'border-yellow-200' },
        info: { bar: '#3b82f6', icon: 'fa-info-circle', iconBg: 'bg-blue-100', iconColor: 'text-blue-600', border: 'border-blue-200' }
    };
    const config = typeConfig[type] || typeConfig.info;

    const toast = document.createElement('div');
    toast.className = 'toast-notification transform transition-all duration-300 ease-in-out translate-x-full opacity-0';
    toast.setAttribute('role', 'status');
    toast.style.cssText = 'position:fixed;top:1rem;right:1rem;left:auto;bottom:auto;z-index:99999;max-width:min(24rem,calc(100vw - 2rem));width:100%;pointer-events:auto;';

    const shell = document.createElement('div');
    shell.className = 'relative rounded-xl shadow-2xl overflow-hidden border ' + config.border + ' bg-white';

    const row = document.createElement('div');
    row.className = 'p-4 flex items-start space-x-3';

    const iconCol = document.createElement('div');
    iconCol.className = 'flex-shrink-0';
    iconCol.innerHTML = '<div class="w-8 h-8 ' + config.iconBg + ' rounded-full flex items-center justify-center"><i class="fas ' + config.icon + ' ' + config.iconColor + ' text-sm"></i></div>';

    const textCol = document.createElement('div');
    textCol.className = 'flex-1 min-w-0';

    const p = document.createElement('p');
    p.className = 'text-sm font-medium text-gray-900 whitespace-pre-wrap break-words';
    p.textContent = message;

    const btnRow = document.createElement('div');
    btnRow.className = 'mt-2 flex items-center flex-wrap gap-2';
    const closeBtn = document.createElement('button');
    closeBtn.type = 'button';
    closeBtn.className = 'text-gray-500 hover:text-gray-800 text-xs font-medium';
    closeBtn.innerHTML = '<i class="fas fa-times"></i> Tutup';

    textCol.appendChild(p);
    btnRow.appendChild(closeBtn);
    if (callback) {
        const cbBtn = document.createElement('button');
        cbBtn.type = 'button';
        cbBtn.className = 'text-blue-600 hover:text-blue-800 text-xs font-medium';
        cbBtn.textContent = 'Lanjutkan';
        cbBtn.addEventListener('click', function() {
            clearTimeout(toast._timer);
            removeToast();
            callback();
        });
        btnRow.appendChild(cbBtn);
    }
    textCol.appendChild(btnRow);

    row.appendChild(iconCol);
    row.appendChild(textCol);
    shell.appendChild(row);

    const progressBar = document.createElement('div');
    progressBar.className = 'toast-progress h-1 transition-all duration-300 ease-linear';
    progressBar.style.cssText = 'width:100%;background-color:' + config.bar + ';';
    shell.appendChild(progressBar);

    toast.appendChild(shell);
    document.body.appendChild(toast);

    const removeToast = function() {
        toast.classList.add('translate-x-full', 'opacity-0');
        setTimeout(function() { if (toast.parentNode) toast.remove(); }, 300);
    };

    const timer = setTimeout(removeToast, duration);
    toast._timer = timer;

    closeBtn.addEventListener('click', function() {
        clearTimeout(toast._timer);
        removeToast();
    });

    requestAnimationFrame(function() {
        toast.classList.remove('translate-x-full', 'opacity-0');
    });
    setTimeout(function() { progressBar.style.width = '0%'; }, 150);

    toast.addEventListener('mouseenter', function() {
        clearTimeout(toast._timer);
    });
    toast.addEventListener('mouseleave', function() {
        toast._timer = setTimeout(removeToast, Math.max(800, duration * 0.4));
    });
}

function showTransactionErrorFromPayload(data, fallback) {
    let msg = fallback;
    if (data && data.message) {
        msg = data.message;
        if (data.errors && typeof data.errors === 'object') {
            const first = Object.values(data.errors)[0];
            if (Array.isArray(first) && first[0]) {
                msg += ' ' + first[0];
            }
        }
    }
    showToast(msg, 'error', 8000);
}

// Handle amount input formatting
function applyTransactionPrefillPos() {
    const raw = window.__transactionPrefill && window.__transactionPrefill.posId;
    if (raw === null || raw === undefined || raw === '') return;
    const pid = String(raw);
    const inc = document.getElementById('posIdForIncome');
    const exp = document.getElementById('posIdForExpense');
    if (inc) inc.value = pid;
    if (exp) exp.value = pid;
}

document.addEventListener('DOMContentLoaded', function() {
    applyTransactionPrefillPos();
    const open = window.__transactionPrefill && window.__transactionPrefill.open;
    if (open === 'income') {
        addIncome();
    } else if (open === 'expense') {
        addExpense();
    }

    const amountInputs = document.querySelectorAll('input[name="amount"]');
    amountInputs.forEach(input => {
        input.addEventListener('input', function() {
            const formattedValue = formatNumberWithCommas(this.value);
            this.value = formattedValue;
            
            // Update hidden field with numeric value
            const numericValue = this.value.replace(/,/g, '');
            const hiddenInput = this.parentElement.querySelector('input[name="amount_numeric"]');
            if (hiddenInput) {
                hiddenInput.value = numericValue;
            }
        });

        input.addEventListener('blur', function() {
            if (this.value && !isNaN(this.value.replace(/,/g, ''))) {
                const numericValue = this.value.replace(/,/g, '');
                if (parseInt(numericValue) > 0) {
                    this.value = formatNumberWithCommas(numericValue);
                }
            }
        });
    });
});

// Modal functions
function addIncome() {
    document.getElementById('incomeModal').classList.remove('hidden');
    document.getElementById('incomeModal').classList.add('flex');
    applyDefaultPosFromIncomeSource();
    applyTransactionPrefillPos();
}

function applyDefaultPosFromIncomeSource() {
    const sourceSelect = document.getElementById('incomeSourceSelect');
    const posSelect = document.getElementById('posIdForIncome');
    if (!sourceSelect || !posSelect) return;
    const opt = sourceSelect.options[sourceSelect.selectedIndex];
    const def = opt && opt.dataset.defaultPos ? String(opt.dataset.defaultPos) : '';
    if (def) {
        posSelect.value = def;
    } else {
        posSelect.value = '';
    }
}

document.getElementById('incomeSourceSelect')?.addEventListener('change', applyDefaultPosFromIncomeSource);

function addExpense() {
    document.getElementById('expenseModal').classList.remove('hidden');
    document.getElementById('expenseModal').classList.add('flex');
    applyTransactionPrefillPos();
}

function closeModal(modalId) {
    document.getElementById(modalId).classList.add('hidden');
    document.getElementById(modalId).classList.remove('flex');
}

// Toggle filter form
function toggleFilter() {
    const filterForm = document.getElementById('filterForm');
    const filterToggle = document.getElementById('filterToggle');
    
    if (filterForm.classList.contains('hidden')) {
        filterForm.classList.remove('hidden');
        filterToggle.innerHTML = '<i class="fas fa-filter mr-2"></i>Sembunyikan Filter';
        filterToggle.classList.remove('bg-blue-100', 'text-blue-600', 'hover:bg-blue-200');
        filterToggle.classList.add('bg-gray-100', 'text-gray-600', 'hover:bg-gray-200');
    } else {
        filterForm.classList.add('hidden');
        filterToggle.innerHTML = '<i class="fas fa-filter mr-2"></i>Filter';
        filterToggle.classList.remove('bg-gray-100', 'text-gray-600', 'hover:bg-gray-200');
        filterToggle.classList.add('bg-blue-100', 'text-blue-600', 'hover:bg-blue-200');
    }
}

function parseFetchJson(text) {
    try {
        return text ? JSON.parse(text) : null;
    } catch (e) {
        return null;
    }
}

// Form submissions
document.getElementById('incomeForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formEl = this;
    const amountNumeric = formEl.querySelector('input[name="amount_numeric"]').value;
    if (!amountNumeric || parseInt(amountNumeric, 10) < 1) {
        showToast('Jumlah harus lebih dari 0.', 'warning', 5000);
        return;
    }

    const formData = new FormData(formEl);
    formData.set('amount', amountNumeric);

    const submitBtn = formEl.querySelector('button[type="submit"]');
    const originalText = submitBtn.textContent;
    submitBtn.textContent = 'Menyimpan...';
    submitBtn.disabled = true;

    fetch('{{ route("transactions.income") }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json',
        }
    })
    .then(function(response) {
        return response.text().then(function(text) {
            return { ok: response.ok, status: response.status, data: parseFetchJson(text) };
        });
    })
    .then(function(res) {
        if (!res.ok) {
            showTransactionErrorFromPayload(res.data, 'Gagal menyimpan pemasukan (HTTP ' + res.status + ').');
            return;
        }
        if (res.data && res.data.success) {
            showToast(res.data.message || 'Berhasil disimpan.', 'success', 3000);
            closeModal('incomeModal');
            formEl.reset();
            setTimeout(function() { window.location.reload(); }, 1200);
        } else {
            showTransactionErrorFromPayload(res.data, 'Terjadi kesalahan saat menyimpan pemasukan.');
        }
    })
    .catch(function(error) {
        console.error('Error:', error);
        showToast('Terjadi kesalahan jaringan saat menyimpan data.', 'error', 8000);
    })
    .finally(function() {
        submitBtn.textContent = originalText;
        submitBtn.disabled = false;
    });
});

document.getElementById('expenseForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formEl = this;
    const amountNumeric = formEl.querySelector('input[name="amount_numeric"]').value;
    if (!amountNumeric || parseInt(amountNumeric, 10) < 1) {
        showToast('Jumlah harus lebih dari 0.', 'warning', 5000);
        return;
    }

    const formData = new FormData(formEl);
    formData.set('amount', amountNumeric);

    const submitBtn = formEl.querySelector('button[type="submit"]');
    const originalText = submitBtn.textContent;
    submitBtn.textContent = 'Mengirim...';
    submitBtn.disabled = true;

    fetch('{{ route("transactions.expense") }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json',
        }
    })
    .then(function(response) {
        return response.text().then(function(text) {
            return { ok: response.ok, status: response.status, data: parseFetchJson(text) };
        });
    })
    .then(function(res) {
        if (!res.ok) {
            showTransactionErrorFromPayload(res.data, 'Pengajuan ditolak (HTTP ' + res.status + ').');
            return;
        }
        if (res.data && res.data.success) {
            showToast(res.data.message || 'Pengajuan terkirim.', 'success', 3000);
            closeModal('expenseModal');
            formEl.reset();
            setTimeout(function() { window.location.reload(); }, 1200);
        } else {
            showTransactionErrorFromPayload(res.data, 'Pengajuan tidak dapat diproses.');
        }
    })
    .catch(function(error) {
        console.error('Error:', error);
        showToast('Terjadi kesalahan jaringan saat mengirim pengajuan.', 'error', 8000);
    })
    .finally(function() {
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

// Jump to specific page
function jumpToPage(pageNumber) {
    if (pageNumber && pageNumber > 0) {
        const currentUrl = new URL(window.location);
        currentUrl.searchParams.set('page', pageNumber);
        window.location.href = currentUrl.toString();
    }
}

// Change items per page
function changeItemsPerPage(perPage) {
    if (perPage && perPage > 0) {
        const currentUrl = new URL(window.location);
        currentUrl.searchParams.set('per_page', perPage);
        currentUrl.searchParams.delete('page'); // Reset to first page
        window.location.href = currentUrl.toString();
    }
}

// Add loading state to pagination links
document.addEventListener('DOMContentLoaded', function() {
    const paginationLinks = document.querySelectorAll('.pagination-link');
    paginationLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            // Add loading state
            this.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i>Loading...';
            this.classList.add('opacity-75', 'cursor-not-allowed');
            this.style.pointerEvents = 'none';
        });
    });
});
</script>
@endsection
