<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class PermissionController extends Controller
{
    #[OA\Get(
        path: '/api/permissions',
        summary: 'Ambil semua Permission',
        security: [['sanctum' => []]],
        tags: ['Permissions']
    )]
    #[OA\Response(response: 200, description: 'Daftar Permissions')]
    public function index()
    {
        $permissions = Permission::all();
        return response()->json(['success' => true, 'data' => $permissions], 200);
    }

    #[OA\Post(
        path: '/api/permissions',
        summary: 'Buat Permission baru',
        security: [['sanctum' => []]],
        tags: ['Permissions']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['name'],
            properties: [
                new OA\Property(property: 'name', type: 'string', example: 'view_reports'),
                new OA\Property(property: 'description', type: 'string', example: 'Bisa melihat laporan keuangan')
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Berhasil dibuat')]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name',
            'description' => 'nullable|string'
        ]);

        $permission = Permission::create($validated);

        return response()->json(['success' => true, 'data' => $permission], 201);
    }

    #[OA\Get(
        path: '/api/permissions/{id}',
        summary: 'Detail Permission',
        security: [['sanctum' => []]],
        tags: ['Permissions']
    )]
    #[OA\Parameter(name: 'id', in: 'path', required: true, description: 'ID Permission', schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Detail data')]
    public function show($id)
    {
        $permission = Permission::find($id);
        if (!$permission) return response()->json(['success' => false, 'message' => 'Tidak ditemukan'], 404);

        return response()->json(['success' => true, 'data' => $permission], 200);
    }

    #[OA\Put(
        path: '/api/permissions/{id}',
        summary: 'Update Permission',
        security: [['sanctum' => []]],
        tags: ['Permissions']
    )]
    #[OA\Parameter(name: 'id', in: 'path', required: true, description: 'ID Permission', schema: new OA\Schema(type: 'integer'))]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'name', type: 'string', example: 'edit_reports'),
                new OA\Property(property: 'description', type: 'string', example: 'Bisa mengedit laporan keuangan')
            ]
        )
    )]
    #[OA\Response(response: 200, description: 'Berhasil diupdate')]
    public function update(Request $request, $id)
    {
        $permission = Permission::find($id);
        if (!$permission) return response()->json(['success' => false, 'message' => 'Tidak ditemukan'], 404);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255|unique:permissions,name,' . $permission->id,
            'description' => 'nullable|string'
        ]);

        $permission->update($validated);

        return response()->json(['success' => true, 'data' => $permission], 200);
    }

    #[OA\Delete(
        path: '/api/permissions/{id}',
        summary: 'Hapus Permission',
        security: [['sanctum' => []]],
        tags: ['Permissions']
    )]
    #[OA\Parameter(name: 'id', in: 'path', required: true, description: 'ID Permission', schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Berhasil dihapus')]
    public function destroy($id)
    {
        $permission = Permission::find($id);
        if (!$permission) return response()->json(['success' => false, 'message' => 'Tidak ditemukan'], 404);

        $permission->delete();

        return response()->json(['success' => true, 'message' => 'Permission berhasil dihapus'], 200);
    }
}
