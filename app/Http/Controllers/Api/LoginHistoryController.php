<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LoginHistory;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class LoginHistoryController extends Controller
{
    #[OA\Get(path: '/api/login-histories', summary: 'Riwayat Login Staff', security: [['sanctum' => []]], tags: ['Logs & Histories'])]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function index(Request $request)
    {
        $histories = LoginHistory::where('tenant_id', $request->user()->tenant_id)
            ->with('user:id,name,email')
            ->latest()
            ->paginate(20); // Menggunakan pagination karena data log akan sangat banyak

        return response()->json(['success' => true, 'data' => $histories], 200);
    }

    // Tidak ada store/update/delete. Data diinsert otomatis saat Auth::attempt() berhasil di AuthController.
}
