<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Journal;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class JournalController extends Controller
{
    #[OA\Get(path: '/api/journals', summary: 'Daftar Jurnal Umum', security: [['sanctum' => []]], tags: ['Journals'])]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function index(Request $request)
    {
        $journals = Journal::where('tenant_id', $request->user()->tenant_id)
            ->with('details') // Relasi ke JournalDetail (Level 2)
            ->latest('date')
            ->get();
        return response()->json(['success' => true, 'data' => $journals], 200);
    }

    #[OA\Post(path: '/api/journals', summary: 'Buat Jurnal Umum', security: [['sanctum' => []]], tags: ['Journals'])]
    #[OA\RequestBody(required: true, content: new OA\JsonContent(
        required: ['journal_number', 'date', 'description'],
        properties: [new OA\Property(property: 'journal_number', type: 'string', example: 'JU-202606-001'), new OA\Property(property: 'date', type: 'string', format: 'date'), new OA\Property(property: 'description', type: 'string', example: 'Pencatatan depresiasi aset bulan Juni')]
    ))]
    #[OA\Response(response: 201, description: 'Jurnal dibuat')]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'journal_number' => 'required|string|max:50', // Sebaiknya auto-generate di backend, tapi jika dari FE juga bisa
            'date' => 'required|date',
            'description' => 'required|string',
            'reference_type' => 'nullable|string', // misal: 'asset_depreciation'
            'reference_id' => 'nullable|integer'
        ]);

        $validated['tenant_id'] = $request->user()->tenant_id;
        $journal = Journal::create($validated);

        return response()->json(['success' => true, 'data' => $journal], 201);
    }

    #[OA\Get(path: '/api/journals/{id}', summary: 'Detail Jurnal', security: [['sanctum' => []]], tags: ['Journals'])]
    #[OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Detail Jurnal')]
    public function show(Request $request, $id)
    {
        $journal = Journal::where('tenant_id', $request->user()->tenant_id)->with('details')->find($id);
        if (!$journal) return response()->json(['success' => false, 'message' => 'Tidak ditemukan'], 404);
        return response()->json(['success' => true, 'data' => $journal], 200);
    }

    // Update dan Destroy untuk Jurnal Akuntansi biasanya dibatasi jika periode sudah ditutup (ClosingPeriod).
    // Tapi secara basic CRUD polanya sama persis dengan yang lain.
}
