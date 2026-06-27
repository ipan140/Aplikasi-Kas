<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SubscriptionInvoiceSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        DB::table('subscription_invoices')->insert([
            'tenant_id'    => 1, // Pastikan tenant dengan ID 1 sudah ada
            'package_id'   => 2, // Referensi ke 'Premium Plan' di SaasPackageSeeder
            'invoice_number' => 'INV-SAAS-' . date('Ymd') . '-001',
            'amount'       => 150000,
            'status'       => 'paid',
            'due_date'     => $now->copy()->addDays(7),
            'paid_at'      => $now,
            'created_at'   => $now,
            'updated_at'   => $now,
        ]);
    }
}
