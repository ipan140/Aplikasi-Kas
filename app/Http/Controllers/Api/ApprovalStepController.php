<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ApprovalStep;
use App\Models\ApprovalFlow;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class ApprovalStepController extends Controller
{
    #[OA\Post(path: '/api/approval-flows/{flow_id}/steps', summary: 'Tambah Langkah Approval', security: [['sanctum' => []]], tags: ['Approval Steps'])]
    #[OA\Parameter(name: 'flow_id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\RequestBody(required: true, content: new OA\JsonContent(
        required: ['step_order', 'approver_type'],
        properties: [
            new OA\Property(property: 'step_order', type: 'integer', example: 1),
            new OA\Property(property: 'approver_type', type: 'string', example: 'role'),
            new OA\Property(property: 'role_id', type: 'integer', example: 3),
            new OA\Property(property: 'user_id', type: 'integer', example: null)
        ]
    ))]
    #[OA\Response(response: 201, description: 'Dibuat')]
    public function store(Request $request, $flow_id)
    {
        $flow = ApprovalFlow::where('tenant_id', $request->user()->tenant_id)->find($flow_id);
        if (!$flow) return response()->json(['success' => false, 'message' => 'Flow tidak ditemukan'], 404);

        $validated = $request->validate([
            'step_order' => 'required|integer|min:1',
            'approver_type' => 'required|string|in:role,user,manager',
            'role_id' => 'required_if:approver_type,role|exists:roles,id|nullable',
            'user_id' => 'required_if:approver_type,user|exists:users,id|nullable'
        ]);

        $validated['approval_flow_id'] = $flow->id;
        $step = ApprovalStep::create($validated);

        return response()->json(['success' => true, 'data' => $step], 201);
    }
}
