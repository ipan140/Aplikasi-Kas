<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ApprovalRequestLogSeeder extends Seeder
{
    public function run(): void
    {
        $requestId = DB::table('approval_requests')->first()?->id;
        $managerId = DB::table('users')->where('email', 'manager@yayasan.com')->value('id');

        if (!$requestId || !$managerId) return;

        DB::table('approval_request_logs')->insert([
            'approval_request_id' => $requestId,
            'user_id'             => $managerId,
            'action'              => 'approved',
            'step_order'          => 1,
            'notes'               => 'Biaya sesuai dengan budget yang disetujui.',
            'created_at'          => now(),
            'updated_at'          => now(),
        ]);
    }
}
