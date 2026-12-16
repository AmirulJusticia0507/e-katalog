<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Equipment;
use Illuminate\Http\JsonResponse;

class EquipmentController extends Controller
{
    /**
     * Return the equipment list as JSON for authenticated users.
     */
    public function index(): JsonResponse
    {
        $equipment = Equipment::query()
            ->with('category:id,name')
            ->orderBy('code')
            ->get()
            ->map(fn (Equipment $item) => [
                'id' => $item->id,
                'code' => $item->code,
                'name' => $item->name,
                'category_id' => $item->category_id,
                'category' => $item->category?->name,
                'status' => $item->status,
                'updated_at' => $item->updated_at?->toIso8601String(),
            ])
            ->values();

        return response()->json([
            'data' => $equipment,
            'meta' => [
                'total' => $equipment->count(),
            ],
        ]);
    }
}
