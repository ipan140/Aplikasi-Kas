<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BudgetSeeder extends Seeder
{
    public function run(): void
    {
        $budgets = [
            [
                'name'       => 'Anggaran Operasional 2026',
                'amount'     => 120000000,
                'start_date' => '2026-01-01',
                'end_date'   => '2026-12-31',
            ],
            [
                'name'       => 'Anggaran IT 2026',
                'amount'     => 50000000,
                'start_date' => '2026-01-01',
                'end_date'   => '2026-12-31',
            ],
            [
                'name'       => 'Anggaran Event Q3 2026',
                'amount'     => 25000000,
                'start_date' => '2026-07-01',
                'end_date'   => '2026-09-30',
            ],
        ];

        foreach ($budgets as $budget) {
            DB::table('budgets')->updateOrInsert(['name' => $budget['name']], array_merge($budget, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
