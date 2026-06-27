<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TenantUserSeeder extends Seeder
{
    public function run(): void
    {
        $tenantId = DB::table('tenants')->where('name', 'Yayasan Bakti Nusantara')->value('id');
        if (!$tenantId) return;

        $assignments = [
            ['email' => 'admin@yayasan.com',   'role' => 'Owner',            'is_owner' => true],
            ['email' => 'manager@yayasan.com',  'role' => 'Manager Keuangan', 'is_owner' => false],
            ['email' => 'kasir@yayasan.com',    'role' => 'Bendahara',        'is_owner' => false],
        ];

        foreach ($assignments as $item) {
            $userId = DB::table('users')->where('email', $item['email'])->value('id');
            $roleId = DB::table('roles')->where('name', $item['role'])->value('id');
            if (!$userId || !$roleId) continue;

            DB::table('tenant_users')->updateOrInsert(
                ['tenant_id' => $tenantId, 'user_id' => $userId],
                [
                    'tenant_id'  => $tenantId,
                    'user_id'    => $userId,
                    'role_id'    => $roleId,
                    'is_owner'   => $item['is_owner'],
                    'status'     => 'active',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
