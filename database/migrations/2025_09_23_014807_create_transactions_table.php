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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pos_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['INCOME', 'EXPENSE', 'TRANSFER']);
            $table->decimal('amount', 15, 2);
            $table->text('description');
            $table->string('reference_id')->nullable(); // For expense requests or transfers
            $table->foreignId('from_pos_id')->nullable()->constrained('pos')->onDelete('cascade'); // For transfers
            $table->foreignId('to_pos_id')->nullable()->constrained('pos')->onDelete('cascade'); // For transfers
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
