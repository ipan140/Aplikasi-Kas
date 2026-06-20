<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BillMember;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class BillMemberController extends Controller
{
    #[OA\Get(
        path: '/api/bill-members',
        summary: 'Ambil daftar tagihan anggota',
        security: [['sanctum' => []]],
        tags: ['Bill Members']
    )]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function index(Request $request)
    {
        $billMembers = BillMember::where('tenant_id', $request->user()->tenant_id)
            ->with(['bill', 'member'])
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $billMembers
        ], 200);
    }

    #[OA\Post(
        path: '/api/bill-members',
        summary: 'Tugaskan tagihan ke anggota',
        security: [['sanctum' => []]],
        tags: ['Bill Members']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['bill_id', 'member_id', 'amount_due'],
            properties: [
                new OA\Property(property: 'bill_id', type: 'integer', example: 1),
                new OA\Property(property: 'member_id', type: 'integer', example: 5),
                new OA\Property(property: 'amount_due', type: 'number', example: 150000)
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Tagihan anggota berhasil dibuat')]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'bill_id' => 'required|integer|exists:bills,id',
            'member_id' => 'required|integer|exists:members,id',
            'amount_due' => 'required|numeric|min:0'
        ]);

        $validated['tenant_id'] = $request->user()->tenant_id;
        $validated['status'] = 'unpaid';

        $billMember = BillMember::create($validated);

        return response()->json([
            'success' => true,
            'data' => $billMember
        ], 201);
    }
}
