<?php

namespace App\Support;

use App\Models\Ibadah;
use App\Models\KasKecilCategory;
use App\Models\Pos;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

/**
 * Cache data master yang jarang berubah (sama TTL & pola invalidasi untuk konsistensi).
 */
class ReferenceDataCache
{
    public const ACTIVE_IBADAH_KEY = 'active_ibadah_list';

    public const ACTIVE_KAS_KECIL_CATEGORIES_KEY = 'active_kas_kecil_categories_list';

    public const ACTIVE_POS_ORDERED_KEY = 'active_pos_list_ordered_by_name';

    /**
     * @return Collection<int, Ibadah>
     */
    public static function activeIbadah(): Collection
    {
        return Cache::remember(self::ACTIVE_IBADAH_KEY, 3600, static fn () => Ibadah::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get());
    }

    /**
     * @return Collection<int, KasKecilCategory>
     */
    public static function activeKasKecilCategories(): Collection
    {
        return Cache::remember(self::ACTIVE_KAS_KECIL_CATEGORIES_KEY, 3600, static fn () => KasKecilCategory::active()->ordered()->get());
    }

    /**
     * @return Collection<int, Pos>
     */
    public static function activePosOrderedByName(): Collection
    {
        return Cache::remember(self::ACTIVE_POS_ORDERED_KEY, 3600, static fn () => Pos::query()
            ->active()
            ->orderBy('name')
            ->get());
    }

    public static function forgetIbadah(): void
    {
        Cache::forget(self::ACTIVE_IBADAH_KEY);
    }

    public static function forgetKasKecilCategories(): void
    {
        Cache::forget(self::ACTIVE_KAS_KECIL_CATEGORIES_KEY);
    }

    public static function forgetActivePosOrdered(): void
    {
        Cache::forget(self::ACTIVE_POS_ORDERED_KEY);
    }
}
