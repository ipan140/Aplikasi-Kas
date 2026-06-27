<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CashbookSeeder extends Seeder
{
    public function run(): void
    {
        $branchId = DB::table('branches')->where('code', 'PUSAT')->value('id');

        $cashbooks = [
            [
                'name'            => 'Kas Utama',
                'type'            => 'cash',
                'initial_balance' => 10000000,
                'branch_id'       => $branchId,
            ],
            [
                'name'            => 'Kas Kecil',
                'type'            => 'cash',
                'initial_balance' => 2000000,
                'branch_id'       => $branchId,
            ],
            [
                'name'            => 'Rekening BCA',
                'type'            => 'bank',
                'initial_balance' => 50000000,
                'branch_id'       => $branchId,
            ],
            [
                'name'            => 'Rekening Mandiri',
                'type'            => 'bank',
                'initial_balance' => 30000000,
                'branch_id'       => $branchId,
            ],
            [
                'name'            => 'Kas Donasi',
                'type'            => 'cash',
                'initial_balance' => 0,
                'branch_id'       => $branchId,
            ],
        ];

        foreach ($cashbooks as $cashbook) {
            DB::table('cashbooks')->updateOrInsert(['name' => $cashbook['name']], array_merge($cashbook, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
