<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MemberGroupSeeder extends Seeder
{
    public function run(): void
    {
        $groups = [
            ['name' => 'Donatur VIP',       'description' => 'Donatur dengan kontribusi besar'],
            ['name' => 'Donatur Reguler',    'description' => 'Donatur rutin bulanan'],
            ['name' => 'Anggota Aktif',      'description' => 'Anggota aktif organisasi'],
            ['name' => 'Alumni',             'description' => 'Mantan anggota aktif'],
        ];

        foreach ($groups as $group) {
            DB::table('member_groups')->updateOrInsert(['name' => $group['name']], array_merge($group, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
