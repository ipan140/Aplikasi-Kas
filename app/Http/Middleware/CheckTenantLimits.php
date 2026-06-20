<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Package;
use App\Models\Subscription;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class CheckTenantLimits
{
    /**
     * Handle an incoming request.
     * $limitType contoh: 'users', 'cashbooks', 'transactions', 'members', 'branches'
     */
    public function handle(Request $request, Closure $next, $limitType): Response
    {
        $tenantId = $request->user()->tenant_id;

        // Ambil paket yang sedang aktif dari tenant ini
        $subscription = Subscription::where('tenant_id', $tenantId)
            ->where('status', 'active')
            ->first();

        if (!$subscription) {
            return response()->json(['success' => false, 'message' => 'Langganan tidak ditemukan.'], 403);
        }

        $package = Package::find($subscription->package_id);

        if (!$package) {
            return response()->json(['success' => false, 'message' => 'Paket tidak ditemukan.'], 403);
        }

        // Cek batasan berdasarkan tipe limit yang dilempar pada Route
        $limitExceeded = false;
        $currentCount = 0;
        $maxLimit = 0;

        switch ($limitType) {
            case 'users':
                $currentCount = DB::table('tenant_users')->where('tenant_id', $tenantId)->count();
                $maxLimit = $package->max_users;
                $limitExceeded = $currentCount >= $maxLimit;
                break;
            case 'cashbooks':
                $currentCount = DB::table('cashbooks')->where('tenant_id', $tenantId)->count();
                $maxLimit = $package->max_cashbooks;
                $limitExceeded = $currentCount >= $maxLimit;
                break;
            case 'branches':
                $currentCount = DB::table('branches')->where('tenant_id', $tenantId)->count();
                $maxLimit = $package->max_branches;
                $limitExceeded = $currentCount >= $maxLimit;
                break;
        }

        if ($limitExceeded) {
            return response()->json([
                'success' => false,
                'message' => "Batas maksimal {$limitType} telah tercapai ({$maxLimit}). Silakan upgrade paket Anda."
            ], 403);
        }

        return $next($request);
    }
}
