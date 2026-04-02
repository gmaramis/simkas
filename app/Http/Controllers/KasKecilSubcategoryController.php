<?php

namespace App\Http\Controllers;

use App\Models\KasKecilCategory;
use App\Models\KasKecilSubcategory;
use Illuminate\Http\Request;

class KasKecilSubcategoryController extends Controller
{
    public function index(KasKecilCategory $category)
    {
        $subcategories = $category->subcategories()
            ->ordered()
            ->get();

        return view('kas-kecil.subcategories.index', compact('category', 'subcategories'));
    }

    public function create(KasKecilCategory $category)
    {
        return view('kas-kecil.subcategories.form', compact('category'));
    }

    public function store(Request $request, KasKecilCategory $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        // unique per kategori
        $request->validate([
            'name' => 'unique:kas_kecil_subcategories,name,NULL,id,kas_kecil_category_id,' . $category->id,
        ]);

        $category->subcategories()->create([
            'name' => $validated['name'],
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => (bool) ($validated['is_active'] ?? true),
        ]);

        return redirect()
            ->route('kas-kecil.categories.subcategories.index', $category)
            ->with('success', 'Sub-kategori berhasil ditambahkan.');
    }

    public function edit(KasKecilCategory $category, KasKecilSubcategory $subcategory)
    {
        abort_unless($subcategory->kas_kecil_category_id === $category->id, 404);

        return view('kas-kecil.subcategories.form', compact('category', 'subcategory'));
    }

    public function update(Request $request, KasKecilCategory $category, KasKecilSubcategory $subcategory)
    {
        abort_unless($subcategory->kas_kecil_category_id === $category->id, 404);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $request->validate([
            'name' => 'unique:kas_kecil_subcategories,name,' . $subcategory->id . ',id,kas_kecil_category_id,' . $category->id,
        ]);

        $subcategory->update([
            'name' => $validated['name'],
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => (bool) ($validated['is_active'] ?? true),
        ]);

        return redirect()
            ->route('kas-kecil.categories.subcategories.index', $category)
            ->with('success', 'Sub-kategori berhasil diperbarui.');
    }

    public function toggle(KasKecilCategory $category, KasKecilSubcategory $subcategory)
    {
        abort_unless($subcategory->kas_kecil_category_id === $category->id, 404);

        $subcategory->update(['is_active' => !$subcategory->is_active]);

        return redirect()
            ->route('kas-kecil.categories.subcategories.index', $category)
            ->with('success', 'Status sub-kategori berhasil diperbarui.');
    }
}

