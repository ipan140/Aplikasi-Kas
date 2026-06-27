<?php

use App\Http\Controllers\Api\AccountController;
use App\Http\Controllers\Api\ActivityLogController;
use App\Http\Controllers\Api\ApprovalFlowController;
use App\Http\Controllers\Api\ApprovalRequestController;
use App\Http\Controllers\Api\ApprovalRequestLogController;
use App\Http\Controllers\Api\ApprovalStepController;
use App\Http\Controllers\Api\AssetCategoryController;
use App\Http\Controllers\Api\AssetController;
use App\Http\Controllers\Api\AssetDepreciationController;
use App\Http\Controllers\Api\AssetMaintenanceController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BankReconciliationController;
use App\Http\Controllers\Api\BillController;
use App\Http\Controllers\Api\BillInstallmentController;
use App\Http\Controllers\Api\BillMemberController;
use App\Http\Controllers\Api\BranchController;
use App\Http\Controllers\Api\BudgetController;
use App\Http\Controllers\Api\BudgetItemController;
use App\Http\Controllers\Api\CashbookController;
use App\Http\Controllers\Api\CashTransferController;
use App\Http\Controllers\Api\ClosingPeriodController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\DonationCampaignController;
use App\Http\Controllers\Api\DonationController;
use App\Http\Controllers\Api\DonationVerificationController;
use App\Http\Controllers\Api\EventBudgetController;
use App\Http\Controllers\Api\EventController;
use App\Http\Controllers\Api\EventParticipantController;
use App\Http\Controllers\Api\InventoryCategoryController;
use App\Http\Controllers\Api\InventoryItemController;
use App\Http\Controllers\Api\InventoryMovementController;
use App\Http\Controllers\Api\ItemLoanController;
use App\Http\Controllers\Api\JournalController;
use App\Http\Controllers\Api\JournalDetailController;
use App\Http\Controllers\Api\LoginHistoryController;
use App\Http\Controllers\Api\MemberController;
use App\Http\Controllers\Api\MemberGroupController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\NotificationTemplateController;
use App\Http\Controllers\Api\OrganizationController;
use App\Http\Controllers\Api\PackageController;
use App\Http\Controllers\Api\PaymentChannelController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\PaymentVerificationController;
use App\Http\Controllers\Api\PermissionController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\ReminderSettingController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\RoleController;
use App\Http\Controllers\Api\RolePermissionController;
use App\Http\Controllers\Api\SaasRoleController;
use App\Http\Controllers\Api\SaasWebhookLogController;
use App\Http\Controllers\Api\SubscriptionHistoryController;
use App\Http\Controllers\Api\SubscriptionInvoiceController;
use App\Http\Controllers\Api\SupportTicketController;
use App\Http\Controllers\Api\SupportTicketReplyController;
use App\Http\Controllers\Api\TenantController;
use App\Http\Controllers\Api\TenantTrialController;
use App\Http\Controllers\Api\TenantUsageController;
use App\Http\Controllers\Api\TenantUserController;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\UserInvitationController;
use App\Http\Controllers\Api\WebhookController;
use Illuminate\Support\Facades\Route;

// ─── Public Routes ────────────────────────────────────────────────────────────
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

// Webhook publik (tanpa auth) — dua endpoint berbeda sesuai spec
Route::post('/webhooks/payment-gateway', [WebhookController::class, 'handle']);
Route::post('/saas-webhook-logs',        [WebhookController::class, 'handle']);

// ─── Authenticated Routes ─────────────────────────────────────────────────────
Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::get('/me',      [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Profile (tidak perlu tenant.active — akses pribadi user)
    Route::get('/profile',          [ProfileController::class, 'show']);
    Route::put('/profile',          [ProfileController::class, 'update']);
    Route::put('/profile/password', [ProfileController::class, 'changePassword']);

    // ─── Tenant-Scoped Routes ──────────────────────────────────────────────────
    Route::middleware('tenant.active')->group(function () {

        // Dashboard
        Route::get('/dashboard/summary', [DashboardController::class, 'summary']);

        // Accounts (Chart of Accounts)
        Route::apiResource('accounts', AccountController::class);

        // Logs & Histories
        Route::get('/activity-logs',     [ActivityLogController::class, 'index']);
        Route::get('/login-histories',   [LoginHistoryController::class, 'index']);
        Route::get('/saas-webhook-logs', [SaasWebhookLogController::class, 'index']);

        // Approval Flows
        Route::apiResource('approval-flows', ApprovalFlowController::class);
        Route::post('/approval-flows/{flow_id}/steps', [ApprovalStepController::class, 'store']);

        // Approval Requests
        Route::get('/approval-requests',             [ApprovalRequestController::class, 'index']);
        Route::post('/approval-requests',            [ApprovalRequestController::class, 'store']);
        Route::put('/approval-requests/{id}/status', [ApprovalRequestController::class, 'updateStatus']);

        // Approval Request Logs
        Route::get('/approval-requests/{request_id}/logs',  [ApprovalRequestLogController::class, 'index']);
        Route::post('/approval-requests/{request_id}/logs', [ApprovalRequestLogController::class, 'store']);

        // Asset Categories
        Route::apiResource('asset-categories', AssetCategoryController::class);

        // Assets
        Route::get('/assets',  [AssetController::class, 'index']);
        Route::post('/assets', [AssetController::class, 'store']);

        // Asset Depreciations
        Route::get('/asset-depreciations',  [AssetDepreciationController::class, 'index']);
        Route::post('/asset-depreciations', [AssetDepreciationController::class, 'store']);

        // Asset Maintenances
        Route::get('/asset-maintenances',  [AssetMaintenanceController::class, 'index']);
        Route::post('/asset-maintenances', [AssetMaintenanceController::class, 'store']);

        // Bank Reconciliations
        Route::get('/bank-reconciliations',  [BankReconciliationController::class, 'index']);
        Route::post('/bank-reconciliations', [BankReconciliationController::class, 'store']);

        // Bills
        Route::get('/bills',  [BillController::class, 'index']);
        Route::post('/bills', [BillController::class, 'store']);

        // Bill Installments
        Route::get('/bill-installments',  [BillInstallmentController::class, 'index']);
        Route::post('/bill-installments', [BillInstallmentController::class, 'store']);

        // Bill Members
        Route::get('/bill-members',  [BillMemberController::class, 'index']);
        Route::post('/bill-members', [BillMemberController::class, 'store']);

        // Branches
        Route::apiResource('branches', BranchController::class);

        // Budgets
        Route::apiResource('budgets', BudgetController::class);
        Route::get('/budgets/{budget_id}/items',  [BudgetItemController::class, 'index']);
        Route::post('/budgets/{budget_id}/items', [BudgetItemController::class, 'store']);

        // Cashbooks
        Route::get('/cashbooks',  [CashbookController::class, 'index']);
        Route::post('/cashbooks', [CashbookController::class, 'store'])
            ->middleware('tenant.limit:cashbooks');

        // Cash Transfers
        Route::get('/cash-transfers',  [CashTransferController::class, 'index']);
        Route::post('/cash-transfers', [CashTransferController::class, 'store']);

        // Closing Periods
        Route::get('/closing-periods',  [ClosingPeriodController::class, 'index']);
        Route::post('/closing-periods', [ClosingPeriodController::class, 'store'])
            ->middleware('permission:close_period');

        // Donation Campaigns
        Route::get('/donation-campaigns',  [DonationCampaignController::class, 'index']);
        Route::post('/donation-campaigns', [DonationCampaignController::class, 'store']);

        // Donations
        Route::get('/donations',  [DonationController::class, 'index']);
        Route::post('/donations', [DonationController::class, 'store']);

        // Donation Verifications
        Route::post('/donations/{donation_id}/verify', [DonationVerificationController::class, 'verify']);

        // Event Budgets
        Route::get('/event-budgets',  [EventBudgetController::class, 'index']);
        Route::post('/event-budgets', [EventBudgetController::class, 'store']);

        // Events
        Route::get('/events',  [EventController::class, 'index']);
        Route::post('/events', [EventController::class, 'store']);

        // Event Participants
        Route::get('/event-participants',  [EventParticipantController::class, 'index']);
        Route::post('/event-participants', [EventParticipantController::class, 'store']);

        // Inventory Categories
        Route::apiResource('inventory-categories', InventoryCategoryController::class);

        // Inventory Items
        Route::get('/inventory-items',  [InventoryItemController::class, 'index']);
        Route::post('/inventory-items', [InventoryItemController::class, 'store']);

        // Inventory Movements
        Route::get('/inventory-movements',  [InventoryMovementController::class, 'index']);
        Route::post('/inventory-movements', [InventoryMovementController::class, 'store']);

        // Item Loans
        Route::get('/item-loans',  [ItemLoanController::class, 'index']);
        Route::post('/item-loans', [ItemLoanController::class, 'store']);

        // Journals
        Route::get('/journals',      [JournalController::class, 'index']);
        Route::post('/journals',     [JournalController::class, 'store']);
        Route::get('/journals/{id}', [JournalController::class, 'show']);

        // Journal Details
        Route::post('/journals/{journal_id}/details', [JournalDetailController::class, 'store']);
        Route::delete('/journal-details/{id}',        [JournalDetailController::class, 'destroy']);

        // Members
        Route::get('/members',  [MemberController::class, 'index']);
        Route::post('/members', [MemberController::class, 'store'])
            ->middleware('tenant.limit:members');

        // Member Groups
        Route::apiResource('member-groups', MemberGroupController::class);

        // Notifications
        Route::get('/notifications',  [NotificationController::class, 'index']);
        Route::post('/notifications', [NotificationController::class, 'store']);

        // Notification Templates
        Route::apiResource('notification-templates', NotificationTemplateController::class);

        // Organizations — GET /my harus sebelum POST / agar tidak ambiguous
        Route::get('/organizations/my', [OrganizationController::class, 'my']);
        Route::post('/organizations',   [OrganizationController::class, 'upsert']);

        // Packages (SaaS admin)
        Route::apiResource('packages', PackageController::class);

        // Payment Channels
        Route::get('/payment-channels',  [PaymentChannelController::class, 'index']);
        Route::post('/payment-channels', [PaymentChannelController::class, 'store']);

        // Payments
        Route::get('/payments',  [PaymentController::class, 'index']);
        Route::post('/payments', [PaymentController::class, 'store']);

        // Payment Verifications
        Route::post('/payments/{payment_id}/verify', [PaymentVerificationController::class, 'verify']);

        // Permissions
        Route::apiResource('permissions', PermissionController::class);

        // Reminder Settings
        Route::apiResource('reminder-settings', ReminderSettingController::class);

        // Reports
        Route::get('/reports/cash-flow', [ReportController::class, 'cashFlow']);

        // Roles
        Route::apiResource('roles', RoleController::class);

        // Role Permissions
        Route::get('/roles/{role_id}/permissions',  [RolePermissionController::class, 'index']);
        Route::post('/roles/{role_id}/permissions', [RolePermissionController::class, 'sync']);

        // SaaS Roles
        Route::apiResource('saas-roles', SaasRoleController::class);

        // Subscription Histories
        Route::get('/subscriptions/{subscription_id}/histories', [SubscriptionHistoryController::class, 'index']);

        // Subscription Invoices
        Route::get('/subscription-invoices',      [SubscriptionInvoiceController::class, 'index']);
        Route::get('/subscription-invoices/{id}', [SubscriptionInvoiceController::class, 'show']);

        // Support Tickets
        Route::get('/support-tickets',      [SupportTicketController::class, 'index']);
        Route::post('/support-tickets',     [SupportTicketController::class, 'store']);
        Route::get('/support-tickets/{id}', [SupportTicketController::class, 'show']);
        Route::put('/support-tickets/{id}', [SupportTicketController::class, 'update']);

        // Support Ticket Replies
        Route::get('/support-tickets/{ticket_id}/replies',  [SupportTicketReplyController::class, 'index']);
        Route::post('/support-tickets/{ticket_id}/replies', [SupportTicketReplyController::class, 'store']);

        // Tenants
        Route::apiResource('tenants', TenantController::class);

        // Tenant Trials
        Route::get('/tenant-trials',  [TenantTrialController::class, 'index']);
        Route::post('/tenant-trials', [TenantTrialController::class, 'store']);

        // Tenant Usages
        Route::get('/tenant-usages', [TenantUsageController::class, 'index']);

        // Tenant Users
        Route::get('/tenant-users',  [TenantUserController::class, 'index']);
        Route::post('/tenant-users', [TenantUserController::class, 'store']);

        // Transactions
        Route::get('/transactions',  [TransactionController::class, 'index']);
        Route::post('/transactions', [TransactionController::class, 'store'])
            ->middleware('permission:create_transaction');

        // Users Management
        Route::apiResource('users', UserController::class);

        // User Invitations
        Route::get('/user-invitations',  [UserInvitationController::class, 'index']);
        Route::post('/user-invitations', [UserInvitationController::class, 'store']);
    });
});
