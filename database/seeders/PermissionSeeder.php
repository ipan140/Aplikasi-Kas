<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            // Transactions
            ['module' => 'Transactions', 'action' => 'view',   'name' => 'view_transactions',   'description' => 'Melihat daftar transaksi'],
            ['module' => 'Transactions', 'action' => 'create', 'name' => 'create_transactions', 'description' => 'Membuat transaksi baru'],
            ['module' => 'Transactions', 'action' => 'edit',   'name' => 'edit_transactions',   'description' => 'Mengedit transaksi'],
            ['module' => 'Transactions', 'action' => 'delete', 'name' => 'delete_transactions', 'description' => 'Menghapus transaksi'],

            // Reports
            ['module' => 'Reports', 'action' => 'view',   'name' => 'view_reports',   'description' => 'Melihat laporan keuangan'],
            ['module' => 'Reports', 'action' => 'export', 'name' => 'export_reports', 'description' => 'Export laporan keuangan'],

            // Members
            ['module' => 'Members', 'action' => 'view',   'name' => 'view_members',   'description' => 'Melihat data anggota'],
            ['module' => 'Members', 'action' => 'manage', 'name' => 'manage_members', 'description' => 'Kelola data anggota'],

            // Bills
            ['module' => 'Bills', 'action' => 'view',   'name' => 'view_bills',      'description' => 'Melihat tagihan'],
            ['module' => 'Bills', 'action' => 'manage', 'name' => 'manage_bills',    'description' => 'Kelola tagihan'],
            ['module' => 'Bills', 'action' => 'verify', 'name' => 'verify_payments', 'description' => 'Verifikasi pembayaran'],

            // Budgets
            ['module' => 'Budgets', 'action' => 'view',   'name' => 'view_budgets',   'description' => 'Melihat anggaran'],
            ['module' => 'Budgets', 'action' => 'manage', 'name' => 'manage_budgets', 'description' => 'Kelola anggaran'],

            // Assets
            ['module' => 'Assets', 'action' => 'view',   'name' => 'view_assets',   'description' => 'Melihat data aset'],
            ['module' => 'Assets', 'action' => 'manage', 'name' => 'manage_assets', 'description' => 'Kelola data aset'],

            // Inventory
            ['module' => 'Inventory', 'action' => 'view',   'name' => 'view_inventory',   'description' => 'Melihat inventaris'],
            ['module' => 'Inventory', 'action' => 'manage', 'name' => 'manage_inventory', 'description' => 'Kelola inventaris'],

            // Users & Roles
            ['module' => 'Users', 'action' => 'manage', 'name' => 'manage_users', 'description' => 'Kelola pengguna'],
            ['module' => 'Roles', 'action' => 'manage', 'name' => 'manage_roles', 'description' => 'Kelola role dan permission'],

            // Approvals
            ['module' => 'Approvals', 'action' => 'approve', 'name' => 'approve_requests', 'description' => 'Menyetujui permintaan persetujuan'],
            ['module' => 'Approvals', 'action' => 'manage',  'name' => 'manage_approvals', 'description' => 'Kelola alur persetujuan'],

            // Donations
            ['module' => 'Donations', 'action' => 'view',   'name' => 'view_donations',   'description' => 'Melihat donasi'],
            ['module' => 'Donations', 'action' => 'manage', 'name' => 'manage_donations', 'description' => 'Kelola kampanye dan donasi'],

            // Events
            ['module' => 'Events', 'action' => 'view',   'name' => 'view_events',   'description' => 'Melihat event'],
            ['module' => 'Events', 'action' => 'manage', 'name' => 'manage_events', 'description' => 'Kelola event'],

            // Settings
            ['module' => 'Settings', 'action' => 'manage', 'name' => 'manage_settings', 'description' => 'Akses pengaturan organisasi'],
        ];

        foreach ($permissions as $permission) {
            DB::table('permissions')->updateOrInsert(
                ['name' => $permission['name']],
                array_merge($permission, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}
