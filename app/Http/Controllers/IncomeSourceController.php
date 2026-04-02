<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\IncomeSource;
use App\Models\Pos;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class IncomeSourceController extends Controller
{
    /**
     * Daftar jenis kolekte di transaksi/dashboard di-cache; hapus agar tambah/edit/hapus langsung terlihat.
     */
    private function flushIncomeSourceCaches(): void
    {
        Cache::forget('active_income_sources');
    }

    public function index()
    {
        $incomeSources = IncomeSource::orderBy('name')->paginate(10);
        return view('income-sources.index', compact('incomeSources'));
    }

    public function create()
    {
        $pos = Pos::where('is_active', true)->orderBy('name')->get();
        return view('income-sources.create', compact('pos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:income_sources,name',
            'description' => 'nullable|string|max:500',
            'is_active' => 'boolean',
            'default_pos_id' => 'nullable|exists:pos,id',
        ]);

        IncomeSource::create([
            'name' => $request->name,
            'description' => $request->description,
            'is_active' => $request->has('is_active'),
            'default_pos_id' => $request->default_pos_id,
        ]);

        $this->flushIncomeSourceCaches();

        return redirect()->route('income-sources.index')
            ->with('success', 'Jenis kolekte berhasil ditambahkan!');
    }

    public function show($id)
    {
        $incomeSource = IncomeSource::findOrFail($id);
        return view('income-sources.show', compact('incomeSource'));
    }

    public function edit($id)
    {
        $incomeSource = IncomeSource::findOrFail($id);
        $pos = Pos::where('is_active', true)->orderBy('name')->get();
        return view('income-sources.edit', compact('incomeSource', 'pos'));
    }

    public function update(Request $request, $id)
    {
        $incomeSource = IncomeSource::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255|unique:income_sources,name,' . $id,
            'description' => 'nullable|string|max:500',
            'is_active' => 'boolean',
            'default_pos_id' => 'nullable|exists:pos,id',
        ]);

        $incomeSource->update([
            'name' => $request->name,
            'description' => $request->description,
            'is_active' => $request->has('is_active'),
            'default_pos_id' => $request->default_pos_id,
        ]);

        $this->flushIncomeSourceCaches();

        return redirect()->route('income-sources.index')
            ->with('success', 'Jenis kolekte berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $incomeSource = IncomeSource::findOrFail($id);
        
        // Check if income source is used in transactions
        $transactionCount = DB::table('transactions')
            ->where('income_source_id', $id)
            ->count();
            
        if ($transactionCount > 0) {
            return redirect()->route('income-sources.index')
                ->with('error', 'Jenis kolekte tidak dapat dihapus karena sudah dipakai di transaksi.');
        }

        $incomeSource->delete();

        $this->flushIncomeSourceCaches();

        return redirect()->route('income-sources.index')
            ->with('success', 'Jenis kolekte berhasil dihapus!');
    }

    public function toggleStatus($id)
    {
        $incomeSource = IncomeSource::findOrFail($id);
        $incomeSource->update([
            'is_active' => !$incomeSource->is_active
        ]);

        $this->flushIncomeSourceCaches();

        $status = $incomeSource->is_active ? 'diaktifkan' : 'dinonaktifkan';
        
        return redirect()->route('income-sources.index')
            ->with('success', "Jenis kolekte berhasil {$status}!");
    }
}