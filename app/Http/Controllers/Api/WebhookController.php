<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SaasWebhookLog;
use App\Models\Payment;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class WebhookController extends Controller
{
    #[OA\Post(
        path: '/api/webhooks/payment-gateway',
        summary: 'Endpoint untuk menerima callback dari Payment Gateway',
        tags: ['Webhooks']
    )]
    #[OA\Response(response: 200, description: 'Webhook diterima')]
    public function handlePaymentGateway(Request $request)
    {
        // 1. Catat raw payload ke database untuk keperluan audit/debugging
        $webhookLog = SaasWebhookLog::create([
            'provider' => 'midtrans', // atau xendit, dll (bisa dinamis)
            'event_type' => $request->input('transaction_status', 'unknown'),
            'payload' => $request->all(),
            'status' => 'pending',
            'received_at' => now()
        ]);

        // 2. Verifikasi Signature Key (Contoh implementasi Midtrans)
        // $signatureKey = hash('sha512', $request->order_id . $request->status_code . $request->gross_amount . config('midtrans.server_key'));
        // if ($signatureKey !== $request->signature_key) { return response()->json(['message' => 'Invalid Signature'], 403); }

        // 3. Proses update status pembayaran berdasarkan order_id
        $orderId = $request->input('order_id');
        $transactionStatus = $request->input('transaction_status');

        $payment = Payment::where('id', $orderId)->first(); // Asumsi order_id adalah payment_id

        if ($payment) {
            if (in_array($transactionStatus, ['capture', 'settlement'])) {
                $payment->update(['status' => 'success', 'verified_at' => now()]);
            } elseif (in_array($transactionStatus, ['deny', 'cancel', 'expire'])) {
                $payment->update(['status' => 'failed']);
            }

            // Tandai log berhasil diproses
            $webhookLog->update(['status' => 'processed']);
        } else {
            $webhookLog->update(['status' => 'failed', 'notes' => 'Payment ID tidak ditemukan']);
        }

        // Webhook dari payment gateway harus selalu di-return 200 OK agar tidak di-ping berulang kali.
        return response()->json(['message' => 'Webhook received and processed'], 200);
    }
}
