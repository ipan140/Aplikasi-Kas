<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Account;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class AccountController extends Controller
{
    #[OA\Get(path: '/api/accounts', summary: 'Daftar Akun (Chart of Accounts)', security: [['sanctum' => []]], tags: ['Accounts'])]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function index(Request $request)
    {
        $accounts = Account::where('tenant_id', $request->user()->tenant_id)->get();
        return response()->json(['success' => true, 'data' => $accounts], 200);
    }

    #[OA\Post(path: '/api/accounts', summary: 'Buat Akun Baru', security: [['sanctum' => []]], tags: ['Accounts'])]
    #[OA\RequestBody(required: true, content: new OA\JsonContent(
        required: ['code', 'name', 'type'],
        properties: [new OA\Property(property: 'code', type: 'string', example: '101'), new OA\Property(property: 'name', type: 'string', example: 'Kas Utama'), new OA\Property(property: 'type', type: 'string', example: 'asset')]
    ))]
    #[OA\Response(response: 201, description: 'Akun dibuat')]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50',
            'name' => 'required|string|max:255',
            'type' => 'required|string|in:asset,liability,equity,revenue,expense',
            'description' => 'nullable|string'
        ]);
        $validated['tenant_id'] = $request->user()->tenant_id;
        $account = Account::create($validated);

        return response()->json(['success' => true, 'data' => $account], 201);
    }

    #[OA\Get(path: '/api/accounts/{id}', summary: 'Detail Akun', security: [['sanctum' => []]], tags: ['Accounts'])]
    #[OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Detail akun')]
    public function show(Request $request, $id)
    {
        $account = Account::where('tenant_id', $request->user()->tenant_id)->find($id);
        if (!$account) return response()->json(['success' => false, 'message' => 'Tidak ditemukan'], 404);
        return response()->json(['success' => true, 'data' => $account], 200);
    }

    #[OA\Put(path: '/api/accounts/{id}', summary: 'Update Akun', security: [['sanctum' => []]], tags: ['Accounts'])]
    #[OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\RequestBody(required: true, content: new OA\JsonContent(properties: [new OA\Property(property: 'name', type: 'string', example: 'Kas Kecil')]))]
    #[OA\Response(response: 200, description: 'Akun diupdate')]
    public function update(Request $request, $id)
    {
        $account = Account::where('tenant_id', $request->user()->tenant_id)->find($id);
        if (!$account) return response()->json(['success' => false, 'message' => 'Tidak ditemukan'], 404);

        $validated = $request->validate([
            'code' => 'sometimes|required|string|max:50',
            'name' => 'sometimes|required|string|max:255',
            'type' => 'sometimes|required|string|in:asset,liability,equity,revenue,expense',
            'description' => 'nullable|string'
        ]);
        $account->update($validated);

        return response()->json(['success' => true, 'data' => $account], 200);
    }

    #[OA\Delete(path: '/api/accounts/{id}', summary: 'Hapus Akun', security: [['sanctum' => []]], tags: ['Accounts'])]
    #[OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Akun dihapus')]
    public function destroy(Request $request, $id)
    {
        $account = Account::where('tenant_id', $request->user()->tenant_id)->find($id);
        if (!$account) return response()->json(['success' => false, 'message' => 'Tidak ditemukan'], 404);
        $account->delete();
        return response()->json(['success' => true, 'message' => 'Berhasil dihapus'], 200);
    }
}
