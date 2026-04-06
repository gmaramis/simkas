<?php

namespace App\Http\Controllers;

use App\Models\BookPeriodClosure;
use App\Services\BookPeriodService;
use App\Services\KasKecilPeriodSettlementService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookPeriodController extends Controller
{
    public function index(Request $request)
    {
        $currentYear = (int) now()->year;
        $year = (int) $request->query('year', $currentYear);
        if ($year < 2000 || $year > $currentYear) {
            $year = $currentYear;
        }

        $closuresByScopeMonth = BookPeriodClosure::query()
            ->where('period_year', $year)
            ->whereIn('scope', [BookPeriodClosure::SCOPE_GENERAL, BookPeriodClosure::SCOPE_KAS_KECIL])
            ->with('closedByUser')
            ->get()
            ->groupBy('scope')
            ->map(fn ($group) => $group->keyBy('period_month'));

        $rows = [];
        $currentMonth = (int) now()->month;
        for ($m = 12; $m >= 1; $m--) {
            if ($year === $currentYear && $m > $currentMonth) {
                continue;
            }
            $d = Carbon::createFromDate($year, $m, 1)->startOfMonth();
            $general = ($closuresByScopeMonth->get(BookPeriodClosure::SCOPE_GENERAL) ?? collect())->get($m);
            $kas = ($closuresByScopeMonth->get(BookPeriodClosure::SCOPE_KAS_KECIL) ?? collect())->get($m);
            $rows[] = [
                'year' => $year,
                'month' => $m,
                'label' => BookPeriodService::formatPeriodId($d),
                'general' => $general,
                'kas_kecil' => $kas,
            ];
        }

        $yearFrom = max(2000, $currentYear - 20);
        $yearOptions = [];
        for ($y = $currentYear; $y >= $yearFrom; $y--) {
            $yearOptions[] = $y;
        }

        return view('book-periods.index', compact('rows', 'year', 'yearOptions', 'currentYear', 'yearFrom'));
    }

    public function close(Request $request)
    {
        $request->validate([
            'period_year' => 'required|integer|min:2000|max:2100',
            'period_month' => 'required|integer|min:1|max:12',
            'scope' => 'required|in:general,kas_kecil,both',
            'notes' => 'nullable|string|max:500',
        ]);

        $year = (int) $request->period_year;
        $month = (int) $request->period_month;

        if ($year > now()->year || ($year === now()->year && $month > now()->month)) {
            return redirect()->back()
                ->with('error', 'Tidak dapat menutup buku untuk bulan yang belum berjalan.');
        }

        $scopes = $request->scope === 'both'
            ? [BookPeriodClosure::SCOPE_GENERAL, BookPeriodClosure::SCOPE_KAS_KECIL]
            : [$request->scope];

        $closesKasKecil = in_array(BookPeriodClosure::SCOPE_KAS_KECIL, $scopes, true);
        $returnedToOffering = 0.0;

        if ($closesKasKecil) {
            try {
                $returnedToOffering = KasKecilPeriodSettlementService::returnRemainingToOfferingBeforeClose($year, $month);
            } catch (ValidationException $e) {
                return redirect()->back()->withErrors($e->errors());
            }
        }

        foreach ($scopes as $scope) {
            BookPeriodService::closePeriod($scope, $year, $month, $request->notes);
        }

        $periode = BookPeriodService::formatPeriodId(Carbon::createFromDate($year, $month, 1));

        $message = 'Tutup buku berhasil untuk '.$periode.' ('.count($scopes).' lingkup).';
        if ($closesKasKecil && $returnedToOffering > 0.01) {
            $message .= ' Sisa kas kecil Rp '.number_format($returnedToOffering, 0, ',', '.')
                .' dikembalikan ke Persembahan (akhir periode).';
        }

        return redirect()->route('book-periods.index', ['year' => $year])->with('success', $message);
    }

    public function reopen(Request $request)
    {
        $request->validate([
            'period_year' => 'required|integer|min:2000|max:2100',
            'period_month' => 'required|integer|min:1|max:12',
            'scope' => 'required|in:general,kas_kecil',
        ]);

        $year = (int) $request->period_year;
        $month = (int) $request->period_month;
        $scope = (string) $request->scope;

        try {
            DB::transaction(function () use ($scope, $year, $month) {
                if ($scope === BookPeriodClosure::SCOPE_KAS_KECIL) {
                    KasKecilPeriodSettlementService::reverseBookCloseReturnIfPresent($year, $month);
                }

                $deleted = BookPeriodService::reopenPeriod($scope, $year, $month);
                if ($deleted === 0) {
                    throw new \RuntimeException('no_closure');
                }
            });
        } catch (\RuntimeException $e) {
            if ($e->getMessage() === 'no_closure') {
                return redirect()->back()->with('error', 'Periode ini tidak dalam status tutup buku.');
            }

            return redirect()->back()->with('error', 'Gagal membuka buku: '.$e->getMessage());
        }

        $periode = BookPeriodService::formatPeriodId(
            Carbon::createFromDate($year, $month, 1)
        );

        return redirect()->route('book-periods.index', ['year' => $year])
            ->with('success', 'Buku dibuka kembali untuk '.BookPeriodService::scopeLabel($scope).' — '.$periode.'.');
    }
}
