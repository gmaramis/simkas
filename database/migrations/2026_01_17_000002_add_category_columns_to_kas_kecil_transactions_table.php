<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('kas_kecil_transactions', function (Blueprint $table) {
            $table->foreignId('kas_kecil_category_id')
                ->nullable()
                ->after('transaction_type')
                ->constrained('kas_kecil_categories')
                ->restrictOnDelete();

            $table->foreignId('kas_kecil_subcategory_id')
                ->nullable()
                ->after('kas_kecil_category_id')
                ->constrained('kas_kecil_subcategories')
                ->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kas_kecil_transactions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('kas_kecil_subcategory_id');
            $table->dropConstrainedForeignId('kas_kecil_category_id');
        });
    }
};

