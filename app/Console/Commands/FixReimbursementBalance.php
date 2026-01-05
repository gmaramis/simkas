<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Reimbursement;
use App\Models\Pos;
use Illuminate\Support\Facades\DB;

class FixReimbursementBalance extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'balance:fix-reimbursement {--force : Force the operation without confirmation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Perbaiki saldo POS yang salah karena double deduction pada reimbursement yang sudah direalisasi';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        if (!$this->option('force')) {
            if (!$this->confirm('Apakah Anda yakin ingin memperbaiki saldo POS yang salah?')) {
                $this->info('Operasi dibatalkan.');
                return 0;
            }
        }

        $this->info('Memulai perbaikan saldo POS...');
        
        DB::beginTransaction();
        try {
            // Cari semua reimbursement yang sudah approved dan expense request-nya sudah direalisasi
            $reimbursements = Reimbursement::with('expenseRequest')
                ->where('status', 'approved')
                ->whereHas('expenseRequest', function($query) {
                    $query->whereNotNull('realized_at');
                })
                ->get();

            $this->info('Ditemukan ' . $reimbursements->count() . ' reimbursement yang perlu diperbaiki.');

            $totalFixed = 0;
            foreach ($reimbursements as $reimbursement) {
                $expenseRequest = $reimbursement->expenseRequest;
                $pos = Pos::find($expenseRequest->pos_id);
                
                if (!$pos) {
                    $this->warn("POS tidak ditemukan untuk reimbursement ID: {$reimbursement->id}");
                    continue;
                }

                $oldBalance = $pos->current_balance;
                
                // Tambahkan kembali saldo yang sudah dikurangi secara salah
                $pos->increment('current_balance', (float) $reimbursement->amount);
                
                $newBalance = $pos->fresh()->current_balance;
                
                $this->info("Reimbursement ID {$reimbursement->id}:");
                $this->info("  - Amount: Rp " . number_format($reimbursement->amount, 0, ',', '.'));
                $this->info("  - POS: {$pos->name}");
                $this->info("  - Saldo sebelum: Rp " . number_format($oldBalance, 0, ',', '.'));
                $this->info("  - Saldo setelah: Rp " . number_format($newBalance, 0, ',', '.'));
                $this->info("  - Dikoreksi: +Rp " . number_format($reimbursement->amount, 0, ',', '.'));
                $this->newLine();
                
                $totalFixed++;
            }

            DB::commit();

            $this->newLine();
            $this->info("✓✓✓ Perbaikan selesai! ✓✓✓");
            $this->info("Total reimbursement yang diperbaiki: {$totalFixed}");
            
            return 0;
        } catch (\Exception $e) {
            DB::rollBack();
            $this->error('Terjadi kesalahan: ' . $e->getMessage());
            $this->error('Operasi dibatalkan. Tidak ada data yang diubah.');
            return 1;
        }
    }
}
