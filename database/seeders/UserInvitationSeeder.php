<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class UserInvitationSeeder extends Seeder
{
    public function run(): void
    {
        $roleId = DB::table('roles')->where('name', 'Staff')->value('id');
        if (!$roleId) return;

        DB::table('user_invitations')->updateOrInsert(
            ['email' => 'newstaff@example.com'],
            [
                'email'      => 'newstaff@example.com',
                'role_id'    => $roleId,
                'token'      => Str::random(32),
                'status'     => 'pending',
                'expires_at' => now()->addDays(7),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
