<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DonationSeeder extends Seeder
{
    public function run(): void
    {
        $campaignId = DB::table('donation_campaigns')->where('title', 'Bantuan Bencana Alam Sulawesi')->value('id');
        $channelId  = DB::table('payment_channels')->where('type', 'bank_transfer')->value('id');
        $memberId   = DB::table('members')->where('member_code', 'MBR-002')->value('id');

        if (!$campaignId || !$channelId) return;

        $donations = [
            [
                'campaign_id'        => $campaignId,
                'member_id'          => $memberId,
                'donor_name'         => 'Siti Rahayu',
                'amount'             => 1000000,
                'payment_channel_id' => $channelId,
                'status'             => 'verified',
            ],
            [
                'campaign_id'        => $campaignId,
                'member_id'          => null,
                'donor_name'         => 'Hamba Allah',
                'amount'             => 500000,
                'payment_channel_id' => $channelId,
                'status'             => 'pending',
            ],
            [
                'campaign_id'        => $campaignId,
                'member_id'          => null,
                'donor_name'         => 'Bapak Dermawan',
                'amount'             => 2500000,
                'payment_channel_id' => $channelId,
                'status'             => 'verified',
            ],
        ];

        foreach ($donations as $donation) {
            DB::table('donations')->insert(array_merge($donation, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
