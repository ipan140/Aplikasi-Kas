<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TenantUser;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class TenantUserController extends Controller
{
    #[OA\Get(
        path: '/api/tenant-users',
        summary: 'Ambil semua user di dalam tenant',
        security: [['sanctum' => []]],
        tags: ['Tenant Users']
    )]
    #[OA\Response(
        response: 200,
        description: 'Berhasil'
    )]
    public function index(Request $request)
    {
        $tenantUsers = TenantUser::where('tenant_id', $request->user()->tenant_id)
            ->with(['user', 'role', 'branch'])
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $tenantUsers
        ], 200);
    }

    #[OA\Post(
        path: '/api/tenant-users',
        summary: 'Tambahkan user ke tenant',
        security: [['sanctum' => []]],
        tags: ['Tenant Users']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['user_id', 'role_id', 'status'],
            properties: [
                new OA\Property(property: 'user_id', type: 'integer', example: 1),
                new OA\Property(property: 'branch_id', type: 'integer', nullable: true, example: 2),
                new OA\Property(property: 'role_id', type: 'integer', example: 3),
                new OA\Property(property: 'is_owner', type: 'boolean', example: false),
                new OA\Property(property: 'status', type: 'string', example: 'active')
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'User tenant berhasil ditambahkan')]
    #[OA\Response(response: 422, description: 'Validasi gagal')]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'branch_id' => 'nullable|integer|exists:branches,id',
            'role_id' => 'required|integer|exists:roles,id',
            'is_owner' => 'boolean',
            'status' => 'required|string|in:active,suspended'
        ]);

        $validated['tenant_id'] = $request->user()->tenant_id;
        $validated['joined_at'] = now();

        $tenantUser = TenantUser::create($validated);

        return response()->json([
            'success' => true,
            'data' => $tenantUser
        ], 201);
    }
}
