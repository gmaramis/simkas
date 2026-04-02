<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Buku Kas Gereja</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10px;
            line-height: 1.4;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 35px;
            border-bottom: 3px solid #1e40af;
            padding-bottom: 25px;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            border-radius: 8px;
            padding: 25px;
        }
        
        .header h1 {
            font-size: 24px;
            font-weight: bold;
            color: #1e40af;
            margin: 0;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
        }
        
        .header h2 {
            font-size: 16px;
            color: #475569;
            margin: 8px 0 0 0;
            font-weight: 500;
        }
        
        .header .period {
            font-size: 14px;
            color: #64748b;
            margin-top: 15px;
            font-weight: 600;
            background-color: #ffffff;
            padding: 8px 16px;
            border-radius: 20px;
            display: inline-block;
            border: 1px solid #cbd5e1;
        }
        
        .summary {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            border: none;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .summary-grid {
            display: table;
            width: 100%;
            table-layout: fixed;
        }
        
        .summary-item {
            display: table-cell;
            text-align: center;
            padding: 15px;
            vertical-align: top;
            background-color: rgba(255, 255, 255, 0.95);
            border-radius: 8px;
            margin: 0 5px;
            border: 2px solid #e2e8f0;
        }
        
        .summary-item .label {
            font-size: 13px;
            color: #374151;
            margin-bottom: 8px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .summary-item .value {
            font-size: 16px;
            font-weight: bold;
            font-family: 'Courier New', monospace;
        }
        
        .summary-item .value.debit {
            color: #059669;
        }
        
        .summary-item .value.credit {
            color: #dc2626;
        }
        
        .summary-item .value.positive {
            color: #2563eb;
        }
        
        .summary-item .value.negative {
            color: #dc2626;
        }
        
        .book-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 9px;
        }
        
        .book-table th {
            background-color: #1e40af;
            color: #ffffff;
            font-weight: bold;
            padding: 8px 6px;
            text-align: left;
            border: 1px solid #1e40af;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .book-table th.text-right {
            text-align: right;
        }
        
        .book-table th.text-center {
            text-align: center;
        }
        
        .book-table td {
            padding: 6px;
            border: 1px solid #d1d5db;
            font-size: 9px;
            vertical-align: top;
        }
        
        .book-table td.text-right {
            text-align: right;
        }
        
        .book-table td.text-center {
            text-align: center;
        }
        
        .book-table tr:nth-child(even) {
            background-color: #f8fafc;
        }
        
        .book-table tr:hover {
            background-color: #f1f5f9;
        }
        
        .debit {
            color: #059669;
            font-weight: bold;
        }
        
        .credit {
            color: #dc2626;
            font-weight: bold;
        }
        
        .saldo {
            font-weight: bold;
        }
        
        .saldo.positive {
            color: #2563eb;
        }
        
        .saldo.negative {
            color: #dc2626;
        }
        
        .no-data {
            text-align: center;
            color: #6b7280;
            font-style: italic;
            padding: 30px;
            font-size: 12px;
            background-color: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
        }
        
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 9px;
            color: #6b7280;
            border-top: 2px solid #e2e8f0;
            padding-top: 20px;
        }
        
        .total-row {
            background-color: #1e40af !important;
            color: #ffffff !important;
            font-weight: bold;
        }
        
        .total-row td {
            border-top: 2px solid #1e40af;
            border-bottom: 2px solid #1e40af;
            color: #ffffff !important;
        }
        
        .uraian {
            max-width: 300px;
            word-wrap: break-word;
            line-height: 1.3;
        }
        
        .amount-cell {
            font-family: 'Courier New', monospace;
            font-weight: bold;
        }
    </style>
</head>
<body>
    @include('partials.closed-book-report-watermark-pdf')
    <!-- Header -->
    <div class="header">
        <h1>LAPORAN BUKU KAS GEREJA</h1>
        <h2>Sistem Keuangan Gereja (Simkas)</h2>
        @if($selectedPos)
        <div style="margin-top: 10px; padding: 8px; background-color: #f0f9ff; border: 1px solid #0ea5e9; border-radius: 4px;">
            <p style="font-size: 12px; font-weight: bold; color: #0c4a6e; margin: 0;">POS Keuangan: {{ $selectedPos->name }}</p>
            <p style="font-size: 10px; color: #0369a1; margin: 2px 0 0 0;">{{ $selectedPos->description }}</p>
        </div>
        @else
        <div style="margin-top: 10px; padding: 8px; background-color: #f0fdf4; border: 1px solid #22c55e; border-radius: 4px;">
            <p style="font-size: 12px; font-weight: bold; color: #166534; margin: 0;">Semua POS Keuangan</p>
            <p style="font-size: 10px; color: #15803d; margin: 2px 0 0 0;">Laporan gabungan dari semua POS</p>
        </div>
        @endif
        <div class="period">
            Periode: {{ \Carbon\Carbon::createFromFormat('Y-m-d', $startDate)->format('d M Y') }} - {{ \Carbon\Carbon::createFromFormat('Y-m-d', $endDate)->format('d M Y') }}
        </div>
    </div>

    <!-- Summary -->
    <div class="summary">
        <div class="summary-grid">
            <div class="summary-item">
                <div class="label">Total Debit</div>
                <div class="value debit">Rp {{ number_format($totalDebit, 0, ',', '.') }}</div>
            </div>
            <div class="summary-item">
                <div class="label">Total Credit</div>
                <div class="value credit">Rp {{ number_format($totalCredit, 0, ',', '.') }}</div>
            </div>
            <div class="summary-item">
                <div class="label">Saldo Bersih</div>
                <div class="value {{ $totalSaldo >= 0 ? 'positive' : 'negative' }}">
                    {{ $totalSaldo >= 0 ? 'Rp ' . number_format($totalSaldo, 0, ',', '.') : '-Rp ' . number_format(abs($totalSaldo), 0, ',', '.') }}
                </div>
            </div>
        </div>
    </div>

    <!-- Buku Kas Table -->
    @if(count($reportData) > 0)
    <table class="book-table">
        <thead>
            <tr>
                <th style="width: 15%;">Tanggal</th>
                <th style="width: 45%;">Uraian</th>
                <th style="width: 15%;" class="text-right">Debit</th>
                <th style="width: 15%;" class="text-right">Credit</th>
                <th style="width: 20%;" class="text-right">Saldo</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reportData as $row)
            <tr>
                <td>{{ $row['tanggal'] }}</td>
                <td class="uraian">{{ $row['uraian'] }}</td>
                <td class="text-right debit amount-cell">
                    @if($row['debit'] > 0)
                        Rp {{ number_format($row['debit'], 0, ',', '.') }}
                    @else
                        -
                    @endif
                </td>
                <td class="text-right credit amount-cell">
                    @if($row['credit'] > 0)
                        Rp {{ number_format($row['credit'], 0, ',', '.') }}
                    @else
                        -
                    @endif
                </td>
                <td class="text-right saldo amount-cell {{ $row['saldo'] >= 0 ? 'positive' : 'negative' }}">
                    Rp {{ number_format($row['saldo'], 0, ',', '.') }}
                </td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="2"><strong>TOTAL</strong></td>
                <td class="text-right debit amount-cell"><strong>Rp {{ number_format($totalDebit, 0, ',', '.') }}</strong></td>
                <td class="text-right credit amount-cell"><strong>Rp {{ number_format($totalCredit, 0, ',', '.') }}</strong></td>
                <td class="text-right saldo amount-cell {{ $totalSaldo >= 0 ? 'positive' : 'negative' }}">
                    <strong>{{ $totalSaldo >= 0 ? 'Rp ' . number_format($totalSaldo, 0, ',', '.') : '-Rp ' . number_format(abs($totalSaldo), 0, ',', '.') }}</strong>
                </td>
            </tr>
        </tfoot>
    </table>
    @else
    <div class="no-data">
        Tidak ada transaksi dalam periode ini
    </div>
    @endif

    <!-- Footer -->
    <div class="footer">
        <div style="background-color: #f8fafc; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0;">
            <p style="margin: 0 0 8px 0; font-weight: 600; color: #374151;">Laporan ini dibuat secara otomatis oleh Sistem Keuangan Gereja (Simkas)</p>
            <p style="margin: 0; color: #6b7280;">Dicetak pada: {{ now()->format('d M Y H:i:s') }} | Halaman 1</p>
        </div>
    </div>
</body>
</html>