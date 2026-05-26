<?php

namespace Tests\Unit;

use App\Models\Pos;
use App\Services\OfferingPosService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OfferingPosServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_resolves_dana_persembahan_pos_name(): void
    {
        $pos = Pos::create([
            'name' => 'Dana Persembahan',
            'description' => 'Dana persembahan jemaat',
            'current_balance' => 8_227_087,
            'is_active' => true,
        ]);

        $resolved = OfferingPosService::offeringPos();

        $this->assertNotNull($resolved);
        $this->assertSame($pos->id, $resolved->id);
        $this->assertSame(8_227_087.0, (float) $resolved->current_balance);
    }

    public function test_prefers_exact_persembahan_name_when_present(): void
    {
        Pos::create([
            'name' => 'Dana Persembahan',
            'description' => 'Alt',
            'current_balance' => 100,
            'is_active' => true,
        ]);

        $canonical = Pos::create([
            'name' => 'Persembahan',
            'description' => 'Seeder',
            'current_balance' => 200,
            'is_active' => true,
        ]);

        $resolved = OfferingPosService::offeringPos();

        $this->assertSame($canonical->id, $resolved->id);
    }
}
