<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaymentChannelSeeder extends Seeder
{
    public function run(): void
    {
        $bcaCashbookId     = DB::table('cashbooks')->where('name', 'Rekening BCA')->value('id');
        $mandiriCashbookId = DB::table('cashbooks')->where('name', 'Rekening Mandiri')->value('id');
        $kasUtamaId        = DB::table('cashbooks')->where('name', 'Kas Utama')->value('id');

        $channels = [
            [
                'name'           => 'Bank BCA',
                'type'           => 'bank_transfer',
                'account_number' => '1234567890',
                'account_name'   => 'Yayasan Bakti Nusantara',
                'cashbook_id'    => $bcaCashbookId,
                'is_active'      => true,
            ],
            [
                'name'           => 'Bank Mandiri',
                'type'           => 'bank_transfer',
                'account_number' => '0987654321',
                'account_name'   => 'Yayasan Bakti Nusantara',
                'cashbook_id'    => $mandiriCashbookId,
                'is_active'      => true,
            ],
            [
                'name'           => 'Tunai / Cash',
                'type'           => 'cash',
                'account_number' => '-',
                'account_name'   => 'Kas Utama',
                'cashbook_id'    => $kasUtamaId,
                'is_active'      => true,
            ],
            [
                'name'           => 'QRIS',
                'type'           => 'qris',
                'account_number' => 'QRIS-YBN-001',
                'account_name'   => 'Yayasan Bakti Nusantara',
                'cashbook_id'    => $bcaCashbookId,
                'is_active'      => true,
            ],
        ];

        foreach ($channels as $channel) {
            DB::table('payment_channels')->updateOrInsert(
                ['account_number' => $channel['account_number']],
                array_merge($channel, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}
