<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class OrganizationController extends Controller
{
    #[OA\Get(path: '/api/organizations/my', summary: 'Ambil Profil Organisasi Saya', security: [['sanctum' => []]], tags: ['Organizations'])]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function index(Request $request)
    {
        // Hanya mengambil profil organisasi milik tenant yang login
        $organization = Organization::where('tenant_id', $request->user()->tenant_id)->first();
        return response()->json(['success' => true, 'data' => $organization], 200);
    }

    #[OA\Post(path: '/api/organizations', summary: 'Buat/Update Profil Organisasi', security: [['sanctum' => []]], tags: ['Organizations'])]
    #[OA\RequestBody(required: true, content: new OA\JsonContent(
        required: ['legal_name', 'phone', 'address'],
        properties: [new OA\Property(property: 'legal_name', type: 'string', example: 'Yayasan Bakti Nusantara'), new OA\Property(property: 'phone', type: 'string', example: '08123456789'), new OA\Property(property: 'address', type: 'string', example: 'Jl. Merdeka No 1')]
    ))]
    #[OA\Response(response: 201, description: 'Disimpan')]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'legal_name' => 'required|string|max:255',
            'tax_number' => 'nullable|string|max:50', // NPWP
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'required|string',
            'city' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:10'
        ]);

        // Pakai updateOrCreate agar 1 tenant cuma punya 1 profil organisasi
        $organization = Organization::updateOrCreate(
            ['tenant_id' => $request->user()->tenant_id],
            $validated
        );

        return response()->json(['success' => true, 'data' => $organization], 201);
    }
}
