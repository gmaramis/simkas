<?php

namespace App\Http\Controllers;

use App\Models\Ibadah;
use App\Support\ReferenceDataCache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IbadahController extends Controller
{
    public function index()
    {
        $ibadah = Ibadah::orderBy('sort_order')->orderBy('name')->paginate(15);

        return view('ibadah.index', compact('ibadah'));
    }

    public function create()
    {
        return view('ibadah.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:ibadah,name',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $maxOrder = Ibadah::max('sort_order') ?? 0;
        Ibadah::create([
            'name' => $request->name,
            'sort_order' => $request->sort_order ?? $maxOrder + 1,
            'is_active' => $request->has('is_active'),
        ]);

        ReferenceDataCache::forgetIbadah();

        return redirect()->route('ibadah.index')
            ->with('success', 'Jenis ibadah berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $ibadah = Ibadah::findOrFail($id);

        return view('ibadah.edit', compact('ibadah'));
    }

    public function update(Request $request, $id)
    {
        $ibadah = Ibadah::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:ibadah,name,'.$id,
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $ibadah->update([
            'name' => $request->name,
            'sort_order' => $request->sort_order ?? $ibadah->sort_order,
            'is_active' => $request->has('is_active'),
        ]);

        ReferenceDataCache::forgetIbadah();

        return redirect()->route('ibadah.index')
            ->with('success', 'Jenis ibadah berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $ibadah = Ibadah::findOrFail($id);

        $transactionCount = DB::table('transactions')
            ->where('ibadah_id', $id)
            ->count();

        if ($transactionCount > 0) {
            return redirect()->route('ibadah.index')
                ->with('error', 'Jenis ibadah tidak dapat dihapus karena sudah digunakan dalam transaksi!');
        }

        $ibadah->delete();

        ReferenceDataCache::forgetIbadah();

        return redirect()->route('ibadah.index')
            ->with('success', 'Jenis ibadah berhasil dihapus!');
    }

    public function toggleStatus($id)
    {
        $ibadah = Ibadah::findOrFail($id);
        $ibadah->update([
            'is_active' => ! $ibadah->is_active,
        ]);

        ReferenceDataCache::forgetIbadah();

        $status = $ibadah->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('ibadah.index')
            ->with('success', "Jenis ibadah berhasil {$status}!");
    }
}
