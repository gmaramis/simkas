<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class KasKecil extends Model
{
        protected $table = 'kas_kecil';

        protected $fillable = [
            'name',
            'description',
            'current_balance',
            'monthly_budget',
            'month_year',
            'last_reset_date',
            'is_active'
        ];

        protected $casts = [
            'current_balance' => 'decimal:2',
            'monthly_budget' => 'decimal:2',
            'last_reset_date' => 'date',
            'is_active' => 'boolean'
        ];

        /**
         * Get all transactions for this kas kecil
         */
        public function transactions(): HasMany
        {
            return $this->hasMany(KasKecilTransaction::class);
        }

        /**
         * Get the current month's transactions
         */
        public function currentMonthTransactions(): HasMany
        {
            return $this->transactions()
                ->whereMonth('transaction_date', now()->month)
                ->whereYear('transaction_date', now()->year);
        }

        /**
         * Get total expenses for current month
         * Optimasi: Cache hasil perhitungan untuk menghindari query berulang
         */
        public function getCurrentMonthExpensesAttribute(): float
        {
            $cacheKey = "kas_kecil_{$this->id}_current_month_expenses_" . now()->format('Y-m');

            return cache()->remember($cacheKey, 300, function () { // Cache 5 menit
                return $this->currentMonthTransactions()
                    ->where('type', 'debit')
                    ->where('transaction_type', 'expense')
                    ->sum('amount');
            });
        }

        /**
         * Get total reimbursements for current month
         * Optimasi: Cache hasil perhitungan untuk menghindari query berulang
         */
        public function getCurrentMonthReimbursementsAttribute(): float
        {
            $cacheKey = "kas_kecil_{$this->id}_current_month_reimbursements_" . now()->format('Y-m');

            return cache()->remember($cacheKey, 300, function () { // Cache 5 menit
                return $this->currentMonthTransactions()
                    ->where('type', 'credit')
                    ->where('transaction_type', 'reimbursement')
                    ->sum('amount');
            });
        }

        /**
         * Get remaining budget for current month
         */
        public function getRemainingBudgetAttribute(): float
        {
            return $this->monthly_budget - $this->current_month_expenses;
        }

        /**
         * Check if kas kecil needs reset for new month
         */
        public function needsMonthlyReset(): bool
        {
            if (!$this->last_reset_date) {
                return true;
            }

            // Ensure last_reset_date is a Carbon instance
            $lastResetDate = $this->last_reset_date instanceof Carbon
                ? $this->last_reset_date
                : Carbon::parse($this->last_reset_date);

            return $lastResetDate->format('m') !== now()->format('m') ||
                $lastResetDate->format('Y') !== now()->format('Y');
        }

        /**
         * Reset kas kecil for new month
         * Perbaikan: Tidak reset saldo yang sudah ada, hanya update last_reset_date
         * Saldo seharusnya dihitung dari transaksi yang sudah approved
         */
        public function resetForNewMonth(): void
        {
            // Perbaikan: Jangan reset current_balance ke monthly_budget
            // Saldo harus tetap dihitung dari transaksi yang sudah ada
            // Hanya update last_reset_date untuk tracking
            $this->update([
                'last_reset_date' => now()
            ]);

            // Recalculate balance dari transaksi yang sudah approved
            $this->recalculateBalance();

            // Clear cache setelah reset
            $this->clearCache();
        }

        /**
         * Recalculate saldo dari seluruh transaksi (kas kecil operasional, tanpa mempengaruhi saldo via flag persetujuan).
         */
        public function recalculateBalance(): void
        {
            $ordered = $this->transactions()
                ->orderBy('transaction_date', 'asc')
                ->orderBy('created_at', 'asc')
                ->orderBy('id', 'asc')
                ->get();

            $calculatedBalance = 0;

            foreach ($ordered as $transaction) {
                if ($transaction->type === 'credit') {
                    $calculatedBalance += $transaction->amount;
                } elseif ($transaction->type === 'debit') {
                    $calculatedBalance -= $transaction->amount;
                }

                $transaction->update(['balance_after' => round((float) $calculatedBalance, 2)]);
            }

            $this->update(['current_balance' => $calculatedBalance]);
        }

        /**
         * Clear cache untuk perhitungan yang di-cache
         */
        public function clearCache(): void
        {
            $currentMonth = now()->format('Y-m');
            cache()->forget("kas_kecil_{$this->id}_current_month_expenses_{$currentMonth}");
            cache()->forget("kas_kecil_{$this->id}_current_month_reimbursements_{$currentMonth}");
        }
    }
