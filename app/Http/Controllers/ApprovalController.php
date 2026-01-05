<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ExpenseRequest;
use App\Models\Transaction;
use App\Models\Pos;
use Illuminate\Support\Facades\DB;

class ApprovalController extends Controller
{
    public function index()
    {
        $pendingRequests = ExpenseRequest::with(['user', 'pos'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();
            
        $approvedRequests = ExpenseRequest::with(['user', 'pos'])
            ->where('status', 'approved')
            ->orderBy('approved_at', 'desc')
            ->limit(10)
            ->get();
            
        $rejectedRequests = ExpenseRequest::with(['user', 'pos'])
            ->where('status', 'rejected')
            ->orderBy('rejected_at', 'desc')
            ->limit(10)
            ->get();

        return view('approval.index', compact('pendingRequests', 'approvedRequests', 'rejectedRequests'));
    }

    public function approve(Request $request, $id)
    {
        $expenseRequest = ExpenseRequest::findOrFail($id);
        
        if ($expenseRequest->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Pengajuan sudah diproses sebelumnya'
            ]);
        }

        DB::beginTransaction();
        try {
            // Update expense request
            $expenseRequest->update([
                'status' => 'approved',
                'approved_at' => now(),
                'notes' => $request->notes
            ]);

            // Update POS balance
            $pos = $expenseRequest->pos;
            
            // Validasi saldo sebelum approve
            if ($pos->current_balance < $expenseRequest->amount) {
                DB::rollback();
                return response()->json([
                    'success' => false,
                    'message' => 'Saldo POS tidak mencukupi untuk menyetujui pengajuan ini.'
                ]);
            }
            
            $pos->decrement('current_balance', $expenseRequest->amount);

            // Create transaction record
            Transaction::create([
                'pos_id' => $expenseRequest->pos_id,
                'type' => 'EXPENSE',
                'amount' => $expenseRequest->amount,
                'description' => $expenseRequest->description,
                'reference_id' => $expenseRequest->id,
                'transaction_date' => $expenseRequest->created_at->toDateString() // Gunakan tanggal dari expense request
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Pengajuan berhasil disetujui!'
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ]);
        }
    }

    public function reject(Request $request, $id)
    {
        $expenseRequest = ExpenseRequest::findOrFail($id);
        
        if ($expenseRequest->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Pengajuan sudah diproses sebelumnya'
            ]);
        }

        // Update expense request
        $expenseRequest->update([
            'status' => 'rejected',
            'rejected_at' => now(),
            'notes' => $request->notes
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan berhasil ditolak!'
        ]);
    }
}
