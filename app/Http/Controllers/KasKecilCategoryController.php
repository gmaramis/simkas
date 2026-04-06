<?php

namespace App\Http\Controllers;

use App\Models\KasKecilCategory;
use App\Support\ReferenceDataCache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KasKecilCategoryController extends Controller
{
    public function index()
    {
        $categories = KasKecilCategory::query()
            ->withCount('subcategories')
            ->ordered()
            ->get();

        return view('kas-kecil.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('kas-kecil.categories.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:kas_kecil_categories,name',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        KasKecilCategory::create([
            'name' => $validated['name'],
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => (bool) ($validated['is_active'] ?? true),
        ]);

        ReferenceDataCache::forgetKasKecilCategories();

        return redirect()
            ->route('kas-kecil.categories.index')
            ->with('success', 'Kategori kas kecil berhasil ditambahkan.');
    }

    public function edit(KasKecilCategory $category)
    {
        return view('kas-kecil.categories.form', compact('category'));
    }

    public function update(Request $request, KasKecilCategory $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:kas_kecil_categories,name,'.$category->id,
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        DB::transaction(function () use ($category, $validated) {
            $category->update([
                'name' => $validated['name'],
                'sort_order' => $validated['sort_order'] ?? 0,
                'is_active' => (bool) ($validated['is_active'] ?? true),
            ]);

            // Jika kategori dinonaktifkan, ikut nonaktifkan semua sub-kategori
            if (! $category->is_active) {
                $category->subcategories()->update(['is_active' => false]);
            }
        });

        ReferenceDataCache::forgetKasKecilCategories();

        return redirect()
            ->route('kas-kecil.categories.index')
            ->with('success', 'Kategori kas kecil berhasil diperbarui.');
    }

    public function toggle(KasKecilCategory $category)
    {
        DB::transaction(function () use ($category) {
            $category->update(['is_active' => ! $category->is_active]);

            if (! $category->is_active) {
                $category->subcategories()->update(['is_active' => false]);
            }
        });

        ReferenceDataCache::forgetKasKecilCategories();

        return redirect()
            ->route('kas-kecil.categories.index')
            ->with('success', 'Status kategori berhasil diperbarui.');
    }
}
