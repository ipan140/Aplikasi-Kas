<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ApprovalRequest;
use App\Models\ApprovalFlow;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class ApprovalRequestController extends Controller
{
    #[OA\Get(
        path: '/api/approval-requests',
        summary: 'Daftar Permintaan Persetujuan',
        security: [['sanctum' => []]],
        tags: ['Approval Requests']
    )]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function index(Request $request)
    {
        $requests = ApprovalRequest::where('tenant_id', $request->user()->tenant_id)
            ->with(['flow', 'requester'])
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $requests
        ], 200);
    }


    #[OA\Post(
        path: '/api/approval-requests',
        summary: 'Ajukan Permintaan Persetujuan',
        security: [['sanctum' => []]],
        tags: ['Approval Requests']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['approval_flow_id', 'reference_type', 'reference_id'],
            properties: [
                new OA\Property(
                    property: 'approval_flow_id',
                    type: 'integer',
                    example: 1
                ),
                new OA\Property(
                    property: 'reference_type',
                    type: 'string',
                    example: 'transaction'
                ),
                new OA\Property(
                    property: 'reference_id',
                    type: 'integer',
                    example: 105
                ),
                new OA\Property(
                    property: 'notes',
                    type: 'string',
                    example: 'Mohon ACC pencairan dana event'
                )
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Diajukan')]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'approval_flow_id' => 'required|exists:approval_flows,id',
            'reference_type' => 'required|string',
            'reference_id' => 'required|integer',
            'notes' => 'nullable|string'
        ]);

        $validated['tenant_id'] = $request->user()->tenant_id;
        $validated['requester_id'] = $request->user()->id;
        $validated['status'] = 'pending';
        $validated['current_step'] = 1;

        $approvalReq = ApprovalRequest::create($validated);

        return response()->json([
            'success' => true,
            'data' => $approvalReq
        ], 201);
    }


    #[OA\Put(
        path: '/api/approval-requests/{id}/status',
        summary: 'Update Status Persetujuan (Approve/Reject)',
        security: [['sanctum' => []]],
        tags: ['Approval Requests']
    )]
    #[OA\Parameter(
        name: 'id',
        in: 'path',
        required: true,
        schema: new OA\Schema(type: 'integer')
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            properties: [
                new OA\Property(
                    property: 'status',
                    type: 'string',
                    example: 'approved'
                )
            ]
        )
    )]
    #[OA\Response(
        response: 200,
        description: 'Status berhasil diubah'
    )]
    #[OA\Response(
        response: 404,
        description: 'Data tidak ditemukan'
    )]
    public function updateStatus(Request $request, $id)
    {
        $approvalReq = ApprovalRequest::where(
            'tenant_id',
            $request->user()->tenant_id
        )->find($id);

        if (!$approvalReq) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'status' => 'required|in:pending,approved,rejected,cancelled'
        ]);

        $approvalReq->update($validated);

        return response()->json([
            'success' => true,
            'data' => $approvalReq
        ], 200);
    }
}
