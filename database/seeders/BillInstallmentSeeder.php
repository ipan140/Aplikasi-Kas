<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BillInstallmentSeeder extends Seeder
{
    public function run(): void
    {
        // Record a partial payment for the first bill member
        $billMember = DB::table('bill_members')->first();
        if (!$billMember) return;

        DB::table('bill_installments')->insert([
            'bill_member_id' => $billMember->id,
            'amount'         => 50000,
            'payment_date'   => now()->subDays(5)->toDateString(),
            'notes'          => 'Cicilan pertama',
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);
    }
}
