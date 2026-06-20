<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionHistory;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class SubscriptionHistoryController extends Controller
{
    #[OA\Get(path: '/api/subscriptions/{subscription_id}/histories', summary: 'Riwayat Log Langganan', security: [['sanctum' => []]], tags: ['Subscription Histories'])]
    #[OA\Parameter(name: 'subscription_id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function index(Request $request, $subscription_id)
    {
        $histories = SubscriptionHistory::whereHas('subscription', function($q) use ($request) {
            $q->where('tenant_id', $request->user()->tenant_id)
              ->where('id', $subscription_id);
        })->latest()->get();

        return response()->json(['success' => true, 'data' => $histories], 200);
    }

    // Sama seperti ActivityLog, histori langganan (upgrade, downgrade, expired) biasanya 
    // disimpan otomatis oleh sistem menggunakan Observer atau Event. Jadi tidak perlu endpoint POST manual.
}