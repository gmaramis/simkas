<?php

namespace Tests\Unit;

use App\Models\KasKecil;
use App\Models\KasKecilTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KasKecilTransactionAggregatesTest extends TestCase
{
    use RefreshDatabase;

    public function test_count_expenses_missing_receipt_returns_zero_without_kas(): void
    {
        $this->assertSame(0, KasKecilTransaction::countExpensesMissingReceiptThisMonth(null));
    }

    public function test_count_expenses_missing_receipt_counts_debit_expense_without_receipt(): void
    {
        $user = User::factory()->create();
        $kas = KasKecil::create([
            'name' => 'KK',
            'description' => 'd',
            'current_balance' => 0,
            'monthly_budget' => 0,
            'month_year' => now()->format('Y-m'),
            'is_active' => true,
        ]);

        KasKecilTransaction::create([
            'kas_kecil_id' => $kas->id,
            'user_id' => $user->id,
            'type' => 'debit',
            'amount' => 100,
            'description' => 'Belanja',
            'transaction_type' => 'expense',
            'transaction_date' => now()->toDateString(),
            'balance_after' => 0,
            'is_approved' => true,
            'approved_by' => $user->id,
            'approved_at' => now(),
            'realized_at' => now(),
            'receipt_path' => null,
        ]);

        $this->assertSame(1, KasKecilTransaction::countExpensesMissingReceiptThisMonth($kas));
    }
}
