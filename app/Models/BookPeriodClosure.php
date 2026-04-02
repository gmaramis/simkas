<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookPeriodClosure extends Model
{
    public const SCOPE_GENERAL = 'general';

    public const SCOPE_KAS_KECIL = 'kas_kecil';

    protected $fillable = [
        'scope',
        'period_year',
        'period_month',
        'closed_at',
        'closed_by',
        'notes',
    ];

    protected $casts = [
        'closed_at' => 'datetime',
        'period_year' => 'integer',
        'period_month' => 'integer',
    ];

    public function closedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'closed_by');
    }
}
