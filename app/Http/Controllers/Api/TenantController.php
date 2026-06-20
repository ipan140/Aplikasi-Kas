<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use OpenApi\Attributes as OA;

class TenantController extends Controller
{
    #[OA\Get(
        path: '/api/tenants',
        summary: 'Ambil daftar semua tenant (Organisasi)',
        security: [['sanctum' => []]],
        tags: ['Tenants']
    )]
    #[OA\Response(response: 200, description: 'Berhasil mengambil daftar tenant')]
    public function index()
    {
        $tenants = Tenant::all();
        return response()->json(['success' => true, 'data' => $tenants], 200);
    }

    #[OA\Post(
        path: '/api/tenants',
        summary: 'Registrasi Tenant Baru',
        security: [['sanctum' => []]],
        tags: ['Tenants']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['name', 'status'],
            properties: [
                new OA\Property(property: 'name', type: 'string', example: 'PT Teknologi Inovasi'),
                new OA\Property(property: 'status', type: 'string', example: 'active')
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Tenant berhasil didaftarkan')]
    #[OA\Response(response: 422, description: 'Validasi error')]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'   => 'required|string|max:255',
            'status' => 'required|string|in:active,inactive,suspended',
        ]);

        // Generate slug secara otomatis berdasarkan nama
        $validated['slug'] = Str::slug($validated['name']) . '-' . uniqid();

        $tenant = Tenant::create($validated);

        return response()->json(['success' => true, 'data' => $tenant], 201);
    }

    #[OA\Get(
        path: '/api/tenants/{id}',
        summary: 'Detail informasi Tenant',
        security: [['sanctum' => []]],
        tags: ['Tenants']
    )]
    #[OA\Parameter(name: 'id', in: 'path', required: true, description: 'ID Tenant', schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Detail tenant')]
    public function show($id)
    {
        $tenant = Tenant::find($id);
        if (!$tenant) {
            return response()->json(['success' => false, 'message' => 'Tenant tidak ditemukan'], 404);
        }

        return response()->json(['success' => true, 'data' => $tenant], 200);
    }

    #[OA\Put(
        path: '/api/tenants/{id}',
        summary: 'Update data Tenant',
        security: [['sanctum' => []]],
        tags: ['Tenants']
    )]
    #[OA\Parameter(name: 'id', in: 'path', required: true, description: 'ID Tenant', schema: new OA\Schema(type: 'integer'))]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'name', type: 'string', example: 'PT Teknologi Inovasi Terkini'),
                new OA\Property(property: 'status', type: 'string', example: 'suspended')
            ]
        )
    )]
    #[OA\Response(response: 200, description: 'Tenant berhasil diupdate')]
    public function update(Request $request, $id)
    {
        $tenant = Tenant::find($id);
        if (!$tenant) {
            return response()->json(['success' => false, 'message' => 'Tenant tidak ditemukan'], 404);
        }

        $validated = $request->validate([
            'name'   => 'sometimes|required|string|max:255',
            'status' => 'sometimes|required|string|in:active,inactive,suspended',
        ]);

        if (isset($validated['name'])) {
            $validated['slug'] = Str::slug($validated['name']) . '-' . uniqid();
        }

        $tenant->update($validated);

        return response()->json(['success' => true, 'data' => $tenant], 200);
    }

    #[OA\Delete(
        path: '/api/tenants/{id}',
        summary: 'Hapus Tenant',
        security: [['sanctum' => []]],
        tags: ['Tenants']
    )]
    #[OA\Parameter(name: 'id', in: 'path', required: true, description: 'ID Tenant', schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Tenant dihapus')]
    public function destroy($id)
    {
        $tenant = Tenant::find($id);
        if (!$tenant) {
            return response()->json(['success' => false, 'message' => 'Tenant tidak ditemukan'], 404);
        }

        $tenant->delete();

        return response()->json(['success' => true, 'message' => 'Tenant berhasil dihapus'], 200);
    }
}
