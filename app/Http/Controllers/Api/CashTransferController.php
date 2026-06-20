<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CashTransfer;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class CashTransferController extends Controller
{
    #[OA\Get(
        path: '/api/cash-transfers',
        summary: 'Ambil daftar transfer kas',
        security: [['sanctum' => []]],
        tags: ['Cash Transfers']
    )]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function index(Request $request)
    {
        $transfers = CashTransfer::where('tenant_id', $request->user()->tenant_id)
            ->with(['fromCashbook', 'toCashbook'])
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $transfers
        ], 200);
    }

    #[OA\Post(
        path: '/api/cash-transfers',
        summary: 'Buat transfer kas baru',
        security: [['sanctum' => []]],
        tags: ['Cash Transfers']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['from_cashbook_id', 'to_cashbook_id', 'amount', 'date'],
            properties: [
                new OA\Property(property: 'from_cashbook_id', type: 'integer', example: 1),
                new OA\Property(property: 'to_cashbook_id', type: 'integer', example: 2),
                new OA\Property(property: 'amount', type: 'number', example: 1000000),
                new OA\Property(property: 'date', type: 'string', format: 'date', example: '2023-10-01'),
                new OA\Property(property: 'description', type: 'string', example: 'Setor tunai ke bank')
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Transfer kas berhasil dicatat')]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'from_cashbook_id' => 'required|integer|exists:cashbooks,id',
            'to_cashbook_id' => 'required|integer|exists:cashbooks,id|different:from_cashbook_id',
            'amount' => 'required|numeric|min:1',
            'date' => 'required|date',
            'description' => 'nullable|string'
        ]);

        $validated['tenant_id'] = $request->user()->tenant_id;
        $validated['user_id'] = $request->user()->id;

        $transfer = CashTransfer::create($validated);

        return response()->json([
            'success' => true,
            'data' => $transfer
        ], 201);
    }
}
