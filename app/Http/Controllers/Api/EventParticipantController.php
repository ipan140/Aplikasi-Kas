<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\EventParticipant;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class EventParticipantController extends Controller
{
    #[OA\Get(
        path: '/api/event-participants',
        summary: 'Ambil daftar peserta event',
        security: [['sanctum' => []]],
        tags: ['Event Participants']
    )]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function index(Request $request)
    {
        $participants = EventParticipant::where('tenant_id', $request->user()->tenant_id)
            ->with(['event', 'member'])
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $participants
        ], 200);
    }

    #[OA\Post(
        path: '/api/event-participants',
        summary: 'Daftarkan peserta ke event',
        security: [['sanctum' => []]],
        tags: ['Event Participants']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['event_id', 'member_id'],
            properties: [
                new OA\Property(property: 'event_id', type: 'integer', example: 1),
                new OA\Property(property: 'member_id', type: 'integer', example: 3),
                new OA\Property(property: 'role', type: 'string', example: 'attendee')
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Peserta berhasil didaftarkan')]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'event_id' => 'required|integer|exists:events,id',
            'member_id' => 'required|integer|exists:members,id',
            'role' => 'nullable|string'
        ]);

        $validated['tenant_id'] = $request->user()->tenant_id;
        $validated['status'] = 'registered';

        $participant = EventParticipant::create($validated);

        return response()->json([
            'success' => true,
            'data' => $participant
        ], 201);
    }
}
