<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Pos;
use App\Models\ExpenseRequest;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // Get filter parameters
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->endOfMonth()->format('Y-m-d'));
        $posId = $request->get('pos_id');

        // Get all active POS
        $allPos = Pos::where('is_active', true)->get();

        // Get all transactions in the date range
        $query = Transaction::with(['pos', 'incomeSource'])
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate);

        if ($posId) {
            $query->where('pos_id', $posId);
        }

        $transactions = $query->orderBy('created_at', 'asc')->get();

        // Calculate running balance for each POS
        $posBalances = [];
        $reportData = [];

        foreach ($transactions as $transaction) {
            $posId = $transaction->pos_id;
            
            // Initialize POS balance if not exists
            if (!isset($posBalances[$posId])) {
                $posBalances[$posId] = 0;
            }

            // Calculate debit and credit
            $debit = $transaction->type == 'INCOME' ? $transaction->amount : 0;
            $credit = $transaction->type == 'EXPENSE' ? $transaction->amount : 0;

            // Update running balance
            $posBalances[$posId] += ($debit - $credit);

            // Format uraian untuk buku kas
            $uraian = $transaction->description;
            if ($transaction->type == 'INCOME') {
                $sourceName = $transaction->incomeSource ? $transaction->incomeSource->name : 'Lainnya';
                $uraian = "Pemasukan - " . $transaction->pos->name . " - " . $sourceName . " - " . $transaction->description;
            } else {
                $uraian = "Pengeluaran - " . $transaction->pos->name . " - " . $transaction->description;
            }

            $reportData[] = [
                'tanggal' => $transaction->transaction_date ? \Carbon\Carbon::parse($transaction->transaction_date)->format('d M Y') : \Carbon\Carbon::parse($transaction->created_at)->format('d M Y'),
                'uraian' => $uraian,
                'debit' => $debit,
                'credit' => $credit,
                'saldo' => $posBalances[$posId],
                'type' => $transaction->type,
                'receipt_file' => $transaction->type == 'EXPENSE' ? $transaction->receipt_file : null
            ];
        }

        // Calculate totals
        $totalDebit = $transactions->where('type', 'INCOME')->sum('amount');
        $totalCredit = $transactions->where('type', 'EXPENSE')->sum('amount');
        $totalSaldo = $totalDebit - $totalCredit;

        // Get selected POS info
        $selectedPos = null;
        if ($posId) {
            $selectedPos = Pos::find($posId);
        }

        return view('reports.index', compact(
            'reportData',
            'totalDebit',
            'totalCredit',
            'totalSaldo',
            'allPos',
            'startDate',
            'endDate',
            'posId',
            'selectedPos'
        ));
    }

    public function export(Request $request)
    {
        // Get filter parameters
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->endOfMonth()->format('Y-m-d'));
        $posId = $request->get('pos_id');

        // Get all active POS
        $allPos = Pos::where('is_active', true)->get();

        // Get all transactions in the date range
        $query = Transaction::with(['pos', 'incomeSource'])
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate);

        if ($posId) {
            $query->where('pos_id', $posId);
        }

        $transactions = $query->orderBy('created_at', 'asc')->get();

        // Calculate running balance for each POS
        $posBalances = [];
        $reportData = [];

        foreach ($transactions as $transaction) {
            $posId = $transaction->pos_id;
            
            // Initialize POS balance if not exists
            if (!isset($posBalances[$posId])) {
                $posBalances[$posId] = 0;
            }

            // Calculate debit and credit
            $debit = $transaction->type == 'INCOME' ? $transaction->amount : 0;
            $credit = $transaction->type == 'EXPENSE' ? $transaction->amount : 0;

            // Update running balance
            $posBalances[$posId] += ($debit - $credit);

            // Format uraian untuk buku kas
            $uraian = $transaction->description;
            if ($transaction->type == 'INCOME') {
                $sourceName = $transaction->incomeSource ? $transaction->incomeSource->name : 'Lainnya';
                $uraian = "Pemasukan - " . $transaction->pos->name . " - " . $sourceName . " - " . $transaction->description;
            } else {
                $uraian = "Pengeluaran - " . $transaction->pos->name . " - " . $transaction->description;
            }

            $reportData[] = [
                'tanggal' => $transaction->transaction_date ? \Carbon\Carbon::parse($transaction->transaction_date)->format('d M Y') : \Carbon\Carbon::parse($transaction->created_at)->format('d M Y'),
                'uraian' => $uraian,
                'debit' => $debit,
                'credit' => $credit,
                'saldo' => $posBalances[$posId],
                'type' => $transaction->type,
                'receipt_file' => $transaction->type == 'EXPENSE' ? $transaction->receipt_file : null
            ];
        }

        // Calculate totals
        $totalDebit = $transactions->where('type', 'INCOME')->sum('amount');
        $totalCredit = $transactions->where('type', 'EXPENSE')->sum('amount');
        $totalSaldo = $totalDebit - $totalCredit;

        // Get selected POS info
        $selectedPos = null;
        if ($posId) {
            $selectedPos = Pos::find($posId);
        }

        // Generate PDF
        $pdf = Pdf::loadView('reports.pdf', compact(
            'reportData',
            'totalDebit',
            'totalCredit',
            'totalSaldo',
            'startDate',
            'endDate',
            'selectedPos'
        ));

        $filename = 'laporan_keuangan_' . $startDate . '_to_' . $endDate . '.pdf';
        
        return $pdf->download($filename);
    }
}