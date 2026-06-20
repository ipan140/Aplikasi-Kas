<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use OpenApi\Attributes as OA;

class ProfileController extends Controller
{
    #[OA\Get(
        path: '/api/profile',
        summary: 'Ambil profil user yang sedang login',
        security: [['sanctum' => []]],
        tags: ['Profile']
    )]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function show(Request $request)
    {
        $user = $request->user()->load('tenant');

        return response()->json([
            'success' => true,
            'data' => $user
        ], 200);
    }

    #[OA\Put(
        path: '/api/profile',
        summary: 'Update data profil user',
        security: [['sanctum' => []]],
        tags: ['Profile']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            properties: [
                new OA\Property(
                    property: 'name',
                    type: 'string',
                    example: 'John Doe Update'
                ),
                new OA\Property(
                    property: 'phone',
                    type: 'string',
                    example: '08123456789'
                )
            ]
        )
    )]
    #[OA\Response(
        response: 200,
        description: 'Profil berhasil diupdate'
    )]
    #[OA\Response(
        response: 422,
        description: 'Validasi gagal'
    )]
    public function update(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20'
        ]);

        $user->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Profil berhasil diperbarui',
            'data' => $user
        ], 200);
    }

    #[OA\Put(
        path: '/api/profile/password',
        summary: 'Ubah password user',
        security: [['sanctum' => []]],
        tags: ['Profile']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ["current_password", "new_password", "new_password_confirmation"],
            properties: [
                new OA\Property(
                    property: "current_password",
                    type: "string",
                    example: "passwordlama"
                ),
                new OA\Property(
                    property: "new_password",
                    type: "string",
                    example: "passwordbaru123"
                ),
                new OA\Property(
                    property: "new_password_confirmation",
                    type: "string",
                    example: "passwordbaru123"
                )
            ]
        )
    )]
    #[OA\Response(
        response: 200,
        description: "Password berhasil diubah"
    )]
    #[OA\Response(
        response: 400,
        description: "Password saat ini salah"
    )]
    #[OA\Response(
        response: 422,
        description: "Validasi gagal"
    )]
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        $user = $request->user();

        if (!Hash::check($validated['current_password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Password saat ini salah'
            ], 400);
        }

        $user->update([
            'password' => Hash::make($validated['new_password'])
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Password berhasil diubah'
        ], 200);
    }
}
