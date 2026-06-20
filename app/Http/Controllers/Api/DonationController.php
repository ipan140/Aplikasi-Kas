<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class DonationController extends Controller
{
    #[OA\Get(
        path: '/api/donations',
        summary: 'Ambil daftar donasi masuk',
        security: [['sanctum' => []]],
        tags: ['Donations']
    )]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function index(Request $request)
    {
        $donations = Donation::where('tenant_id', $request->user()->tenant_id)
            ->with(['campaign', 'member', 'paymentChannel'])
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $donations
        ], 200);
    }

    #[OA\Post(
        path: '/api/donations',
        summary: 'Catat donasi baru',
        security: [['sanctum' => []]],
        tags: ['Donations']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['campaign_id', 'amount', 'donor_name', 'payment_channel_id'],
            properties: [
                new OA\Property(property: 'campaign_id', type: 'integer', example: 1),
                new OA\Property(property: 'member_id', type: 'integer', nullable: true, example: null),
                new OA\Property(property: 'donor_name', type: 'string', example: 'Hamba Allah'),
                new OA\Property(property: 'amount', type: 'number', example: 500000),
                new OA\Property(property: 'payment_channel_id', type: 'integer', example: 2)
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Donasi berhasil dicatat')]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'campaign_id' => 'required|integer|exists:donation_campaigns,id',
            'member_id' => 'nullable|integer|exists:members,id',
            'donor_name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:1',
            'payment_channel_id' => 'required|integer|exists:payment_channels,id',
            'notes' => 'nullable|string'
        ]);

        $validated['tenant_id'] = $request->user()->tenant_id;
        $validated['status'] = 'pending'; // Membutuhkan verifikasi

        $donation = Donation::create($validated);

        return response()->json([
            'success' => true,
            'data' => $donation
        ], 201);
    }
}
