<?php

namespace Tests\Unit;

use App\Models\BookPeriodClosure;
use App\Services\BookPeriodService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookPeriodServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_format_period_id_uses_indonesian_month(): void
    {
        $c = Carbon::create(2026, 4, 1)->startOfMonth();
        $this->assertSame('April 2026', BookPeriodService::formatPeriodId($c));
    }

    public function test_scope_label_known_scopes(): void
    {
        $this->assertStringContainsString('transaksi umum', BookPeriodService::scopeLabel(BookPeriodClosure::SCOPE_GENERAL));
        $this->assertStringContainsString('kas kecil', BookPeriodService::scopeLabel(BookPeriodClosure::SCOPE_KAS_KECIL));
    }

    public function test_is_closed_false_when_no_closure(): void
    {
        $this->assertFalse(BookPeriodService::isClosed(BookPeriodClosure::SCOPE_GENERAL, 2026, 1));
    }

    public function test_is_closed_true_when_closure_exists(): void
    {
        BookPeriodClosure::query()->create([
            'scope' => BookPeriodClosure::SCOPE_GENERAL,
            'period_year' => 2025,
            'period_month' => 6,
            'closed_at' => now(),
            'closed_by' => null,
            'notes' => null,
        ]);

        $this->assertTrue(BookPeriodService::isClosed(BookPeriodClosure::SCOPE_GENERAL, 2025, 6));
        $this->assertFalse(BookPeriodService::isClosed(BookPeriodClosure::SCOPE_GENERAL, 2025, 7));
    }

    public function test_range_touches_closed_month(): void
    {
        BookPeriodClosure::query()->create([
            'scope' => BookPeriodClosure::SCOPE_GENERAL,
            'period_year' => 2025,
            'period_month' => 3,
            'closed_at' => now(),
            'closed_by' => null,
            'notes' => null,
        ]);

        $this->assertTrue(BookPeriodService::rangeTouchesClosedMonth(
            BookPeriodClosure::SCOPE_GENERAL,
            '2025-02-01',
            '2025-04-30'
        ));

        $this->assertFalse(BookPeriodService::rangeTouchesClosedMonth(
            BookPeriodClosure::SCOPE_GENERAL,
            '2025-04-01',
            '2025-04-30'
        ));
    }
}
