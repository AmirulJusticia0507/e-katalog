<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEquipmentRequest;
use App\Http\Requests\UpdateEquipmentRequest;
use App\Models\Category;
use App\Models\Equipment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EquipmentController extends Controller
{
    public function index(): View
    {
        return view('equipment.index');
    }

    public function create(): View
    {
        return view('equipment.form', ['equipment' => null, 'categories' => Category::orderBy('name')->get()]);
    }

    public function store(StoreEquipmentRequest $request): RedirectResponse
    {
        Equipment::create($request->validated());

        return redirect()->route('equipment.index')->with('success', 'Peralatan berhasil ditambahkan.');
    }

    public function edit(Equipment $equipment): View
    {
        return view('equipment.form', ['equipment' => $equipment, 'categories' => Category::orderBy('name')->get()]);
    }

    public function update(UpdateEquipmentRequest $request, Equipment $equipment): RedirectResponse
    {
        $equipment->update($request->validated());

        return redirect()->route('equipment.index')->with('success', 'Peralatan berhasil diperbarui.');
    }

    public function destroy(Request $request, Equipment $equipment): RedirectResponse|JsonResponse
    {
        $equipment->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Peralatan berhasil dihapus.',
            ]);
        }

        return redirect()->route('equipment.index')->with('success', 'Peralatan berhasil dihapus.');
    }
}
