<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EventBudgetSeeder extends Seeder
{
    public function run(): void
    {
        $eventId = DB::table('events')->where('name', 'Seminar Keuangan Organisasi')->value('id');
        if (!$eventId) return;

        $budgets = [
            ['event_id' => $eventId, 'description' => 'Sewa Gedung',         'amount' => 5000000, 'type' => 'expense'],
            ['event_id' => $eventId, 'description' => 'Konsumsi Peserta',     'amount' => 3000000, 'type' => 'expense'],
            ['event_id' => $eventId, 'description' => 'Honorarium Pembicara', 'amount' => 2000000, 'type' => 'expense'],
            ['event_id' => $eventId, 'description' => 'Tiket Peserta',        'amount' => 7500000, 'type' => 'income'],
            ['event_id' => $eventId, 'description' => 'Sponsor',              'amount' => 5000000, 'type' => 'income'],
        ];

        foreach ($budgets as $budget) {
            DB::table('event_budgets')->insert(array_merge($budget, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
