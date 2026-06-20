<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Bill;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class BillController extends Controller
{
    #[OA\Get(
        path: '/api/bills',
        summary: 'Ambil daftar tagihan',
        security: [['sanctum' => []]],
        tags: ['Bills']
    )]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function index(Request $request)
    {
        $bills = Bill::where('tenant_id', $request->user()->tenant_id)
            ->with('cashbook')
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $bills
        ], 200);
    }

    #[OA\Post(
        path: '/api/bills',
        summary: 'Buat tagihan baru',
        security: [['sanctum' => []]],
        tags: ['Bills']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['title', 'amount', 'due_date'],
            properties: [
                new OA\Property(property: 'title', type: 'string', example: 'Iuran Bulanan November'),
                new OA\Property(property: 'amount', type: 'number', example: 100000),
                new OA\Property(property: 'due_date', type: 'string', format: 'date', example: '2023-11-10'),
                new OA\Property(property: 'cashbook_id', type: 'integer', example: 1)
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Tagihan berhasil dibuat')]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'due_date' => 'required|date',
            'description' => 'nullable|string',
            'cashbook_id' => 'nullable|integer|exists:cashbooks,id'
        ]);

        $validated['tenant_id'] = $request->user()->tenant_id;
        $validated['status'] = 'active';

        $bill = Bill::create($validated);

        return response()->json([
            'success' => true,
            'data' => $bill
        ], 201);
    }
}
