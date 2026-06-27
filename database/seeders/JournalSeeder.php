<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JournalSeeder extends Seeder
{
    public function run(): void
    {
        $journals = [
            [
                'journal_number' => 'JU-202606-001',
                'date'           => '2026-06-30',
                'description'    => 'Pencatatan depresiasi aset bulan Juni 2026',
                'status'         => 'posted',
            ],
            [
                'journal_number' => 'JU-202606-002',
                'date'           => '2026-06-30',
                'description'    => 'Penyesuaian kas akhir bulan',
                'status'         => 'posted',
            ],
        ];

        foreach ($journals as $journal) {
            DB::table('journals')->updateOrInsert(['journal_number' => $journal['journal_number']], array_merge($journal, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
