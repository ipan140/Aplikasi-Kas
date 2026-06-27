<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ApprovalStepSeeder extends Seeder
{
    public function run(): void
    {
        $flowId         = DB::table('approval_flows')->where('name', 'Pencairan Dana Besar')->value('id');
        $managerRoleId  = DB::table('roles')->where('name', 'Manager Keuangan')->value('id');
        $ownerRoleId    = DB::table('roles')->where('name', 'Owner')->value('id');

        if (!$flowId) return;

        $steps = [
            [
                'approval_flow_id' => $flowId,
                'step_order'       => 1,
                'approver_type'    => 'role',
                'role_id'          => $managerRoleId,
                'user_id'          => null,
                'label'            => 'Review Manager Keuangan',
            ],
            [
                'approval_flow_id' => $flowId,
                'step_order'       => 2,
                'approver_type'    => 'role',
                'role_id'          => $ownerRoleId,
                'user_id'          => null,
                'label'            => 'Final Approval Owner',
            ],
        ];

        foreach ($steps as $step) {
            DB::table('approval_steps')->insert(array_merge($step, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
