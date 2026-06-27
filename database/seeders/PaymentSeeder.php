<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaymentSeeder extends Seeder
{
    public function run(): void
    {
        $channelId  = DB::table('payment_channels')->where('type', 'bank_transfer')->value('id');
        $billMember = DB::table('bill_members')->skip(1)->first();
        if (!$billMember || !$channelId) return;

        DB::table('payments')->insert([
            'payable_type'       => 'App\\Models\\BillMember',
            'payable_id'         => $billMember->id,
            'amount'             => 100000,
            'payment_channel_id' => $channelId,
            'status'             => 'pending',
            'proof_of_payment'   => null,
            'created_at'         => now(),
            'updated_at'         => now(),
        ]);
    }
}
