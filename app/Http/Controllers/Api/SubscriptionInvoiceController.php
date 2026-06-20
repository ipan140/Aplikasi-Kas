<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionInvoice;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class SubscriptionInvoiceController extends Controller
{
    #[OA\Get(
        path: '/api/subscription-invoices',
        summary: 'Daftar Tagihan SaaS Tenant',
        security: [['sanctum' => []]],
        tags: ['Subscription Invoices']
    )]
    #[OA\Response(
        response: 200,
        description: 'Berhasil'
    )]
    public function index(Request $request)
    {
        $invoices = SubscriptionInvoice::whereHas('subscription', function ($q) use ($request) {
            $q->where('tenant_id', $request->user()->tenant_id);
        })
            ->with('subscription.package')
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $invoices
        ], 200);
    }


    #[OA\Get(
        path: '/api/subscription-invoices/{id}',
        summary: 'Detail Tagihan SaaS',
        security: [['sanctum' => []]],
        tags: ['Subscription Invoices']
    )]
    #[OA\Parameter(
        name: 'id',
        in: 'path',
        required: true,
        schema: new OA\Schema(type: 'integer')
    )]
    #[OA\Response(
        response: 200,
        description: 'Berhasil'
    )]
    #[OA\Response(
        response: 404,
        description: 'Tagihan tidak ditemukan'
    )]
    public function show(Request $request, $id)
    {
        $invoice = SubscriptionInvoice::with('subscription.package')->find($id);

        // Proteksi agar tenant tidak bisa melihat invoice tenant lain
        if (!$invoice || $invoice->subscription->tenant_id !== $request->user()->tenant_id) {
            return response()->json([
                'success' => false,
                'message' => 'Tagihan tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $invoice
        ], 200);
    }

    // Biasanya endpoint POST /store tidak dipanggil manual,
    // melainkan digenerate otomatis oleh Cron Job/Sistem Billing
    // ketika langganan hampir habis.
}
