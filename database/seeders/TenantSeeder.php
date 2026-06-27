<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str; // <-- Tambahkan import ini

class TenantSeeder extends Seeder
{
    public function run(): void
    {
        $tenants = [
            ['name' => 'Yayasan Bakti Nusantara',  'status' => 'active'],
            ['name' => 'Komunitas Peduli Sesama',   'status' => 'active'],
            ['name' => 'PT Teknologi Inovasi',      'status' => 'active'],
            ['name' => 'Organisasi Demo',           'status' => 'trial'],
        ];

        foreach ($tenants as $tenant) {
            DB::table('tenants')->updateOrInsert(
                ['name' => $tenant['name']], // Mencari berdasarkan nama
                array_merge($tenant, [
                    'slug'       => Str::slug($tenant['name']), // <-- Tambahkan slug di sini
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}
