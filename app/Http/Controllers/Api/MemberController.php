<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Member;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class MemberController extends Controller
{
    #[OA\Get(
        path: '/api/members',
        summary: 'Ambil semua data anggota',
        security: [['sanctum' => []]],
        tags: ['Members']
    )]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function index(Request $request)
    {
        $members = Member::where('tenant_id', $request->user()->tenant_id)
            ->with(['branch', 'group'])
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $members
        ], 200);
    }

    #[OA\Post(
        path: '/api/members',
        summary: 'Tambah anggota baru',
        security: [['sanctum' => []]],
        tags: ['Members']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['name', 'member_code', 'status'],
            properties: [
                new OA\Property(property: 'name', type: 'string', example: 'Budi Santoso'),
                new OA\Property(property: 'member_code', type: 'string', example: 'MBR-001'),
                new OA\Property(property: 'email', type: 'string', example: 'budi@example.com'),
                new OA\Property(property: 'phone', type: 'string', example: '08123456789'),
                new OA\Property(property: 'status', type: 'string', example: 'active'),
                new OA\Property(property: 'branch_id', type: 'integer', nullable: true, example: 1),
                new OA\Property(property: 'group_id', type: 'integer', nullable: true, example: 2)
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Anggota berhasil ditambahkan')]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'member_code' => 'required|string|max:50',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'status' => 'required|string|in:active,inactive',
            'branch_id' => 'nullable|integer|exists:branches,id',
            'group_id' => 'nullable|integer|exists:member_groups,id',
            'join_date' => 'nullable|date'
        ]);

        $validated['tenant_id'] = $request->user()->tenant_id;

        $member = Member::create($validated);

        return response()->json([
            'success' => true,
            'data' => $member
        ], 201);
    }
}
