<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CashTransferSeeder extends Seeder
{
    public function run(): void
    {
        $kasUtamaId  = DB::table('cashbooks')->where('name', 'Kas Utama')->value('id');
        $kasKecilId  = DB::table('cashbooks')->where('name', 'Kas Kecil')->value('id');
        $rekBcaId    = DB::table('cashbooks')->where('name', 'Rekening BCA')->value('id');

        $transfers = [
            [
                'from_cashbook_id' => $rekBcaId,
                'to_cashbook_id'   => $kasUtamaId,
                'amount'           => 5000000,
                'date'             => now()->subDays(20)->toDateString(),
                'description'      => 'Tarik tunai dari bank ke kas',
            ],
            [
                'from_cashbook_id' => $kasUtamaId,
                'to_cashbook_id'   => $kasKecilId,
                'amount'           => 1000000,
                'date'             => now()->subDays(10)->toDateString(),
                'description'      => 'Isi kas kecil untuk operasional',
            ],
        ];

        foreach ($transfers as $transfer) {
            DB::table('cash_transfers')->insert(array_merge($transfer, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
