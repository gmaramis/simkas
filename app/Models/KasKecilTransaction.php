<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KasKecilTransaction extends Model
{
    protected $table = 'kas_kecil_transactions';
    
    protected $fillable = [
        'kas_kecil_id',
        'user_id',
        'type',
        'amount',
        'description',
        'notes',
        'reference_number',
        'transaction_type',
        'receipt_path',
        'transaction_date',
        'balance_after',
        'is_approved',
        'approved_by',
        'approved_at'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'balance_after' => 'decimal:2',
        'transaction_date' => 'date',
        'is_approved' => 'boolean',
        'approved_at' => 'datetime'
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
        return 'Rp ' . number_format((float)$this->amount, 0, ',', '.');
    }

    /**
     * Get transaction type label
     */
    public function getTransactionTypeLabelAttribute(): string
    {
        return match($this->transaction_type) {
            'initial_balance' => 'Saldo Awal',
            'transfer_from_offering' => 'Transfer dari Persembahan',
            'expense' => 'Pengeluaran',
            'reimbursement' => 'Reimbursement',
            'return_to_main_cash' => 'Pengembalian ke Kas Utama',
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
     * Get status label
     */
    public function getStatusLabelAttribute(): string
    {
        return $this->is_approved ? 'Disetujui' : 'Menunggu Persetujuan';
    }
}
