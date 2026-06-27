<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => 'Owner',              'description' => 'Pemilik organisasi, akses penuh'],
            ['name' => 'Manager Keuangan',   'description' => 'Hak akses manajerial keuangan'],
            ['name' => 'Bendahara',          'description' => 'Pengelola kas dan transaksi'],
            ['name' => 'Staff',              'description' => 'Staff operasional umum'],
            ['name' => 'Auditor',            'description' => 'Akses baca untuk keperluan audit'],
        ];

        foreach ($roles as $role) {
            DB::table('roles')->updateOrInsert(
                ['name' => $role['name']],
                array_merge($role, [
                    'tenant_id'  => 1, // <-- Tambahan tenant_id ada di sini
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}
