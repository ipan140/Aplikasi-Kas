<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EventParticipantSeeder extends Seeder
{
    public function run(): void
    {
        $eventId = DB::table('events')->where('name', 'Seminar Keuangan Organisasi')->value('id');
        if (!$eventId) return;

        $members = DB::table('members')->where('status', 'active')->take(3)->get();

        foreach ($members as $index => $member) {
            DB::table('event_participants')->updateOrInsert(
                ['event_id' => $eventId, 'member_id' => $member->id],
                [
                    'event_id'   => $eventId,
                    'member_id'  => $member->id,
                    'role'       => $index === 0 ? 'organizer' : 'attendee',
                    'status'     => 'registered',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
