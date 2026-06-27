<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClosingPeriodSeeder extends Seeder
{
    public function run(): void
    {
        $periods = [
            ['month' => 1, 'year' => 2026, 'closing_date' => '2026-01-31', 'status' => 'closed'],
            ['month' => 2, 'year' => 2026, 'closing_date' => '2026-02-28', 'status' => 'closed'],
            ['month' => 3, 'year' => 2026, 'closing_date' => '2026-03-31', 'status' => 'closed'],
            ['month' => 4, 'year' => 2026, 'closing_date' => '2026-04-30', 'status' => 'closed'],
            ['month' => 5, 'year' => 2026, 'closing_date' => '2026-05-31', 'status' => 'closed'],
        ];

        foreach ($periods as $period) {
            DB::table('closing_periods')->updateOrInsert(
                ['month' => $period['month'], 'year' => $period['year']],
                array_merge($period, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}
