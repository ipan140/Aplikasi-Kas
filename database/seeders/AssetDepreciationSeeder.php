<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AssetDepreciationSeeder extends Seeder
{
    public function run(): void
    {
        $laptopId  = DB::table('assets')->where('code', 'AST-001')->value('id');
        $laptopId2 = DB::table('assets')->where('code', 'AST-002')->value('id');

        $depreciations = [
            [
                'asset_id' => $laptopId,
                'date'     => '2024-12-31',
                'amount'   => 1000000,
                'notes'    => 'Penyusutan akhir tahun 2024',
            ],
            [
                'asset_id' => $laptopId,
                'date'     => '2025-12-31',
                'amount'   => 1000000,
                'notes'    => 'Penyusutan akhir tahun 2025',
            ],
            [
                'asset_id' => $laptopId2,
                'date'     => '2024-12-31',
                'amount'   => 1000000,
                'notes'    => 'Penyusutan akhir tahun 2024',
            ],
        ];

        foreach ($depreciations as $dep) {
            if (!$dep['asset_id']) continue;
            DB::table('asset_depreciations')->insert(array_merge($dep, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
