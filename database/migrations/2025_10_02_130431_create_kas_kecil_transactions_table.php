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
        Schema::create('kas_kecil_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kas_kecil_id')->constrained('kas_kecil')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('type', ['debit', 'credit']);
            $table->decimal('amount', 15, 2);
            $table->string('description');
            $table->text('notes')->nullable();
            $table->string('reference_number')->nullable();
            $table->enum('transaction_type', [
                'initial_balance',
                'transfer_from_offering',
                'expense',
                'reimbursement',
                'return_to_main_cash',
                'adjustment'
            ]);
            $table->string('receipt_path')->nullable();
            $table->date('transaction_date');
            $table->decimal('balance_after', 15, 2);
            $table->boolean('is_approved')->default(false);
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kas_kecil_transactions');
    }
};
