<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pos;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SetupController extends Controller
{
    /**
     * Show initial balance setup form
     */
    public function initialBalance()
    {
        // Check permission
        if (!auth()->user()->hasPermissionTo('manage-setup')) {
            abort(403, 'Anda tidak memiliki izin untuk mengakses halaman ini.');
        }
        
        $pos = Pos::where('is_active', true)->get();
        
        return view('setup.initial-balance', compact('pos'));
    }
    
    /**
     * Store initial balance for each POS
     */
    public function storeInitialBalance(Request $request)
    {
        // Check permission
        if (!auth()->user()->hasPermissionTo('manage-setup')) {
            abort(403, 'Anda tidak memiliki izin untuk mengakses halaman ini.');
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
                
                // Update POS balance
                $pos->update(['current_balance' => $balance]);
                
                // Create opening balance transaction
                Transaction::create([
                    'pos_id' => $posId,
                    'type' => 'INCOME',
                    'amount' => $balance,
                    'description' => 'Saldo Awal - ' . $pos->name . ' (Migrasi dari Excel)',
                    'transaction_date' => $setupDate,
                    'receipt_file' => null
                ]);
                
                Log::info('Initial balance set', [
                    'pos_id' => $posId,
                    'pos_name' => $pos->name,
                    'balance' => $balance,
                    'setup_date' => $setupDate
                ]);
            }
            
            DB::commit();
            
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
        // Check permission
        if (!auth()->user()->hasPermissionTo('manage-setup')) {
            abort(403, 'Anda tidak memiliki izin untuk mengakses halaman ini.');
        }
        
        $pos = Pos::where('is_active', true)->get();
        $totalBalance = $pos->sum('current_balance');
        
        return view('setup.summary', compact('pos', 'totalBalance'));
    }
}