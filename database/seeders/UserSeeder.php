<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name'     => 'Super Admin',
                'email'    => 'superadmin@guyubkas.com',
                'password' => Hash::make('password123'),
                'role'     => 'super_admin',
            ],
            [
                'name'     => 'Admin Yayasan',
                'email'    => 'admin@yayasan.com',
                'password' => Hash::make('password123'),
                'role'     => 'admin',
            ],
            [
                'name'     => 'Manager Keuangan',
                'email'    => 'manager@yayasan.com',
                'password' => Hash::make('password123'),
                'role'     => 'manager',
            ],
            [
                'name'     => 'Staff Kasir',
                'email'    => 'kasir@yayasan.com',
                'password' => Hash::make('password123'),
                'role'     => 'staff',
            ],
            [
                'name'     => 'John Doe',
                'email'    => 'john@example.com',
                'password' => Hash::make('password123'),
                'role'     => 'member',
            ],
        ];

        foreach ($users as $user) {
            DB::table('users')->updateOrInsert(['email' => $user['email']], array_merge($user, [
                'email_verified_at' => now(),
                'created_at'        => now(),
                'updated_at'        => now(),
            ]));
        }
    }
}
