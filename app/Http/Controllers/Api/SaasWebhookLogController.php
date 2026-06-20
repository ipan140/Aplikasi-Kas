<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SaasWebhookLog;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class SaasWebhookLogController extends Controller
{
    #[OA\Get(path: '/api/saas-webhook-logs', summary: 'Daftar Log Webhook SaaS', security: [['sanctum' => []]], tags: ['Logs & Histories'])]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function index()
    {
        // Ini biasanya endpoint khusus Super Admin SaaS, bukan untuk Tenant.
        // Jika Anda punya middleware 'role:superadmin', pasang di rutenya.
        $logs = SaasWebhookLog::latest()->paginate(20);
        return response()->json(['success' => true, 'data' => $logs], 200);
    }

    #[OA\Post(path: '/api/saas-webhook-logs', summary: 'Terima Webhook dari Payment Gateway', tags: ['Webhooks'])]
    #[OA\Response(response: 200, description: 'Webhook diterima')]
    public function store(Request $request)
    {
        // Endpoint ini bersifat publik (tanpa token Sanctum), dipanggil oleh sistem Midtrans/Xendit/Stripe
        $payload = $request->all();

        // Simpan log mentah
        $log = SaasWebhookLog::create([
            'tenant_id' => $payload['tenant_id'] ?? null, // Tergantung metadata dari payment gateway
            'provider' => 'midtrans', // Contoh
            'event_type' => $payload['transaction_status'] ?? 'unknown',
            'payload' => json_encode($payload),
            'ip_address' => $request->ip()
        ]);

        // Proses logic pembayaran (misal update status subscription)
        // ...

        return response()->json(['success' => true, 'message' => 'Webhook processed'], 200);
    }
}
