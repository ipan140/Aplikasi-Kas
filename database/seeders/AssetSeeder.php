<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AssetSeeder extends Seeder
{
    public function run(): void
    {
        $elektronikId = DB::table('asset_categories')->where('name', 'Elektronik')->value('id');
        $kendaraanId  = DB::table('asset_categories')->where('name', 'Kendaraan')->value('id');
        $furnitureId  = DB::table('asset_categories')->where('name', 'Furniture')->value('id');

        $assets = [
            [
                'name'           => 'Laptop Asus ROG',
                'code'           => 'AST-001',
                'purchase_price' => 15000000,
                'current_value'  => 13000000,
                'status'         => 'active',
                'category_id'    => $elektronikId,
                'purchase_date'  => '2024-01-15',
            ],
            [
                'name'           => 'Laptop Lenovo ThinkPad',
                'code'           => 'AST-002',
                'purchase_price' => 12000000,
                'current_value'  => 10000000,
                'status'         => 'active',
                'category_id'    => $elektronikId,
                'purchase_date'  => '2024-03-10',
            ],
            [
                'name'           => 'Printer Canon iR',
                'code'           => 'AST-003',
                'purchase_price' => 5000000,
                'current_value'  => 4000000,
                'status'         => 'active',
                'category_id'    => $elektronikId,
                'purchase_date'  => '2023-06-20',
            ],
            [
                'name'           => 'Motor Honda Beat',
                'code'           => 'AST-004',
                'purchase_price' => 18000000,
                'current_value'  => 15000000,
                'status'         => 'active',
                'category_id'    => $kendaraanId,
                'purchase_date'  => '2023-12-01',
            ],
            [
                'name'           => 'Meja Rapat Besar',
                'code'           => 'AST-005',
                'purchase_price' => 8000000,
                'current_value'  => 7000000,
                'status'         => 'active',
                'category_id'    => $furnitureId,
                'purchase_date'  => '2022-08-10',
            ],
        ];

        foreach ($assets as $asset) {
            DB::table('assets')->updateOrInsert(['code' => $asset['code']], array_merge($asset, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
