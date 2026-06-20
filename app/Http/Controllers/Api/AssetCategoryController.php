<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AssetCategory; // Ganti dengan InventoryCategory untuk file satunya
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class AssetCategoryController extends Controller
{
    #[OA\Get(path: '/api/asset-categories', summary: 'Daftar Kategori Aset', security: [['sanctum' => []]], tags: ['Asset Categories'])]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function index(Request $request)
    {
        $categories = AssetCategory::where('tenant_id', $request->user()->tenant_id)->get();
        return response()->json(['success' => true, 'data' => $categories], 200);
    }

    #[OA\Post(path: '/api/asset-categories', summary: 'Buat Kategori Aset', security: [['sanctum' => []]], tags: ['Asset Categories'])]
    #[OA\RequestBody(required: true, content: new OA\JsonContent(
        required: ['name'],
        properties: [new OA\Property(property: 'name', type: 'string', example: 'Elektronik')]
    ))]
    #[OA\Response(response: 201, description: 'Dibuat')]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);
        $validated['tenant_id'] = $request->user()->tenant_id;
        $category = AssetCategory::create($validated);

        return response()->json(['success' => true, 'data' => $category], 201);
    }

    #[OA\Get(path: '/api/asset-categories/{id}', summary: 'Detail Kategori Aset', security: [['sanctum' => []]], tags: ['Asset Categories'])]
    #[OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Detail')]
    public function show(Request $request, $id)
    {
        $category = AssetCategory::where('tenant_id', $request->user()->tenant_id)->find($id);
        if (!$category) return response()->json(['success' => false, 'message' => 'Tidak ditemukan'], 404);
        return response()->json(['success' => true, 'data' => $category], 200);
    }

    #[OA\Put(path: '/api/asset-categories/{id}', summary: 'Update Kategori Aset', security: [['sanctum' => []]], tags: ['Asset Categories'])]
    #[OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\RequestBody(required: true, content: new OA\JsonContent(properties: [new OA\Property(property: 'name', type: 'string', example: 'Kendaraan')]))]
    #[OA\Response(response: 200, description: 'Diupdate')]
    public function update(Request $request, $id)
    {
        $category = AssetCategory::where('tenant_id', $request->user()->tenant_id)->find($id);
        if (!$category) return response()->json(['success' => false, 'message' => 'Tidak ditemukan'], 404);

        $validated = $request->validate(['name' => 'sometimes|required|string|max:255', 'description' => 'nullable|string']);
        $category->update($validated);

        return response()->json(['success' => true, 'data' => $category], 200);
    }

    #[OA\Delete(path: '/api/asset-categories/{id}', summary: 'Hapus Kategori', security: [['sanctum' => []]], tags: ['Asset Categories'])]
    #[OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Dihapus')]
    public function destroy(Request $request, $id)
    {
        $category = AssetCategory::where('tenant_id', $request->user()->tenant_id)->find($id);
        if (!$category) return response()->json(['success' => false, 'message' => 'Tidak ditemukan'], 404);
        $category->delete();
        return response()->json(['success' => true, 'message' => 'Berhasil dihapus'], 200);
    }
}
