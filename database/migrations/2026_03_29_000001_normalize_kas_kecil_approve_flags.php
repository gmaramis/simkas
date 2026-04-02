<?php

use App\Models\KasKecil;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Kas kecil tidak memakai alur persetujuan: samakan flag lama agar laporan/UI konsisten,
     * lalu rekalkulasi saldo dan balance_after.
     */
    public function up(): void
    {
        if (! DB::getSchemaBuilder()->hasTable('kas_kecil_transactions')) {
            return;
        }

        DB::table('kas_kecil_transactions')
            ->where('is_approved', false)
            ->orderBy('id')
            ->chunkById(200, function ($rows) {
                foreach ($rows as $row) {
                    DB::table('kas_kecil_transactions')
                        ->where('id', $row->id)
                        ->update([
                            'is_approved' => true,
                            'approved_at' => $row->approved_at ?? $row->updated_at ?? $row->created_at ?? now(),
                            'approved_by' => $row->approved_by ?? $row->user_id,
                        ]);
                }
            });

        $kas = KasKecil::query()->first();
        if ($kas) {
            $kas->recalculateBalance();
        }
    }

    public function down(): void
    {
        // Migrasi data satu arah; tidak dikembalikan.
    }
};
