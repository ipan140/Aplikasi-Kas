<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JournalDetailSeeder extends Seeder
{
    public function run(): void
    {
        $journalId      = DB::table('journals')->where('journal_number', 'JU-202606-001')->value('id');
        $depExpAccountId = DB::table('accounts')->where('code', '504')->value('id'); // Biaya Depresiasi Aset
        $akkDepAccountId = DB::table('accounts')->where('code', '132')->value('id'); // Akumulasi Depresiasi

        if (!$journalId || !$depExpAccountId || !$akkDepAccountId) return;

        $details = [
            // Debit: Biaya Depresiasi Aset
            [
                'journal_id' => $journalId,
                'account_id' => $depExpAccountId,
                'debit'      => 1000000,
                'credit'     => 0,
                'description' => 'Beban depresiasi laptop - Juni 2026',
            ],
            // Credit: Akumulasi Depresiasi
            [
                'journal_id' => $journalId,
                'account_id' => $akkDepAccountId,
                'debit'      => 0,
                'credit'     => 1000000,
                'description' => 'Akumulasi depresiasi aset - Juni 2026',
            ],
        ];

        foreach ($details as $detail) {
            DB::table('journal_details')->insert(array_merge($detail, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
