<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ApprovalFlowSeeder extends Seeder
{
    public function run(): void
    {
        $flows = [
            [
                'name'      => 'Pencairan Dana Besar',
                'module'    => 'transaction',
                'is_active' => true,
            ],
            [
                'name'      => 'Pengajuan Anggaran',
                'module'    => 'budget',
                'is_active' => true,
            ],
            [
                'name'      => 'Pembelian Aset',
                'module'    => 'asset',
                'is_active' => true,
            ],
        ];

        foreach ($flows as $flow) {
            DB::table('approval_flows')->updateOrInsert(['name' => $flow['name']], array_merge($flow, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
