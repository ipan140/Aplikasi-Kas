<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class PaymentVerificationController extends Controller
{
    #[OA\Post(
        path: '/api/payments/{payment_id}/verify',
        summary: 'Verifikasi status pembayaran',
        security: [['sanctum' => []]],
        tags: ['Payment Verifications']
    )]
    #[OA\Parameter(
        name: 'payment_id',
        in: 'path',
        required: true,
        schema: new OA\Schema(type: 'integer')
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['status'],
            properties: [
                new OA\Property(property: 'status', type: 'string', example: 'success'),
                new OA\Property(property: 'notes', type: 'string', example: 'Pembayaran valid dan sesuai tagihan')
            ]
        )
    )]
    #[OA\Response(response: 200, description: 'Pembayaran berhasil diverifikasi')]
    #[OA\Response(response: 404, description: 'Pembayaran tidak ditemukan')]
    public function store(Request $request, $payment_id)
    {
        $payment = Payment::where('tenant_id', $request->user()->tenant_id)
            ->find($payment_id);

        if (!$payment) {
            return response()->json([
                'success' => false,
                'message' => 'Data pembayaran tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'status' => 'required|string|in:success,failed,rejected',
            'notes' => 'nullable|string'
        ]);

        $payment->update([
            'status' => $validated['status'],
            'verified_by' => $request->user()->id,
            'verified_at' => now(),
            'notes' => $validated['notes'] ?? $payment->notes
        ]);

        // Disini idealnya dapat disematkan event untuk mengupdate status di entity 'payable_type' / 'payable_id' terkait.

        return response()->json([
            'success' => true,
            'message' => 'Pembayaran berhasil diverifikasi',
            'data' => $payment
        ], 200);
    }
}
