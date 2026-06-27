<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InventoryItemSeeder extends Seeder
{
    public function run(): void
    {
        $atkId = DB::table('inventory_categories')->where('name', 'Alat Tulis Kantor')->value('id');
        $itId  = DB::table('inventory_categories')->where('name', 'Perlengkapan IT')->value('id');

        $items = [
            [
                'name'        => 'Kertas HVS A4',
                'code'        => 'INV-001',
                'unit'        => 'Rim',
                'stock'       => 50,
                'min_stock'   => 5,
                'category_id' => $atkId,
            ],
            [
                'name'        => 'Pulpen Ballpoint',
                'code'        => 'INV-002',
                'unit'        => 'Pcs',
                'stock'       => 100,
                'min_stock'   => 20,
                'category_id' => $atkId,
            ],
            [
                'name'        => 'Tinta Printer',
                'code'        => 'INV-003',
                'unit'        => 'Botol',
                'stock'       => 10,
                'min_stock'   => 2,
                'category_id' => $itId,
            ],
            [
                'name'        => 'Mouse Wireless',
                'code'        => 'INV-004',
                'unit'        => 'Unit',
                'stock'       => 5,
                'min_stock'   => 1,
                'category_id' => $itId,
            ],
            [
                'name'        => 'Flashdisk 32GB',
                'code'        => 'INV-005',
                'unit'        => 'Pcs',
                'stock'       => 8,
                'min_stock'   => 2,
                'category_id' => $itId,
            ],
        ];

        foreach ($items as $item) {
            DB::table('inventory_items')->updateOrInsert(['code' => $item['code']], array_merge($item, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
