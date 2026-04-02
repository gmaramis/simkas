<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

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
        'income_source_id',
        'ibadah_id',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'transaction_date' => 'date'
    ];

    /**
     * Relationships
     */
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

    public function ibadah()
    {
        return $this->belongsTo(Ibadah::class);
    }

    public function expenseRequest()
    {
        return $this->belongsTo(ExpenseRequest::class, 'reference_id');
    }

    /**
     * Query Scopes untuk optimasi query
     */
    public function scopeIncome(Builder $query): Builder
    {
        return $query->where('type', 'INCOME');
    }

    public function scopeExpense(Builder $query): Builder
    {
        return $query->where('type', 'EXPENSE');
    }

    public function scopeByDateRange(Builder $query, ?string $startDate, ?string $endDate): Builder
    {
        if ($startDate) {
            $query->whereDate('transaction_date', '>=', $startDate);
        }
        if ($endDate) {
            $query->whereDate('transaction_date', '<=', $endDate);
        }
        return $query;
    }

    public function scopeByMonth(Builder $query, ?int $month): Builder
    {
        if ($month) {
            $query->whereMonth('transaction_date', $month);
        }
        return $query;
    }

    public function scopeByYear(Builder $query, ?int $year): Builder
    {
        if ($year) {
            $query->whereYear('transaction_date', $year);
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

    public function scopeByType(Builder $query, ?string $type): Builder
    {
        if ($type) {
            $query->where('type', $type);
        }
        return $query;
    }

    public function scopeWithRelations(Builder $query): Builder
    {
        return $query->with(['pos', 'incomeSource', 'ibadah', 'expenseRequest.user']);
    }

    public function scopeRecent(Builder $query, int $limit = 10): Builder
    {
        return $query->orderBy('transaction_date', 'desc')
                    ->orderBy('created_at', 'desc')
                    ->limit($limit);
    }
}
