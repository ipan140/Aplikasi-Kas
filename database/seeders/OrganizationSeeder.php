<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrganizationSeeder extends Seeder
{
    public function run(): void
    {
        // Sesuaikan tenant_id dengan ID tenant yang ada di tabel tenants
        $tenantId = 1;

        DB::table('organizations')->updateOrInsert(
            ['tenant_id' => $tenantId], // Kriteria pencarian
            [
                'tenant_id'  => $tenantId,
                'name'       => 'Yayasan Bakti Nusantara', // Menggunakan 'name'
                'phone'      => '08123456789',
                'address'    => 'Jl. Merdeka No 1, Jakarta Pusat',
                'email'      => 'info@yayasanbakti.org',
                'website'    => 'https://yayasanbakti.org',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
