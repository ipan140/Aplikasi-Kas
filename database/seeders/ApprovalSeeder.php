<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ApprovalSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        // 1. Approval Flows
        $flowId = DB::table('approval_flows')->insertGetId([
            'name'       => 'Pencairan Dana Besar',
            'module'     => 'transaction',
            'is_active'  => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 2. Approval Steps
        DB::table('approval_steps')->insert([
            'approval_flow_id' => $flowId,
            'step_order'       => 1,
            'approver_type'    => 'role',
            'role_id'          => 3, // Misal: ID role Manager Keuangan
            'user_id'          => null,
            'created_at'       => $now,
            'updated_at'       => $now,
        ]);

        // 3. Approval Requests
        DB::table('approval_requests')->insert([
            'approval_flow_id' => $flowId,
            'reference_type'   => 'transaction',
            'reference_id'     => 105,
            'notes'            => 'Mohon ACC pencairan dana event',
            'status'           => 'pending',
            'created_at'       => $now,
            'updated_at'       => $now,
        ]);
    }
}
