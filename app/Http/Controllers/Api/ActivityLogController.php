<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class ActivityLogController extends Controller
{
    #[OA\Get(path: '/api/activity-logs', summary: 'Audit Trail / Log Aktivitas', security: [['sanctum' => []]], tags: ['Logs & Histories'])]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function index(Request $request)
    {
        $logs = ActivityLog::where('tenant_id', $request->user()->tenant_id)
            ->with('user:id,name')
            ->latest()
            ->paginate(20);

        return response()->json(['success' => true, 'data' => $logs], 200);
    }

    // Activity log biasanya dibuat otomatis via Model Event/Observer (created, updated, deleted),
    // bukan melalui endpoint POST manual.
}
