<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SupportTicketReplySeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        // Asumsi SupportTicketSeeder membuat tiket dengan ID 1
        DB::table('support_ticket_replies')->insert([
            [
                'support_ticket_id' => 1,
                'user_id'           => 1, // User dari sisi Super Admin/SaaS Admin yang membalas
                'message'           => 'Kami sedang mengecek kendala ini. Mohon tunggu sebentar.',
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'support_ticket_id' => 1,
                'user_id'           => 1,
                'message'           => 'Kendala sudah diperbaiki, silakan coba cetak PDF kembali.',
                'created_at'        => $now->copy()->addMinutes(30),
                'updated_at'        => $now->copy()->addMinutes(30),
            ]
        ]);
    }
}
