<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use OpenApi\Attributes as OA;

class UserController extends Controller
{
    #[OA\Get(
        path: '/api/users',
        summary: 'Ambil daftar User',
        security: [['sanctum' => []]],
        tags: ['Users Management']
    )]
    #[OA\Response(response: 200, description: 'Daftar user')]
    public function index()
    {
        // Dalam kasus Multi-Tenant, ini biasanya difilter berdasarkan Tenant ID dari auth()->user()
        $users = User::all();
        return response()->json(['success' => true, 'data' => $users], 200);
    }

    #[OA\Post(
        path: '/api/users',
        summary: 'Tambah User baru (via Admin)',
        security: [['sanctum' => []]],
        tags: ['Users Management']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['name', 'email', 'password'],
            properties: [
                new OA\Property(property: 'name', type: 'string', example: 'Jane Doe'),
                new OA\Property(property: 'email', type: 'string', format: 'email', example: 'jane@example.com'),
                new OA\Property(property: 'password', type: 'string', example: 'rahasia123'),
                new OA\Property(property: 'role', type: 'string', example: 'admin')
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'User ditambahkan')]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'nullable|string'
        ]);

        $validated['password'] = Hash::make($validated['password']);

        $user = User::create($validated);

        return response()->json(['success' => true, 'data' => $user], 201);
    }

    #[OA\Get(
        path: '/api/users/{id}',
        summary: 'Detail User',
        security: [['sanctum' => []]],
        tags: ['Users Management']
    )]
    #[OA\Parameter(name: 'id', in: 'path', required: true, description: 'ID User', schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Detail user')]
    public function show($id)
    {
        $user = User::find($id);
        if (!$user) return response()->json(['success' => false, 'message' => 'User tidak ditemukan'], 404);

        return response()->json(['success' => true, 'data' => $user], 200);
    }

    #[OA\Put(
        path: '/api/users/{id}',
        summary: 'Update data User',
        security: [['sanctum' => []]],
        tags: ['Users Management']
    )]
    #[OA\Parameter(name: 'id', in: 'path', required: true, description: 'ID User', schema: new OA\Schema(type: 'integer'))]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'name', type: 'string', example: 'Jane Doe Update'),
                new OA\Property(property: 'email', type: 'string', format: 'email', example: 'jane_update@example.com'),
                new OA\Property(property: 'password', type: 'string', description: 'Kosongkan jika tidak ingin ganti password'),
                new OA\Property(property: 'role', type: 'string', example: 'manager')
            ]
        )
    )]
    #[OA\Response(response: 200, description: 'Data user diupdate')]
    public function update(Request $request, $id)
    {
        $user = User::find($id);
        if (!$user) return response()->json(['success' => false, 'message' => 'User tidak ditemukan'], 404);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8',
            'role' => 'nullable|string'
        ]);

        // Cek jika password diisi maka di-hash, jika tidak maka hapus dari array update
        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return response()->json(['success' => true, 'data' => $user], 200);
    }

    #[OA\Delete(
        path: '/api/users/{id}',
        summary: 'Hapus User',
        security: [['sanctum' => []]],
        tags: ['Users Management']
    )]
    #[OA\Parameter(name: 'id', in: 'path', required: true, description: 'ID User', schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'User dihapus')]
    public function destroy($id)
    {
        $user = User::find($id);
        if (!$user) return response()->json(['success' => false, 'message' => 'User tidak ditemukan'], 404);

        $user->delete();

        return response()->json(['success' => true, 'message' => 'User berhasil dihapus'], 200);
    }
}
