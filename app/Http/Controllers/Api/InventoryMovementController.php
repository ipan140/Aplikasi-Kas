<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\InventoryMovement;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class InventoryMovementController extends Controller
{
    #[OA\Get(
        path: '/api/inventory-movements',
        summary: 'Ambil histori pergerakan stok inventori',
        security: [['sanctum' => []]],
        tags: ['Inventory Movements']
    )]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function index(Request $request)
    {
        $movements = InventoryMovement::where('tenant_id', $request->user()->tenant_id)
            ->with(['inventoryItem', 'user'])
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $movements
        ], 200);
    }

    #[OA\Post(
        path: '/api/inventory-movements',
        summary: 'Catat pergerakan stok baru',
        security: [['sanctum' => []]],
        tags: ['Inventory Movements']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['inventory_item_id', 'type', 'quantity', 'date'],
            properties: [
                new OA\Property(property: 'inventory_item_id', type: 'integer', example: 1),
                new OA\Property(property: 'type', type: 'string', example: 'in'),
                new OA\Property(property: 'quantity', type: 'integer', example: 10),
                new OA\Property(property: 'date', type: 'string', format: 'date', example: '2023-10-01'),
                new OA\Property(property: 'reference', type: 'string', example: 'PO-2023-10-001')
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Pergerakan stok berhasil dicatat')]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'inventory_item_id' => 'required|integer|exists:inventory_items,id',
            'type' => 'required|string|in:in,out,adjustment',
            'quantity' => 'required|integer|min:1',
            'date' => 'required|date',
            'reference' => 'nullable|string',
            'notes' => 'nullable|string'
        ]);

        $validated['tenant_id'] = $request->user()->tenant_id;
        $validated['user_id'] = $request->user()->id;

        $movement = InventoryMovement::create($validated);

        return response()->json([
            'success' => true,
            'data' => $movement
        ], 201);
    }
}
