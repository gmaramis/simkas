<?php

namespace App\Http\Controllers;

use App\Models\BookPeriodClosure;
use App\Models\Pos;
use App\Models\Transaction;
use App\Services\BookPeriodService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // Get filter parameters
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->endOfMonth()->format('Y-m-d'));
        $posId = $request->get('pos_id');

        // Get all active POS
        $allPos = Cache::remember('active_pos_list', 3600, static fn () => Pos::active()->get());

        // Get all transactions in the date range
        $query = Transaction::with(['pos', 'incomeSource', 'ibadah'])
            ->whereDate('transaction_date', '>=', $startDate)
            ->whereDate('transaction_date', '<=', $endDate);

        if ($posId) {
            $query->where('pos_id', $posId);
        }

        $transactions = $query->orderBy('transaction_date', 'asc')->orderBy('created_at', 'asc')->get();

        // Calculate running balance for each POS
        $posBalances = [];
        $reportData = [];
        $requestPosId = $posId;

        foreach ($transactions as $transaction) {
            $txPosId = $transaction->pos_id;

            // Initialize POS balance if not exists
            if (! isset($posBalances[$txPosId])) {
                $posBalances[$txPosId] = 0;
            }

            // Calculate debit and credit
            $debit = $transaction->type == 'INCOME' ? $transaction->amount : 0;
            $credit = $transaction->type == 'EXPENSE' ? $transaction->amount : 0;

            // Update running balance
            $posBalances[$txPosId] += ($debit - $credit);

            // Format uraian untuk buku kas
            $uraian = $transaction->description;
            if ($transaction->type == 'INCOME') {
                $sourceName = $transaction->incomeSource ? $transaction->incomeSource->name : 'Lainnya';
                $ibadahName = $transaction->ibadah ? $transaction->ibadah->name : '';
                $uraian = 'Pemasukan - '.$transaction->pos->name.' - '.$sourceName.($ibadahName ? ' ('.$ibadahName.')' : '').' - '.$transaction->description;
            } else {
                $uraian = 'Pengeluaran - '.$transaction->pos->name.' - '.$transaction->description;
            }

            $reportData[] = [
                'tanggal' => $transaction->transaction_date ? \Carbon\Carbon::parse($transaction->transaction_date)->format('d M Y') : \Carbon\Carbon::parse($transaction->created_at)->format('d M Y'),
                'uraian' => $uraian,
                'debit' => $debit,
                'credit' => $credit,
                'saldo' => $posBalances[$txPosId],
                'type' => $transaction->type,
                'receipt_file' => $transaction->type == 'EXPENSE' ? $transaction->receipt_file : null,
            ];
        }

        // Calculate totals
        $totalDebit = $transactions->where('type', 'INCOME')->sum('amount');
        $totalCredit = $transactions->where('type', 'EXPENSE')->sum('amount');
        $totalSaldo = $totalDebit - $totalCredit;

        // Get selected POS info
        $selectedPos = null;
        if ($requestPosId) {
            $selectedPos = Pos::find($requestPosId);
        }

        // Ringkasan pemasukan per jenis kolekte
        $incomeBySource = $transactions->where('type', 'INCOME')
            ->groupBy('income_source_id')
            ->map(function ($group) {
                $first = $group->first();

                return [
                    'name' => $first->incomeSource?->name ?? 'Lainnya',
                    'total' => $group->sum('amount'),
                ];
            })->values();

        // Ringkasan pemasukan per ibadah
        $incomeByIbadah = $transactions->where('type', 'INCOME')
            ->groupBy('ibadah_id')
            ->map(function ($group) {
                $first = $group->first();

                return [
                    'name' => $first->ibadah?->name ?? 'Tidak diisi',
                    'total' => $group->sum('amount'),
                ];
            })->values();

        $closedBookWatermark = BookPeriodService::rangeTouchesClosedMonth(
            BookPeriodClosure::SCOPE_GENERAL,
            $startDate,
            $endDate
        );

        return view('reports.index', compact(
            'reportData',
            'totalDebit',
            'totalCredit',
            'totalSaldo',
            'allPos',
            'startDate',
            'endDate',
            'posId',
            'selectedPos',
            'incomeBySource',
            'incomeByIbadah',
            'closedBookWatermark'
        ));
    }

    public function export(Request $request)
    {
        // Get filter parameters
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->endOfMonth()->format('Y-m-d'));
        $posId = $request->get('pos_id');

        // Get all active POS
        $allPos = Cache::remember('active_pos_list', 3600, static fn () => Pos::active()->get());

        // Get all transactions in the date range
        $query = Transaction::with(['pos', 'incomeSource', 'ibadah'])
            ->whereDate('transaction_date', '>=', $startDate)
            ->whereDate('transaction_date', '<=', $endDate);

        if ($posId) {
            $query->where('pos_id', $posId);
        }

        $transactions = $query->orderBy('transaction_date', 'asc')->orderBy('created_at', 'asc')->get();

        // Calculate running balance for each POS
        $posBalances = [];
        $reportData = [];
        $requestPosId = $posId;

        foreach ($transactions as $transaction) {
            $txPosId = $transaction->pos_id;

            // Initialize POS balance if not exists
            if (! isset($posBalances[$txPosId])) {
                $posBalances[$txPosId] = 0;
            }

            // Calculate debit and credit
            $debit = $transaction->type == 'INCOME' ? $transaction->amount : 0;
            $credit = $transaction->type == 'EXPENSE' ? $transaction->amount : 0;

            // Update running balance
            $posBalances[$txPosId] += ($debit - $credit);

            // Format uraian untuk buku kas
            $uraian = $transaction->description;
            if ($transaction->type == 'INCOME') {
                $sourceName = $transaction->incomeSource ? $transaction->incomeSource->name : 'Lainnya';
                $ibadahName = $transaction->ibadah ? $transaction->ibadah->name : '';
                $uraian = 'Pemasukan - '.$transaction->pos->name.' - '.$sourceName.($ibadahName ? ' ('.$ibadahName.')' : '').' - '.$transaction->description;
            } else {
                $uraian = 'Pengeluaran - '.$transaction->pos->name.' - '.$transaction->description;
            }

            $reportData[] = [
                'tanggal' => $transaction->transaction_date ? \Carbon\Carbon::parse($transaction->transaction_date)->format('d M Y') : \Carbon\Carbon::parse($transaction->created_at)->format('d M Y'),
                'uraian' => $uraian,
                'debit' => $debit,
                'credit' => $credit,
                'saldo' => $posBalances[$txPosId],
                'type' => $transaction->type,
                'receipt_file' => $transaction->type == 'EXPENSE' ? $transaction->receipt_file : null,
            ];
        }

        // Calculate totals
        $totalDebit = $transactions->where('type', 'INCOME')->sum('amount');
        $totalCredit = $transactions->where('type', 'EXPENSE')->sum('amount');
        $totalSaldo = $totalDebit - $totalCredit;

        // Get selected POS info
        $selectedPos = null;
        if ($requestPosId) {
            $selectedPos = Pos::find($requestPosId);
        }

        $closedBookWatermark = BookPeriodService::rangeTouchesClosedMonth(
            BookPeriodClosure::SCOPE_GENERAL,
            $startDate,
            $endDate
        );

        // Generate PDF
        $pdf = Pdf::loadView('reports.pdf', compact(
            'reportData',
            'totalDebit',
            'totalCredit',
            'totalSaldo',
            'startDate',
            'endDate',
            'selectedPos',
            'closedBookWatermark'
        ));

        $filename = 'laporan_keuangan_'.$startDate.'_to_'.$endDate.'.pdf';

        return $pdf->download($filename);
    }
}
