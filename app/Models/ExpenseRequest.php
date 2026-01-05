<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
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
        'excess_receipt_file'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'real_amount' => 'decimal:2',
        'remaining_amount' => 'decimal:2',
        'excess_amount' => 'decimal:2',
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
        'realized_at' => 'datetime'
    ];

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
}
