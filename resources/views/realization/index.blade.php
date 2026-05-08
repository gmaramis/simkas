@extends('layouts.dashboard')

@section('title', 'Realisasi - Simkas')
@section('page-title', 'Realisasi')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-green-600 via-blue-600 to-indigo-600 rounded-xl p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold mb-2">
                    <i class="fas fa-receipt mr-3"></i>Realisasi Pengeluaran
                </h1>
                <p class="text-green-100">Upload nota pembelian untuk pengajuan yang sudah disetujui</p>
            </div>
            <div class="text-right">
                <div class="text-4xl font-bold">{{ $approvedRequests->total() }}</div>
                <div class="text-green-100">Menunggu Realisasi</div>
            </div>
        </div>
    </div>

    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-800 shadow-sm">
        <p class="font-medium text-slate-900"><i class="fas fa-lightbulb mr-2 text-amber-500"></i>Pengingat prosedur</p>
        <p class="mt-2 leading-relaxed">
            Isi <strong>jumlah real</strong> sesuai total di <strong>nota</strong>. Plafon yang disetujui boleh lebih besar: jika belanja lebih murah, <strong>selisih dikembalikan ke saldo POS</strong> saat Anda menyelesaikan realisasi.
            Uang tunai sisa (bila ada) tetap dikembalikan ke bendahara sesuai kebijakan jemaat.
        </p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-gradient-to-r from-blue-400 to-blue-500 rounded-2xl p-6 text-white shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm font-medium">Menunggu Realisasi</p>
                    <p class="text-3xl font-bold">{{ $approvedRequests->total() }}</p>
                </div>
                <div class="text-4xl opacity-80">
                    <i class="fas fa-clock"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-green-400 to-green-500 rounded-2xl p-6 text-white shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm font-medium">Sudah Direalisasi</p>
                    <p class="text-3xl font-bold">{{ $realizedRequests->total() }}</p>
                </div>
                <div class="text-4xl opacity-80">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Ukuran halaman untuk dua daftar pengajuan (bukan timeline) -->
    <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-gray-200 bg-white px-4 py-3 shadow-sm">
        <p class="text-sm text-gray-600">
            <i class="fas fa-list-ul mr-2 text-indigo-500"></i>
            Tampilan per halaman untuk daftar <strong>Menunggu</strong> &amp; <strong>Sudah direalisasi</strong> (default 15).
        </p>
        <form method="GET" class="flex flex-wrap items-center gap-2">
            @foreach(request()->except(['pending_page', 'realized_page', 'list_per_page']) as $name => $val)
                @if(is_array($val))
                    @continue
                @endif
                @if($val !== null && $val !== '')
                    <input type="hidden" name="{{ $name }}" value="{{ $val }}">
                @endif
            @endforeach
            <label for="list_per_page_sel" class="text-xs font-medium text-gray-600">Per halaman</label>
            <select id="list_per_page_sel" name="list_per_page" onchange="this.form.submit()" class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                @foreach([10, 15, 25, 50] as $n)
                    <option value="{{ $n }}" @selected((int) ($filters['list_per_page'] ?? 15) === $n)>{{ $n }}</option>
                @endforeach
            </select>
        </form>
    </div>

    <!-- Pending Realization -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-2xl font-bold text-gray-900">
                <i class="fas fa-clock mr-2 text-blue-500"></i>Menunggu Realisasi
            </h2>
        </div>
        <div class="p-6">
            @if($approvedRequests->total() > 0)
                <div class="space-y-4">
                    @foreach($approvedRequests as $request)
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <div class="flex items-center mb-3">
                                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                                        <i class="fas fa-user text-blue-600"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-semibold text-gray-900">{{ $request->user->name }}</h3>
                                        <p class="text-sm text-gray-500">{{ $request->pos->name }} • Disetujui: {{ $request->approved_at->format('d M Y H:i') }}</p>
                                    </div>
                                </div>
                                <div class="ml-16">
                                    <p class="text-gray-700 mb-3">{{ $request->description }}</p>
                                    <div class="flex items-center space-x-4">
                                        <span class="text-2xl font-bold text-blue-600">Rp {{ number_format($request->amount, 0, ',', '.') }}</span>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            <i class="fas fa-clock mr-1"></i>Menunggu Realisasi
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="flex space-x-2">
                                <a href="{{ route('realization.show', $request->id) }}" class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition duration-300 flex items-center">
                                    <i class="fas fa-upload mr-2"></i>Realisasi
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <x-pagination-info :paginator="$approvedRequests" />
            @else
                <div class="text-center py-12">
                    <i class="fas fa-check-circle text-gray-400 text-6xl mb-4"></i>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak ada pengajuan yang menunggu realisasi</h3>
                    <p class="text-gray-500">Semua pengajuan sudah direalisasi</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Realized Requests -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-2xl font-bold text-gray-900">
                <i class="fas fa-check-circle mr-2 text-green-500"></i>Sudah Direalisasi
            </h2>
        </div>
        <div class="p-6">
            @if($realizedRequests->total() > 0)
                <div class="space-y-4">
                    @foreach($realizedRequests as $request)
                    <div class="bg-green-50 border border-green-200 rounded-lg p-6">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <div class="flex items-center mb-4">
                                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mr-4">
                                        <i class="fas fa-user text-green-600"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-semibold text-gray-900">{{ $request->user->name }}</h3>
                                        <p class="text-sm text-gray-500">{{ $request->pos->name }} • Direalisasi: {{ $request->realized_at->format('d M Y H:i') }}</p>
                                    </div>
                                </div>
                                <div class="ml-16">
                                    <p class="text-gray-700 mb-4">{{ $request->description }}</p>
                                    
                                    @if($request->realization_notes)
                                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3 mb-4">
                                            <p class="text-yellow-800 text-sm"><strong>Catatan Realisasi:</strong> {{ $request->realization_notes }}</p>
                                        </div>
                                    @endif
                                    
                                    <!-- Amount Details -->
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                                        <div class="bg-white rounded-lg p-3 border border-gray-200">
                                            <p class="text-xs text-gray-500 mb-1">Jumlah Diajukan</p>
                                            <p class="text-lg font-semibold text-gray-700">Rp {{ number_format($request->amount, 0, ',', '.') }}</p>
                                        </div>
                                        @if($request->real_amount)
                                        <div class="bg-white rounded-lg p-3 border border-green-200">
                                            <p class="text-xs text-gray-500 mb-1">Jumlah Real</p>
                                            <p class="text-lg font-semibold text-green-600">Rp {{ number_format($request->real_amount, 0, ',', '.') }}</p>
                                        </div>
                                        @endif
                                        @if($request->remaining_amount && $request->remaining_amount > 0)
                                        <div class="bg-white rounded-lg p-3 border border-blue-200">
                                            <p class="text-xs text-gray-500 mb-1">Sisa Uang</p>
                                            <p class="text-lg font-semibold text-blue-600">Rp {{ number_format($request->remaining_amount, 0, ',', '.') }}</p>
                                        </div>
                                        @endif
                                        @if($request->excess_amount && $request->excess_amount > 0)
                                        <div class="bg-white rounded-lg p-3 border border-red-200">
                                            <p class="text-xs text-gray-500 mb-1">Pembelian Tambahan</p>
                                            <p class="text-lg font-semibold text-red-600">Rp {{ number_format($request->excess_amount, 0, ',', '.') }}</p>
                                        </div>
                                        @endif
                                    </div>
                                    
                                    <!-- Receipt Files -->
                                    <div class="flex flex-wrap gap-2">
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            <i class="fas fa-check mr-1"></i>Direalisasi
                                        </span>
                                        <a href="{{ route('realization.detail', $request->id) }}" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800 hover:bg-purple-200 transition duration-200">
                                            <i class="fas fa-eye mr-1"></i>Detail
                                        </a>
                                        @if($request->purchaseReceipts->isNotEmpty())
                                            <a href="{{ route('realization.detail', $request->id) }}" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 hover:bg-blue-200 transition duration-200">
                                                <i class="fas fa-eye mr-1"></i>{{ $request->purchaseReceipts->count() }} nota — pratinjau di detail
                                            </a>
                                        @elseif($request->purchase_receipt_file)
                                            <a href="{{ route('realization.preview', [$request->id, 'purchase']) }}" target="_blank" rel="noopener" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 hover:bg-blue-200 transition duration-200">
                                                <i class="fas fa-eye mr-1"></i>Pratinjau nota
                                            </a>
                                            <a href="{{ route('realization.download', [$request->id, 'purchase']) }}" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium border border-blue-200 bg-white text-blue-700 hover:bg-blue-50 transition duration-200" title="Unduh file">
                                                <i class="fas fa-download mr-1"></i>Unduh
                                            </a>
                                        @endif
                                        @if($request->return_receipt_file)
                                            <a href="{{ route('realization.preview', [$request->id, 'return']) }}" target="_blank" rel="noopener" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 hover:bg-green-200 transition duration-200">
                                                <i class="fas fa-eye mr-1"></i>Pratinjau pengembalian
                                            </a>
                                            <a href="{{ route('realization.download', [$request->id, 'return']) }}" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium border border-green-200 bg-white text-green-700 hover:bg-green-50 transition duration-200" title="Unduh file">
                                                <i class="fas fa-download mr-1"></i>Unduh
                                            </a>
                                        @endif
                                        @if($request->excess_receipt_file)
                                            <a href="{{ route('realization.preview', [$request->id, 'excess']) }}" target="_blank" rel="noopener" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800 hover:bg-red-200 transition duration-200">
                                                <i class="fas fa-eye mr-1"></i>Pratinjau tambahan
                                            </a>
                                            <a href="{{ route('realization.download', [$request->id, 'excess']) }}" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium border border-red-200 bg-white text-red-700 hover:bg-red-50 transition duration-200" title="Unduh file">
                                                <i class="fas fa-download mr-1"></i>Unduh
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <x-pagination-info :paginator="$realizedRequests" />
            @else
                <div class="text-center py-8">
                    <i class="fas fa-receipt text-gray-400 text-4xl mb-4"></i>
                    <p class="text-gray-500">Belum ada pengajuan yang direalisasi</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Audit Trail - Recent Realizations -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200">
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">
                        <i class="fas fa-history mr-2 text-purple-500"></i>Riwayat Realisasi - Timeline
                    </h2>
                    <p class="text-gray-600 mt-2">Timeline realisasi dikelompokkan berdasarkan ID pengajuan untuk audit trail yang jelas</p>
                </div>
                <div class="flex items-center space-x-2">
                    <button onclick="toggleFilters()" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition duration-200 flex items-center">
                        <i class="fas fa-filter mr-2"></i>Filter
                    </button>
                    <span class="text-sm text-gray-500">
                        Total: {{ $groupedRealizationsPaginated->total() }} pengajuan
                    </span>
                </div>
            </div>
        </div>

        <!-- Filter Section -->
        <div id="filterSection" class="hidden border-b border-gray-200 bg-gray-50">
            <form method="GET" action="{{ route('realization.index') }}" class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- Date From -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Dari</label>
                        <input type="date" name="date_from" value="{{ $filters['date_from'] }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <!-- Date To -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Sampai</label>
                        <input type="date" name="date_to" value="{{ $filters['date_to'] }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <!-- User Filter -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">User</label>
                        <select name="user_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Semua User</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ $filters['user_id'] == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- POS Filter -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">POS</label>
                        <select name="pos_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Semua POS</option>
                            @foreach($posList as $pos)
                                <option value="{{ $pos->id }}" {{ $filters['pos_id'] == $pos->id ? 'selected' : '' }}>
                                    {{ $pos->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Search -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Pencarian</label>
                        <input type="text" name="search" value="{{ $filters['search'] }}" 
                               placeholder="Cari berdasarkan ID pengajuan atau deskripsi..."
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <!-- Per halaman timeline -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Timeline: pengajuan per halaman</label>
                        <select name="per_page" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="5" {{ (int) ($filters['per_page'] ?? 10) === 5 ? 'selected' : '' }}>5</option>
                            <option value="10" {{ (int) ($filters['per_page'] ?? 10) === 10 ? 'selected' : '' }}>10</option>
                            <option value="20" {{ (int) ($filters['per_page'] ?? 10) === 20 ? 'selected' : '' }}>20</option>
                            <option value="50" {{ (int) ($filters['per_page'] ?? 10) === 50 ? 'selected' : '' }}>50</option>
                        </select>
                    </div>

                    <!-- Per halaman daftar menunggu & sudah realisasi -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Daftar atas: per halaman</label>
                        <select name="list_per_page" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            @foreach([10, 15, 25, 50] as $n)
                                <option value="{{ $n }}" {{ (int) ($filters['list_per_page'] ?? 15) === $n ? 'selected' : '' }}>{{ $n }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-end space-x-2">
                        <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition duration-200 flex items-center">
                            <i class="fas fa-search mr-2"></i>Filter
                        </button>
                        <a href="{{ route('realization.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition duration-200 flex items-center">
                            <i class="fas fa-times mr-2"></i>Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
        <div class="p-6">
            @if(isset($groupedRealizationsPaginated) && $groupedRealizationsPaginated->total() > 0)
                <div class="space-y-6">
                    @foreach($groupedRealizationsPaginated as $group)
                    <!-- Expense Request Group -->
                    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-xl p-6">
                        <!-- Header Group -->
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                                    <i class="fas fa-file-invoice-dollar text-blue-600 text-lg"></i>
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold text-gray-900">
                                        Pengajuan #{{ $group['expense_request_id'] }}
                                        @if($group['transaction_count'] > 1)
                                            <span class="ml-2 inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-orange-100 text-orange-800">
                                                {{ $group['transaction_count'] }} Transaksi
                                            </span>
                                        @endif
                                    </h3>
                                    <p class="text-sm text-gray-600">
                                        {{ $group['expense_request']->user->name }} • {{ $group['pos']->name }}
                                    </p>
                                    <p class="text-xs text-gray-500">
                                        Realisasi Terakhir: {{ $group['latest_realization']->format('d M Y H:i') }}
                                    </p>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-lg font-bold text-red-600">
                                    - Rp {{ number_format($group['total_amount'], 0, ',', '.') }}
                                </div>
                                <div class="text-xs text-gray-500">Total Realisasi</div>
                            </div>
                        </div>

                        <!-- Expense Request Details -->
                        <div class="bg-white rounded-lg p-4 mb-4 border border-gray-200">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div class="text-center">
                                    <p class="text-xs text-gray-500 mb-1">Jumlah Diajukan</p>
                                    <p class="text-lg font-semibold text-blue-600">
                                        Rp {{ number_format($group['expense_request']->amount, 0, ',', '.') }}
                                    </p>
                                </div>
                                <div class="text-center">
                                    <p class="text-xs text-gray-500 mb-1">Jumlah Real</p>
                                    <p class="text-lg font-semibold text-green-600">
                                        Rp {{ number_format($group['expense_request']->real_amount ?? 0, 0, ',', '.') }}
                                    </p>
                                </div>
                                <div class="text-center">
                                    <p class="text-xs text-gray-500 mb-1">Status</p>
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        <i class="fas fa-check mr-1"></i>Direalisasi
                                    </span>
                                </div>
                            </div>
                            @if($group['expense_request']->description)
                            <div class="mt-3 pt-3 border-t border-gray-200">
                                <p class="text-sm text-gray-700">
                                    <strong>Deskripsi:</strong> {{ $group['expense_request']->description }}
                                </p>
                            </div>
                            @endif
                        </div>

                        <!-- Transaction Timeline -->
                        <div class="bg-white rounded-lg border border-gray-200">
                            <div class="p-4 border-b border-gray-200">
                                <h4 class="font-semibold text-gray-900 flex items-center">
                                    <i class="fas fa-timeline mr-2 text-purple-500"></i>
                                    Timeline Transaksi
                                </h4>
                            </div>
                            <div class="p-4">
                                <div class="space-y-3">
                                    @foreach($group['transactions'] as $index => $transaction)
                                    <div class="flex items-start {{ $index > 0 ? 'border-t border-gray-100 pt-3' : '' }}">
                                        <div class="flex-shrink-0 w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center mr-3 mt-1">
                                            <i class="fas fa-receipt text-purple-600 text-sm"></i>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center justify-between">
                                                <div>
                                                    <p class="text-sm font-medium text-gray-900">
                                                        {{ $transaction->description }}
                                                    </p>
                                                    <p class="text-xs text-gray-500">
                                                        {{ $transaction->created_at->format('d M Y H:i:s') }}
                                                    </p>
                                                </div>
                                                <div class="text-right">
                                                    <p class="text-sm font-semibold text-red-600">
                                                        - Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                                    </p>
                                                    <p class="text-xs text-gray-500">Transaksi #{{ $transaction->id }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- Quick Actions -->
                        <div class="mt-4 flex flex-wrap gap-2">
                            <a href="{{ route('realization.detail', $group['expense_request_id']) }}" 
                               class="bg-blue-500 text-white px-3 py-1 rounded-lg text-sm hover:bg-blue-600 transition duration-200 flex items-center">
                                <i class="fas fa-eye mr-1"></i>Detail
                            </a>
                            @if($group['expense_request']->purchaseReceipts->isNotEmpty())
                            <a href="{{ route('realization.detail', $group['expense_request_id']) }}" 
                               class="bg-green-500 text-white px-3 py-1 rounded-lg text-sm hover:bg-green-600 transition duration-200 flex items-center">
                                <i class="fas fa-eye mr-1"></i>{{ $group['expense_request']->purchaseReceipts->count() }} nota — pratinjau di detail
                            </a>
                            @elseif($group['expense_request']->purchase_receipt_file)
                            <a href="{{ route('realization.preview', [$group['expense_request_id'], 'purchase']) }}" 
                               target="_blank" rel="noopener" class="bg-green-500 text-white px-3 py-1 rounded-lg text-sm hover:bg-green-600 transition duration-200 flex items-center">
                                <i class="fas fa-eye mr-1"></i>Pratinjau nota
                            </a>
                            <a href="{{ route('realization.download', [$group['expense_request_id'], 'purchase']) }}" 
                               class="bg-white text-green-700 border border-green-400 px-3 py-1 rounded-lg text-sm hover:bg-green-50 transition duration-200 flex items-center" title="Unduh file">
                                <i class="fas fa-download mr-1"></i>Unduh
                            </a>
                            @endif
                            @if($group['expense_request']->return_receipt_file)
                            <a href="{{ route('realization.preview', [$group['expense_request_id'], 'return']) }}" 
                               target="_blank" rel="noopener" class="bg-orange-500 text-white px-3 py-1 rounded-lg text-sm hover:bg-orange-600 transition duration-200 flex items-center">
                                <i class="fas fa-eye mr-1"></i>Pratinjau return
                            </a>
                            <a href="{{ route('realization.download', [$group['expense_request_id'], 'return']) }}" 
                               class="bg-white text-orange-700 border border-orange-400 px-3 py-1 rounded-lg text-sm hover:bg-orange-50 transition duration-200 flex items-center">
                                <i class="fas fa-download mr-1"></i>Unduh
                            </a>
                            @endif
                            @if($group['expense_request']->excess_receipt_file)
                            <a href="{{ route('realization.preview', [$group['expense_request_id'], 'excess']) }}" 
                               target="_blank" rel="noopener" class="bg-red-500 text-white px-3 py-1 rounded-lg text-sm hover:bg-red-600 transition duration-200 flex items-center">
                                <i class="fas fa-eye mr-1"></i>Pratinjau excess
                            </a>
                            <a href="{{ route('realization.download', [$group['expense_request_id'], 'excess']) }}" 
                               class="bg-white text-red-700 border border-red-400 px-3 py-1 rounded-lg text-sm hover:bg-red-50 transition duration-200 flex items-center">
                                <i class="fas fa-download mr-1"></i>Unduh
                            </a>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8">
                    <i class="fas fa-history text-gray-400 text-4xl mb-4"></i>
                    <p class="text-gray-500">Belum ada riwayat realisasi</p>
                </div>
            @endif

            @if(isset($groupedRealizationsPaginated))
                <x-pagination-info :paginator="$groupedRealizationsPaginated" />
            @endif
        </div>
    </div>
</div>

<script>
function toggleFilters() {
    const filterSection = document.getElementById('filterSection');
    if (filterSection.classList.contains('hidden')) {
        filterSection.classList.remove('hidden');
    } else {
        filterSection.classList.add('hidden');
    }
}

// Show filter panel jika filter timeline (bukan hanya default per_page / list_per_page)
document.addEventListener('DOMContentLoaded', function() {
    const filters = @json($filters);
    const hasTimelineFilters = ['date_from', 'date_to', 'user_id', 'pos_id', 'search'].some(function (key) {
        var v = filters[key];
        return v !== null && v !== '' && v !== undefined;
    });
    var perPageChanged = String(filters.per_page || '10') !== '10';
    var listPerChanged = String(filters.list_per_page || '15') !== '15';

    if (hasTimelineFilters || perPageChanged || listPerChanged) {
        document.getElementById('filterSection').classList.remove('hidden');
    }
});
</script>
@endsection