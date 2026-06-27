<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            // === SYSTEM LEVEL ===
            SaasRoleSeeder::class,
            PackageSeeder::class,
            TenantSeeder::class,
            TenantTrialSeeder::class,

            // === AUTH & USERS ===
            UserSeeder::class,
            TenantUserSeeder::class,
            UserInvitationSeeder::class,

            // === ROLES & PERMISSIONS ===
            RoleSeeder::class,
            PermissionSeeder::class,
            RolePermissionSeeder::class,

            // === ORGANIZATION ===
            OrganizationSeeder::class,
            BranchSeeder::class,

            // === MEMBERS ===
            MemberGroupSeeder::class,
            MemberSeeder::class,

            // === FINANCIAL CORE ===
            AccountSeeder::class,
            CashbookSeeder::class,
            PaymentChannelSeeder::class,
            TransactionSeeder::class,
            CashTransferSeeder::class,

            // === BUDGETS ===
            BudgetSeeder::class,
            BudgetItemSeeder::class,

            // === BILLS ===
            BillSeeder::class,
            BillMemberSeeder::class,
            BillInstallmentSeeder::class,
            PaymentSeeder::class,

            // === ASSETS ===
            AssetCategorySeeder::class,
            AssetSeeder::class,
            AssetDepreciationSeeder::class,
            AssetMaintenanceSeeder::class,

            // === INVENTORY ===
            InventoryCategorySeeder::class,
            InventoryItemSeeder::class,
            InventoryMovementSeeder::class,
            ItemLoanSeeder::class,

            // === EVENTS ===
            EventSeeder::class,
            EventParticipantSeeder::class,
            EventBudgetSeeder::class,

            // === DONATIONS ===
            DonationCampaignSeeder::class,
            DonationSeeder::class,

            // === JOURNALS ===
            JournalSeeder::class,
            JournalDetailSeeder::class,

            // === APPROVALS ===
            ApprovalFlowSeeder::class,
            ApprovalStepSeeder::class,
            ApprovalRequestSeeder::class,
            ApprovalRequestLogSeeder::class,

            // === REPORTS & RECONCILIATION ===
            BankReconciliationSeeder::class,
            ClosingPeriodSeeder::class,

            // === NOTIFICATIONS ===
            NotificationTemplateSeeder::class,
            NotificationSeeder::class,
            ReminderSettingSeeder::class,

            // === SUPPORT ===
            SupportTicketSeeder::class,
            SupportTicketReplySeeder::class,

            // === SUBSCRIPTIONS ===
            SubscriptionInvoiceSeeder::class,
        ]);
    }
}