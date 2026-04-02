@extends('layouts.dashboard')

@section('title', 'Tutup Buku Periode')
@section('page-title', 'Tutup Buku Periode')

@section('content')
<div class="max-w-5xl mx-auto space-y-8">
    <div class="rounded-xl border border-indigo-100 bg-indigo-50/80 p-5 text-sm text-indigo-950">
        <h2 class="mb-2 flex items-center gap-2 font-semibold text-indigo-900">
            <i class="fas fa-lock"></i> Cara kerja
        </h2>
        <p class="leading-relaxed opacity-90">
            Setelah periode <strong>(bulan/tahun)</strong> ditutup untuk <strong>transaksi umum</strong> atau <strong>kas kecil</strong>,
            tidak ada penambahan, perubahan, atau penghapusan data yang mempengaruhi bulan tersebut pada lingkup terkait.
            Bulan berjalan tetap terbuka sampai Anda tutup buku. Buka kembali hanya jika perlu koreksi administratif.
        </p>
        <p class="mt-3 leading-relaxed opacity-90">
            <strong>Kas kecil:</strong> menutup buku kas kecil akan mencatat pengembalian <strong>sisa saldo akhir bulan</strong> ke POS Persembahan (tanggal transaksi = akhir bulan yang ditutup).
            Untuk itu, tutup <strong>transaksi umum + kas kecil sekaligus</strong> jika memungkinkan, atau pastikan buku umum periode tersebut belum ditutup lebih dulu.
            Pada <strong>bulan berjalan</strong>, kunjungan pertama ke halaman Kas Kecil (setelah tutup buku bulan lalu) dapat memicu <strong>transfer otomatis</strong> dari Persembahan sebesar <strong>plafon bulanan</strong>, dicatat tanggal <strong>1</strong> bulan itu, bila belum ada transfer dari persembahan di bulan tersebut.
        </p>
    </div>

    @if($errors->any())
        <div class="rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-950">
            <ul class="list-inside list-disc space-y-1">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-900">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900">{{ session('error') }}</div>
    @endif

    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <h3 class="mb-4 text-lg font-semibold text-gray-900">Tutup buku bulan</h3>
        <form method="POST" action="{{ route('book-periods.close') }}" class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
            @csrf
            <div>
                <label class="mb-1 block text-xs font-medium text-gray-600">Tahun</label>
                <select name="period_year" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm" required>
                    @foreach($yearOptions as $y)
                        <option value="{{ $y }}" @selected((int) $y === (int) $year)>{{ $y }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-1 block text-xs font-medium text-gray-600">Bulan</label>
                <select name="period_month" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm" required>
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ (int) now()->month === $m ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create()->month($m)->locale('id')->monthName }}
                        </option>
                    @endfor
                </select>
            </div>
            <div class="md:col-span-2 lg:col-span-2">
                <label class="mb-1 block text-xs font-medium text-gray-600">Lingkup</label>
                <select name="scope" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm" required>
                    <option value="both">Transaksi umum + Kas kecil</option>
                    <option value="general">Hanya transaksi umum (POS)</option>
                    <option value="kas_kecil">Hanya kas kecil</option>
                </select>
            </div>
            <div class="md:col-span-2 lg:col-span-4">
                <label class="mb-1 block text-xs font-medium text-gray-600">Catatan (opsional)</label>
                <input type="text" name="notes" maxlength="500" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm" placeholder="Contoh: Audit internal selesai">
            </div>
            <div class="md:col-span-2 lg:col-span-4">
                <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700" onclick="return confirm('Tutup buku untuk periode ini?');">
                    <i class="fas fa-book mr-2"></i>Tutup buku
                </button>
            </div>
        </form>
    </div>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-100 bg-gray-50 px-4 py-3">
            <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center sm:justify-between">
                <div>
                    <h3 class="font-semibold text-gray-900">Status tutup buku — {{ $year }}</h3>
                    <p class="text-xs text-gray-500">Pada tahun berjalan, bulan mendatang tidak ditampilkan. Tahun-tahun sebelumnya menampilkan 12 bulan. Hijau = terbuka, merah = tutup buku.</p>
                </div>
                <form method="GET" action="{{ route('book-periods.index') }}" class="flex flex-wrap items-center gap-2">
                    <label for="status-year" class="text-xs font-medium text-gray-600">Tahun</label>
                    <select id="status-year" name="year" onchange="this.form.submit()" class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900">
                        @foreach($yearOptions as $y)
                            <option value="{{ $y }}" @selected((int) $year === (int) $y)>{{ $y }}</option>
                        @endforeach
                    </select>
                    @if($year > $yearFrom)
                        <a href="{{ route('book-periods.index', ['year' => $year - 1]) }}" class="text-xs font-medium text-indigo-600 hover:text-indigo-800">← {{ $year - 1 }}</a>
                    @endif
                    @if($year < $currentYear)
                        <a href="{{ route('book-periods.index', ['year' => $year + 1]) }}" class="text-xs font-medium text-indigo-600 hover:text-indigo-800">{{ $year + 1 }} →</a>
                    @endif
                </form>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-left text-xs font-semibold uppercase text-gray-600">
                    <tr>
                        <th class="px-4 py-3">Periode</th>
                        <th class="px-4 py-3">Transaksi umum</th>
                        <th class="px-4 py-3">Kas kecil</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($rows as $row)
                    <tr class="hover:bg-gray-50/80">
                        <td class="px-4 py-3 font-medium text-gray-900">
                            {{ $row['label'] }}
                        </td>
                        <td class="px-4 py-3">
                            @if($row['general'])
                                <span class="inline-flex items-center gap-1 rounded-full bg-red-100 px-2 py-0.5 text-xs font-medium text-red-800">
                                    Tutup
                                </span>
                                <span class="block text-xs text-gray-500 mt-1">
                                    {{ $row['general']->closed_at->format('d M Y H:i') }}
                                    @if($row['general']->closedByUser)
                                        — {{ $row['general']->closedByUser->name }}
                                    @endif
                                </span>
                                <form method="POST" action="{{ route('book-periods.reopen') }}" class="mt-2 inline" onsubmit="return confirm('Buka kembali buku transaksi umum untuk periode ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="period_year" value="{{ $row['year'] }}">
                                    <input type="hidden" name="period_month" value="{{ $row['month'] }}">
                                    <input type="hidden" name="scope" value="general">
                                    <button type="submit" class="text-xs font-medium text-indigo-600 hover:text-indigo-800">Buka kembali</button>
                                </form>
                            @else
                                <span class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-medium text-emerald-800">Terbuka</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @if($row['kas_kecil'])
                                <span class="inline-flex items-center gap-1 rounded-full bg-red-100 px-2 py-0.5 text-xs font-medium text-red-800">
                                    Tutup
                                </span>
                                <span class="block text-xs text-gray-500 mt-1">
                                    {{ $row['kas_kecil']->closed_at->format('d M Y H:i') }}
                                    @if($row['kas_kecil']->closedByUser)
                                        — {{ $row['kas_kecil']->closedByUser->name }}
                                    @endif
                                </span>
                                <form method="POST" action="{{ route('book-periods.reopen') }}" class="mt-2 inline" onsubmit="return confirm('Buka kembali buku kas kecil untuk periode ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="period_year" value="{{ $row['year'] }}">
                                    <input type="hidden" name="period_month" value="{{ $row['month'] }}">
                                    <input type="hidden" name="scope" value="kas_kecil">
                                    <button type="submit" class="text-xs font-medium text-indigo-600 hover:text-indigo-800">Buka kembali</button>
                                </form>
                            @else
                                <span class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-medium text-emerald-800">Terbuka</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
