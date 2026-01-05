<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function expenseRequests()
    {
        return $this->hasMany(ExpenseRequest::class);
    }
}
