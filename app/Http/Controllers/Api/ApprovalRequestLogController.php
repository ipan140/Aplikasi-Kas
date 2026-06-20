<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ApprovalRequest;
use App\Models\ApprovalRequestLog;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class ApprovalRequestLogController extends Controller
{
    #[OA\Get(
        path: '/api/approval-requests/{request_id}/logs',
        summary: 'Ambil semua log/histori untuk approval request',
        security: [['sanctum' => []]],
        tags: ['Approval Request Logs']
    )]
    #[OA\Parameter(
        name: 'request_id',
        in: 'path',
        required: true,
        schema: new OA\Schema(type: 'integer')
    )]
    #[OA\Response(response: 200, description: 'Berhasil')]
    #[OA\Response(response: 404, description: 'Approval Request tidak ditemukan')]
    public function index(Request $request, $request_id)
    {
        $approvalRequest = ApprovalRequest::where('tenant_id', $request->user()->tenant_id)
            ->find($request_id);

        if (!$approvalRequest) {
            return response()->json([
                'success' => false,
                'message' => 'Approval Request tidak ditemukan'
            ], 404);
        }

        $logs = ApprovalRequestLog::where('request_id', $request_id)
            ->with('user') // Relasi ke table users as acted_by
            ->oldest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $logs
        ], 200);
    }

    #[OA\Post(
        path: '/api/approval-requests/{request_id}/logs',
        summary: 'Tambahkan tindakan (Approve/Reject) pada Request',
        security: [['sanctum' => []]],
        tags: ['Approval Request Logs']
    )]
    #[OA\Parameter(
        name: 'request_id',
        in: 'path',
        required: true,
        schema: new OA\Schema(type: 'integer')
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['action', 'step_order'],
            properties: [
                new OA\Property(property: 'action', type: 'string', example: 'approved'),
                new OA\Property(property: 'step_order', type: 'integer', example: 1),
                new OA\Property(property: 'notes', type: 'string', example: 'Biaya sesuai dengan budget.')
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Log approval berhasil ditambahkan')]
    #[OA\Response(response: 404, description: 'Approval Request tidak ditemukan')]
    #[OA\Response(response: 422, description: 'Validasi gagal')]
    public function store(Request $request, $request_id)
    {
        $approvalRequest = ApprovalRequest::where('tenant_id', $request->user()->tenant_id)
            ->find($request_id);

        if (!$approvalRequest) {
            return response()->json([
                'success' => false,
                'message' => 'Approval Request tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'step_order' => 'required|integer',
            'action' => 'required|string|in:approved,rejected',
            'notes' => 'nullable|string'
        ]);

        $validated['request_id'] = $approvalRequest->id;
        $validated['acted_by'] = $request->user()->id;
        $validated['acted_at'] = now();

        $log = ApprovalRequestLog::create($validated);

        return response()->json([
            'success' => true,
            'data' => $log
        ], 201);
    }
}
