<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class NotificationSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        // 1. Notification Templates
        DB::table('notification_templates')->insert([
            'name'       => 'Template Tagihan WhatsApp',
            'channel'    => 'whatsapp',
            'content'    => 'Halo {name}, tagihan Anda sebesar {amount} sudah terbit.',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 2. Notifications (Internal/Sistem)
        DB::table('notifications')->insert([
            'user_id'    => 2, // Sesuaikan dengan ID user yang valid
            'member_id'  => null,
            'title'      => 'Approval Diperlukan',
            'message'    => 'Ada request budget baru yang perlu di-approve.',
            'is_read'    => false,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }
}
