<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ApprovalRequestSeeder extends Seeder
{
    public function run(): void
    {
        $flowId      = DB::table('approval_flows')->where('name', 'Pencairan Dana Besar')->value('id');
        $transaction = DB::table('transactions')->first();

        if (!$flowId || !$transaction) return;

        DB::table('approval_requests')->insert([
            'approval_flow_id' => $flowId,
            'reference_type'   => 'transaction',
            'reference_id'     => $transaction->id,
            'status'           => 'pending',
            'notes'            => 'Mohon ACC pencairan dana event seminar',
            'created_at'       => now(),
            'updated_at'       => now(),
        ]);
    }
}
