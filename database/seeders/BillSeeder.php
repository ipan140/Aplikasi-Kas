<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BillSeeder extends Seeder
{
    public function run(): void
    {
        $cashbookId = DB::table('cashbooks')->where('name', 'Kas Utama')->value('id');

        $bills = [
            [
                'title'       => 'Iuran Bulanan Oktober 2026',
                'amount'      => 100000,
                'due_date'    => '2026-10-10',
                'cashbook_id' => $cashbookId,
                'status'      => 'active',
            ],
            [
                'title'       => 'Iuran Bulanan November 2026',
                'amount'      => 100000,
                'due_date'    => '2026-11-10',
                'cashbook_id' => $cashbookId,
                'status'      => 'active',
            ],
            [
                'title'       => 'Iuran Tahunan 2026',
                'amount'      => 500000,
                'due_date'    => '2026-12-31',
                'cashbook_id' => $cashbookId,
                'status'      => 'active',
            ],
        ];

        foreach ($bills as $bill) {
            DB::table('bills')->updateOrInsert(['title' => $bill['title']], array_merge($bill, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
