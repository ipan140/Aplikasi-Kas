<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class PaymentController extends Controller
{
    #[OA\Get(
        path: '/api/payments',
        summary: 'Ambil daftar pembayaran',
        security: [['sanctum' => []]],
        tags: ['Payments']
    )]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function index(Request $request)
    {
        $payments = Payment::where('tenant_id', $request->user()->tenant_id)
            ->with(['paymentChannel'])
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $payments
        ], 200);
    }

    #[OA\Post(
        path: '/api/payments',
        summary: 'Buat catatan pembayaran baru',
        security: [['sanctum' => []]],
        tags: ['Payments']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['payable_type', 'payable_id', 'amount', 'payment_channel_id'],
            properties: [
                new OA\Property(property: 'payable_type', type: 'string', example: 'App\\Models\\BillMember'),
                new OA\Property(property: 'payable_id', type: 'integer', example: 1),
                new OA\Property(property: 'amount', type: 'number', example: 150000),
                new OA\Property(property: 'payment_channel_id', type: 'integer', example: 3),
                new OA\Property(property: 'proof_of_payment', type: 'string', example: 'receipt_123.jpg')
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Pembayaran berhasil dikirim')]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'payable_type' => 'required|string',
            'payable_id' => 'required|integer',
            'amount' => 'required|numeric|min:1',
            'payment_channel_id' => 'required|integer|exists:payment_channels,id',
            'proof_of_payment' => 'nullable|string'
        ]);

        $validated['tenant_id'] = $request->user()->tenant_id;
        $validated['status'] = 'pending'; // Butuh diverifikasi

        $payment = Payment::create($validated);

        return response()->json([
            'success' => true,
            'data' => $payment
        ], 201);
    }
}
