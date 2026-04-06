<?php

namespace App\Services;

use App\Models\BookPeriodClosure;
use App\Models\KasKecil;
use App\Models\KasKecilTransaction;
use App\Models\Pos;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class KasKecilPeriodSettlementService
{
    public const BOOK_CLOSE_NOTE_PREFIX = 'book_close:';

    public static function bookCloseNote(int $year, int $month): string
    {
        return self::BOOK_CLOSE_NOTE_PREFIX.sprintf('%04d-%02d', $year, $month);
    }

    public static function offeringIncomeDescriptionForBookClose(int $year, int $month): string
    {
        $d = Carbon::createFromDate($year, $month, 1)->startOfMonth();

        return 'Pengembalian sisa Kas Kecil ke Persembahan (tutup buku '.BookPeriodService::formatPeriodId($d).')';
    }

    /**
     * Saldo disetujui per tgl (inklusif), konsisten dengan recalculateBalance.
     */
    public static function kasKecilApprovedBalanceAsOf(KasKecil $kas, Carbon $asOfDate): float
    {
        $asOf = $asOfDate->toDateString();

        $rows = KasKecilTransaction::query()
            ->where('kas_kecil_id', $kas->id)
            ->where('is_approved', true)
            ->whereDate('transaction_date', '<=', $asOf)
            ->orderBy('transaction_date')
            ->orderBy('created_at')
            ->orderBy('id')
            ->get(['type', 'amount']);

        $balance = 0.0;
        foreach ($rows as $r) {
            $balance += $r->type === 'credit' ? (float) $r->amount : -(float) $r->amount;
        }

        return round($balance, 2);
    }

    /**
     * Dipanggil sebelum baris tutup buku kas kecil dibuat.
     * Mengembalikan jumlah yang dipindahkan ke persembahan (0 jika tidak ada sisa / sudah pernah).
     *
     * @throws ValidationException
     */
    public static function returnRemainingToOfferingBeforeClose(int $year, int $month): float
    {
        $kas = KasKecil::query()->first();
        if (! $kas) {
            return 0.0;
        }

        $note = self::bookCloseNote($year, $month);
        if (KasKecilTransaction::query()->where('kas_kecil_id', $kas->id)->where('notes', $note)->exists()) {
            return 0.0;
        }

        if (BookPeriodService::isClosed(BookPeriodClosure::SCOPE_GENERAL, $year, $month)) {
            throw ValidationException::withMessages([
                'scope' => [
                    'Buku umum untuk periode ini sudah tutup. Sisa kas kecil harus dikembalikan ke Persembahan melalui jurnal buku umum. '
                    .'Tutup kas kecil bersamaan dengan buku umum (pilih keduanya), atau buka kembali buku umum untuk periode tersebut.',
                ],
            ]);
        }

        $end = Carbon::createFromDate($year, $month, 1)->endOfMonth();
        $balance = self::kasKecilApprovedBalanceAsOf($kas, $end);

        if ($balance <= 0.009) {
            return 0.0;
        }

        $persembahanPos = Pos::query()->where('name', 'Persembahan')->first();
        if (! $persembahanPos) {
            throw ValidationException::withMessages([
                'kas_kecil' => ['POS Persembahan tidak ditemukan.'],
            ]);
        }

        $userId = Auth::id() ?? User::query()->orderBy('id')->value('id');
        if (! $userId) {
            throw ValidationException::withMessages([
                'auth' => ['Tidak ada pengguna untuk mencatat jurnal tutup buku.'],
            ]);
        }

        BookPeriodService::ensureKasKecilOpen($end);
        BookPeriodService::ensureGeneralOpen($end);

        $descriptionKk = self::offeringIncomeDescriptionForBookClose($year, $month);
        $amount = $balance;

        DB::transaction(function () use ($kas, $persembahanPos, $amount, $end, $userId, $note, $descriptionKk) {
            $kasRow = KasKecil::query()->lockForUpdate()->whereKey($kas->id)->first();
            $posRow = Pos::query()->lockForUpdate()->whereKey($persembahanPos->id)->first();

            if (! $kasRow || ! $posRow) {
                throw new \RuntimeException('Kas kecil atau POS tidak ditemukan.');
            }

            $available = self::kasKecilApprovedBalanceAsOf($kasRow, $end);
            if ($available < $amount - 0.01) {
                throw new \RuntimeException('Saldo kas kecil berubah saat tutup buku; coba ulangi.');
            }

            KasKecilTransaction::create([
                'kas_kecil_id' => $kasRow->id,
                'user_id' => $userId,
                'type' => 'debit',
                'amount' => $amount,
                'description' => $descriptionKk,
                'notes' => $note,
                'reference_number' => 'KK-BC-'.strtoupper(Str::random(8)),
                'transaction_type' => 'return_to_main_cash',
                'transaction_date' => $end->toDateString(),
                'balance_after' => 0,
                'is_approved' => true,
                'approved_by' => $userId,
                'approved_at' => now(),
            ]);

            Transaction::create([
                'pos_id' => $posRow->id,
                'type' => 'INCOME',
                'amount' => $amount,
                'description' => $descriptionKk,
                'transaction_date' => $end->toDateString(),
            ]);

            $posRow->increment('current_balance', $amount);

            $kasRow->recalculateBalance();
            $kasRow->clearCache();
        });

        Cache::forget('total_pos_balance');
        Cache::forget('active_pos_list');
        Cache::forget('dashboard_stats');

        return $amount;
    }

    /**
     * Saat reopen kas kecil: hapus jurnal pengembalian otomatis tutup buku agar buku konsisten.
     */
    public static function reverseBookCloseReturnIfPresent(int $year, int $month): void
    {
        $kas = KasKecil::query()->first();
        if (! $kas) {
            return;
        }

        $note = self::bookCloseNote($year, $month);
        $ktx = KasKecilTransaction::query()
            ->where('kas_kecil_id', $kas->id)
            ->where('notes', $note)
            ->where('transaction_type', 'return_to_main_cash')
            ->first();

        if (! $ktx) {
            return;
        }

        $persembahanPos = Pos::query()->where('name', 'Persembahan')->first();
        if (! $persembahanPos) {
            throw new \RuntimeException('POS Persembahan tidak ditemukan; tidak dapat membalikkan jurnal tutup buku kas kecil.');
        }

        $desc = self::offeringIncomeDescriptionForBookClose($year, $month);
        $amount = (float) $ktx->amount;
        $txDate = $ktx->transaction_date instanceof \DateTimeInterface
            ? $ktx->transaction_date->format('Y-m-d')
            : (string) $ktx->transaction_date;

        DB::transaction(function () use ($ktx, $kas, $persembahanPos, $desc, $amount, $txDate) {
            $tx = Transaction::query()
                ->where('pos_id', $persembahanPos->id)
                ->where('type', 'INCOME')
                ->where('description', $desc)
                ->whereDate('transaction_date', $txDate)
                ->where('amount', $amount)
                ->orderByDesc('id')
                ->first();

            $posRow = Pos::query()->lockForUpdate()->whereKey($persembahanPos->id)->first();
            if (! $posRow) {
                throw new \RuntimeException('POS Persembahan tidak ditemukan.');
            }

            if ($tx) {
                if ((float) $posRow->current_balance < $amount - 0.01) {
                    throw new \RuntimeException('Saldo Persembahan tidak cukup untuk membalikkan pengembalian kas kecil.');
                }
                $posRow->decrement('current_balance', $amount);
                $tx->delete();
            }

            $ktx->delete();

            $kasRow = KasKecil::query()->lockForUpdate()->whereKey($kas->id)->first();
            if ($kasRow) {
                $kasRow->recalculateBalance();
                $kasRow->clearCache();
            }
        });

        Cache::forget('total_pos_balance');
        Cache::forget('active_pos_list');
        Cache::forget('dashboard_stats');
    }
}
