<?php

use App\Models\User;
use App\Support\NavNotificationCache;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('app:wipe-dummy-data {--yes : Jalankan tanpa konfirmasi} {--files : Hapus file upload dummy (receipts, transfer proofs)}', function () {
    $shouldProceed = (bool) $this->option('yes');

    if (! $shouldProceed) {
        $this->warn('PERINGATAN: Perintah ini akan menghapus data transaksi/dummy, tapi TIDAK menghapus tabel users.');
        $shouldProceed = $this->confirm('Lanjutkan hapus data dummy?', false);
    }

    if (! $shouldProceed) {
        $this->info('Dibatalkan.');

        return self::SUCCESS;
    }

    $tablesToClear = [
        // Child tables dulu
        'reimbursement_items',
        'reimbursements',
        'expense_request_purchase_receipts',
        'transactions',
        'kas_kecil_transaction_receipts',
        'expense_requests',
        'kas_kecil_transactions',
        'jobs',
        'job_batches',
        'failed_jobs',
        'cache',
        'cache_locks',
        'income_sources',
    ];

    $driver = DB::getDriverName();
    $deletedSummary = [];

    DB::beginTransaction();
    try {
        Schema::disableForeignKeyConstraints();

        foreach ($tablesToClear as $table) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            $countBefore = DB::table($table)->count();

            // Coba truncate dulu (reset auto-increment di sebagian DB)
            try {
                DB::table($table)->truncate();
            } catch (\Throwable $e) {
                // Fallback aman lintas DB
                DB::table($table)->delete();

                // Untuk PostgreSQL, truncate lewat query supaya bisa restart identity
                if ($driver === 'pgsql') {
                    // Jika delete berhasil, tidak perlu apa-apa lagi.
                    // (Restart identity bukan keharusan untuk "coba dari awal".)
                }
            }

            $deletedSummary[] = "{$table}: {$countBefore}";
        }

        // Reset saldo POS & Kas Kecil agar benar-benar mulai dari nol (akun login tetap)
        if (Schema::hasTable('pos')) {
            DB::table('pos')->update(['current_balance' => 0]);
        }

        if (Schema::hasTable('kas_kecil')) {
            DB::table('kas_kecil')->update([
                'current_balance' => 0,
                'last_reset_date' => null,
            ]);
        }

        // Clear cache key yang sering bikin tampilan "tertinggal"
        Cache::forget('active_pos_list');
        Cache::forget('active_pos_list_ordered_by_name');
        Cache::forget('active_income_sources');
        Cache::forget('active_ibadah_list');
        Cache::forget('active_kas_kecil_categories_list');
        Cache::forget('pending_requests_count');
        Cache::forget('pending_realization_count');
        NavNotificationCache::forgetPendingReimbursements();
        Cache::forget('total_pos_balance');
        Cache::forget('dashboard_stats');

        // Seed ulang ibadah dan sumber pemasukan default
        Artisan::call('db:seed', ['--class' => 'Database\\Seeders\\IbadahSeeder']);
        Artisan::call('db:seed', ['--class' => 'Database\\Seeders\\IncomeSourceSeeder']);

        // Opsional: hapus file upload dummy
        if ((bool) $this->option('files')) {
            try {
                Storage::disk('public')->deleteDirectory('receipts');
                Storage::disk('public')->deleteDirectory('transfer-proofs');
                Storage::disk('public')->deleteDirectory('kas-kecil/receipts');
            } catch (\Throwable $e) {
                // Jangan gagalkan DB wipe hanya karena file deletion
                $this->warn('Gagal menghapus sebagian file upload: '.$e->getMessage());
            }
        }

        Schema::enableForeignKeyConstraints();
        DB::commit();
    } catch (\Throwable $e) {
        Schema::enableForeignKeyConstraints();
        DB::rollBack();
        $this->error('Gagal wipe data dummy: '.$e->getMessage());

        return self::FAILURE;
    }

    $this->info('Selesai. Data dummy/transaksi yang dihapus (jumlah baris sebelum dihapus):');
    foreach ($deletedSummary as $line) {
        $this->line("- {$line}");
    }
    $this->info('Catatan: tabel users tidak diubah (akun login tetap).');

    return self::SUCCESS;
})->purpose('Hapus data dummy/transaksi tanpa menghapus akun login');

Artisan::command('app:grant-admin {email : Email user yang akan dijadikan admin}', function () {
    $email = (string) $this->argument('email');

    $user = User::where('email', $email)->first();
    if (! $user) {
        $this->error("User dengan email {$email} tidak ditemukan.");

        return self::FAILURE;
    }

    Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
    $user->assignRole('admin');

    $this->info("OK: {$email} sekarang punya role admin (superuser).");

    return self::SUCCESS;
})->purpose('Jadikan user tertentu sebagai admin (superuser)');
