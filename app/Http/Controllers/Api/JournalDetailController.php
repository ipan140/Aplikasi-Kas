<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\JournalDetail;
use App\Models\Journal;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class JournalDetailController extends Controller
{
    #[OA\Post(
        path: '/api/journals/{journal_id}/details',
        summary: 'Tambah Debit/Kredit ke Jurnal',
        security: [['sanctum' => []]],
        tags: ['Journal Details']
    )]
    #[OA\Parameter(
        name: 'journal_id',
        in: 'path',
        required: true,
        schema: new OA\Schema(type: 'integer')
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['account_id', 'debit', 'credit'],
            properties: [
                new OA\Property(
                    property: 'account_id',
                    type: 'integer',
                    example: 12
                ),
                new OA\Property(
                    property: 'debit',
                    type: 'number',
                    example: 1000000
                ),
                new OA\Property(
                    property: 'credit',
                    type: 'number',
                    example: 0
                )
            ]
        )
    )]
    #[OA\Response(
        response: 201,
        description: 'Detail jurnal berhasil ditambahkan'
    )]
    #[OA\Response(
        response: 404,
        description: 'Jurnal tidak ditemukan'
    )]
    #[OA\Response(
        response: 422,
        description: 'Validasi gagal'
    )]
    public function store(Request $request, $journal_id)
    {
        $journal = Journal::where('tenant_id', $request->user()->tenant_id)
            ->find($journal_id);

        if (!$journal) {
            return response()->json([
                'success' => false,
                'message' => 'Jurnal tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'account_id' => 'required|exists:accounts,id',
            'debit' => 'required|numeric|min:0',
            'credit' => 'required|numeric|min:0',
            'description' => 'nullable|string'
        ]);

        if ($validated['debit'] > 0 && $validated['credit'] > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Baris tidak boleh memiliki debit dan kredit sekaligus.'
            ], 422);
        }

        $validated['journal_id'] = $journal->id;

        $detail = JournalDetail::create($validated);

        return response()->json([
            'success' => true,
            'data' => $detail
        ], 201);
    }


    #[OA\Delete(
        path: '/api/journal-details/{id}',
        summary: 'Hapus baris jurnal',
        security: [['sanctum' => []]],
        tags: ['Journal Details']
    )]
    #[OA\Parameter(
        name: 'id',
        in: 'path',
        required: true,
        schema: new OA\Schema(type: 'integer')
    )]
    #[OA\Response(
        response: 200,
        description: 'Baris jurnal berhasil dihapus'
    )]
    #[OA\Response(
        response: 404,
        description: 'Data tidak ditemukan'
    )]
    public function destroy(Request $request, $id)
    {
        $detail = JournalDetail::with('journal')->find($id);

        if (!$detail || $detail->journal->tenant_id !== $request->user()->tenant_id) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ditemukan'
            ], 404);
        }

        $detail->delete();

        return response()->json([
            'success' => true,
            'message' => 'Baris dihapus'
        ], 200);
    }
}
