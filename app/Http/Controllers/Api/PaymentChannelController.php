<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PaymentChannel;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class PaymentChannelController extends Controller
{
    #[OA\Get(
        path: '/api/payment-channels',
        summary: 'Ambil daftar channel pembayaran',
        security: [['sanctum' => []]],
        tags: ['Payment Channels']
    )]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function index(Request $request)
    {
        $channels = PaymentChannel::where('tenant_id', $request->user()->tenant_id)
            ->with('cashbook')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $channels
        ], 200);
    }

    #[OA\Post(
        path: '/api/payment-channels',
        summary: 'Tambah channel pembayaran',
        security: [['sanctum' => []]],
        tags: ['Payment Channels']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['name', 'type', 'account_number', 'cashbook_id'],
            properties: [
                new OA\Property(property: 'name', type: 'string', example: 'Bank BCA'),
                new OA\Property(property: 'type', type: 'string', example: 'bank_transfer'),
                new OA\Property(property: 'account_number', type: 'string', example: '1234567890'),
                new OA\Property(property: 'account_name', type: 'string', example: 'Organisasi Kita'),
                new OA\Property(property: 'cashbook_id', type: 'integer', example: 2)
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Channel berhasil ditambahkan')]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string',
            'account_number' => 'required|string',
            'account_name' => 'nullable|string',
            'cashbook_id' => 'required|integer|exists:cashbooks,id',
            'is_active' => 'boolean'
        ]);

        $validated['tenant_id'] = $request->user()->tenant_id;

        $channel = PaymentChannel::create($validated);

        return response()->json([
            'success' => true,
            'data' => $channel
        ], 201);
    }
}
