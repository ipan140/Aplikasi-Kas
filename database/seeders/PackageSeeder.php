<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PackageSeeder extends Seeder
{
    public function run(): void
    {
        $packages = [
            [
                'name'              => 'Starter',
                'code'              => 'STR-001',
                'price'             => 0,
                'billing_cycle'     => 'monthly',
                'max_users'         => 3,
                'max_cashbooks'     => 1,
                'max_transactions'  => 500,
                'max_members'       => 50,
                'max_branches'      => 1,
                'is_active'         => true,
            ],
            [
                'name'              => 'Basic Plan',
                'code'              => 'BSC-001',
                'price'             => 79000,
                'billing_cycle'     => 'monthly',
                'max_users'         => 5,
                'max_cashbooks'     => 2,
                'max_transactions'  => 2000,
                'max_members'       => 150,
                'max_branches'      => 1,
                'is_active'         => true,
            ],
            [
                'name'              => 'Premium Plan',
                'code'              => 'PRM-001',
                'price'             => 150000,
                'billing_cycle'     => 'monthly',
                'max_users'         => 10,
                'max_cashbooks'     => 5,
                'max_transactions'  => 10000,
                'max_members'       => 500,
                'max_branches'      => 2,
                'is_active'         => true,
            ],
            [
                'name'              => 'Enterprise',
                'code'              => 'ENT-001',
                'price'             => 350000,
                'billing_cycle'     => 'monthly',
                'max_users'         => 50,
                'max_cashbooks'     => 20,
                'max_transactions'  => 999999, // Changed from null
                'max_members'       => 999999, // Changed from null
                'max_branches'      => 999999, // Changed from null
                'is_active'         => true,
            ],
        ];

        foreach ($packages as $package) {
            DB::table('packages')->updateOrInsert(['code' => $package['code']], array_merge($package, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
