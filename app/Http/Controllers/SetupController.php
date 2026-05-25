<?php

namespace App\Http\Controllers;

use App\Models\Pos;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use App\Support\ReferenceDataCache;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SetupController extends Controller
{
    private function ensureCanAccessSetup(): void
    {
        $user = Auth::user();
        if (! $user instanceof User || ! $user->hasAnyPermission(['manage-setup', 'setup-initial-balance'])) {
            abort(403, 'Anda tidak memiliki izin untuk mengakses halaman ini.');
        }
    }

    /**
     * Show initial balance setup form
     */
    public function initialBalance(Request $request)
    {
        $this->ensureCanAccessSetup();

        /** @var User $user */
        $user = Auth::user();
        $canEditInitialBalance = $user->canEditInitialBalance();

        $pos = Pos::where('is_active', true)->orderBy('name')->get();
        $initialBalanceConfigured = $this->hasInitialBalanceConfigured();
        $editMode = $canEditInitialBalance && ($request->boolean('edit') || $request->session()->has('errors'));
        $initialBalanceLocked = $initialBalanceConfigured && ! $editMode;

        return view('setup.initial-balance', compact(
            'pos',
            'initialBalanceConfigured',
            'initialBalanceLocked',
            'editMode',
            'canEditInitialBalance',
        ));
    }

    /**
     * Saldo awal sudah pernah disetup (ada transaksi pembukaan atau saldo POS > 0).
     */
    private function hasInitialBalanceConfigured(): bool
    {
        if (Transaction::query()
            ->where('type', 'INCOME')
            ->where('description', 'like', 'Saldo Awal -%')
            ->exists()) {
            return true;
        }

        return Pos::query()
            ->where('is_active', true)
            ->where('current_balance', '>', 0)
            ->exists();
    }
    
    /**
     * Store initial balance for each POS
     */
    public function storeInitialBalance(Request $request)
    {
        $this->ensureCanAccessSetup();

        /** @var User $user */
        $user = Auth::user();

        if ($this->hasInitialBalanceConfigured() && ! $user->canEditInitialBalance()) {
            abort(403, 'Hanya bendahara atau admin yang dapat mengubah saldo awal yang sudah tercatat.');
        }

        $request->validate([
            'pos_balances' => 'required|array',
            'pos_balances.*' => 'required|numeric|min:0',
            'setup_date' => 'required|date',
            'notes' => 'nullable|string|max:500'
        ]);
        
        try {
            DB::beginTransaction();
            
            $setupDate = $request->setup_date;
            $notes = $request->notes;
            
            foreach ($request->pos_balances as $posId => $balance) {
                $pos = Pos::findOrFail($posId);
                $description = 'Saldo Awal - '.$pos->name.' (Migrasi dari Excel)';

                $existing = Transaction::query()
                    ->where('pos_id', $posId)
                    ->where('type', 'INCOME')
                    ->where('description', 'like', 'Saldo Awal - '.$pos->name.'%')
                    ->orderBy('id')
                    ->first();

                if ($existing) {
                    $existing->update([
                        'amount' => $balance,
                        'description' => $description,
                        'transaction_date' => $setupDate,
                    ]);
                } else {
                    Transaction::create([
                        'pos_id' => $posId,
                        'type' => 'INCOME',
                        'amount' => $balance,
                        'description' => $description,
                        'transaction_date' => $setupDate,
                        'receipt_file' => null,
                    ]);
                }

                $pos->update(['current_balance' => $balance]);

                Log::info('Initial balance set', [
                    'pos_id' => $posId,
                    'pos_name' => $pos->name,
                    'balance' => $balance,
                    'setup_date' => $setupDate,
                    'updated_existing' => (bool) $existing,
                ]);
            }
            
            DB::commit();

            Cache::forget('total_pos_balance');
            Cache::forget('active_pos_list');
            ReferenceDataCache::forgetActivePosOrdered();
            
            return redirect()->route('setup.initial-balance')
                ->with('success', 'Saldo awal berhasil disetup untuk ' . count($request->pos_balances) . ' POS');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Initial balance setup failed', [
                'error' => $e->getMessage(),
                'request_data' => $request->all()
            ]);
            
            return redirect()->back()
                ->with('error', 'Gagal setup saldo awal: ' . $e->getMessage())
                ->withInput();
        }
    }
    
    /**
     * Show setup summary
     */
    public function summary()
    {
        $this->ensureCanAccessSetup();

        $pos = Pos::where('is_active', true)->get();
        $totalBalance = $pos->sum('current_balance');
        
        return view('setup.summary', compact('pos', 'totalBalance'));
    }
}