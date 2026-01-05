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
        Schema::create('kas_kecil', function (Blueprint $table) {
            $table->id();
            $table->decimal('monthly_budget', 15, 2);
            $table->decimal('current_balance', 15, 2);
            $table->string('month_year'); // Format: YYYY-MM
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kas_kecil');
    }
};
