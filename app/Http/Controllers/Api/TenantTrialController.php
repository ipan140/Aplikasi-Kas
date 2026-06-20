<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TenantTrial;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class TenantTrialController extends Controller
{
    #[OA\Get(path: '/api/tenant-trials', summary: 'Cek Status Trial Tenant', security: [['sanctum' => []]], tags: ['Tenant Trials'])]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function index(Request $request)
    {
        $trial = TenantTrial::where('tenant_id', $request->user()->tenant_id)->latest()->first();
        return response()->json(['success' => true, 'data' => $trial], 200);
    }

    #[OA\Post(path: '/api/tenant-trials', summary: 'Mulai Masa Trial', security: [['sanctum' => []]], tags: ['Tenant Trials'])]
    #[OA\RequestBody(required: true, content: new OA\JsonContent(properties: [
        new OA\Property(property: 'days', type: 'integer', example: 14)
    ]))]
    #[OA\Response(response: 201, description: 'Trial dimulai')]
    public function store(Request $request)
    {
        // Cek apakah sudah pernah trial
        $exists = TenantTrial::where('tenant_id', $request->user()->tenant_id)->exists();
        if ($exists) {
            return response()->json(['success' => false, 'message' => 'Tenant sudah pernah mengambil masa trial.'], 403);
        }

        $days = $request->input('days', 14); // Default 14 hari

        $trial = TenantTrial::create([
            'tenant_id' => $request->user()->tenant_id,
            'started_at' => now(),
            'ended_at' => now()->addDays($days),
            'status' => 'active'
        ]);

        return response()->json(['success' => true, 'data' => $trial], 201);
    }
}
