<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        $branchId  = DB::table('branches')->where('code', 'PUSAT')->value('id');
        $groupId   = DB::table('member_groups')->where('name', 'Anggota Aktif')->value('id');
        $vipGroupId = DB::table('member_groups')->where('name', 'Donatur VIP')->value('id');

        $members = [
            [
                'name'        => 'Budi Santoso',
                'member_code' => 'MBR-001',
                'email'       => 'budi@example.com',
                'phone'       => '08123456781',
                'status'      => 'active',
                'branch_id'   => $branchId,
                'group_id'    => $groupId,
            ],
            [
                'name'        => 'Siti Rahayu',
                'member_code' => 'MBR-002',
                'email'       => 'siti@example.com',
                'phone'       => '08123456782',
                'status'      => 'active',
                'branch_id'   => $branchId,
                'group_id'    => $vipGroupId,
            ],
            [
                'name'        => 'Ahmad Fauzi',
                'member_code' => 'MBR-003',
                'email'       => 'ahmad@example.com',
                'phone'       => '08123456783',
                'status'      => 'active',
                'branch_id'   => $branchId,
                'group_id'    => $groupId,
            ],
            [
                'name'        => 'Dewi Lestari',
                'member_code' => 'MBR-004',
                'email'       => 'dewi@example.com',
                'phone'       => '08123456784',
                'status'      => 'inactive',
                'branch_id'   => $branchId,
                'group_id'    => $groupId,
            ],
            [
                'name'        => 'Rudi Hartono',
                'member_code' => 'MBR-005',
                'email'       => 'rudi@example.com',
                'phone'       => '08123456785',
                'status'      => 'active',
                'branch_id'   => $branchId,
                'group_id'    => $vipGroupId,
            ],
        ];

        foreach ($members as $member) {
            DB::table('members')->updateOrInsert(['member_code' => $member['member_code']], array_merge($member, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
