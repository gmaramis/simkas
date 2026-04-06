<?php

namespace Tests\Unit;

use App\Models\Ibadah;
use App\Support\ReferenceDataCache;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class ReferenceDataCacheTest extends TestCase
{
    use RefreshDatabase;

    public function test_forget_ibadah_invalidates_cache(): void
    {
        Cache::flush();
        Ibadah::query()->delete();

        Ibadah::create([
            'name' => 'Pagi',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $n1 = ReferenceDataCache::activeIbadah()->count();
        $this->assertSame(1, $n1);

        Ibadah::create([
            'name' => 'Sore',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        // Masih cache lama sampai dilupakan
        $this->assertSame($n1, ReferenceDataCache::activeIbadah()->count());

        ReferenceDataCache::forgetIbadah();
        $n2 = ReferenceDataCache::activeIbadah()->count();
        $this->assertSame(2, $n2);
    }
}
