<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cashbook;
use App\Models\Member;
use App\Models\Transaction;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class DashboardController extends Controller
{
    #[OA\Get(
        path: '/api/dashboard/summary',
        summary: 'Ambil ringkasan statistik untuk dashboard',
        security: [['sanctum' => []]],
        tags: ['Dashboard']
    )]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function summary(Request $request)
    {
        $tenantId = $request->user()->tenant_id;

        // Total saldo dari seluruh buku kas organisasi
        $totalCash = Cashbook::where('tenant_id', $tenantId)->sum('balance');

        // Total anggota aktif
        $totalMembers = Member::where('tenant_id', $tenantId)->where('status', 'active')->count();

        // Pemasukan & Pengeluaran bulan ini
        $currentMonth = now()->month;
        $currentYear = now()->year;

        $monthlyIncome = Transaction::where('tenant_id', $tenantId)
            ->where('type', 'income')
            ->whereMonth('date', $currentMonth)
            ->whereYear('date', $currentYear)
            ->sum('amount');

        $monthlyExpense = Transaction::where('tenant_id', $tenantId)
            ->where('type', 'expense')
            ->whereMonth('date', $currentMonth)
            ->whereYear('date', $currentYear)
            ->sum('amount');

        // 5 Transaksi terakhir
        $recentTransactions = Transaction::where('tenant_id', $tenantId)
            ->with('cashbook')
            ->latest('date')
            ->take(5)
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'total_cash' => $totalCash,
                'total_members' => $totalMembers,
                'monthly_income' => $monthlyIncome,
                'monthly_expense' => $monthlyExpense,
                'recent_transactions' => $recentTransactions
            ]
        ], 200);
    }
}
