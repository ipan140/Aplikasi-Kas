<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class InventorySeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        // 1. Inventory Categories
        $categoryId = DB::table('inventory_categories')->insertGetId([
            'name'       => 'Alat Tulis Kantor',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 2. Inventory Items
        $itemId = DB::table('inventory_items')->insertGetId([
            'inventory_category_id' => $categoryId,
            'name'                  => 'Kertas HVS A4',
            'code'                  => 'INV-001',
            'unit'                  => 'Rim',
            'stock'                 => 50,
            'min_stock'             => 5,
            'created_at'            => $now,
            'updated_at'            => $now,
        ]);

        // 3. Inventory Movements
        DB::table('inventory_movements')->insert([
            'inventory_item_id' => $itemId,
            'type'              => 'in',
            'quantity'          => 10,
            'date'              => '2023-10-01',
            'reference'         => 'PO-2023-10-001',
            'created_at'        => $now,
            'updated_at'        => $now,
        ]);

        // 4. Item Loans
        DB::table('item_loans')->insert([
            'inventory_item_id'    => $itemId,
            'member_id'            => 2, // Sesuaikan dengan ID member yang valid
            'quantity'             => 1,
            'loan_date'            => '2023-10-10',
            'expected_return_date' => '2023-10-12',
            'status'               => 'borrowed',
            'created_at'           => $now,
            'updated_at'           => $now,
        ]);
    }
}
