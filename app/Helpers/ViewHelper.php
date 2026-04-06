<?php

if (! function_exists('format_currency')) {
    /**
     * Format currency dengan format Indonesia
     *
     * @param  float|int|string  $amount
     */
    function format_currency($amount, bool $showSymbol = true): string
    {
        $formatted = number_format((float) $amount, 0, ',', '.');

        return $showSymbol ? "Rp {$formatted}" : $formatted;
    }
}

if (! function_exists('format_date')) {
    /**
     * Format tanggal dengan format Indonesia
     *
     * @param  string|\DateTime|\Carbon\Carbon  $date
     */
    function format_date($date, string $format = 'd M Y'): string
    {
        if (is_string($date)) {
            $date = \Carbon\Carbon::parse($date);
        }

        if ($date instanceof \DateTime) {
            $date = \Carbon\Carbon::instance($date);
        }

        return $date->format($format);
    }
}

if (! function_exists('format_datetime')) {
    /**
     * Format tanggal dan waktu dengan format Indonesia
     *
     * @param  string|\DateTime|\Carbon\Carbon  $date
     */
    function format_datetime($date): string
    {
        return format_date($date, 'd M Y H:i');
    }
}

if (! function_exists('permission_label')) {
    /**
     * Ubah nama permission teknis ke label yang mudah dibaca (Indonesia)
     */
    function permission_label(string $name): string
    {
        $fullMap = [
            'manage-users' => 'Kelola Pengguna',
            'manage-pos' => 'Kelola POS',
            'manage-income-sources' => 'Kelola Jenis Kolekte',
            'view-all-transactions' => 'Lihat Semua Transaksi',
            'create-transactions' => 'Buat Transaksi',
            'approve-expenses' => 'Setujui Pengeluaran',
            'approve-expense-request' => 'Setujui Permintaan Pengeluaran',
            'realize-expenses' => 'Realisasi Pengeluaran',
            'manage-reimbursements' => 'Kelola Reimbursement',
            'view-reports' => 'Lihat Laporan',
            'export-reports' => 'Ekspor Laporan',
            'manage-kas-kecil' => 'Kelola Kas Kecil',
            'manage-kas-kecil-categories' => 'Kas kecil — kelola kategori & sub-kategori',
            'transfer-kas-kecil-from-offering' => 'Transfer Kas Kecil dari Persembahan',
            'manage-book-periods' => 'Kelola Tutup Buku / Periode',
            'manage-setup' => 'Kelola Setup',
            'view-setup' => 'Lihat Setup',
            'setup-initial-balance' => 'Setup Saldo Awal',
            'view-youth-fund' => 'Dana Youth — buka menu & halaman ringkasan',
            'manage-youth-fund-transactions' => 'Dana Youth — catat pemasukan & ajukan pengeluaran',
            'view-social-fund' => 'Dana Sosial — buka menu & halaman ringkasan',
            'manage-social-fund-transactions' => 'Dana Sosial — catat pemasukan & ajukan pengeluaran',
            'access-kas-kecil' => 'Kas kecil — akses staf (dashboard & modul kas saja)',
        ];

        if (isset($fullMap[$name])) {
            return $fullMap[$name];
        }

        $wordMap = [
            'manage' => 'Kelola', 'view' => 'Lihat', 'create' => 'Buat',
            'approve' => 'Setujui', 'realize' => 'Realisasi', 'setup' => 'Setup',
            'users' => 'Pengguna', 'pos' => 'POS', 'reports' => 'Laporan',
            'export' => 'Ekspor', 'transactions' => 'Transaksi', 'expenses' => 'Pengeluaran',
            'reimbursements' => 'Reimbursement', 'income' => 'Pemasukan', 'sources' => 'Sumber',
            'kas' => 'Kas', 'kecil' => 'Kecil', 'initial' => 'Awal', 'balance' => 'Saldo',
            'all' => 'Semua',
        ];

        $words = explode('-', $name);
        $result = [];
        foreach ($words as $w) {
            $result[] = $wordMap[$w] ?? ucfirst($w);
        }

        return implode(' ', $result);
    }
}
