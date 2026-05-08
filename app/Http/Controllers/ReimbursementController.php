<?php

namespace App\Http\Controllers;

use App\Models\Pos;
use App\Models\Reimbursement;
use App\Models\Transaction;
use App\Services\BookPeriodService;
use App\Services\FonnteService;
use App\Support\NavNotificationCache;
use App\Support\ReferenceDataCache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ReimbursementController extends Controller
{
    public function index(Request $request)
    {
        $perPage = max(5, min(50, (int) $request->get('per_page', 15)));
        $status = $request->get('status');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        $posId = $request->filled('pos_id') ? (int) $request->pos_id : null;
        $search = trim((string) $request->get('search'));

        if ($startDate && $endDate && $startDate > $endDate) {
            [$startDate, $endDate] = [$endDate, $startDate];
        }

        $query = Reimbursement::with(['user', 'expenseRequest.pos', 'approvedBy'])
            ->orderBy('created_at', 'desc');

        if ($status && in_array($status, ['pending', 'approved', 'rejected'], true)) {
            $query->where('status', $status);
        }
        if ($startDate) {
            $query->whereDate('created_at', '>=', $startDate);
        }
        if ($endDate) {
            $query->whereDate('created_at', '<=', $endDate);
        }
        if ($posId) {
            $query->whereHas('expenseRequest', static fn ($q) => $q->where('pos_id', $posId));
        }
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->whereHas('expenseRequest', static fn ($q2) => $q2->where('description', 'LIKE', '%'.$search.'%'))
                    ->orWhereHas('user', static fn ($q3) => $q3->where('name', 'LIKE', '%'.$search.'%'));
            });
        }

        $reimbursements = $query->paginate($perPage)->withQueryString();

        $posList = ReferenceDataCache::activePosOrderedByName();

        $filters = [
            'status' => $status,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'pos_id' => $posId,
            'search' => $search !== '' ? $search : null,
            'per_page' => $perPage,
        ];

        return view('reimbursement.index', compact('reimbursements', 'posList', 'filters'));
    }

    public function show($id)
    {
        $reimbursement = Reimbursement::with(['user', 'expenseRequest.pos', 'expenseRequest.purchaseReceipts', 'approvedBy', 'items'])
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
        if (! $reimbursement->transfer_proof_file && ! $request->hasFile('transfer_proof_file')) {
            return response()->json([
                'success' => false,
                'message' => 'Bukti transfer/kwitansi wajib diupload sebelum approval!',
            ]);
        }

        // Validate transfer proof file if provided
        if ($request->hasFile('transfer_proof_file')) {
            try {
                $request->validate([
                    'transfer_proof_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
                    'notes' => 'nullable|string|max:500',
                ]);
            } catch (\Illuminate\Validation\ValidationException $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi file gagal: '.implode(', ', $e->errors()['transfer_proof_file'] ?? ['File tidak valid']),
                ]);
            }
        } else {
            try {
                $request->validate([
                    'notes' => 'nullable|string|max:500',
                ]);
            } catch (\Illuminate\Validation\ValidationException $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal: '.implode(', ', $e->errors()['notes'] ?? ['Data tidak valid']),
                ]);
            }
        }

        BookPeriodService::ensureGeneralOpen(now());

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
                'transfer_proof_file' => $transferProofPath,
            ]);

            // Check if expense request has been realized (to avoid double deduction)
            $expenseRequest = $reimbursement->expenseRequest;
            $isRealized = $expenseRequest->realized_at !== null;

            // Jika expense request sudah direalisasi, saldo sudah dikurangi saat realisasi
            // Jadi tidak perlu mengurangi saldo lagi saat approve reimbursement
            if (! $isRealized) {
                $pos = Pos::whereKey($reimbursement->expenseRequest->pos_id)->lockForUpdate()->firstOrFail();

                if ((float) $pos->current_balance < (float) $reimbursement->amount) {
                    DB::rollBack();

                    return response()->json([
                        'success' => false,
                        'message' => 'Saldo POS tidak mencukupi untuk reimbursement ini. Saldo tersedia: Rp '.number_format((float) $pos->current_balance, 0, ',', '.').'.',
                    ], 422);
                }

                Transaction::create([
                    'pos_id' => $reimbursement->expenseRequest->pos_id,
                    'type' => 'EXPENSE',
                    'amount' => $reimbursement->amount,
                    'description' => 'Reimbursement untuk: '.$reimbursement->expenseRequest->description,
                    'reference_id' => $reimbursement->expenseRequest->id,
                    'transaction_date' => now()->toDateString(),
                ]);

                $pos->decrement('current_balance', (float) $reimbursement->amount);
            } else {
                // Untuk reimbursement dari realization, hanya buat transaction record untuk audit trail
                // Saldo sudah dikurangi saat realisasi, jadi tidak perlu mengurangi lagi
                Transaction::create([
                    'pos_id' => $reimbursement->expenseRequest->pos_id,
                    'type' => 'EXPENSE',
                    'amount' => $reimbursement->amount,
                    'description' => 'Reimbursement (sudah dipotong saat realisasi): '.$reimbursement->expenseRequest->description,
                    'reference_id' => $reimbursement->expenseRequest->id,
                    'transaction_date' => now()->toDateString(),
                ]);
            }

            DB::commit();

            // Clear cache yang mempengaruhi tampilan saldo
            Cache::forget('total_pos_balance');
            Cache::forget('active_pos_list');
            Cache::forget('dashboard_stats');
            NavNotificationCache::forgetPendingReimbursements();

            // Send WhatsApp notification
            $this->sendWhatsAppNotification($reimbursement, 'approved');

            return response()->json(['success' => true, 'message' => 'Reimbursement berhasil disetujui!']);
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => collect($e->errors())->flatten()->first() ?? $e->getMessage(),
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            DB::rollback();

            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: '.$e->getMessage()], 500);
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
            'notes' => $request->notes,
        ]);

        NavNotificationCache::forgetPendingReimbursements();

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
            'transfer_proof_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        try {
            // Delete old file if exists
            if ($reimbursement->transfer_proof_file) {
                Storage::disk('public')->delete($reimbursement->transfer_proof_file);
            }

            // Upload new file
            $transferProofPath = $request->file('transfer_proof_file')->store('transfer-proofs', 'public');

            $reimbursement->update([
                'transfer_proof_file' => $transferProofPath,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Bukti transfer berhasil diupload!',
                'file_path' => $transferProofPath,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupload file: '.$e->getMessage(),
            ]);
        }
    }

    public function downloadTransferProof($id)
    {
        $reimbursement = Reimbursement::findOrFail($id);

        if (! $reimbursement->transfer_proof_file) {
            return redirect()->back()->with('error', 'File bukti transfer tidak ditemukan');
        }

        $file = Storage::disk('public')->get($reimbursement->transfer_proof_file);
        $fileName = basename($reimbursement->transfer_proof_file);
        $mimeType = mime_content_type(Storage::disk('public')->path($reimbursement->transfer_proof_file));

        return response($file, 200, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'attachment; filename="'.$fileName.'"',
        ]);
    }

    public function previewTransferProof($id)
    {
        $reimbursement = Reimbursement::findOrFail($id);

        if (! $reimbursement->transfer_proof_file) {
            return response()->json(['error' => 'File bukti transfer tidak ditemukan'], 404);
        }

        $fullPath = Storage::disk('public')->path($reimbursement->transfer_proof_file);

        if (! file_exists($fullPath)) {
            return response()->json(['error' => 'File tidak ditemukan'], 404);
        }

        $mimeType = mime_content_type($fullPath);

        return response()->file($fullPath, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline',
        ]);
    }

    private function sendWhatsAppNotification($reimbursement, $action)
    {
        $fonnteService = new FonnteService;

        if ($action === 'approved') {
            $fonnteService->sendApprovalNotification($reimbursement);
        } elseif ($action === 'rejected') {
            $fonnteService->sendRejectionNotification($reimbursement);
        }
    }
}
