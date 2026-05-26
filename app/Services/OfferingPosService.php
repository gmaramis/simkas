<?php

namespace App\Services;

use App\Models\Pos;
use Illuminate\Database\Eloquent\Builder;

/**
 * POS Persembahan untuk transfer kas kecil & tutup buku.
 * Mendukung nama dari seeder ("Persembahan") dan penamaan produksi ("Dana Persembahan", dll.).
 */
class OfferingPosService
{
    /** Nama standar dari PosSeeder. */
    public const POS_NAME = 'Persembahan';

    /**
     * Nama yang dikenali secara eksplisit (urutan prioritas).
     *
     * @var list<string>
     */
    public const KNOWN_NAMES = [
        'Persembahan',
        'Dana Persembahan',
    ];

    public static function offeringPos(): ?Pos
    {
        foreach (self::KNOWN_NAMES as $name) {
            $pos = Pos::query()
                ->where('name', $name)
                ->where('is_active', true)
                ->first();

            if ($pos) {
                return $pos;
            }
        }

        return Pos::query()
            ->where('is_active', true)
            ->where(function (Builder $q) {
                $q->whereRaw('LOWER(name) LIKE ?', ['%persembahan%']);
            })
            ->orderBy('name')
            ->first();
    }

    public static function exists(): bool
    {
        return self::offeringPos() !== null;
    }
}
