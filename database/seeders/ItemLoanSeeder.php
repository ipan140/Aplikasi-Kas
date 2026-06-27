<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ItemLoanSeeder extends Seeder
{
    public function run(): void
    {
        $mouseId  = DB::table('inventory_items')->where('code', 'INV-004')->value('id');
        $memberId = DB::table('members')->where('member_code', 'MBR-001')->value('id');

        if (!$mouseId || !$memberId) return;

        DB::table('item_loans')->insert([
            'inventory_item_id'    => $mouseId,
            'member_id'            => $memberId,
            'quantity'             => 1,
            'loan_date'            => now()->subDays(3)->toDateString(),
            'expected_return_date' => now()->addDays(4)->toDateString(),
            'actual_return_date'   => null,
            'status'               => 'borrowed',
            'created_at'           => now(),
            'updated_at'           => now(),
        ]);
    }
}
