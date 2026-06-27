<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TenantTrialSeeder extends Seeder
{
    public function run(): void
    {
        $tenantId = DB::table('tenants')->where('name', 'Organisasi Demo')->value('id');
        if (!$tenantId) return;

        $days = 30;

        DB::table('tenant_trials')->insert([
            'tenant_id'  => 4,
            'days'       => $days,
            'started_at' => now(), // <-- Disesuaikan dengan migration
            'ended_at'   => now()->addDays($days), // <-- Disesuaikan dengan migration
            'status'     => 'active', // <-- Tambahkan status
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
