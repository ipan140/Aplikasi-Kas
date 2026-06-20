<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ClosingPeriod;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class ClosingPeriodController extends Controller
{
    #[OA\Get(path: '/api/closing-periods', summary: 'Daftar Periode Tutup Buku', security: [['sanctum' => []]], tags: ['Closing Periods'])]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function index(Request $request)
    {
        $periods = ClosingPeriod::where('tenant_id', $request->user()->tenant_id)
            ->with('closedBy') // relasi ke tabel user (siapa yang menutup)
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();

        return response()->json(['success' => true, 'data' => $periods], 200);
    }

    #[OA\Post(path: '/api/closing-periods', summary: 'Lakukan Tutup Buku', security: [['sanctum' => []]], tags: ['Closing Periods'])]
    #[OA\RequestBody(required: true, content: new OA\JsonContent(
        required: ['month', 'year', 'closing_date'],
        properties: [new OA\Property(property: 'month', type: 'integer', example: 12), new OA\Property(property: 'year', type: 'integer', example: 2026), new OA\Property(property: 'closing_date', type: 'string', format: 'date')]
    ))]
    #[OA\Response(response: 201, description: 'Periode Ditutup')]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2000',
            'closing_date' => 'required|date',
            'remarks' => 'nullable|string'
        ]);

        $validated['tenant_id'] = $request->user()->tenant_id;
        $validated['closed_by'] = $request->user()->id; // otomatis catat user yg menutup
        $validated['status'] = 'closed';

        // Cek apakah bulan ini sudah ditutup sebelumnya
        $exists = ClosingPeriod::where('tenant_id', $validated['tenant_id'])
            ->where('month', $validated['month'])
            ->where('year', $validated['year'])
            ->exists();

        if ($exists) {
            return response()->json(['success' => false, 'message' => 'Bulan dan tahun ini sudah ditutup sebelumnya.'], 422);
        }

        $period = ClosingPeriod::create($validated);

        return response()->json(['success' => true, 'data' => $period], 201);
    }
}
