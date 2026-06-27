<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AssetCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Elektronik',    'description' => 'Perangkat elektronik dan gadget'],
            ['name' => 'Kendaraan',     'description' => 'Kendaraan operasional'],
            ['name' => 'Furniture',     'description' => 'Perabot dan mebel kantor'],
            ['name' => 'Bangunan',      'description' => 'Gedung dan properti'],
        ];

        foreach ($categories as $cat) {
            DB::table('asset_categories')->updateOrInsert(['name' => $cat['name']], array_merge($cat, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
