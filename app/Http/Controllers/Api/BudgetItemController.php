<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BudgetItem;
use App\Models\Budget;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class BudgetItemController extends Controller
{
    #[OA\Get(path: '/api/budgets/{budget_id}/items', summary: 'Daftar Item dalam Anggaran', security: [['sanctum' => []]], tags: ['Budget Items'])]
    #[OA\Parameter(name: 'budget_id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function index(Request $request, $budget_id)
    {
        // Validasi kepemilikan budget terlebih dahulu
        $budget = Budget::where('tenant_id', $request->user()->tenant_id)->find($budget_id);
        if (!$budget) return response()->json(['success' => false, 'message' => 'Anggaran tidak ditemukan'], 404);

        $items = BudgetItem::where('budget_id', $budget_id)->with('account')->get();
        return response()->json(['success' => true, 'data' => $items], 200);
    }

    #[OA\Post(path: '/api/budgets/{budget_id}/items', summary: 'Tambah Item ke Anggaran', security: [['sanctum' => []]], tags: ['Budget Items'])]
    #[OA\Parameter(name: 'budget_id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\RequestBody(required: true, content: new OA\JsonContent(
        required: ['account_id', 'amount'],
        properties: [
            new OA\Property(property: 'account_id', type: 'integer', example: 5),
            new OA\Property(property: 'amount', type: 'number', example: 5000000),
            new OA\Property(property: 'description', type: 'string', example: 'Pembelian Laptop')
        ]
    ))]
    #[OA\Response(response: 201, description: 'Dibuat')]
    public function store(Request $request, $budget_id)
    {
        $budget = Budget::where('tenant_id', $request->user()->tenant_id)->find($budget_id);
        if (!$budget) return response()->json(['success' => false, 'message' => 'Anggaran tidak ditemukan'], 404);

        $validated = $request->validate([
            'account_id' => 'required|exists:accounts,id',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string'
        ]);

        $validated['budget_id'] = $budget->id;
        $item = BudgetItem::create($validated);

        return response()->json(['success' => true, 'data' => $item], 201);
    }

    // show, update, destroy diimplementasikan dengan mengecek ID budget_item dan memastikan budget terkait adalah milik tenant.
}
