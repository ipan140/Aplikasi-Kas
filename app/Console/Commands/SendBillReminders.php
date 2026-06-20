<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\BillMember;
use Illuminate\Support\Facades\Log;

class SendBillReminders extends Command
{
    protected $signature = 'app:send-bill-reminders';
    protected $description = 'Kirim pengingat tagihan yang akan jatuh tempo';

    public function handle()
    {
        $threeDaysFromNow = now()->addDays(3)->format('Y-m-d');

        $dueBills = BillMember::where('status', 'unpaid')
            ->where('due_date', $threeDaysFromNow)
            ->with('member')
            ->get();

        foreach ($dueBills as $billMember) {
            $member = $billMember->member;

            // Logika pengiriman (Bisa pakai Mail, SMS, atau WhatsApp Gateway)
            Log::info("Mengirim pengingat ke {$member->email} untuk tagihan {$billMember->amount_due}");

            $this->info("Pengingat dikirim ke: {$member->name}");
        }

        $this->info('Pengingat tagihan selesai diproses.');
    }
}
