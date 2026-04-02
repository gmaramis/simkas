<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('income_sources', function (Blueprint $table) {
            $table->foreignId('default_pos_id')->nullable()->after('is_active')->constrained('pos')->onDelete('set null');
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->foreignId('ibadah_id')->nullable()->after('income_source_id')->constrained('ibadah')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('income_sources', function (Blueprint $table) {
            $table->dropConstrainedForeignId('default_pos_id');
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('ibadah_id');
        });
    }
};
