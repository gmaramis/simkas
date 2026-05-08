<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KasKecilTransactionReceipt extends Model
{
    protected $fillable = [
        'kas_kecil_transaction_id',
        'file_path',
        'amount',
        'sort_order',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public function kasKecilTransaction(): BelongsTo
    {
        return $this->belongsTo(KasKecilTransaction::class);
    }
}
