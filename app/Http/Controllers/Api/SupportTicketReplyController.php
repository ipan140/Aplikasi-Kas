<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SupportTicketReply;
use App\Models\SupportTicket;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class SupportTicketReplyController extends Controller
{
    #[OA\Get(
        path: '/api/support-tickets/{ticket_id}/replies',
        summary: 'Ambil semua balasan tiket',
        security: [['sanctum' => []]],
        tags: ['Support Ticket Replies']
    )]
    #[OA\Parameter(
        name: 'ticket_id',
        in: 'path',
        required: true,
        schema: new OA\Schema(type: 'integer')
    )]
    #[OA\Response(
        response: 200,
        description: 'Berhasil'
    )]
    #[OA\Response(
        response: 404,
        description: 'Tiket tidak ditemukan'
    )]
    public function index(Request $request, $ticket_id)
    {
        $ticket = SupportTicket::where(
            'tenant_id',
            $request->user()->tenant_id
        )->find($ticket_id);

        if (!$ticket) {
            return response()->json([
                'success' => false,
                'message' => 'Tiket tidak ditemukan'
            ], 404);
        }

        $replies = SupportTicketReply::where('ticket_id', $ticket_id)
            ->with('user')
            ->oldest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $replies
        ], 200);
    }


    #[OA\Post(
        path: '/api/support-tickets/{ticket_id}/replies',
        summary: 'Balas Tiket',
        security: [['sanctum' => []]],
        tags: ['Support Ticket Replies']
    )]
    #[OA\Parameter(
        name: 'ticket_id',
        in: 'path',
        required: true,
        schema: new OA\Schema(type: 'integer')
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['message'],
            properties: [
                new OA\Property(
                    property: 'message',
                    type: 'string',
                    example: 'Kami sedang mengecek kendala ini.'
                )
            ]
        )
    )]
    #[OA\Response(
        response: 201,
        description: 'Balasan berhasil ditambahkan'
    )]
    #[OA\Response(
        response: 404,
        description: 'Tiket tidak ditemukan'
    )]
    #[OA\Response(
        response: 422,
        description: 'Validasi gagal'
    )]
    public function store(Request $request, $ticket_id)
    {
        $ticket = SupportTicket::where(
            'tenant_id',
            $request->user()->tenant_id
        )->find($ticket_id);

        if (!$ticket) {
            return response()->json([
                'success' => false,
                'message' => 'Tiket tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'message' => 'required|string',
            'attachment' => 'nullable|string'
        ]);

        $validated['ticket_id'] = $ticket->id;
        $validated['user_id'] = $request->user()->id;

        $reply = SupportTicketReply::create($validated);

        return response()->json([
            'success' => true,
            'data' => $reply
        ], 201);
    }
}
