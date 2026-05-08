<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;

class KasKecilTransaction extends Model
{
    public const CACHE_KEY_MISSING_RECEIPT_PREFIX = 'kas_kecil_missing_receipt:';

    public const CACHE_KEY_PENDING_REALIZATION_PREFIX = 'kas_kecil_pending_realization:';

    protected $table = 'kas_kecil_transactions';

    protected static function booted(): void
    {
        $forgetKasKecilAggregates = function (self $tx): void {
            $id = (int) $tx->kas_kecil_id;
            Cache::forget(self::missingReceiptCountCacheKey($id));
            Cache::forget(self::pendingRealizationCountCacheKey($id));
        };

        static::saved($forgetKasKecilAggregates);
        static::deleted($forgetKasKecilAggregates);
    }

    /** Kunci cache badge pengeluaran tanpa nota (per kas kecil + bulan). */
    public static function missingReceiptCountCacheKey(int $kasKecilId): string
    {
        return self::CACHE_KEY_MISSING_RECEIPT_PREFIX.now()->format('Y-m').':'.$kasKecilId;
    }

    public static function pendingRealizationCountCacheKey(int $kasKecilId): string
    {
        return self::CACHE_KEY_PENDING_REALIZATION_PREFIX.now()->format('Y-m').':'.$kasKecilId;
    }

    protected $fillable = [
        'kas_kecil_id',
        'user_id',
        'type',
        'amount',
        'requested_amount',
        'description',
        'notes',
        'reference_number',
        'transaction_type',
        'kas_kecil_category_id',
        'kas_kecil_subcategory_id',
        'receipt_path',
        'transaction_date',
        'balance_after',
        'is_approved',
        'approved_by',
        'approved_at',
        'realized_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'requested_amount' => 'decimal:2',
        'balance_after' => 'decimal:2',
        'transaction_date' => 'date',
        'is_approved' => 'boolean',
        'approved_at' => 'datetime',
        'realized_at' => 'datetime',
    ];

    /**
     * Get the kas kecil that owns this transaction
     */
    public function kasKecil(): BelongsTo
    {
        return $this->belongsTo(KasKecil::class);
    }

    /**
     * Get the user who created this transaction
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the user who approved this transaction
     */
    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(KasKecilCategory::class, 'kas_kecil_category_id');
    }

    public function subcategory(): BelongsTo
    {
        return $this->belongsTo(KasKecilSubcategory::class, 'kas_kecil_subcategory_id');
    }

    /** Baris nota realisasi (multi file + nominal per nota). */
    public function receiptItems(): HasMany
    {
        return $this->hasMany(KasKecilTransactionReceipt::class, 'kas_kecil_transaction_id')->orderBy('sort_order');
    }

    /**
     * Scope for approved transactions
     */
    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }

    /**
     * Scope for pending transactions
     */
    public function scopePending($query)
    {
        return $query->where('is_approved', false);
    }

    /**
     * Scope for expenses
     */
    public function scopeExpenses($query)
    {
        return $query->where('transaction_type', 'expense');
    }

    /**
     * Scope for reimbursements
     */
    public function scopeReimbursements($query)
    {
        return $query->where('transaction_type', 'reimbursement');
    }

    /**
     * Get formatted amount with currency
     */
    public function getFormattedAmountAttribute(): string
    {
        return 'Rp '.number_format((float) $this->amount, 0, ',', '.');
    }

    /**
     * Get transaction type label
     */
    public function getTransactionTypeLabelAttribute(): string
    {
        return match ($this->transaction_type) {
            'initial_balance' => 'Saldo Awal',
            'transfer_from_offering' => 'Transfer dari Persembahan',
            'expense' => 'Pengeluaran',
            'reimbursement' => 'Reimbursement',
            'return_to_main_cash' => 'Pengembalian ke Persembahan (tutup buku)',
            'adjustment' => 'Penyesuaian',
            default => 'Lainnya'
        };
    }

    /**
     * Get type label
     */
    public function getTypeLabelAttribute(): string
    {
        return $this->type === 'debit' ? 'Debit' : 'Kredit';
    }

    /**
     * Status tampilan: kas kecil operasional langsung tercatat (tanpa alur persetujuan).
     */
    public function getStatusLabelAttribute(): string
    {
        return 'Tercatat';
    }

    /**
     * Jumlah pengeluaran kas kecil (debit + expense) bulan berjalan yang belum punya file bukti.
     * Dipakai peringatan dashboard untuk staff / gembala yang mengelola kas kecil.
     */
    public static function countExpensesMissingReceiptThisMonth(?KasKecil $kas): int
    {
        if ($kas === null) {
            return 0;
        }

        return (int) static::query()
            ->where('kas_kecil_id', $kas->id)
            ->where('type', 'debit')
            ->where('transaction_type', 'expense')
            ->whereNull('receipt_path')
            ->whereDate('transaction_date', '>=', now()->startOfMonth())
            ->whereDate('transaction_date', '<=', now()->endOfMonth())
            // Yang menunggu realisasi plafon belum wajib nota di tahap ini
            ->where(function ($q) {
                $q->whereNotNull('realized_at')
                    ->orWhereNull('requested_amount');
            })
            ->count();
    }

    /** Pengeluaran tercatat plafon; nominal & nota dilengkapi lewat realisasi kas kecil. */
    public function isPendingKasKecilRealization(): bool
    {
        return $this->transaction_type === 'expense'
            && $this->type === 'debit'
            && $this->requested_amount !== null
            && $this->realized_at === null;
    }

    public static function countPendingKasKecilRealization(?KasKecil $kas): int
    {
        if ($kas === null) {
            return 0;
        }

        return (int) static::query()
            ->where('kas_kecil_id', $kas->id)
            ->where('transaction_type', 'expense')
            ->where('type', 'debit')
            ->whereNotNull('requested_amount')
            ->whereNull('realized_at')
            ->whereDate('transaction_date', '>=', now()->startOfMonth())
            ->whereDate('transaction_date', '<=', now()->endOfMonth())
            ->count();
    }
}
