<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class RolePermissionController extends Controller
{
    #[OA\Get(path: '/api/roles/{role_id}/permissions', summary: 'Lihat Hak Akses suatu Role', security: [['sanctum' => []]], tags: ['Role Permissions'])]
    #[OA\Parameter(name: 'role_id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function index(Request $request, $role_id)
    {
        // Pastikan Role milik tenant yang login
        $role = Role::where('tenant_id', $request->user()->tenant_id)->find($role_id);
        if (!$role) return response()->json(['success' => false, 'message' => 'Role tidak ditemukan'], 404);

        // Asumsi menggunakan relasi BelongsToMany (permissions) di model Role
        $permissions = $role->permissions;
        return response()->json(['success' => true, 'data' => $permissions], 200);
    }

    #[OA\Post(path: '/api/roles/{role_id}/permissions', summary: 'Sinkronisasi Hak Akses Role', security: [['sanctum' => []]], tags: ['Role Permissions'])]
    #[OA\Parameter(name: 'role_id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\RequestBody(required: true, content: new OA\JsonContent(
        required: ['permission_ids'],
        properties: [new OA\Property(property: 'permission_ids', type: 'array', items: new OA\Items(type: 'integer'), example: [1, 2, 3, 5])]
    ))]
    #[OA\Response(response: 200, description: 'Berhasil disinkronisasi')]
    public function store(Request $request, $role_id)
    {
        $role = Role::where('tenant_id', $request->user()->tenant_id)->find($role_id);
        if (!$role) return response()->json(['success' => false, 'message' => 'Role tidak ditemukan'], 404);

        $validated = $request->validate([
            'permission_ids' => 'required|array',
            'permission_ids.*' => 'exists:permissions,id' // Pastikan ID permission valid
        ]);

        // Menggunakan sync() akan menghapus permission lama dan menggantinya dengan array yang baru dikirim
        $role->permissions()->sync($validated['permission_ids']);

        return response()->json(['success' => true, 'message' => 'Hak akses berhasil diperbarui'], 200);
    }
}
