<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InventoryCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Alat Tulis Kantor',   'description' => 'Perlengkapan tulis menulis'],
            ['name' => 'Perlengkapan IT',      'description' => 'Aksesori dan perlengkapan komputer'],
            ['name' => 'Perlengkapan Kebersihan', 'description' => 'Alat dan bahan kebersihan kantor'],
        ];

        foreach ($categories as $cat) {
            DB::table('inventory_categories')->updateOrInsert(['name' => $cat['name']], array_merge($cat, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
