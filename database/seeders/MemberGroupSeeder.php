<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MemberGroupSeeder extends Seeder
{
    public function run(): void
    {
        // Sesuaikan tenant_id dengan ID yang ada di database Anda
        $tenantId = 1;

        $groups = [
            ['name' => 'Donatur VIP',       'description' => 'Donatur dengan kontribusi besar'],
            ['name' => 'Donatur Reguler',   'description' => 'Donatur rutin bulanan'],
            ['name' => 'Anggota Aktif',     'description' => 'Anggota aktif organisasi'],
            ['name' => 'Alumni',            'description' => 'Mantan anggota aktif'],
        ];

        foreach ($groups as $group) {
            DB::table('member_groups')->updateOrInsert(
                // Pencarian berdasarkan nama DAN tenant_id agar unik per organisasi
                ['name' => $group['name'], 'tenant_id' => $tenantId],
                array_merge($group, [
                    'tenant_id'  => $tenantId, // Wajib disertakan
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}
