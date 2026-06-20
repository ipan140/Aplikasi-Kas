<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SaasRole;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class SaasRoleController extends Controller
{
    #[OA\Get(
        path: '/api/saas-roles',
        summary: 'Ambil daftar semua SaaS Role',
        security: [['sanctum' => []]],
        tags: ['SaaS Roles']
    )]
    #[OA\Response(response: 200, description: 'Berhasil mengambil data')]
    public function index()
    {
        $roles = SaasRole::all();
        return response()->json(['success' => true, 'data' => $roles], 200);
    }

    #[OA\Post(
        path: '/api/saas-roles',
        summary: 'Buat SaaS Role baru',
        security: [['sanctum' => []]],
        tags: ['SaaS Roles']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['name'],
            properties: [
                new OA\Property(property: 'name', type: 'string', example: 'Super Admin'),
                new OA\Property(property: 'description', type: 'string', example: 'Memiliki akses penuh ke seluruh sistem SaaS')
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'SaaS Role berhasil dibuat')]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:saas_roles,name',
            'description' => 'nullable|string'
        ]);

        $role = SaasRole::create($validated);

        return response()->json(['success' => true, 'data' => $role], 201);
    }

    #[OA\Get(
        path: '/api/saas-roles/{id}',
        summary: 'Detail SaaS Role',
        security: [['sanctum' => []]],
        tags: ['SaaS Roles']
    )]
    #[OA\Parameter(name: 'id', in: 'path', required: true, description: 'ID Role', schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Detail Role')]
    public function show($id)
    {
        $role = SaasRole::find($id);
        if (!$role) return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);

        return response()->json(['success' => true, 'data' => $role], 200);
    }

    #[OA\Put(
        path: '/api/saas-roles/{id}',
        summary: 'Update SaaS Role',
        security: [['sanctum' => []]],
        tags: ['SaaS Roles']
    )]
    #[OA\Parameter(name: 'id', in: 'path', required: true, description: 'ID Role', schema: new OA\Schema(type: 'integer'))]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'name', type: 'string', example: 'Support Admin'),
                new OA\Property(property: 'description', type: 'string', example: 'Akses ke modul tiket bantuan')
            ]
        )
    )]
    #[OA\Response(response: 200, description: 'SaaS Role diupdate')]
    public function update(Request $request, $id)
    {
        $role = SaasRole::find($id);
        if (!$role) return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255|unique:saas_roles,name,' . $role->id,
            'description' => 'nullable|string'
        ]);

        $role->update($validated);

        return response()->json(['success' => true, 'data' => $role], 200);
    }

    #[OA\Delete(
        path: '/api/saas-roles/{id}',
        summary: 'Hapus SaaS Role',
        security: [['sanctum' => []]],
        tags: ['SaaS Roles']
    )]
    #[OA\Parameter(name: 'id', in: 'path', required: true, description: 'ID Role', schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Role dihapus')]
    public function destroy($id)
    {
        $role = SaasRole::find($id);
        if (!$role) return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);

        $role->delete();

        return response()->json(['success' => true, 'message' => 'Role berhasil dihapus'], 200);
    }
}
