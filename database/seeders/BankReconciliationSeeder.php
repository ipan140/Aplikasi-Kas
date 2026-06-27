<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BankReconciliationSeeder extends Seeder
{
    public function run(): void
    {
        $cashbookId = DB::table('cashbooks')->where('name', 'Rekening BCA')->value('id');
        if (!$cashbookId) return;

        DB::table('bank_reconciliations')->insert([
            'cashbook_id'       => $cashbookId,
            'period_start'      => '2026-05-01',
            'period_end'        => '2026-05-31',
            'statement_balance' => 47500000,
            'book_balance'      => 47500000,
            'difference'        => 0,
            'status'            => 'balanced',
            'created_at'        => now(),
            'updated_at'        => now(),
        ]);
    }
}
