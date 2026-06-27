<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $rolePermissions = [
            'Owner' => [
                'view_transactions',
                'create_transactions',
                'edit_transactions',
                'delete_transactions',
                'view_reports',
                'export_reports',
                'view_members',
                'manage_members',
                'view_bills',
                'manage_bills',
                'verify_payments',
                'view_budgets',
                'manage_budgets',
                'view_assets',
                'manage_assets',
                'view_inventory',
                'manage_inventory',
                'manage_users',
                'manage_roles',
                'approve_requests',
                'manage_approvals',
                'view_donations',
                'manage_donations',
                'view_events',
                'manage_events',
                'manage_settings',
            ],
            'Manager Keuangan' => [
                'view_transactions',
                'create_transactions',
                'edit_transactions',
                'view_reports',
                'export_reports',
                'view_members',
                'view_bills',
                'manage_bills',
                'verify_payments',
                'view_budgets',
                'manage_budgets',
                'view_assets',
                'manage_assets',
                'approve_requests',
                'manage_approvals',
                'view_donations',
                'view_events',
            ],
            'Bendahara' => [
                'view_transactions',
                'create_transactions',
                'view_reports',
                'view_members',
                'view_bills',
                'manage_bills',
                'verify_payments',
                'view_budgets',
                'view_assets',
                'view_inventory',
                'view_donations',
                'view_events',
            ],
            'Staff' => [
                'view_transactions',
                'create_transactions',
                'view_members',
                'view_bills',
                'view_budgets',
                'view_inventory',
                'manage_inventory',
                'view_events',
                'manage_events',
            ],
            'Auditor' => [
                'view_transactions',
                'view_reports',
                'export_reports',
                'view_members',
                'view_bills',
                'view_budgets',
                'view_assets',
                'view_inventory',
                'view_donations',
                'view_events',
            ],
        ];

        foreach ($rolePermissions as $roleName => $permissionNames) {
            $roleId = DB::table('roles')->where('name', $roleName)->value('id');
            if (!$roleId) continue;

            $permissionIds = DB::table('permissions')
                ->whereIn('name', $permissionNames)
                ->pluck('id')
                ->toArray();

            foreach ($permissionIds as $permissionId) {
                DB::table('role_permissions')->updateOrInsert(
                    ['role_id' => $roleId, 'permission_id' => $permissionId],
                    ['role_id' => $roleId, 'permission_id' => $permissionId]
                );
            }
        }
    }
}
