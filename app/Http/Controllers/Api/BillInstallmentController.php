<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BillInstallment;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class BillInstallmentController extends Controller
{
    #[OA\Get(
        path: '/api/bill-installments',
        summary: 'Ambil daftar cicilan tagihan',
        security: [['sanctum' => []]],
        tags: ['Bill Installments']
    )]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function index(Request $request)
    {
        $installments = BillInstallment::where('tenant_id', $request->user()->tenant_id)
            ->with(['billMember', 'receivedBy'])
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $installments
        ], 200);
    }

    #[OA\Post(
        path: '/api/bill-installments',
        summary: 'Bayar cicilan tagihan',
        security: [['sanctum' => []]],
        tags: ['Bill Installments']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['bill_member_id', 'amount', 'payment_date'],
            properties: [
                new OA\Property(property: 'bill_member_id', type: 'integer', example: 1),
                new OA\Property(property: 'amount', type: 'number', example: 50000),
                new OA\Property(property: 'payment_date', type: 'string', format: 'date', example: '2023-10-15')
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Cicilan berhasil dibayar')]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'bill_member_id' => 'required|integer|exists:bill_members,id',
            'amount' => 'required|numeric|min:1',
            'payment_date' => 'required|date'
        ]);

        $validated['tenant_id'] = $request->user()->tenant_id;
        $validated['received_by'] = $request->user()->id;

        $installment = BillInstallment::create($validated);

        // Disini idealnya Anda menambahkan logic untuk update sisa hutang dan status pada BillMember.

        return response()->json([
            'success' => true,
            'data' => $installment
        ], 201);
    }
}
