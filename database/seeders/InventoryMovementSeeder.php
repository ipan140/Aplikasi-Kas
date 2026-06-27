<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InventoryMovementSeeder extends Seeder
{
    public function run(): void
    {
        $kertasId = DB::table('inventory_items')->where('code', 'INV-001')->value('id');
        $tintaId  = DB::table('inventory_items')->where('code', 'INV-003')->value('id');

        $movements = [
            [
                'inventory_item_id' => $kertasId,
                'type'              => 'in',
                'quantity'          => 20,
                'date'              => now()->subDays(15)->toDateString(),
                'reference'         => 'PO-2026-001',
                'notes'             => 'Pembelian stok awal',
            ],
            [
                'inventory_item_id' => $kertasId,
                'type'              => 'out',
                'quantity'          => 5,
                'date'              => now()->subDays(7)->toDateString(),
                'reference'         => 'OUT-2026-001',
                'notes'             => 'Penggunaan untuk cetak laporan',
            ],
            [
                'inventory_item_id' => $tintaId,
                'type'              => 'in',
                'quantity'          => 3,
                'date'              => now()->subDays(10)->toDateString(),
                'reference'         => 'PO-2026-002',
                'notes'             => 'Restok tinta printer',
            ],
        ];

        foreach ($movements as $movement) {
            if (!$movement['inventory_item_id']) continue;
            DB::table('inventory_movements')->insert(array_merge($movement, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
