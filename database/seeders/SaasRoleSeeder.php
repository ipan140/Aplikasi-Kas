<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SaasRoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => 'Super Admin',    'description' => 'Memiliki akses penuh ke seluruh sistem SaaS'],
            ['name' => 'Support Admin',  'description' => 'Akses ke modul tiket bantuan'],
            ['name' => 'Finance Admin',  'description' => 'Akses ke modul keuangan SaaS'],
            ['name' => 'Viewer',         'description' => 'Akses hanya untuk melihat data'],
        ];

        foreach ($roles as $role) {
            DB::table('saas_roles')->updateOrInsert(['name' => $role['name']], array_merge($role, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}