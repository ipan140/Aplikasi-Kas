<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\EventBudget;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class EventBudgetController extends Controller
{
    #[OA\Get(
        path: '/api/event-budgets',
        summary: 'Ambil daftar anggaran event',
        security: [['sanctum' => []]],
        tags: ['Event Budgets']
    )]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function index(Request $request)
    {
        $budgets = EventBudget::where('tenant_id', $request->user()->tenant_id)
            ->with('event')
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $budgets
        ], 200);
    }

    #[OA\Post(
        path: '/api/event-budgets',
        summary: 'Buat rencana anggaran event',
        security: [['sanctum' => []]],
        tags: ['Event Budgets']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['event_id', 'description', 'amount', 'type'],
            properties: [
                new OA\Property(property: 'event_id', type: 'integer', example: 1),
                new OA\Property(property: 'description', type: 'string', example: 'Sewa Gedung'),
                new OA\Property(property: 'amount', type: 'number', example: 5000000),
                new OA\Property(property: 'type', type: 'string', example: 'expense')
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Anggaran berhasil dicatat')]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'event_id' => 'required|integer|exists:events,id',
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'type' => 'required|string|in:income,expense'
        ]);

        $validated['tenant_id'] = $request->user()->tenant_id;

        $budget = EventBudget::create($validated);

        return response()->json([
            'success' => true,
            'data' => $budget
        ], 201);
    }
}
