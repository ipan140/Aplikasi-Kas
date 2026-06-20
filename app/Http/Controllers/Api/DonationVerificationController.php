<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class DonationVerificationController extends Controller
{
    #[OA\Post(
        path: '/api/donations/{donation_id}/verify',
        summary: 'Verifikasi pembayaran donasi',
        security: [['sanctum' => []]],
        tags: ['Donation Verifications']
    )]
    #[OA\Parameter(
        name: 'donation_id',
        in: 'path',
        required: true,
        schema: new OA\Schema(type: 'integer')
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['status'],
            properties: [
                new OA\Property(property: 'status', type: 'string', example: 'verified'),
                new OA\Property(property: 'notes', type: 'string', example: 'Dana sudah masuk ke mutasi rekening')
            ]
        )
    )]
    #[OA\Response(response: 200, description: 'Donasi berhasil diverifikasi')]
    #[OA\Response(response: 404, description: 'Donasi tidak ditemukan')]
    public function store(Request $request, $donation_id)
    {
        $donation = Donation::where('tenant_id', $request->user()->tenant_id)
            ->find($donation_id);

        if (!$donation) {
            return response()->json([
                'success' => false,
                'message' => 'Data donasi tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'status' => 'required|string|in:verified,rejected',
            'notes' => 'nullable|string'
        ]);

        $donation->update([
            'status' => $validated['status'],
            'verified_by' => $request->user()->id,
            'verified_at' => now(),
            'notes' => $validated['notes'] ?? $donation->notes
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Verifikasi berhasil disimpan',
            'data' => $donation
        ], 200);
    }
}
