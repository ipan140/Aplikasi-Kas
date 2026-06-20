<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TenantUsage;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class TenantUsageController extends Controller
{
    #[OA\Get(path: '/api/tenant-usages', summary: 'Lihat Pemakaian Resource Tenant', security: [['sanctum' => []]], tags: ['Tenant Usages'])]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function index(Request $request)
    {
        // Biasanya sistem hanya mencatat 1 baris pemakaian per tenant, atau per bulan
        $usage = TenantUsage::where('tenant_id', $request->user()->tenant_id)->first();
        return response()->json(['success' => true, 'data' => $usage], 200);
    }

    // Fungsi store/update untuk Usage biasanya TIDAK dipanggil manual lewat API POST,
    // melainkan di-update otomatis oleh sistem (misal lewat Observer saat user baru ditambahkan).
}
