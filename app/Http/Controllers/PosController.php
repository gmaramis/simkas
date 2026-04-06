<?php

namespace App\Http\Controllers;

use App\Models\Pos;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PosController extends Controller
{
    public function index(): View
    {
        $positions = Pos::query()->orderBy('name')->get();

        return view('pos.index', compact('positions'));
    }

    public function show(Pos $pos): JsonResponse
    {
        return response()->json([
            'id' => $pos->id,
            'name' => $pos->name,
            'description' => $pos->description,
            'current_balance' => (string) $pos->current_balance,
            'is_active' => (bool) $pos->is_active,
        ]);
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:pos,name',
            'description' => 'nullable|string|max:5000',
            'current_balance' => 'nullable|numeric|min:0',
        ]);

        $pos = Pos::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'current_balance' => $validated['current_balance'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ]);

        return $this->respondSaved($request, 'POS berhasil ditambahkan.', $pos);
    }

    public function update(Request $request, Pos $pos): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:pos,name,'.$pos->id,
            'description' => 'nullable|string|max:5000',
            'current_balance' => 'nullable|numeric|min:0',
        ]);

        $pos->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'current_balance' => array_key_exists('current_balance', $validated) && $validated['current_balance'] !== null
                ? $validated['current_balance']
                : $pos->current_balance,
            'is_active' => $request->boolean('is_active'),
        ]);

        return $this->respondSaved($request, 'POS berhasil diperbarui.', $pos->fresh());
    }

    public function toggleActive(Request $request, Pos $pos): JsonResponse|RedirectResponse
    {
        $request->validate([
            'is_active' => 'required',
        ]);

        $pos->update([
            'is_active' => $request->boolean('is_active'),
        ]);

        return $this->respondSaved($request, 'Status POS diperbarui.', $pos->fresh());
    }

    private function respondSaved(Request $request, string $message, Pos $pos): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => $message,
                'pos' => $pos,
            ]);
        }

        return redirect()->route('pos.index')->with('success', $message);
    }
}
