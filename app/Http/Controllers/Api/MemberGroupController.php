<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MemberGroup;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class MemberGroupController extends Controller
{
    #[OA\Get(path: '/api/member-groups', summary: 'Daftar Grup Anggota', security: [['sanctum' => []]], tags: ['Member Groups'])]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function index(Request $request)
    {
        $groups = MemberGroup::where('tenant_id', $request->user()->tenant_id)->get();
        return response()->json(['success' => true, 'data' => $groups], 200);
    }

    #[OA\Post(path: '/api/member-groups', summary: 'Buat Grup Anggota', security: [['sanctum' => []]], tags: ['Member Groups'])]
    #[OA\RequestBody(required: true, content: new OA\JsonContent(
        required: ['name'],
        properties: [new OA\Property(property: 'name', type: 'string', example: 'Donatur VIP')]
    ))]
    #[OA\Response(response: 201, description: 'Dibuat')]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);
        $validated['tenant_id'] = $request->user()->tenant_id;
        $group = MemberGroup::create($validated);

        return response()->json(['success' => true, 'data' => $group], 201);
    }

    #[OA\Get(path: '/api/member-groups/{id}', summary: 'Detail Grup', security: [['sanctum' => []]], tags: ['Member Groups'])]
    #[OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Detail')]
    public function show(Request $request, $id)
    {
        $group = MemberGroup::where('tenant_id', $request->user()->tenant_id)->find($id);
        if (!$group) return response()->json(['success' => false, 'message' => 'Tidak ditemukan'], 404);
        return response()->json(['success' => true, 'data' => $group], 200);
    }

    #[OA\Put(path: '/api/member-groups/{id}', summary: 'Update Grup', security: [['sanctum' => []]], tags: ['Member Groups'])]
    #[OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\RequestBody(required: true, content: new OA\JsonContent(properties: [new OA\Property(property: 'name', type: 'string', example: 'Donatur Reguler')]))]
    #[OA\Response(response: 200, description: 'Diupdate')]
    public function update(Request $request, $id)
    {
        $group = MemberGroup::where('tenant_id', $request->user()->tenant_id)->find($id);
        if (!$group) return response()->json(['success' => false, 'message' => 'Tidak ditemukan'], 404);

        $validated = $request->validate(['name' => 'sometimes|required|string|max:255', 'description' => 'nullable|string']);
        $group->update($validated);

        return response()->json(['success' => true, 'data' => $group], 200);
    }

    #[OA\Delete(path: '/api/member-groups/{id}', summary: 'Hapus Grup', security: [['sanctum' => []]], tags: ['Member Groups'])]
    #[OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Dihapus')]
    public function destroy(Request $request, $id)
    {
        $group = MemberGroup::where('tenant_id', $request->user()->tenant_id)->find($id);
        if (!$group) return response()->json(['success' => false, 'message' => 'Tidak ditemukan'], 404);
        $group->delete();
        return response()->json(['success' => true, 'message' => 'Berhasil dihapus'], 200);
    }
}
