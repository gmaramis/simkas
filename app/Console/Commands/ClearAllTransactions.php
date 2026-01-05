<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ClearAllTransactions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'transactions:clear-all {--force : Force the operation without confirmation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Hapus semua data transaksi dari database (kecuali data user)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        if (!$this->option('force')) {
            if (!$this->confirm('Apakah Anda yakin ingin menghapus SEMUA data transaksi? Data user akan tetap utuh.')) {
                $this->info('Operasi dibatalkan.');
                return 0;
            }
        }

        $this->info('Memulai penghapusan data transaksi...');
        
        DB::beginTransaction();
        try {
            // 1. Hapus reimbursement items terlebih dahulu (child table)
            $this->info('Menghapus reimbursement items...');
            DB::table('reimbursement_items')->truncate();
            $this->info('✓ Reimbursement items dihapus');

            // 2. Hapus reimbursements
            $this->info('Menghapus reimbursements...');
            DB::table('reimbursements')->truncate();
            $this->info('✓ Reimbursements dihapus');

            // 3. Hapus kas kecil transactions
            $this->info('Menghapus kas kecil transactions...');
            DB::table('kas_kecil_transactions')->truncate();
            $this->info('✓ Kas kecil transactions dihapus');

            // 4. Hapus transactions (main transactions)
            $this->info('Menghapus transactions...');
            DB::table('transactions')->truncate();
            $this->info('✓ Transactions dihapus');

            // 5. Hapus expense requests
            $this->info('Menghapus expense requests...');
            DB::table('expense_requests')->truncate();
            $this->info('✓ Expense requests dihapus');

            // 6. Reset balance di POS
            $this->info('Reset balance POS...');
            DB::table('pos')->update(['current_balance' => 0]);
            $this->info('✓ Balance POS direset ke 0');

            // 7. Reset balance di Kas Kecil
            $this->info('Reset balance Kas Kecil...');
            DB::table('kas_kecil')->update([
                'current_balance' => 0,
                'monthly_budget' => 0,
                'last_reset_date' => null
            ]);
            $this->info('✓ Balance Kas Kecil direset ke 0');

            // 8. Clear cache
            $this->info('Membersihkan cache...');
            \Artisan::call('cache:clear');
            $this->info('✓ Cache dibersihkan');

            DB::commit();

            $this->newLine();
            $this->info('✓✓✓ Semua data transaksi berhasil dihapus! ✓✓✓');
            $this->info('Data user tetap utuh dan tidak terpengaruh.');
            
            return 0;
        } catch (\Exception $e) {
            DB::rollBack();
            $this->error('Terjadi kesalahan: ' . $e->getMessage());
            $this->error('Operasi dibatalkan. Tidak ada data yang dihapus.');
            return 1;
        }
    }
}
