<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\TenantUser;
use Symfony\Component\HttpFoundation\Response;

class CheckUserPermission
{
    /**
     * Handle an incoming request.
     * $permission contoh: 'create_transaction', 'delete_user'
     */
    public function handle(Request $request, Closure $next, $permission): Response
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;

        // Ambil data user di tenant ini berserta role dan permission-nya
        $tenantUser = TenantUser::where('user_id', $user->id)
            ->where('tenant_id', $tenantId)
            ->with('role.permissions') // Pastikan ada relasi ke permission
            ->first();

        // Jika dia adalah "Owner" dari tenant, beri akses penuh (bypass)
        if ($tenantUser && $tenantUser->is_owner) {
            return $next($request);
        }

        // Kumpulkan semua nama permission yang dimiliki role user tersebut
        $userPermissions = $tenantUser->role->permissions->pluck('name')->toArray();

        // Cek apakah permission yang dibutuhkan (dari Route) ada di dalam array permission user
        if (!in_array($permission, $userPermissions)) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki hak akses (permission) untuk melakukan tindakan ini.'
            ], 403);
        }

        return $next($request);
    }
}
