<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ExpenseRequest extends Model
{
    protected $fillable = [
        'user_id',
        'pos_id',
        'amount',
        'description',
        'status',
        'notes',
        'receipt_file',
        'approved_at',
        'rejected_at',
        'realized_at',
        'realization_notes',
        'real_amount',
        'purchase_receipt_file',
        'remaining_amount',
        'return_receipt_file',
        'excess_amount',
        'excess_receipt_file',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'real_amount' => 'decimal:2',
        'remaining_amount' => 'decimal:2',
        'excess_amount' => 'decimal:2',
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
        'realized_at' => 'datetime',
    ];

    /**
     * Relationships
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function pos(): BelongsTo
    {
        return $this->belongsTo(Pos::class);
    }

    public function reimbursement(): HasOne
    {
        return $this->hasOne(Reimbursement::class);
    }

    /** Nota pembelian per baris (multi-nota, masing-masing nominal). */
    public function purchaseReceipts(): HasMany
    {
        return $this->hasMany(ExpenseRequestPurchaseReceipt::class)->orderBy('sort_order');
    }

    /**
     * Query Scopes untuk optimasi query
     */
    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', 'approved');
    }

    public function scopeRejected(Builder $query): Builder
    {
        return $query->where('status', 'rejected');
    }

    public function scopeRealized(Builder $query): Builder
    {
        return $query->whereNotNull('realized_at');
    }

    public function scopeNotRealized(Builder $query): Builder
    {
        return $query->whereNull('realized_at');
    }

    public function scopeWithRelations(Builder $query): Builder
    {
        return $query->with(['user', 'pos', 'reimbursement', 'purchaseReceipts']);
    }

    public function scopeByUser(Builder $query, ?int $userId): Builder
    {
        if ($userId) {
            $query->where('user_id', $userId);
        }

        return $query;
    }

    public function scopeByPos(Builder $query, ?int $posId): Builder
    {
        if ($posId) {
            $query->where('pos_id', $posId);
        }

        return $query;
    }
}
