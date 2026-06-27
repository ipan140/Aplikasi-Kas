<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NotificationTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $templates = [
            [
                'name'    => 'Template Tagihan WhatsApp',
                'channel' => 'whatsapp',
                'content' => 'Halo {name}, tagihan Anda sebesar {amount} sudah terbit. Mohon segera dibayarkan sebelum {due_date}.',
            ],
            [
                'name'    => 'Template Tagihan Email',
                'channel' => 'email',
                'content' => 'Yth. {name},\n\nKami menginformasikan bahwa tagihan Anda sebesar {amount} telah diterbitkan.\nBatas waktu pembayaran: {due_date}.\n\nTerima kasih.',
            ],
            [
                'name'    => 'Template Donasi Terverifikasi',
                'channel' => 'email',
                'content' => 'Terima kasih, {name}! Donasi Anda sebesar {amount} untuk kampanye {campaign} telah kami terima dan verifikasi.',
            ],
            [
                'name'    => 'Template Approval Diperlukan',
                'channel' => 'system',
                'content' => 'Ada permintaan persetujuan baru dari {requester} yang membutuhkan tindakan Anda.',
            ],
        ];

        foreach ($templates as $template) {
            DB::table('notification_templates')->updateOrInsert(['name' => $template['name']], array_merge($template, [
                'is_active'  => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
