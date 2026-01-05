<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reimbursement;
use App\Models\ExpenseRequest;
use App\Models\ReimbursementItem;
use App\Models\Transaction;
use App\Models\Pos;
use App\Services\FonnteService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ReimbursementController extends Controller
{
    public function index()
    {
        $reimbursements = Reimbursement::with(['user', 'expenseRequest.pos', 'approvedBy'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('reimbursement.index', compact('reimbursements'));
    }

    public function show($id)
    {
        $reimbursement = Reimbursement::with(['user', 'expenseRequest.pos', 'approvedBy', 'items'])
            ->findOrFail($id);

        return view('reimbursement.show', compact('reimbursement'));
    }

    public function approve(Request $request, $id)
    {
        $reimbursement = Reimbursement::findOrFail($id);
        
        if ($reimbursement->status !== 'pending') {
            return response()->json(['success' => false, 'message' => 'Reimbursement sudah diproses']);
        }

        // Check if transfer proof is required and exists
        if (!$reimbursement->transfer_proof_file && !$request->hasFile('transfer_proof_file')) {
            return response()->json([
                'success' => false, 
                'message' => 'Bukti transfer/kwitansi wajib diupload sebelum approval!'
            ]);
        }

        // Validate transfer proof file if provided
        if ($request->hasFile('transfer_proof_file')) {
            try {
                $request->validate([
                    'transfer_proof_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
                    'notes' => 'nullable|string|max:500'
                ]);
            } catch (\Illuminate\Validation\ValidationException $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi file gagal: ' . implode(', ', $e->errors()['transfer_proof_file'] ?? ['File tidak valid'])
                ]);
            }
        } else {
            try {
                $request->validate([
                    'notes' => 'nullable|string|max:500'
                ]);
            } catch (\Illuminate\Validation\ValidationException $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal: ' . implode(', ', $e->errors()['notes'] ?? ['Data tidak valid'])
                ]);
            }
        }

        DB::beginTransaction();
        try {
            // Handle transfer proof file upload
            $transferProofPath = null;
            if ($request->hasFile('transfer_proof_file')) {
                $transferProofPath = $request->file('transfer_proof_file')->store('transfer-proofs', 'public');
            }

            // Update reimbursement status
            $reimbursement->update([
                'status' => 'approved',
                'approved_by' => Auth::user()->id,
                'approved_at' => now(),
                'notes' => $request->notes,
                'transfer_proof_file' => $transferProofPath
            ]);

            // Check if expense request has been realized (to avoid double deduction)
            $expenseRequest = $reimbursement->expenseRequest;
            $isRealized = $expenseRequest->realized_at !== null;
            
            // Jika expense request sudah direalisasi, saldo sudah dikurangi saat realisasi
            // Jadi tidak perlu mengurangi saldo lagi saat approve reimbursement
            if (!$isRealized) {
                // Create expense transaction for reimbursement (church pays money to user)
                Transaction::create([
                    'pos_id' => $reimbursement->expenseRequest->pos_id,
                    'type' => 'EXPENSE',
                    'amount' => $reimbursement->amount,
                    'description' => 'Reimbursement untuk: ' . $reimbursement->expenseRequest->description,
                    'reference_id' => $reimbursement->expenseRequest->id,
                    'transaction_date' => now()->toDateString()
                ]);

                // Update POS balance (decrease because church pays money to user)
                $pos = Pos::find($reimbursement->expenseRequest->pos_id);
                $pos->decrement('current_balance', (float) $reimbursement->amount);
            } else {
                // Untuk reimbursement dari realization, hanya buat transaction record untuk audit trail
                // Saldo sudah dikurangi saat realisasi, jadi tidak perlu mengurangi lagi
                Transaction::create([
                    'pos_id' => $reimbursement->expenseRequest->pos_id,
                    'type' => 'EXPENSE',
                    'amount' => $reimbursement->amount,
                    'description' => 'Reimbursement (sudah dipotong saat realisasi): ' . $reimbursement->expenseRequest->description,
                    'reference_id' => $reimbursement->expenseRequest->id,
                    'transaction_date' => now()->toDateString()
                ]);
            }

            DB::commit();

            // Send WhatsApp notification
            $this->sendWhatsAppNotification($reimbursement, 'approved');

            return response()->json(['success' => true, 'message' => 'Reimbursement berhasil disetujui!']);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }

    public function reject(Request $request, $id)
    {
        $reimbursement = Reimbursement::findOrFail($id);
        
        if ($reimbursement->status !== 'pending') {
            return response()->json(['success' => false, 'message' => 'Reimbursement sudah diproses']);
        }

        $reimbursement->update([
            'status' => 'rejected',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
            'notes' => $request->notes
        ]);

        // Send WhatsApp notification
        $this->sendWhatsAppNotification($reimbursement, 'rejected');

        return response()->json(['success' => true, 'message' => 'Reimbursement ditolak!']);
    }

    public function uploadTransferProof(Request $request, $id)
    {
        $reimbursement = Reimbursement::findOrFail($id);
        
        if ($reimbursement->status !== 'pending') {
            return response()->json(['success' => false, 'message' => 'Reimbursement sudah diproses']);
        }

        $request->validate([
            'transfer_proof_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048'
        ]);

        try {
            // Delete old file if exists
            if ($reimbursement->transfer_proof_file) {
                Storage::disk('public')->delete($reimbursement->transfer_proof_file);
            }

            // Upload new file
            $transferProofPath = $request->file('transfer_proof_file')->store('transfer-proofs', 'public');
            
            $reimbursement->update([
                'transfer_proof_file' => $transferProofPath
            ]);

            return response()->json([
                'success' => true, 
                'message' => 'Bukti transfer berhasil diupload!',
                'file_path' => $transferProofPath
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false, 
                'message' => 'Gagal mengupload file: ' . $e->getMessage()
            ]);
        }
    }

    public function downloadTransferProof($id)
    {
        $reimbursement = Reimbursement::findOrFail($id);
        
        if (!$reimbursement->transfer_proof_file) {
            return redirect()->back()->with('error', 'File bukti transfer tidak ditemukan');
        }

        $file = Storage::disk('public')->get($reimbursement->transfer_proof_file);
        $fileName = basename($reimbursement->transfer_proof_file);
        $mimeType = mime_content_type(Storage::disk('public')->path($reimbursement->transfer_proof_file));
        
        return response($file, 200, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"'
        ]);
    }

    public function previewTransferProof($id)
    {
        $reimbursement = Reimbursement::findOrFail($id);
        
        if (!$reimbursement->transfer_proof_file) {
            return response()->json(['error' => 'File bukti transfer tidak ditemukan'], 404);
        }

        $fullPath = Storage::disk('public')->path($reimbursement->transfer_proof_file);
        
        if (!file_exists($fullPath)) {
            return response()->json(['error' => 'File tidak ditemukan'], 404);
        }

        $mimeType = mime_content_type($fullPath);
        
        return response()->file($fullPath, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline'
        ]);
    }

    private function sendWhatsAppNotification($reimbursement, $action)
    {
        $fonnteService = new FonnteService();
        
        if ($action === 'approved') {
            $fonnteService->sendApprovalNotification($reimbursement);
        } elseif ($action === 'rejected') {
            $fonnteService->sendRejectionNotification($reimbursement);
        }
    }
}
