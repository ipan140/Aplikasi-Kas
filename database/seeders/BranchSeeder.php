<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BranchSeeder extends Seeder
{
    public function run(): void
    {
        // Pastikan tenant_id sesuai dengan ID yang ada di tabel tenants
        // Anda bisa mengambilnya secara dinamis jika perlu
        $tenantId = 1;
        $orgId = 1;

        $branches = [
            [
                'name'      => 'Kantor Pusat',
                'code'      => 'PUSAT',
                'address'   => 'Jl. Merdeka No 1, Jakarta Pusat',
                'is_active' => true,
            ],
            [
                'name'      => 'Cabang Jakarta Selatan',
                'code'      => 'JKT-SEL',
                'address'   => 'Jl. Sudirman No 10, Jakarta Selatan',
                'is_active' => true,
            ],
            [
                'name'      => 'Cabang Bandung',
                'code'      => 'BDG-001',
                'address'   => 'Jl. Asia Afrika No 5, Bandung',
                'is_active' => true,
            ],
        ];

        foreach ($branches as $branch) {
            DB::table('branches')->updateOrInsert(
                ['code' => $branch['code']],
                array_merge($branch, [
                    'tenant_id'       => $tenantId, // <-- Tambahkan ini
                    'organization_id' => $orgId,
                    'created_at'      => now(),
                    'updated_at'      => now(),
                ])
            );
        }
    }
}
