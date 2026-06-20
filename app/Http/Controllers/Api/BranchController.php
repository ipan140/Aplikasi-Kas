<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class BranchController extends Controller
{
    #[OA\Get(path: '/api/branches', summary: 'Daftar Cabang', security: [['sanctum' => []]], tags: ['Branches'])]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function index(Request $request)
    {
        $branches = Branch::where('tenant_id', $request->user()->tenant_id)->get();
        return response()->json(['success' => true, 'data' => $branches], 200);
    }

    #[OA\Post(path: '/api/branches', summary: 'Buat Cabang Baru', security: [['sanctum' => []]], tags: ['Branches'])]
    #[OA\RequestBody(required: true, content: new OA\JsonContent(
        required: ['name', 'code'],
        properties: [
            new OA\Property(property: 'name', type: 'string', example: 'Cabang Jakarta Selatan'),
            new OA\Property(property: 'code', type: 'string', example: 'JKT-SEL'),
            new OA\Property(property: 'address', type: 'string', example: 'Jl. Sudirman No 10')
        ]
    ))]
    #[OA\Response(response: 201, description: 'Dibuat')]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50', // Bisa unik per tenant
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'is_active' => 'boolean'
        ]);

        // Pastikan kode cabang unik HANYA di dalam tenant yang sama
        $exists = Branch::where('tenant_id', $request->user()->tenant_id)
            ->where('code', $validated['code'])->exists();
        if ($exists) {
            return response()->json(['success' => false, 'message' => 'Kode cabang sudah digunakan.'], 422);
        }

        $validated['tenant_id'] = $request->user()->tenant_id;
        $branch = Branch::create($validated);

        return response()->json(['success' => true, 'data' => $branch], 201);
    }

    #[OA\Get(path: '/api/branches/{id}', summary: 'Detail Cabang', security: [['sanctum' => []]], tags: ['Branches'])]
    #[OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Detail')]
    public function show(Request $request, $id)
    {
        $branch = Branch::where('tenant_id', $request->user()->tenant_id)->find($id);
        if (!$branch) return response()->json(['success' => false, 'message' => 'Tidak ditemukan'], 404);

        return response()->json(['success' => true, 'data' => $branch], 200);
    }

    #[OA\Put(path: '/api/branches/{id}', summary: 'Update Cabang', security: [['sanctum' => []]], tags: ['Branches'])]
    #[OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\RequestBody(required: true, content: new OA\JsonContent(properties: [new OA\Property(property: 'is_active', type: 'boolean', example: false)]))]
    #[OA\Response(response: 200, description: 'Diupdate')]
    public function update(Request $request, $id)
    {
        $branch = Branch::where('tenant_id', $request->user()->tenant_id)->find($id);
        if (!$branch) return response()->json(['success' => false, 'message' => 'Tidak ditemukan'], 404);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'code' => 'sometimes|required|string|max:50',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'is_active' => 'boolean'
        ]);

        $branch->update($validated);

        return response()->json(['success' => true, 'data' => $branch], 200);
    }

    #[OA\Delete(path: '/api/branches/{id}', summary: 'Hapus Cabang', security: [['sanctum' => []]], tags: ['Branches'])]
    #[OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Dihapus')]
    public function destroy(Request $request, $id)
    {
        $branch = Branch::where('tenant_id', $request->user()->tenant_id)->find($id);
        if (!$branch) return response()->json(['success' => false, 'message' => 'Tidak ditemukan'], 404);

        $branch->delete();
        return response()->json(['success' => true, 'message' => 'Berhasil dihapus'], 200);
    }
}
