<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\IncomeSource;
use Illuminate\Support\Facades\DB;

class IncomeSourceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:manage-income-sources');
    }

    public function index()
    {
        $incomeSources = IncomeSource::orderBy('name')->paginate(10);
        return view('income-sources.index', compact('incomeSources'));
    }

    public function create()
    {
        return view('income-sources.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:income_sources,name',
            'description' => 'nullable|string|max:500',
            'is_active' => 'boolean'
        ]);

        IncomeSource::create([
            'name' => $request->name,
            'description' => $request->description,
            'is_active' => $request->has('is_active')
        ]);

        return redirect()->route('income-sources.index')
            ->with('success', 'Sumber pemasukan berhasil ditambahkan!');
    }

    public function show($id)
    {
        $incomeSource = IncomeSource::findOrFail($id);
        return view('income-sources.show', compact('incomeSource'));
    }

    public function edit($id)
    {
        $incomeSource = IncomeSource::findOrFail($id);
        return view('income-sources.edit', compact('incomeSource'));
    }

    public function update(Request $request, $id)
    {
        $incomeSource = IncomeSource::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255|unique:income_sources,name,' . $id,
            'description' => 'nullable|string|max:500',
            'is_active' => 'boolean'
        ]);

        $incomeSource->update([
            'name' => $request->name,
            'description' => $request->description,
            'is_active' => $request->has('is_active')
        ]);

        return redirect()->route('income-sources.index')
            ->with('success', 'Sumber pemasukan berhasil diperbarui!');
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
                ->with('error', 'Sumber pemasukan tidak dapat dihapus karena sudah digunakan dalam transaksi!');
        }

        $incomeSource->delete();

        return redirect()->route('income-sources.index')
            ->with('success', 'Sumber pemasukan berhasil dihapus!');
    }

    public function toggleStatus($id)
    {
        $incomeSource = IncomeSource::findOrFail($id);
        $incomeSource->update([
            'is_active' => !$incomeSource->is_active
        ]);

        $status = $incomeSource->is_active ? 'diaktifkan' : 'dinonaktifkan';
        
        return redirect()->route('income-sources.index')
            ->with('success', "Sumber pemasukan berhasil {$status}!");
    }
}