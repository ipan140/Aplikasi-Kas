<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        $cashbookId = DB::table('cashbooks')->where('name', 'Kas Utama')->value('id');

        $transactions = [
            [
                'cashbook_id' => $cashbookId,
                'type'        => 'income',
                'amount'      => 5000000,
                'date'        => now()->subDays(30)->toDateString(),
                'description' => 'Iuran bulanan anggota Oktober',
                'category_id' => null,
            ],
            [
                'cashbook_id' => $cashbookId,
                'type'        => 'income',
                'amount'      => 2000000,
                'date'        => now()->subDays(25)->toDateString(),
                'description' => 'Donasi dari donatur',
                'category_id' => null,
            ],
            [
                'cashbook_id' => $cashbookId,
                'type'        => 'expense',
                'amount'      => 500000,
                'date'        => now()->subDays(20)->toDateString(),
                'description' => 'Beli ATK kantor',
                'category_id' => null,
            ],
            [
                'cashbook_id' => $cashbookId,
                'type'        => 'expense',
                'amount'      => 1500000,
                'date'        => now()->subDays(15)->toDateString(),
                'description' => 'Biaya listrik & air bulan Oktober',
                'category_id' => null,
            ],
            [
                'cashbook_id' => $cashbookId,
                'type'        => 'income',
                'amount'      => 3000000,
                'date'        => now()->subDays(10)->toDateString(),
                'description' => 'Iuran bulanan anggota November',
                'category_id' => null,
            ],
            [
                'cashbook_id' => $cashbookId,
                'type'        => 'expense',
                'amount'      => 750000,
                'date'        => now()->subDays(5)->toDateString(),
                'description' => 'Biaya konsumsi rapat bulanan',
                'category_id' => null,
            ],
        ];

        foreach ($transactions as $transaction) {
            DB::table('transactions')->insert(array_merge($transaction, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
