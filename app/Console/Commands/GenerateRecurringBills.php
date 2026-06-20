<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Bill;
use App\Models\BillMember;

class GenerateRecurringBills extends Command
{
    protected $signature = 'app:generate-recurring-bills';
    protected $description = 'Generate tagihan bulanan otomatis untuk anggota';

    public function handle()
    {
        // Cari tagihan yang bersifat 'recurring' (asumsi ada kolom is_recurring)
        $recurringBills = Bill::where('is_recurring', true)->get();

        foreach ($recurringBills as $bill) {
            // Logika: Cari member yang terdaftar di tagihan ini
            $members = BillMember::where('bill_id', $bill->id)->get();

            foreach ($members as $member) {
                // Buat tagihan baru untuk bulan berikutnya
                BillMember::create([
                    'tenant_id' => $bill->tenant_id,
                    'bill_id' => $bill->id,
                    'member_id' => $member->member_id,
                    'amount_due' => $bill->amount,
                    'status' => 'unpaid',
                    'due_date' => now()->addMonth()->format('Y-m-d')
                ]);
            }
        }

        $this->info('Tagihan berulang berhasil dibuat untuk bulan depan.');
    }
}
