<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\CashbookController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/me',      [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);


    Route::middleware('tenant.active')->group(function () {

        // Boleh diakses jika paket aktif (Tidak ada limit)
        Route::get('/dashboard/summary', [DashboardController::class, 'summary']);

        // Hanya boleh diakses kalau yang login punya permission 'create_transaction'
        Route::post('/transactions', [TransactionController::class, 'store'])
            ->middleware('permission:create_transaction');

        // Hanya boleh diakses jika belum melewati batas maksimal pembuatan buku kas di paketnya
        Route::post('/cashbooks', [CashbookController::class, 'store'])
            ->middleware('tenant.limit:cashbooks');

        // NANTI: Tambahkan ke-60 controller lainnya di dalam blok ini...
    });
});
