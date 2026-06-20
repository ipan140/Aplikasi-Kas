<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DonationCampaign;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class DonationCampaignController extends Controller
{
    #[OA\Get(
        path: '/api/donation-campaigns',
        summary: 'Ambil daftar kampanye donasi',
        security: [['sanctum' => []]],
        tags: ['Donation Campaigns']
    )]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function index(Request $request)
    {
        $campaigns = DonationCampaign::where('tenant_id', $request->user()->tenant_id)
            ->with('cashbook')
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $campaigns
        ], 200);
    }

    #[OA\Post(
        path: '/api/donation-campaigns',
        summary: 'Buat kampanye donasi baru',
        security: [['sanctum' => []]],
        tags: ['Donation Campaigns']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['title', 'target_amount'],
            properties: [
                new OA\Property(property: 'title', type: 'string', example: 'Bantuan Bencana Alam'),
                new OA\Property(property: 'target_amount', type: 'number', example: 50000000),
                new OA\Property(property: 'start_date', type: 'string', format: 'date', example: '2023-10-01'),
                new OA\Property(property: 'end_date', type: 'string', format: 'date', example: '2023-10-31'),
                new OA\Property(property: 'cashbook_id', type: 'integer', example: 1)
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Kampanye donasi berhasil dibuat')]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'target_amount' => 'required|numeric|min:0',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'cashbook_id' => 'nullable|integer|exists:cashbooks,id'
        ]);

        $validated['tenant_id'] = $request->user()->tenant_id;
        $validated['status'] = 'active';

        $campaign = DonationCampaign::create($validated);

        return response()->json([
            'success' => true,
            'data' => $campaign
        ], 201);
    }
}
