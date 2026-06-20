<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Subscription;
use App\Models\Tenant;

class CheckExpiredSubscriptions extends Command
{
    protected $signature = 'app:check-expired-subscriptions';
    protected $description = 'Nonaktifkan langganan yang sudah kedaluwarsa';

    public function handle()
    {
        $now = now();
        // Cari langganan yang aktif tapi sudah lewat tanggal berakhir
        $expired = Subscription::where('status', 'active')
            ->where('end_date', '<', $now)
            ->get();

        foreach ($expired as $sub) {
            $sub->update(['status' => 'expired']);
            Tenant::where('id', $sub->tenant_id)->update(['status' => 'suspended']);
            $this->info("Tenant {$sub->tenant_id} telah disuspend karena langganan berakhir.");
        }

        $this->info('Pengecekan langganan selesai.');
    }
}
