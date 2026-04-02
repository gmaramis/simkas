<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kas_kecil_transactions', function (Blueprint $table) {
            $table->decimal('requested_amount', 15, 2)->nullable()->after('amount');
            $table->timestamp('realized_at')->nullable()->after('approved_at');
        });
    }

    public function down(): void
    {
        Schema::table('kas_kecil_transactions', function (Blueprint $table) {
            $table->dropColumn(['requested_amount', 'realized_at']);
        });
    }
};
