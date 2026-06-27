<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DonationCampaignSeeder extends Seeder
{
    public function run(): void
    {
        $cashbookId = DB::table('cashbooks')->where('name', 'Kas Donasi')->value('id');

        $campaigns = [
            [
                'title'         => 'Bantuan Bencana Alam Sulawesi',
                'target_amount' => 50000000,
                'start_date'    => now()->subDays(20)->toDateString(),
                'end_date'      => now()->addDays(40)->toDateString(),
                'cashbook_id'   => $cashbookId,
                'status'        => 'active',
                'description'   => 'Penggalangan dana untuk korban bencana alam',
            ],
            [
                'title'         => 'Beasiswa Anak Yatim 2026',
                'target_amount' => 100000000,
                'start_date'    => now()->subDays(5)->toDateString(),
                'end_date'      => now()->addDays(90)->toDateString(),
                'cashbook_id'   => $cashbookId,
                'status'        => 'active',
                'description'   => 'Program beasiswa untuk anak yatim berprestasi',
            ],
            [
                'title'         => 'Pembangunan Masjid Al-Hidayah',
                'target_amount' => 200000000,
                'start_date'    => now()->subDays(120)->toDateString(),
                'end_date'      => now()->subDays(30)->toDateString(),
                'cashbook_id'   => $cashbookId,
                'status'        => 'completed',
                'description'   => 'Dana pembangunan masjid komunitas',
            ],
        ];

        foreach ($campaigns as $campaign) {
            DB::table('donation_campaigns')->updateOrInsert(['title' => $campaign['title']], array_merge($campaign, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
