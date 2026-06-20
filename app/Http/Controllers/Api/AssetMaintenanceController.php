<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AssetMaintenance;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class AssetMaintenanceController extends Controller
{
    #[OA\Get(
        path: '/api/asset-maintenances',
        summary: 'Ambil daftar perawatan aset',
        security: [['sanctum' => []]],
        tags: ['Asset Maintenances']
    )]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function index(Request $request)
    {
        // Asumsi relasi di dalam asset_maintenances: asset()->tenant_id (karena tabel ini di level 4, biasanya tenant_id ada di sini atau menumpang pada asset)
        $maintenances = AssetMaintenance::whereHas('asset', function ($query) use ($request) {
            $query->where('tenant_id', $request->user()->tenant_id);
        })->with('asset')->latest()->get();

        return response()->json([
            'success' => true,
            'data' => $maintenances
        ], 200);
    }

    #[OA\Post(
        path: '/api/asset-maintenances',
        summary: 'Catat perawatan aset baru',
        security: [['sanctum' => []]],
        tags: ['Asset Maintenances']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['asset_id', 'maintenance_date', 'cost'],
            properties: [
                new OA\Property(property: 'asset_id', type: 'integer', example: 1),
                new OA\Property(property: 'maintenance_date', type: 'string', format: 'date', example: '2023-10-15'),
                new OA\Property(property: 'cost', type: 'number', example: 250000),
                new OA\Property(property: 'details', type: 'string', example: 'Servis rutin kompresor AC')
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Perawatan berhasil dicatat')]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'asset_id' => 'required|integer|exists:assets,id',
            'maintenance_date' => 'required|date',
            'cost' => 'required|numeric|min:0',
            'details' => 'nullable|string'
        ]);

        $maintenance = AssetMaintenance::create($validated);

        return response()->json([
            'success' => true,
            'data' => $maintenance
        ], 201);
    }
}
