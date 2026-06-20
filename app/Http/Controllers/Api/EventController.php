<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class EventController extends Controller
{
    #[OA\Get(
        path: '/api/events',
        summary: 'Ambil daftar kegiatan/event',
        security: [['sanctum' => []]],
        tags: ['Events']
    )]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function index(Request $request)
    {
        $events = Event::where('tenant_id', $request->user()->tenant_id)
            ->with(['branch', 'cashbook'])
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $events
        ], 200);
    }

    #[OA\Post(
        path: '/api/events',
        summary: 'Buat kegiatan/event baru',
        security: [['sanctum' => []]],
        tags: ['Events']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['name', 'start_date'],
            properties: [
                new OA\Property(property: 'name', type: 'string', example: 'Seminar Keuangan'),
                new OA\Property(property: 'start_date', type: 'string', format: 'date-time', example: '2023-11-01 09:00:00'),
                new OA\Property(property: 'end_date', type: 'string', format: 'date-time', example: '2023-11-01 15:00:00'),
                new OA\Property(property: 'location', type: 'string', example: 'Aula Utama'),
                new OA\Property(property: 'branch_id', type: 'integer', example: 1)
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Event berhasil ditambahkan')]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'location' => 'nullable|string',
            'branch_id' => 'nullable|integer|exists:branches,id',
            'cashbook_id' => 'nullable|integer|exists:cashbooks,id'
        ]);

        $validated['tenant_id'] = $request->user()->tenant_id;
        $validated['status'] = 'draft';

        $event = Event::create($validated);

        return response()->json([
            'success' => true,
            'data' => $event
        ], 201);
    }
}
