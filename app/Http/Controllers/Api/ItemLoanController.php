<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ItemLoan;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class ItemLoanController extends Controller
{
    #[OA\Get(
        path: '/api/item-loans',
        summary: 'Ambil daftar peminjaman barang',
        security: [['sanctum' => []]],
        tags: ['Item Loans']
    )]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function index(Request $request)
    {
        $loans = ItemLoan::where('tenant_id', $request->user()->tenant_id)
            ->with(['inventoryItem', 'member'])
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $loans
        ], 200);
    }

    #[OA\Post(
        path: '/api/item-loans',
        summary: 'Catat peminjaman barang',
        security: [['sanctum' => []]],
        tags: ['Item Loans']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['inventory_item_id', 'member_id', 'loan_date', 'quantity'],
            properties: [
                new OA\Property(property: 'inventory_item_id', type: 'integer', example: 1),
                new OA\Property(property: 'member_id', type: 'integer', example: 2),
                new OA\Property(property: 'quantity', type: 'integer', example: 1),
                new OA\Property(property: 'loan_date', type: 'string', format: 'date', example: '2023-10-10'),
                new OA\Property(property: 'expected_return_date', type: 'string', format: 'date', example: '2023-10-12')
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Peminjaman berhasil dicatat')]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'inventory_item_id' => 'required|integer|exists:inventory_items,id',
            'member_id' => 'required|integer|exists:members,id',
            'quantity' => 'required|integer|min:1',
            'loan_date' => 'required|date',
            'expected_return_date' => 'nullable|date|after_or_equal:loan_date',
            'notes' => 'nullable|string'
        ]);

        $validated['tenant_id'] = $request->user()->tenant_id;
        $validated['status'] = 'borrowed';

        $loan = ItemLoan::create($validated);

        return response()->json([
            'success' => true,
            'data' => $loan
        ], 201);
    }
}
