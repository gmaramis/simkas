<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Transaction;
use Illuminate\Database\Eloquent\Builder;

trait FilterTransactions
{
    /**
     * Apply filters to transaction query
     * Optimasi: Centralized filter logic untuk menghindari duplikasi
     */
    protected function applyTransactionFilters(Builder $query, $request): Builder
    {
        $query->byDateRange(
            $request->get('start_date'),
            $request->get('end_date')
        )
        ->byMonth($request->get('month'))
        ->byYear($request->get('year'))
        ->byPos($request->get('pos_id'))
        ->byType($request->get('type'));

        return $query;
    }

    /**
     * Get validated per page value
     */
    protected function getValidatedPerPage($request, int $default = 15): int
    {
        $perPage = $request->get('per_page', $default);
        $allowedPerPage = [10, 15, 25, 50, 100];
        
        return in_array($perPage, $allowedPerPage) ? $perPage : $default;
    }
}

