<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BankReconciliation;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class BankReconciliationController extends Controller
{
    #[OA\Get(
        path: '/api/bank-reconciliations',
        summary: 'Ambil daftar rekonsiliasi bank',
        security: [['sanctum' => []]],
        tags: ['Bank Reconciliations']
    )]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function index(Request $request)
    {
        $reconciliations = BankReconciliation::where('tenant_id', $request->user()->tenant_id)
            ->with(['cashbook', 'reconciledBy'])
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $reconciliations
        ], 200);
    }

    #[OA\Post(
        path: '/api/bank-reconciliations',
        summary: 'Buat rekonsiliasi bank baru',
        security: [['sanctum' => []]],
        tags: ['Bank Reconciliations']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['cashbook_id', 'period_start', 'period_end', 'statement_balance'],
            properties: [
                new OA\Property(property: 'cashbook_id', type: 'integer', example: 1),
                new OA\Property(property: 'period_start', type: 'string', format: 'date', example: '2023-09-01'),
                new OA\Property(property: 'period_end', type: 'string', format: 'date', example: '2023-09-30'),
                new OA\Property(property: 'statement_balance', type: 'number', example: 50000000)
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Rekonsiliasi bank berhasil dibuat')]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'cashbook_id' => 'required|integer|exists:cashbooks,id',
            'period_start' => 'required|date',
            'period_end' => 'required|date|after_or_equal:period_start',
            'statement_balance' => 'required|numeric',
            'notes' => 'nullable|string'
        ]);

        $validated['tenant_id'] = $request->user()->tenant_id;
        $validated['reconciled_by'] = $request->user()->id;
        $validated['status'] = 'draft';

        $reconciliation = BankReconciliation::create($validated);

        return response()->json([
            'success' => true,
            'data' => $reconciliation
        ], 201);
    }
}
