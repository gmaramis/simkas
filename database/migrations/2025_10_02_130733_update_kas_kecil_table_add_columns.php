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
        Schema::table('kas_kecil', function (Blueprint $table) {
            $table->string('name')->default('Kas Kecil Gereja')->after('id');
            $table->text('description')->nullable()->after('name');
            $table->date('last_reset_date')->nullable()->after('current_balance');
            $table->boolean('is_active')->default(true)->after('last_reset_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kas_kecil', function (Blueprint $table) {
            $table->dropColumn(['name', 'description', 'last_reset_date', 'is_active']);
        });
    }
};
