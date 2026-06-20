<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Role;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class RoleController extends Controller
{
    #[OA\Get(path: '/api/roles', summary: 'Daftar Role Internal Tenant', security: [['sanctum' => []]], tags: ['Roles'])]
    #[OA\Response(response: 200, description: 'Berhasil mengambil data')]
    public function index(Request $request)
    {
        $roles = Role::where('tenant_id', $request->user()->tenant_id)->get();
        return response()->json(['success' => true, 'data' => $roles], 200);
    }

    #[OA\Post(path: '/api/roles', summary: 'Buat Role Baru', security: [['sanctum' => []]], tags: ['Roles'])]
    #[OA\RequestBody(required: true, content: new OA\JsonContent(
        required: ['name'],
        properties: [new OA\Property(property: 'name', type: 'string', example: 'Manager Keuangan'), new OA\Property(property: 'description', type: 'string', example: 'Hak akses manajerial')]
    ))]
    #[OA\Response(response: 201, description: 'Role dibuat')]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);
        $validated['tenant_id'] = $request->user()->tenant_id;
        $role = Role::create($validated);

        return response()->json(['success' => true, 'data' => $role], 201);
    }

    #[OA\Get(path: '/api/roles/{id}', summary: 'Detail Role', security: [['sanctum' => []]], tags: ['Roles'])]
    #[OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Detail role')]
    public function show(Request $request, $id)
    {
        $role = Role::where('tenant_id', $request->user()->tenant_id)->find($id);
        if (!$role) return response()->json(['success' => false, 'message' => 'Tidak ditemukan'], 404);
        return response()->json(['success' => true, 'data' => $role], 200);
    }

    #[OA\Put(path: '/api/roles/{id}', summary: 'Update Role', security: [['sanctum' => []]], tags: ['Roles'])]
    #[OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\RequestBody(required: true, content: new OA\JsonContent(properties: [new OA\Property(property: 'name', type: 'string', example: 'Staff HRD')]))]
    #[OA\Response(response: 200, description: 'Role diupdate')]
    public function update(Request $request, $id)
    {
        $role = Role::where('tenant_id', $request->user()->tenant_id)->find($id);
        if (!$role) return response()->json(['success' => false, 'message' => 'Tidak ditemukan'], 404);

        $validated = $request->validate(['name' => 'sometimes|required|string|max:255', 'description' => 'nullable|string']);
        $role->update($validated);

        return response()->json(['success' => true, 'data' => $role], 200);
    }

    #[OA\Delete(path: '/api/roles/{id}', summary: 'Hapus Role', security: [['sanctum' => []]], tags: ['Roles'])]
    #[OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Role dihapus')]
    public function destroy(Request $request, $id)
    {
        $role = Role::where('tenant_id', $request->user()->tenant_id)->find($id);
        if (!$role) return response()->json(['success' => false, 'message' => 'Tidak ditemukan'], 404);
        $role->delete();
        return response()->json(['success' => true, 'message' => 'Berhasil dihapus'], 200);
    }
}
