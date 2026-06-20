<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class AssetController extends Controller
{
    #[OA\Get(
        path: '/api/assets',
        summary: 'Ambil daftar aset',
        security: [['sanctum' => []]],
        tags: ['Assets']
    )]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function index(Request $request)
    {
        $assets = Asset::where('tenant_id', $request->user()->tenant_id)
            ->with(['branch', 'category'])
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $assets
        ], 200);
    }

    #[OA\Post(
        path: '/api/assets',
        summary: 'Catat aset baru',
        security: [['sanctum' => []]],
        tags: ['Assets']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['name', 'code', 'purchase_price', 'status'],
            properties: [
                new OA\Property(property: 'name', type: 'string', example: 'Laptop Asus ROG'),
                new OA\Property(property: 'code', type: 'string', example: 'AST-001'),
                new OA\Property(property: 'purchase_price', type: 'number', example: 15000000),
                new OA\Property(property: 'status', type: 'string', example: 'active'),
                new OA\Property(property: 'category_id', type: 'integer', nullable: true, example: 1)
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Aset berhasil dicatat')]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:100',
            'purchase_price' => 'required|numeric|min:0',
            'purchase_date' => 'nullable|date',
            'location' => 'nullable|string',
            'depreciation_type' => 'nullable|string|in:none,straight_line,declining',
            'depreciation_rate' => 'nullable|numeric',
            'status' => 'required|string|in:active,disposed,damaged',
            'category_id' => 'nullable|integer|exists:asset_categories,id',
            'branch_id' => 'nullable|integer|exists:branches,id',
            'notes' => 'nullable|string'
        ]);

        $validated['tenant_id'] = $request->user()->tenant_id;
        $validated['current_value'] = $validated['purchase_price'];

        $asset = Asset::create($validated);

        return response()->json([
            'success' => true,
            'data' => $asset
        ], 201);
    }
}
