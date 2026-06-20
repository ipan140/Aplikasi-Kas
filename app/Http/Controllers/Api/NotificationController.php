<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class NotificationController extends Controller
{
    #[OA\Get(
        path: '/api/notifications',
        summary: 'Ambil daftar notifikasi untuk user login',
        security: [['sanctum' => []]],
        tags: ['Notifications']
    )]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function index(Request $request)
    {
        $notifications = Notification::where('tenant_id', $request->user()->tenant_id)
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $notifications
        ], 200);
    }

    #[OA\Post(
        path: '/api/notifications',
        summary: 'Kirim notifikasi baru (Internal/Sistem)',
        security: [['sanctum' => []]],
        tags: ['Notifications']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['title', 'message'],
            properties: [
                new OA\Property(property: 'title', type: 'string', example: 'Approval Diperlukan'),
                new OA\Property(property: 'message', type: 'string', example: 'Ada request budget baru yang perlu di-approve.'),
                new OA\Property(property: 'user_id', type: 'integer', nullable: true, example: 2),
                new OA\Property(property: 'member_id', type: 'integer', nullable: true, example: null)
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Notifikasi berhasil dibuat')]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'user_id' => 'nullable|integer|exists:users,id',
            'member_id' => 'nullable|integer|exists:members,id',
            'type' => 'nullable|string'
        ]);

        $validated['tenant_id'] = $request->user()->tenant_id;
        $validated['is_read'] = false;

        $notification = Notification::create($validated);

        return response()->json([
            'success' => true,
            'data' => $notification
        ], 201);
    }
}
