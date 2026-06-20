<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SupportTicket;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class SupportTicketController extends Controller
{
    #[OA\Get(path: '/api/support-tickets', summary: 'Daftar Tiket Bantuan', security: [['sanctum' => []]], tags: ['Support Tickets'])]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function index(Request $request)
    {
        $tickets = SupportTicket::where('tenant_id', $request->user()->tenant_id)
            ->with('user') // Relasi ke pembuat tiket
            ->latest()
            ->get();
        return response()->json(['success' => true, 'data' => $tickets], 200);
    }

    #[OA\Post(path: '/api/support-tickets', summary: 'Buat Tiket Bantuan Baru', security: [['sanctum' => []]], tags: ['Support Tickets'])]
    #[OA\RequestBody(required: true, content: new OA\JsonContent(
        required: ['subject', 'message', 'priority'],
        properties: [new OA\Property(property: 'subject', type: 'string', example: 'Error Cetak Laporan'), new OA\Property(property: 'message', type: 'string', example: 'Tombol cetak PDF tidak berfungsi'), new OA\Property(property: 'priority', type: 'string', example: 'high')]
    ))]
    #[OA\Response(response: 201, description: 'Tiket dibuat')]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'priority' => 'required|in:low,medium,high,critical'
        ]);

        $validated['tenant_id'] = $request->user()->tenant_id;
        $validated['user_id'] = $request->user()->id; // otomatis set siapa yg buat
        $validated['status'] = 'open';

        $ticket = SupportTicket::create($validated);

        return response()->json(['success' => true, 'data' => $ticket], 201);
    }

    #[OA\Get(path: '/api/support-tickets/{id}', summary: 'Detail Tiket', security: [['sanctum' => []]], tags: ['Support Tickets'])]
    #[OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Detail tiket')]
    public function show(Request $request, $id)
    {
        $ticket = SupportTicket::where('tenant_id', $request->user()->tenant_id)->find($id);
        if (!$ticket) return response()->json(['success' => false, 'message' => 'Tidak ditemukan'], 404);
        return response()->json(['success' => true, 'data' => $ticket], 200);
    }

    #[OA\Put(path: '/api/support-tickets/{id}', summary: 'Update Status Tiket', security: [['sanctum' => []]], tags: ['Support Tickets'])]
    #[OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\RequestBody(required: true, content: new OA\JsonContent(properties: [new OA\Property(property: 'status', type: 'string', example: 'resolved')]))]
    #[OA\Response(response: 200, description: 'Status diupdate')]
    public function update(Request $request, $id)
    {
        $ticket = SupportTicket::where('tenant_id', $request->user()->tenant_id)->find($id);
        if (!$ticket) return response()->json(['success' => false, 'message' => 'Tidak ditemukan'], 404);

        $validated = $request->validate([
            'status' => 'sometimes|required|in:open,in_progress,resolved,closed'
        ]);
        $ticket->update($validated);

        return response()->json(['success' => true, 'data' => $ticket], 200);
    }

    // Fungsi Destroy biasanya tidak diizinkan untuk Support Ticket sebagai riwayat, 
    // namun bisa ditambahkan jika sesuai bussiness logic Anda.
}
