<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AssetMaintenanceSeeder extends Seeder
{
    public function run(): void
    {
        $printerId = DB::table('assets')->where('code', 'AST-003')->value('id');
        $motorId   = DB::table('assets')->where('code', 'AST-004')->value('id');

        $maintenances = [
            [
                'asset_id'         => $printerId,
                'maintenance_date' => '2024-06-15',
                'cost'             => 350000,
                'details'          => 'Servis berkala dan ganti toner',
            ],
            [
                'asset_id'         => $motorId,
                'maintenance_date' => '2024-09-20',
                'cost'             => 250000,
                'details'          => 'Ganti oli dan servis rutin',
            ],
        ];

        foreach ($maintenances as $maintenance) {
            if (!$maintenance['asset_id']) continue;
            DB::table('asset_maintenances')->insert(array_merge($maintenance, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
