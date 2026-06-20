<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\NotificationTemplate;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class NotificationTemplateController extends Controller
{
    #[OA\Get(path: '/api/notification-templates', summary: 'Daftar Template Notifikasi', security: [['sanctum' => []]], tags: ['Notification Templates'])]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function index(Request $request)
    {
        $templates = NotificationTemplate::where('tenant_id', $request->user()->tenant_id)->get();
        return response()->json(['success' => true, 'data' => $templates], 200);
    }

    #[OA\Post(path: '/api/notification-templates', summary: 'Buat Template Notifikasi', security: [['sanctum' => []]], tags: ['Notification Templates'])]
    #[OA\RequestBody(required: true, content: new OA\JsonContent(
        required: ['name', 'channel', 'content'],
        properties: [
            new OA\Property(property: 'name', type: 'string', example: 'Template Tagihan WhatsApp'),
            new OA\Property(property: 'channel', type: 'string', example: 'whatsapp'),
            new OA\Property(property: 'content', type: 'string', example: 'Halo {name}, tagihan Anda sebesar {amount} sudah terbit.')
        ]
    ))]
    #[OA\Response(response: 201, description: 'Dibuat')]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'channel' => 'required|string|in:email,whatsapp,sms,push',
            'content' => 'required|string',
            'variables' => 'nullable|string' // Menyimpan info variabel seperti {name}, {amount}
        ]);

        $validated['tenant_id'] = $request->user()->tenant_id;
        $template = NotificationTemplate::create($validated);

        return response()->json(['success' => true, 'data' => $template], 201);
    }

    #[OA\Get(path: '/api/notification-templates/{id}', summary: 'Detail Template', security: [['sanctum' => []]], tags: ['Notification Templates'])]
    #[OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Detail')]
    public function show(Request $request, $id)
    {
        $template = NotificationTemplate::where('tenant_id', $request->user()->tenant_id)->find($id);
        if (!$template) return response()->json(['success' => false, 'message' => 'Tidak ditemukan'], 404);

        return response()->json(['success' => true, 'data' => $template], 200);
    }

    #[OA\Put(path: '/api/notification-templates/{id}', summary: 'Update Template', security: [['sanctum' => []]], tags: ['Notification Templates'])]
    #[OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\RequestBody(required: true, content: new OA\JsonContent(properties: [new OA\Property(property: 'content', type: 'string', example: 'Halo {name}, mohon segera bayar tagihan {amount}.')]))]
    #[OA\Response(response: 200, description: 'Diupdate')]
    public function update(Request $request, $id)
    {
        $template = NotificationTemplate::where('tenant_id', $request->user()->tenant_id)->find($id);
        if (!$template) return response()->json(['success' => false, 'message' => 'Tidak ditemukan'], 404);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'channel' => 'sometimes|required|string|in:email,whatsapp,sms,push',
            'content' => 'sometimes|required|string',
            'variables' => 'nullable|string'
        ]);

        $template->update($validated);

        return response()->json(['success' => true, 'data' => $template], 200);
    }

    #[OA\Delete(path: '/api/notification-templates/{id}', summary: 'Hapus Template', security: [['sanctum' => []]], tags: ['Notification Templates'])]
    #[OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Dihapus')]
    public function destroy(Request $request, $id)
    {
        $template = NotificationTemplate::where('tenant_id', $request->user()->tenant_id)->find($id);
        if (!$template) return response()->json(['success' => false, 'message' => 'Tidak ditemukan'], 404);

        $template->delete();

        return response()->json(['success' => true, 'message' => 'Berhasil dihapus'], 200);
    }
}
