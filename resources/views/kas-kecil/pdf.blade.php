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
        
        .info-section {
            margin-bottom: 20px;
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }
        
        .info-label {
            font-weight: bold;
            color: #555;
        }
        
        .summary-section {
            margin-bottom: 30px;
        }
        
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .summary-card {
            background: #f8f9fa;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
        }
        
        .summary-value {
            font-size: 18px;
            font-weight: bold;
            margin: 0 0 5px 0;
        }
        
        .summary-label {
            font-size: 11px;
            color: #666;
            margin: 0;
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
    <div class="header">
        <h1>LAPORAN KAS KECIL</h1>
        <h2>{{ $kasKecil->name }}</h2>
        <p>Periode: {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</p>
    </div>
    
    <div class="info-section">
        <div class="info-row">
            <span class="info-label">Tanggal Laporan:</span>
            <span>{{ now()->format('d M Y H:i') }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Saldo Awal:</span>
            <span>Rp {{ number_format($kasKecil->current_balance, 0, ',', '.') }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Anggaran Bulanan:</span>
            <span>Rp {{ number_format($kasKecil->monthly_budget, 0, ',', '.') }}</span>
        </div>
    </div>
    
    <div class="summary-section">
        <h3 style="color: #667eea; margin-bottom: 15px;">Ringkasan Transaksi</h3>
        <div class="summary-grid">
            <div class="summary-card">
                <div class="summary-value debit-value">Rp {{ number_format($summary['total_debit'], 0, ',', '.') }}</div>
                <div class="summary-label">Total Debit</div>
            </div>
            <div class="summary-card">
                <div class="summary-value credit-value">Rp {{ number_format($summary['total_credit'], 0, ',', '.') }}</div>
                <div class="summary-label">Total Kredit</div>
            </div>
            <div class="summary-card">
                <div class="summary-value {{ $summary['net_balance'] >= 0 ? 'credit-value' : 'debit-value' }}">
                    Rp {{ number_format($summary['net_balance'], 0, ',', '.') }}
                </div>
                <div class="summary-label">Saldo Bersih</div>
            </div>
            <div class="summary-card">
                <div class="summary-value">{{ $summary['total_transactions'] }}</div>
                <div class="summary-label">Jumlah Transaksi</div>
            </div>
        </div>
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
                        <span class="badge {{ $transaction->is_approved ? 'badge-approved' : 'badge-pending' }}">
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
