<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\InventoryItem;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class InventoryItemController extends Controller
{
    #[OA\Get(
        path: '/api/inventory-items',
        summary: 'Ambil daftar barang inventori',
        security: [['sanctum' => []]],
        tags: ['Inventory Items']
    )]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function index(Request $request)
    {
        $items = InventoryItem::where('tenant_id', $request->user()->tenant_id)
            ->with(['branch', 'category'])
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $items
        ], 200);
    }

    #[OA\Post(
        path: '/api/inventory-items',
        summary: 'Tambah barang inventori baru',
        security: [['sanctum' => []]],
        tags: ['Inventory Items']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['name', 'code', 'stock'],
            properties: [
                new OA\Property(property: 'name', type: 'string', example: 'Kertas HVS A4'),
                new OA\Property(property: 'code', type: 'string', example: 'INV-001'),
                new OA\Property(property: 'unit', type: 'string', example: 'Rim'),
                new OA\Property(property: 'stock', type: 'integer', example: 50),
                new OA\Property(property: 'min_stock', type: 'integer', example: 5)
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Barang berhasil ditambahkan')]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:100',
            'unit' => 'nullable|string|max:50',
            'stock' => 'required|integer|min:0',
            'min_stock' => 'nullable|integer|min:0',
            'category_id' => 'nullable|integer|exists:inventory_categories,id',
            'branch_id' => 'nullable|integer|exists:branches,id',
            'notes' => 'nullable|string'
        ]);

        $validated['tenant_id'] = $request->user()->tenant_id;

        $item = InventoryItem::create($validated);

        return response()->json([
            'success' => true,
            'data' => $item
        ], 201);
    }
}
