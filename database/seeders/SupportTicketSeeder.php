<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SupportTicketSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        DB::table('support_tickets')->insert([
            'tenant_id'  => 1,
            'user_id'    => 1, // User pembuat tiket
            'subject'    => 'Error Cetak Laporan',
            'message'    => 'Tombol cetak PDF tidak berfungsi pada modul Laporan Arus Kas.',
            'priority'   => 'high',
            'status'     => 'open', // open, in_progress, resolved, closed
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }
}