<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AssetDepreciation;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class AssetDepreciationController extends Controller
{
    #[OA\Get(
        path: '/api/asset-depreciations',
        summary: 'Ambil histori penyusutan aset',
        security: [['sanctum' => []]],
        tags: ['Asset Depreciations']
    )]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function index(Request $request)
    {
        $depreciations = AssetDepreciation::where('tenant_id', $request->user()->tenant_id)
            ->with('asset')
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $depreciations
        ], 200);
    }

    #[OA\Post(
        path: '/api/asset-depreciations',
        summary: 'Catat penyusutan aset',
        security: [['sanctum' => []]],
        tags: ['Asset Depreciations']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['asset_id', 'date', 'amount'],
            properties: [
                new OA\Property(property: 'asset_id', type: 'integer', example: 1),
                new OA\Property(property: 'date', type: 'string', format: 'date', example: '2023-12-31'),
                new OA\Property(property: 'amount', type: 'number', example: 500000),
                new OA\Property(property: 'notes', type: 'string', example: 'Penyusutan akhir tahun')
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Penyusutan berhasil dicatat')]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'asset_id' => 'required|integer|exists:assets,id',
            'date' => 'required|date',
            'amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string'
        ]);

        $validated['tenant_id'] = $request->user()->tenant_id;

        $depreciation = AssetDepreciation::create($validated);

        return response()->json([
            'success' => true,
            'data' => $depreciation
        ], 201);
    }
}
