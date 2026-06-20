<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Budget;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class BudgetController extends Controller
{
    #[OA\Get(path: '/api/budgets', summary: 'Daftar Anggaran', security: [['sanctum' => []]], tags: ['Budgets'])]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function index(Request $request)
    {
        $budgets = Budget::where('tenant_id', $request->user()->tenant_id)->get();
        return response()->json(['success' => true, 'data' => $budgets], 200);
    }

    #[OA\Post(path: '/api/budgets', summary: 'Buat Anggaran', security: [['sanctum' => []]], tags: ['Budgets'])]
    #[OA\RequestBody(required: true, content: new OA\JsonContent(
        required: ['name', 'amount', 'start_date', 'end_date'],
        properties: [new OA\Property(property: 'name', type: 'string', example: 'Anggaran IT 2026'), new OA\Property(property: 'amount', type: 'number', example: 50000000), new OA\Property(property: 'start_date', type: 'string', format: 'date'), new OA\Property(property: 'end_date', type: 'string', format: 'date')]
    ))]
    #[OA\Response(response: 201, description: 'Anggaran dibuat')]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'description' => 'nullable|string'
        ]);
        $validated['tenant_id'] = $request->user()->tenant_id;
        $budget = Budget::create($validated);

        return response()->json(['success' => true, 'data' => $budget], 201);
    }

    #[OA\Get(path: '/api/budgets/{id}', summary: 'Detail Anggaran', security: [['sanctum' => []]], tags: ['Budgets'])]
    #[OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Detail anggaran')]
    public function show(Request $request, $id)
    {
        $budget = Budget::where('tenant_id', $request->user()->tenant_id)->find($id);
        if (!$budget) return response()->json(['success' => false, 'message' => 'Tidak ditemukan'], 404);
        return response()->json(['success' => true, 'data' => $budget], 200);
    }

    #[OA\Put(path: '/api/budgets/{id}', summary: 'Update Anggaran', security: [['sanctum' => []]], tags: ['Budgets'])]
    #[OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\RequestBody(required: true, content: new OA\JsonContent(properties: [new OA\Property(property: 'amount', type: 'number', example: 60000000)]))]
    #[OA\Response(response: 200, description: 'Diupdate')]
    public function update(Request $request, $id)
    {
        $budget = Budget::where('tenant_id', $request->user()->tenant_id)->find($id);
        if (!$budget) return response()->json(['success' => false, 'message' => 'Tidak ditemukan'], 404);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'amount' => 'sometimes|required|numeric|min:0',
            'start_date' => 'sometimes|required|date',
            'end_date' => 'sometimes|required|date|after_or_equal:start_date',
            'description' => 'nullable|string'
        ]);
        $budget->update($validated);

        return response()->json(['success' => true, 'data' => $budget], 200);
    }

    #[OA\Delete(path: '/api/budgets/{id}', summary: 'Hapus Anggaran', security: [['sanctum' => []]], tags: ['Budgets'])]
    #[OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Dihapus')]
    public function destroy(Request $request, $id)
    {
        $budget = Budget::where('tenant_id', $request->user()->tenant_id)->find($id);
        if (!$budget) return response()->json(['success' => false, 'message' => 'Tidak ditemukan'], 404);
        $budget->delete();
        return response()->json(['success' => true, 'message' => 'Berhasil dihapus'], 200);
    }
}
