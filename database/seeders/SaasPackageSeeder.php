<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SaasPackageSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        DB::table('packages')->insert([
            [
                'name'             => 'Basic Plan',
                'code'             => 'BSC-001',
                'price'            => 0,
                'billing_cycle'    => 'monthly',
                'max_users'        => 2,
                'max_cashbooks'    => 1,
                'max_transactions' => 500,
                'max_members'      => 50,
                'max_branches'     => 1,
                'is_active'        => true,
                'created_at'       => $now,
                'updated_at'       => $now,
            ],
            [
                'name'             => 'Premium Plan',
                'code'             => 'PRM-001',
                'price'            => 150000,
                'billing_cycle'    => 'monthly',
                'max_users'        => 10,
                'max_cashbooks'    => 5,
                'max_transactions' => 10000,
                'max_members'      => 500,
                'max_branches'     => 2,
                'is_active'        => true,
                'created_at'       => $now,
                'updated_at'       => $now,
            ]
        ]);
    }
}