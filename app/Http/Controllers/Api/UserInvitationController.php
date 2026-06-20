<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\UserInvitation;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use OpenApi\Attributes as OA;

class UserInvitationController extends Controller
{
    #[OA\Get(
        path: '/api/user-invitations',
        summary: 'Ambil semua undangan user',
        security: [['sanctum' => []]],
        tags: ['User Invitations']
    )]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function index(Request $request)
    {
        $invitations = UserInvitation::where('tenant_id', $request->user()->tenant_id)
            ->with(['role', 'branch'])
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $invitations
        ], 200);
    }

    #[OA\Post(
        path: '/api/user-invitations',
        summary: 'Buat undangan baru',
        security: [['sanctum' => []]],
        tags: ['User Invitations']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['email', 'role_id'],
            properties: [
                new OA\Property(property: 'email', type: 'string', format: 'email', example: 'johndoe@example.com'),
                new OA\Property(property: 'role_id', type: 'integer', example: 2),
                new OA\Property(property: 'branch_id', type: 'integer', nullable: true, example: 1)
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Undangan berhasil dibuat')]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'role_id' => 'required|integer|exists:roles,id',
            'branch_id' => 'nullable|integer|exists:branches,id'
        ]);

        $validated['tenant_id'] = $request->user()->tenant_id;
        $validated['invited_by'] = $request->user()->id;
        $validated['token'] = Str::random(64);
        $validated['status'] = 'pending';
        $validated['expires_at'] = now()->addDays(7);

        $invitation = UserInvitation::create($validated);

        return response()->json([
            'success' => true,
            'data' => $invitation
        ], 201);
    }
}
