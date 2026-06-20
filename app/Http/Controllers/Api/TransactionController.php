<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class TransactionController extends Controller
{
    #[OA\Get(
        path: '/api/transactions',
        summary: 'Ambil daftar transaksi',
        security: [['sanctum' => []]],
        tags: ['Transactions']
    )]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function index(Request $request)
    {
        $transactions = Transaction::where('tenant_id', $request->user()->tenant_id)
            ->with(['cashbook', 'category', 'user'])
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $transactions
        ], 200);
    }

    #[OA\Post(
        path: '/api/transactions',
        summary: 'Buat transaksi baru',
        security: [['sanctum' => []]],
        tags: ['Transactions']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['cashbook_id', 'type', 'amount', 'date'],
            properties: [
                new OA\Property(property: 'cashbook_id', type: 'integer', example: 1),
                new OA\Property(property: 'category_id', type: 'integer', example: 3),
                new OA\Property(property: 'type', type: 'string', example: 'expense'),
                new OA\Property(property: 'amount', type: 'number', example: 500000),
                new OA\Property(property: 'date', type: 'string', format: 'date', example: '2023-10-01'),
                new OA\Property(property: 'description', type: 'string', example: 'Beli ATK')
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Transaksi berhasil dicatat')]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'cashbook_id' => 'required|integer|exists:cashbooks,id',
            'category_id' => 'nullable|integer|exists:transaction_categories,id',
            'type' => 'required|string|in:income,expense',
            'amount' => 'required|numeric|min:1',
            'date' => 'required|date',
            'description' => 'nullable|string'
        ]);

        $validated['tenant_id'] = $request->user()->tenant_id;
        $validated['user_id'] = $request->user()->id;

        $transaction = Transaction::create($validated);

        return response()->json([
            'success' => true,
            'data' => $transaction
        ], 201);
    }
}
