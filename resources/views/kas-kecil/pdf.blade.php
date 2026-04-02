<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Kas Kecil</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #667eea;
            padding-bottom: 20px;
        }
        
        .header h1 {
            color: #667eea;
            margin: 0 0 10px 0;
            font-size: 24px;
        }
        
        .header h2 {
            color: #666;
            margin: 0;
            font-size: 18px;
            font-weight: normal;
        }
        
        .info-table {
            width: 100%;
            border-collapse: collapse;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            margin-bottom: 18px;
            font-size: 11px;
        }
        
        .info-table td {
            padding: 7px 12px;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: top;
        }
        
        .info-table tr:last-child td {
            border-bottom: none;
        }
        
        .info-label {
            font-weight: bold;
            color: #475569;
            width: 40%;
        }
        
        .info-val {
            color: #1e293b;
            text-align: right;
        }
        
        .summary-section {
            margin-bottom: 24px;
        }
        
        .summary-title {
            font-size: 13px;
            font-weight: bold;
            color: #4f46e5;
            margin: 0 0 6px 0;
            letter-spacing: 0.02em;
        }
        
        .summary-sub {
            font-size: 10px;
            color: #64748b;
            margin: 0 0 10px 0;
        }
        
        .summary-table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #c7d2fe;
            border-radius: 4px;
            overflow: hidden;
        }
        
        .summary-table td {
            padding: 9px 12px;
            font-size: 11px;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: middle;
        }
        
        .summary-table tr:last-child td {
            border-bottom: none;
        }
        
        .summary-table .lbl {
            color: #475569;
            width: 52%;
            background: #fafbff;
        }
        
        .summary-table .num {
            text-align: right;
            font-weight: 600;
            color: #0f172a;
            font-variant-numeric: tabular-nums;
        }
        
        .summary-table .row-in .num {
            color: #047857;
        }
        
        .summary-table .row-out .num {
            color: #b91c1c;
        }
        
        .summary-table .row-total td {
            background: #eef2ff;
            font-weight: bold;
            padding-top: 11px;
            padding-bottom: 11px;
            border-top: 2px solid #818cf8;
        }
        
        .summary-table .row-total .lbl {
            background: #eef2ff;
            color: #312e81;
        }
        
        .summary-table .row-total .num {
            color: #312e81;
            font-size: 12px;
        }
        
        .summary-table .row-meta td {
            background: #f8fafc;
            font-size: 10px;
            color: #64748b;
            border-bottom: none;
            padding-top: 7px;
            padding-bottom: 8px;
        }
        
        .debit-value {
            color: #dc2626;
        }
        
        .credit-value {
            color: #059669;
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        .table th {
            background: #667eea;
            color: white;
            padding: 10px 8px;
            text-align: left;
            font-weight: bold;
            font-size: 11px;
        }
        
        .table td {
            padding: 8px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 11px;
        }
        
        .table tr:nth-child(even) {
            background: #f8f9fa;
        }
        
        .text-right {
            text-align: right;
        }
        
        .text-center {
            text-align: center;
        }
        
        .badge {
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
        }
        
        .badge-debit {
            background: #fee2e2;
            color: #991b1b;
        }
        
        .badge-credit {
            background: #dcfce7;
            color: #166534;
        }
        
        .badge-approved {
            background: #d1fae5;
            color: #065f46;
        }
        
        .badge-pending {
            background: #fef3c7;
            color: #92400e;
        }
        
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            color: #666;
            font-size: 10px;
        }
        
        .no-data {
            text-align: center;
            padding: 40px;
            color: #666;
        }
    </style>
</head>
<body>
    @include('partials.closed-book-report-watermark-pdf')
    <div class="header">
        <h1>LAPORAN KAS KECIL</h1>
        <h2>{{ $kasKecil->name }}</h2>
        <p>Periode: {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</p>
    </div>
    
    <table class="info-table" cellspacing="0" cellpadding="0">
        <tr>
            <td class="info-label">Dicetak</td>
            <td class="info-val">{{ now()->format('d M Y, H:i') }}</td>
        </tr>
        <tr>
            <td class="info-label">Periode laporan</td>
            <td class="info-val">{{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} – {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</td>
        </tr>
        <tr>
            <td class="info-label">Anggaran bulanan (referensi)</td>
            <td class="info-val">Rp {{ number_format($kasKecil->monthly_budget, 0, ',', '.') }}</td>
        </tr>
    </table>
    
    <div class="summary-section">
        <p class="summary-title">Ringkasan keuangan</p>
        <p class="summary-sub">Alur sederhana: saldo di awal periode, lalu pemasukan dan pengeluaran, hingga saldo akhir.</p>
        <table class="summary-table" cellspacing="0" cellpadding="0">
            <tr>
                <td class="lbl">Saldo awal periode</td>
                <td class="num">Rp {{ number_format($summary['balance_before'] ?? 0, 0, ',', '.') }}</td>
            </tr>
            <tr class="row-in">
                <td class="lbl">+ Pemasukan (masuk kas kecil)</td>
                <td class="num">+ Rp {{ number_format($summary['total_credit'] ?? 0, 0, ',', '.') }}</td>
            </tr>
            <tr class="row-out">
                <td class="lbl">− Pengeluaran</td>
                <td class="num">− Rp {{ number_format($summary['total_debit'] ?? 0, 0, ',', '.') }}</td>
            </tr>
            <tr class="row-total">
                <td class="lbl">Saldo akhir periode</td>
                <td class="num">Rp {{ number_format($summary['balance_after'] ?? 0, 0, ',', '.') }}</td>
            </tr>
            <tr class="row-meta">
                <td colspan="2" style="text-align: center;">{{ $summary['total_transactions'] ?? 0 }} transaksi tercatat dalam periode ini</td>
            </tr>
        </table>
    </div>
    
    @if($transactions->count() > 0)
        <h3 style="color: #667eea; margin-bottom: 15px;">Detail Transaksi</h3>
        <table class="table">
            <thead>
                <tr>
                    <th style="width: 10%;">Tanggal</th>
                    <th style="width: 8%;">Jenis</th>
                    <th style="width: 25%;">Deskripsi</th>
                    <th style="width: 12%;">Kategori</th>
                    <th style="width: 12%;" class="text-right">Jumlah</th>
                    <th style="width: 12%;" class="text-right">Saldo Setelah</th>
                    <th style="width: 8%;">Status</th>
                    <th style="width: 13%;">User</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transactions as $transaction)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($transaction->transaction_date)->format('d M Y') }}</td>
                    <td>
                        <span class="badge {{ $transaction->type === 'debit' ? 'badge-debit' : 'badge-credit' }}">
                            {{ $transaction->type_label }}
                        </span>
                    </td>
                    <td>
                        <div style="font-weight: bold;">{{ $transaction->description }}</div>
                        @if($transaction->notes)
                            <div style="font-size: 10px; color: #666;">{{ $transaction->notes }}</div>
                        @endif
                        @if($transaction->reference_number)
                            <div style="font-size: 10px; color: #666;">{{ $transaction->reference_number }}</div>
                        @endif
                    </td>
                    <td>{{ $transaction->transaction_type_label }}</td>
                    <td class="text-right">
                        <span style="color: {{ $transaction->type === 'debit' ? '#dc2626' : '#059669' }}; font-weight: bold;">
                            {{ $transaction->type === 'debit' ? '-' : '+' }}Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                        </span>
                    </td>
                    <td class="text-right">Rp {{ number_format($transaction->balance_after, 0, ',', '.') }}</td>
                    <td>
                        <span class="badge badge-approved">
                            {{ $transaction->status_label }}
                        </span>
                    </td>
                    <td>
                        <div>{{ $transaction->user->name }}</div>
                        @if($transaction->approvedBy)
                            <div style="font-size: 10px; color: #666;">Disetujui: {{ $transaction->approvedBy->name }}</div>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="no-data">
            <h4>Tidak ada transaksi pada periode ini</h4>
            <p>Periode: {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</p>
        </div>
    @endif
    
    <div class="footer">
        <p>Laporan ini dibuat secara otomatis oleh Sistem Keuangan Gereja</p>
        <p>Dicetak pada: {{ now()->format('d M Y H:i:s') }}</p>
    </div>
</body>
</html>
