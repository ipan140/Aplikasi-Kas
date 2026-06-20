<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\InventoryCategory;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class InventoryCategoryController extends Controller
{
    #[OA\Get(path: '/api/inventory-categories', summary: 'Daftar Kategori Inventaris', security: [['sanctum' => []]], tags: ['Inventory Categories'])]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function index(Request $request)
    {
        $categories = InventoryCategory::where('tenant_id', $request->user()->tenant_id)->get();
        return response()->json(['success' => true, 'data' => $categories], 200);
    }

    #[OA\Post(path: '/api/inventory-categories', summary: 'Buat Kategori Inventaris', security: [['sanctum' => []]], tags: ['Inventory Categories'])]
    #[OA\RequestBody(required: true, content: new OA\JsonContent(
        required: ['name'],
        properties: [new OA\Property(property: 'name', type: 'string', example: 'Alat Tulis Kantor')]
    ))]
    #[OA\Response(response: 201, description: 'Dibuat')]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);
        $validated['tenant_id'] = $request->user()->tenant_id;
        $category = InventoryCategory::create($validated);

        return response()->json(['success' => true, 'data' => $category], 201);
    }

    #[OA\Get(path: '/api/inventory-categories/{id}', summary: 'Detail Kategori', security: [['sanctum' => []]], tags: ['Inventory Categories'])]
    #[OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Detail')]
    public function show(Request $request, $id)
    {
        $category = InventoryCategory::where('tenant_id', $request->user()->tenant_id)->find($id);
        if (!$category) return response()->json(['success' => false, 'message' => 'Tidak ditemukan'], 404);
        return response()->json(['success' => true, 'data' => $category], 200);
    }

    #[OA\Put(path: '/api/inventory-categories/{id}', summary: 'Update Kategori', security: [['sanctum' => []]], tags: ['Inventory Categories'])]
    #[OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\RequestBody(required: true, content: new OA\JsonContent(properties: [new OA\Property(property: 'name', type: 'string', example: 'Perlengkapan IT')]))]
    #[OA\Response(response: 200, description: 'Diupdate')]
    public function update(Request $request, $id)
    {
        $category = InventoryCategory::where('tenant_id', $request->user()->tenant_id)->find($id);
        if (!$category) return response()->json(['success' => false, 'message' => 'Tidak ditemukan'], 404);

        $validated = $request->validate(['name' => 'sometimes|required|string|max:255', 'description' => 'nullable|string']);
        $category->update($validated);

        return response()->json(['success' => true, 'data' => $category], 200);
    }

    #[OA\Delete(path: '/api/inventory-categories/{id}', summary: 'Hapus Kategori', security: [['sanctum' => []]], tags: ['Inventory Categories'])]
    #[OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Dihapus')]
    public function destroy(Request $request, $id)
    {
        $category = InventoryCategory::where('tenant_id', $request->user()->tenant_id)->find($id);
        if (!$category) return response()->json(['success' => false, 'message' => 'Tidak ditemukan'], 404);
        $category->delete();
        return response()->json(['success' => true, 'message' => 'Berhasil dihapus'], 200);
    }
}
