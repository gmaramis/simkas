<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'pos_id',
        'type',
        'transaction_date',
        'amount',
        'description',
        'reference_id',
        'from_pos_id',
        'to_pos_id',
        'income_source_id'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'transaction_date' => 'date'
    ];

    public function pos()
    {
        return $this->belongsTo(Pos::class);
    }

    public function fromPos()
    {
        return $this->belongsTo(Pos::class, 'from_pos_id');
    }

    public function toPos()
    {
        return $this->belongsTo(Pos::class, 'to_pos_id');
    }

    public function incomeSource()
    {
        return $this->belongsTo(IncomeSource::class);
    }

    public function expenseRequest()
    {
        return $this->belongsTo(ExpenseRequest::class, 'reference_id');
    }
}
