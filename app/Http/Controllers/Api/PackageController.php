<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class PackageController extends Controller
{
    #[OA\Get(
        path: '/api/packages',
        summary: 'Ambil semua daftar paket SaaS',
        security: [['sanctum' => []]],
        tags: ['Packages']
    )]
    #[OA\Response(response: 200, description: 'Berhasil mengambil data paket')]
    public function index()
    {
        $packages = Package::all();
        return response()->json(['success' => true, 'data' => $packages], 200);
    }

    #[OA\Post(
        path: '/api/packages',
        summary: 'Buat paket SaaS baru',
        security: [['sanctum' => []]],
        tags: ['Packages']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['name', 'code', 'price', 'billing_cycle', 'max_users', 'max_cashbooks', 'is_active'],
            properties: [
                new OA\Property(property: 'name', type: 'string', example: 'Premium Plan'),
                new OA\Property(property: 'code', type: 'string', example: 'PRM-001'),
                new OA\Property(property: 'price', type: 'number', example: 150000),
                new OA\Property(property: 'billing_cycle', type: 'string', example: 'monthly'),
                new OA\Property(property: 'max_users', type: 'integer', example: 10),
                new OA\Property(property: 'max_cashbooks', type: 'integer', example: 5),
                new OA\Property(property: 'max_transactions', type: 'integer', example: 10000),
                new OA\Property(property: 'max_members', type: 'integer', example: 500),
                new OA\Property(property: 'max_branches', type: 'integer', example: 2),
                new OA\Property(property: 'is_active', type: 'boolean', example: true)
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Paket berhasil dibuat')]
    #[OA\Response(response: 422, description: 'Validasi error')]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:packages,code',
            'price' => 'required|numeric',
            'billing_cycle' => 'required|string',
            'max_users' => 'required|integer',
            'max_cashbooks' => 'required|integer',
            'max_transactions' => 'nullable|integer',
            'max_members' => 'nullable|integer',
            'max_branches' => 'nullable|integer',
            'is_active' => 'required|boolean',
        ]);

        $package = Package::create($validated);

        return response()->json(['success' => true, 'data' => $package], 201);
    }

    #[OA\Get(
        path: '/api/packages/{id}',
        summary: 'Ambil detail paket',
        security: [['sanctum' => []]],
        tags: ['Packages']
    )]
    #[OA\Parameter(name: 'id', in: 'path', required: true, description: 'ID Paket', schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Detail paket')]
    #[OA\Response(response: 404, description: 'Paket tidak ditemukan')]
    public function show($id)
    {
        $package = Package::find($id);

        if (!$package) {
            return response()->json(['success' => false, 'message' => 'Paket tidak ditemukan'], 404);
        }

        return response()->json(['success' => true, 'data' => $package], 200);
    }

    #[OA\Put(
        path: '/api/packages/{id}',
        summary: 'Update paket SaaS',
        security: [['sanctum' => []]],
        tags: ['Packages']
    )]
    #[OA\Parameter(name: 'id', in: 'path', required: true, description: 'ID Paket', schema: new OA\Schema(type: 'integer'))]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'name', type: 'string', example: 'Premium Plan Pro'),
                new OA\Property(property: 'is_active', type: 'boolean', example: false)
            ]
        )
    )]
    #[OA\Response(response: 200, description: 'Paket berhasil diupdate')]
    public function update(Request $request, $id)
    {
        $package = Package::find($id);
        if (!$package) {
            return response()->json(['success' => false, 'message' => 'Paket tidak ditemukan'], 404);
        }

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'code' => 'sometimes|required|string|unique:packages,code,' . $package->id,
            'price' => 'sometimes|required|numeric',
            'billing_cycle' => 'sometimes|required|string',
            'max_users' => 'sometimes|required|integer',
            'max_cashbooks' => 'sometimes|required|integer',
            'max_transactions' => 'sometimes|nullable|integer',
            'max_members' => 'sometimes|nullable|integer',
            'max_branches' => 'sometimes|nullable|integer',
            'is_active' => 'sometimes|required|boolean',
        ]);

        $package->update($validated);

        return response()->json(['success' => true, 'data' => $package], 200);
    }

    #[OA\Delete(
        path: '/api/packages/{id}',
        summary: 'Hapus paket',
        security: [['sanctum' => []]],
        tags: ['Packages']
    )]
    #[OA\Parameter(name: 'id', in: 'path', required: true, description: 'ID Paket', schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Paket dihapus')]
    public function destroy($id)
    {
        $package = Package::find($id);
        if (!$package) {
            return response()->json(['success' => false, 'message' => 'Paket tidak ditemukan'], 404);
        }

        $package->delete();

        return response()->json(['success' => true, 'message' => 'Paket berhasil dihapus'], 200);
    }
}
