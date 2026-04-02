<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Cache;

class Pos extends Model
{
    protected $fillable = [
        'name',
        'description',
        'current_balance',
        'is_active'
    ];

    protected $casts = [
        'current_balance' => 'decimal:2',
        'is_active' => 'boolean'
    ];

    /**
     * Relationships
     */
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function expenseRequests()
    {
        return $this->hasMany(ExpenseRequest::class);
    }

    /**
     * Query Scopes
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Cache total balance untuk optimasi
     */
    public static function getTotalBalance(): float
    {
        return Cache::remember('total_pos_balance', 300, function () {
            return static::sum('current_balance');
        });
    }

    /**
     * Clear cache saat balance berubah
     */
    protected static function booted()
    {
        static::saved(function ($pos) {
            Cache::forget('total_pos_balance');
            Cache::forget('pos_balance_' . $pos->id);
        });
    }
}
