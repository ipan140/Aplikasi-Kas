<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $branchId = DB::table('branches')->where('code', 'PUSAT')->value('id');

        $events = [
            [
                'name'       => 'Seminar Keuangan Organisasi',
                'start_date' => now()->addDays(10)->format('Y-m-d 09:00:00'),
                'end_date'   => now()->addDays(10)->format('Y-m-d 15:00:00'),
                'location'   => 'Aula Utama Kantor Pusat',
                'branch_id'  => $branchId,
                'status'     => 'upcoming',
            ],
            [
                'name'       => 'Rapat Anggota Tahunan 2026',
                'start_date' => now()->addDays(30)->format('Y-m-d 08:00:00'),
                'end_date'   => now()->addDays(30)->format('Y-m-d 17:00:00'),
                'location'   => 'Hotel Grand Mercure',
                'branch_id'  => $branchId,
                'status'     => 'upcoming',
            ],
            [
                'name'       => 'Bakti Sosial Lebaran',
                'start_date' => now()->subDays(60)->format('Y-m-d 07:00:00'),
                'end_date'   => now()->subDays(60)->format('Y-m-d 14:00:00'),
                'location'   => 'Desa Ciawi, Bogor',
                'branch_id'  => $branchId,
                'status'     => 'completed',
            ],
        ];

        foreach ($events as $event) {
            DB::table('events')->updateOrInsert(['name' => $event['name']], array_merge($event, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}