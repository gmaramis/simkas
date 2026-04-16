<?php

namespace App\Http\Controllers;

use App\Models\ExpenseRequest;
use App\Models\Pos;
use App\Models\Transaction;
use App\Services\BookPeriodService;
use App\Support\NavNotificationCache;
use App\Support\ReferenceDataCache;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ApprovalController extends Controller
{
    public function index(Request $request)
    {
        $posId = $request->filled('pos_id') ? (int) $request->pos_id : null;
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');
        $perPage = (int) $request->get('per_page', 15);
        $perPage = max(5, min(50, $perPage));

        if ($dateFrom && $dateTo && $dateFrom > $dateTo) {
            [$dateFrom, $dateTo] = [$dateTo, $dateFrom];
        }

        $pendingRequests = ExpenseRequest::withRelations()
            ->pending()
            ->tap(fn (Builder $q) => $this->applyApprovalListFilters($q, $posId, $dateFrom, $dateTo))
            ->orderBy('created_at', 'desc')
            ->paginate($perPage, ['*'], 'pending_page')
            ->withQueryString();

        $approvedRequests = ExpenseRequest::withRelations()
            ->approved()
            ->tap(fn (Builder $q) => $this->applyApprovalListFilters($q, $posId, $dateFrom, $dateTo))
            ->orderBy('approved_at', 'desc')
            ->paginate($perPage, ['*'], 'approved_page')
            ->withQueryString();

        $rejectedRequests = ExpenseRequest::withRelations()
            ->rejected()
            ->tap(fn (Builder $q) => $this->applyApprovalListFilters($q, $posId, $dateFrom, $dateTo))
            ->orderBy('rejected_at', 'desc')
            ->paginate($perPage, ['*'], 'rejected_page')
            ->withQueryString();

        $posList = ReferenceDataCache::activePosOrderedByName();

        return view('approval.index', compact(
            'pendingRequests',
            'approvedRequests',
            'rejectedRequests',
            'posList',
            'posId',
            'dateFrom',
            'dateTo',
            'perPage'
        ));
    }

    /**
     * Filter berdasarkan POS dan tanggal pengajuan (created_at).
     */
    protected function applyApprovalListFilters(Builder $query, ?int $posId, mixed $dateFrom, mixed $dateTo): void
    {
        $query->byPos($posId);
        if ($dateFrom) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }
        if ($dateTo) {
            $query->whereDate('created_at', '<=', $dateTo);
        }
    }

    public function approve(Request $request, $id)
    {
        $expenseRequest = ExpenseRequest::whereKey($id)->firstOrFail();

        if ($expenseRequest->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Pengajuan sudah diproses sebelumnya',
            ], 422);
        }

        $pos = Pos::whereKey($expenseRequest->pos_id)->firstOrFail();

        if ((float) $pos->current_balance < (float) $expenseRequest->amount) {
            return response()->json([
                'success' => false,
                'message' => 'Saldo POS tidak mencukupi untuk menyetujui pengajuan ini. Saldo tersedia: Rp '.number_format((float) $pos->current_balance, 0, ',', '.').'.',
            ], 422);
        }

        BookPeriodService::ensureGeneralOpen($expenseRequest->created_at);

        DB::beginTransaction();
        try {
            $expenseRequest = ExpenseRequest::whereKey($id)->lockForUpdate()->firstOrFail();

            if ($expenseRequest->status !== 'pending') {
                DB::rollBack();

                return response()->json([
                    'success' => false,
                    'message' => 'Pengajuan sudah diproses sebelumnya',
                ], 422);
            }

            $pos = Pos::whereKey($expenseRequest->pos_id)->lockForUpdate()->firstOrFail();

            if ((float) $pos->current_balance < (float) $expenseRequest->amount) {
                DB::rollBack();

                return response()->json([
                    'success' => false,
                    'message' => 'Saldo POS tidak mencukupi untuk menyetujui pengajuan ini. Saldo tersedia: Rp '.number_format((float) $pos->current_balance, 0, ',', '.').'.',
                ], 422);
            }

            $expenseRequest->update([
                'status' => 'approved',
                'approved_at' => now(),
                'notes' => $request->notes,
            ]);

            $pos->decrement('current_balance', (float) $expenseRequest->amount);

            Transaction::create([
                'pos_id' => $expenseRequest->pos_id,
                'type' => 'EXPENSE',
                'amount' => $expenseRequest->amount,
                'description' => $expenseRequest->description,
                'reference_id' => $expenseRequest->id,
                'transaction_date' => $expenseRequest->created_at->toDateString(),
            ]);

            DB::commit();

            // Clear cache
            Cache::forget('pending_requests_count');
            Cache::forget('pending_realization_count');
            NavNotificationCache::forgetPendingRealizationForExpenseApplicant((int) $expenseRequest->user_id);
            Cache::forget('total_pos_balance');
            Cache::forget('active_pos_list');
            Cache::forget('dashboard_stats');

            return response()->json([
                'success' => true,
                'message' => 'Pengajuan berhasil disetujui!',
            ]);
        } catch (ValidationException $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => collect($e->errors())->flatten()->first() ?? $e->getMessage(),
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            DB::rollback();

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: '.$e->getMessage(),
            ], 500);
        }
    }

    public function reject(Request $request, $id)
    {
        $expenseRequest = ExpenseRequest::findOrFail($id);

        if ($expenseRequest->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Pengajuan sudah diproses sebelumnya',
            ]);
        }

        // Update expense request
        $expenseRequest->update([
            'status' => 'rejected',
            'rejected_at' => now(),
            'notes' => $request->notes,
        ]);

        // Clear cache (pending count di dashboard bisa tertinggal)
        Cache::forget('pending_requests_count');
        Cache::forget('dashboard_stats');

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan berhasil ditolak!',
        ]);
    }
}
