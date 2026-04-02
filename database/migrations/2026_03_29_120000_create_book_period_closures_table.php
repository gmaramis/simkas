<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('book_period_closures', function (Blueprint $table) {
            $table->id();
            $table->string('scope', 32);
            $table->unsignedSmallInteger('period_year');
            $table->unsignedTinyInteger('period_month');
            $table->timestamp('closed_at')->useCurrent();
            $table->foreignId('closed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('notes', 500)->nullable();
            $table->timestamps();

            $table->unique(['scope', 'period_year', 'period_month']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('book_period_closures');
    }
};
