<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Kolom realisasi yang dipakai RealizationController / ExpenseRequest tapi belum ada
     * di migrasi sebelumnya (hanya realized_at, realization_notes, excess_* yang sudah ada).
     */
    public function up(): void
    {
        $need = collect([
            'real_amount',
            'purchase_receipt_file',
            'remaining_amount',
            'return_receipt_file',
        ])->contains(fn (string $col) => ! Schema::hasColumn('expense_requests', $col));

        if (! $need) {
            return;
        }

        Schema::table('expense_requests', function (Blueprint $table) {
            if (! Schema::hasColumn('expense_requests', 'real_amount')) {
                $table->decimal('real_amount', 15, 2)->nullable()->after('realization_notes');
            }
            if (! Schema::hasColumn('expense_requests', 'purchase_receipt_file')) {
                $table->string('purchase_receipt_file')->nullable()->after('real_amount');
            }
            if (! Schema::hasColumn('expense_requests', 'remaining_amount')) {
                $table->decimal('remaining_amount', 15, 2)->nullable()->after('purchase_receipt_file');
            }
            if (! Schema::hasColumn('expense_requests', 'return_receipt_file')) {
                $table->string('return_receipt_file')->nullable()->after('remaining_amount');
            }
        });
    }

    public function down(): void
    {
        Schema::table('expense_requests', function (Blueprint $table) {
            $cols = [];
            foreach (['return_receipt_file', 'remaining_amount', 'purchase_receipt_file', 'real_amount'] as $col) {
                if (Schema::hasColumn('expense_requests', $col)) {
                    $cols[] = $col;
                }
            }
            if ($cols !== []) {
                $table->dropColumn($cols);
            }
        });
    }
};
