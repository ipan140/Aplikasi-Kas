<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cashbook;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class CashbookController extends Controller
{
    #[OA\Get(
        path: '/api/cashbooks',
        summary: 'Ambil daftar buku kas',
        security: [['sanctum' => []]],
        tags: ['Cashbooks']
    )]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function index(Request $request)
    {
        $cashbooks = Cashbook::where('tenant_id', $request->user()->tenant_id)
            ->with('branch')
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $cashbooks
        ], 200);
    }

    #[OA\Post(
        path: '/api/cashbooks',
        summary: 'Buat buku kas baru',
        security: [['sanctum' => []]],
        tags: ['Cashbooks']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['name', 'type', 'initial_balance'],
            properties: [
                new OA\Property(property: 'name', type: 'string', example: 'Kas Utama'),
                new OA\Property(property: 'type', type: 'string', example: 'cash'),
                new OA\Property(property: 'initial_balance', type: 'number', example: 5000000),
                new OA\Property(property: 'branch_id', type: 'integer', nullable: true, example: 1)
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Buku kas berhasil dibuat')]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|in:cash,bank',
            'initial_balance' => 'required|numeric|min:0',
            'branch_id' => 'nullable|integer|exists:branches,id'
        ]);

        $validated['tenant_id'] = $request->user()->tenant_id;
        $validated['balance'] = $validated['initial_balance']; // Set balance awal sama dengan initial

        $cashbook = Cashbook::create($validated);

        return response()->json([
            'success' => true,
            'data' => $cashbook
        ], 201);
    }
}
