<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BillMemberSeeder extends Seeder
{
    public function run(): void
    {
        $billId  = DB::table('bills')->where('title', 'Iuran Bulanan Oktober 2026')->value('id');
        if (!$billId) return;

        $members = DB::table('members')->where('status', 'active')->get();

        foreach ($members as $member) {
            DB::table('bill_members')->updateOrInsert(
                ['bill_id' => $billId, 'member_id' => $member->id],
                [
                    'bill_id'    => $billId,
                    'member_id'  => $member->id,
                    'amount_due' => 100000,
                    'status'     => 'unpaid',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}