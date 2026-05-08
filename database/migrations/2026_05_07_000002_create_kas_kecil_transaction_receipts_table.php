<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kas_kecil_transaction_receipts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kas_kecil_transaction_id')->constrained('kas_kecil_transactions')->cascadeOnDelete();
            $table->string('file_path');
            $table->decimal('amount', 15, 2);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kas_kecil_transaction_receipts');
    }
};
