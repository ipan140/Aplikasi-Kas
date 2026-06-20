<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Subscription;
use App\Models\TenantTrial;
use Symfony\Component\HttpFoundation\Response;

class CheckTenantSubscription
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $tenantId = $request->user()->tenant_id;

        // 1. Cek apakah ada masa trial yang masih aktif
        $activeTrial = TenantTrial::where('tenant_id', $tenantId)
            ->where('status', 'active')
            ->where('ended_at', '>', now())
            ->first();

        if ($activeTrial) {
            return $next($request);
        }

        // 2. Jika tidak ada trial, cek paket langganan berbayar (Subscription)
        $activeSubscription = Subscription::where('tenant_id', $tenantId)
            ->where('status', 'active')
            ->where('end_date', '>', now())
            ->first();

        if (!$activeSubscription) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak. Masa berlangganan organisasi Anda telah berakhir. Silakan perpanjang paket Anda.'
            ], 403);
        }

        // Jika aktif, simpan data package di request agar bisa dipakai di controller/middleware lain
        $request->attributes->add(['tenant_package_id' => $activeSubscription->package_id]);

        return $next($request);
    }
}
