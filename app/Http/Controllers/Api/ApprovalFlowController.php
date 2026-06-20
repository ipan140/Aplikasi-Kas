<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ApprovalFlow;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class ApprovalFlowController extends Controller
{
    #[OA\Get(path: '/api/approval-flows', summary: 'Daftar Alur Persetujuan', security: [['sanctum' => []]], tags: ['Approval Flows'])]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function index(Request $request)
    {
        $flows = ApprovalFlow::where('tenant_id', $request->user()->tenant_id)->get();
        return response()->json(['success' => true, 'data' => $flows], 200);
    }

    #[OA\Post(path: '/api/approval-flows', summary: 'Buat Alur Persetujuan', security: [['sanctum' => []]], tags: ['Approval Flows'])]
    #[OA\RequestBody(required: true, content: new OA\JsonContent(
        required: ['name', 'module'],
        properties: [new OA\Property(property: 'name', type: 'string', example: 'Pencairan Dana Besar'), new OA\Property(property: 'module', type: 'string', example: 'transaction')]
    ))]
    #[OA\Response(response: 201, description: 'Alur dibuat')]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'module' => 'required|string|in:transaction,budget,bill',
            'description' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        $validated['tenant_id'] = $request->user()->tenant_id;
        $flow = ApprovalFlow::create($validated);

        return response()->json(['success' => true, 'data' => $flow], 201);
    }

    #[OA\Get(path: '/api/approval-flows/{id}', summary: 'Detail Alur Persetujuan', security: [['sanctum' => []]], tags: ['Approval Flows'])]
    #[OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Detail')]
    public function show(Request $request, $id)
    {
        $flow = ApprovalFlow::where('tenant_id', $request->user()->tenant_id)->find($id);
        if (!$flow) return response()->json(['success' => false, 'message' => 'Tidak ditemukan'], 404);
        return response()->json(['success' => true, 'data' => $flow], 200);
    }

    #[OA\Put(path: '/api/approval-flows/{id}', summary: 'Update Alur Persetujuan', security: [['sanctum' => []]], tags: ['Approval Flows'])]
    #[OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\RequestBody(required: true, content: new OA\JsonContent(properties: [new OA\Property(property: 'is_active', type: 'boolean', example: false)]))]
    #[OA\Response(response: 200, description: 'Diupdate')]
    public function update(Request $request, $id)
    {
        $flow = ApprovalFlow::where('tenant_id', $request->user()->tenant_id)->find($id);
        if (!$flow) return response()->json(['success' => false, 'message' => 'Tidak ditemukan'], 404);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'module' => 'sometimes|required|string|in:transaction,budget,bill',
            'description' => 'nullable|string',
            'is_active' => 'boolean'
        ]);
        $flow->update($validated);

        return response()->json(['success' => true, 'data' => $flow], 200);
    }

    #[OA\Delete(path: '/api/approval-flows/{id}', summary: 'Hapus Alur Persetujuan', security: [['sanctum' => []]], tags: ['Approval Flows'])]
    #[OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Dihapus')]
    public function destroy(Request $request, $id)
    {
        $flow = ApprovalFlow::where('tenant_id', $request->user()->tenant_id)->find($id);
        if (!$flow) return response()->json(['success' => false, 'message' => 'Tidak ditemukan'], 404);
        $flow->delete();
        return response()->json(['success' => true, 'message' => 'Berhasil dihapus'], 200);
    }
}
