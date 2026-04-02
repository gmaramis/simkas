<?php

namespace App\Services;

use App\Models\BookPeriodClosure;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class BookPeriodService
{
    public static function isClosed(string $scope, int $year, int $month): bool
    {
        return BookPeriodClosure::query()
            ->where('scope', $scope)
            ->where('period_year', $year)
            ->where('period_month', $month)
            ->exists();
    }

    public static function isClosedForDate(string $scope, mixed $date): bool
    {
        $c = Carbon::parse($date);

        return self::isClosed($scope, (int) $c->year, (int) $c->month);
    }

    /**
     * True jika rentang tanggal (inklusif) menyentuh minimal satu bulan kalender
     * yang sudah tutup buku untuk lingkup terkait (untuk watermark laporan).
     */
    public static function rangeTouchesClosedMonth(string $scope, string $startDate, string $endDate): bool
    {
        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->startOfDay();
        if ($start->gt($end)) {
            [$start, $end] = [$end->copy()->startOfDay(), $start->copy()->startOfDay()];
        }

        $cursor = $start->copy()->startOfMonth();
        $endMonth = $end->copy()->startOfMonth();
        while ($cursor->lte($endMonth)) {
            if (self::isClosed($scope, (int) $cursor->year, (int) $cursor->month)) {
                return true;
            }
            $cursor->addMonth();
        }

        return false;
    }

    public static function ensureGeneralOpen(mixed $date): void
    {
        self::ensureOpen(BookPeriodClosure::SCOPE_GENERAL, $date);
    }

    public static function ensureKasKecilOpen(mixed $date): void
    {
        self::ensureOpen(BookPeriodClosure::SCOPE_KAS_KECIL, $date);
    }

    public static function ensureTransferOfferingOpen(mixed $date): void
    {
        self::ensureKasKecilOpen($date);
        self::ensureGeneralOpen($date);
    }

    public static function scopeLabel(string $scope): string
    {
        return match ($scope) {
            BookPeriodClosure::SCOPE_GENERAL => 'transaksi umum (POS / buku besar)',
            BookPeriodClosure::SCOPE_KAS_KECIL => 'kas kecil',
            default => $scope,
        };
    }

    public static function formatPeriodId(Carbon $c): string
    {
        $bulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

        return $bulan[(int) $c->month] . ' ' . $c->year;
    }

    protected static function ensureOpen(string $scope, mixed $date): void
    {
        $c = Carbon::parse($date);
        if (self::isClosed($scope, (int) $c->year, (int) $c->month)) {
            $periode = self::formatPeriodId($c);
            $label = self::scopeLabel($scope);
            throw ValidationException::withMessages([
                'transaction_date' => [
                    "Periode {$periode} sudah tutup buku ({$label}). Tidak dapat menambah atau mengubah data pada periode tersebut.",
                ],
            ]);
        }
    }

    public static function closePeriod(string $scope, int $year, int $month, ?string $notes = null): BookPeriodClosure
    {
        $userId = Auth::id();

        return BookPeriodClosure::query()->updateOrCreate(
            [
                'scope' => $scope,
                'period_year' => $year,
                'period_month' => $month,
            ],
            [
                'closed_at' => now(),
                'closed_by' => $userId,
                'notes' => $notes,
            ]
        );
    }

    public static function reopenPeriod(string $scope, int $year, int $month): int
    {
        return BookPeriodClosure::query()
            ->where('scope', $scope)
            ->where('period_year', $year)
            ->where('period_month', $month)
            ->delete();
    }
}
