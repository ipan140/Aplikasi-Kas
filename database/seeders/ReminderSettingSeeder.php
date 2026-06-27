<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReminderSettingSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        DB::table('reminder_settings')->insert([
            [
                'name'        => 'Pengingat H-3 Tagihan',
                'days_before' => 3,
                'is_active'   => true,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'name'        => 'Pengingat Hari H Tagihan',
                'days_before' => 0,
                'is_active'   => true,
                'created_at'  => $now,
                'updated_at'  => $now,
            ]
        ]);
    }
}
