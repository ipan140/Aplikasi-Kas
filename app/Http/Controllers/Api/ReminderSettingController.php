<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ReminderSetting;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class ReminderSettingController extends Controller
{
    #[OA\Get(path: '/api/reminder-settings', summary: 'Daftar Setting Pengingat', security: [['sanctum' => []]], tags: ['Reminder Settings'])]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function index(Request $request)
    {
        $settings = ReminderSetting::where('tenant_id', $request->user()->tenant_id)->get();
        return response()->json(['success' => true, 'data' => $settings], 200);
    }

    #[OA\Post(path: '/api/reminder-settings', summary: 'Buat Setting Pengingat', security: [['sanctum' => []]], tags: ['Reminder Settings'])]
    #[OA\RequestBody(required: true, content: new OA\JsonContent(
        required: ['name', 'days_before', 'is_active'],
        properties: [
            new OA\Property(property: 'name', type: 'string', example: 'Pengingat H-3 Tagihan'),
            new OA\Property(property: 'days_before', type: 'integer', example: 3),
            new OA\Property(property: 'is_active', type: 'boolean', example: true)
        ]
    ))]
    #[OA\Response(response: 201, description: 'Dibuat')]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'days_before' => 'required|integer|min:0', // 0 berarti pada hari H
            'is_active' => 'required|boolean',
            'description' => 'nullable|string'
        ]);

        $validated['tenant_id'] = $request->user()->tenant_id;
        $setting = ReminderSetting::create($validated);

        return response()->json(['success' => true, 'data' => $setting], 201);
    }

    #[OA\Get(path: '/api/reminder-settings/{id}', summary: 'Detail Setting Pengingat', security: [['sanctum' => []]], tags: ['Reminder Settings'])]
    #[OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Detail')]
    public function show(Request $request, $id)
    {
        $setting = ReminderSetting::where('tenant_id', $request->user()->tenant_id)->find($id);
        if (!$setting) return response()->json(['success' => false, 'message' => 'Tidak ditemukan'], 404);

        return response()->json(['success' => true, 'data' => $setting], 200);
    }

    #[OA\Put(path: '/api/reminder-settings/{id}', summary: 'Update Setting Pengingat', security: [['sanctum' => []]], tags: ['Reminder Settings'])]
    #[OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\RequestBody(required: true, content: new OA\JsonContent(properties: [
        new OA\Property(property: 'days_before', type: 'integer', example: 1),
        new OA\Property(property: 'is_active', type: 'boolean', example: false)
    ]))]
    #[OA\Response(response: 200, description: 'Diupdate')]
    public function update(Request $request, $id)
    {
        $setting = ReminderSetting::where('tenant_id', $request->user()->tenant_id)->find($id);
        if (!$setting) return response()->json(['success' => false, 'message' => 'Tidak ditemukan'], 404);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'days_before' => 'sometimes|required|integer|min:0',
            'is_active' => 'sometimes|required|boolean',
            'description' => 'nullable|string'
        ]);

        $setting->update($validated);

        return response()->json(['success' => true, 'data' => $setting], 200);
    }

    #[OA\Delete(path: '/api/reminder-settings/{id}', summary: 'Hapus Setting Pengingat', security: [['sanctum' => []]], tags: ['Reminder Settings'])]
    #[OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Dihapus')]
    public function destroy(Request $request, $id)
    {
        $setting = ReminderSetting::where('tenant_id', $request->user()->tenant_id)->find($id);
        if (!$setting) return response()->json(['success' => false, 'message' => 'Tidak ditemukan'], 404);

        $setting->delete();

        return response()->json(['success' => true, 'message' => 'Berhasil dihapus'], 200);
    }
}
