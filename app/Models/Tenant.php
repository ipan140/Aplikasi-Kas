<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tenant extends Model
{
    protected $fillable = ['name', 'slug', 'status'];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function settings()
    {
        return $this->hasOne(TenantSetting::class);
    }

    public function trial()
    {
        return $this->hasOne(TenantTrial::class);
    }

    public function usage()
    {
        return $this->hasOne(TenantUsage::class);
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    public function activeSubscription()
    {
        return $this->hasOne(Subscription::class)
            ->where('status', 'active')
            ->latestOfMany();
    }

    public function subscriptionHistories()
    {
        return $this->hasMany(SubscriptionHistory::class);
    }

    public function subscriptionInvoices()
    {
        return $this->hasMany(SubscriptionInvoice::class);
    }

    public function webhookLogs()
    {
        return $this->hasMany(SaasWebhookLog::class);
    }

    public function supportTickets()
    {
        return $this->hasMany(SupportTicket::class);
    }

    public function organizations()
    {
        return $this->hasMany(Organization::class);
    }

    public function branches()
    {
        return $this->hasMany(Branch::class);
    }

    public function roles()
    {
        return $this->hasMany(Role::class);
    }

    public function tenantUsers()
    {
        return $this->hasMany(TenantUser::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'tenant_users');
    }

    public function invitations()
    {
        return $this->hasMany(UserInvitation::class);
    }

    public function memberGroups()
    {
        return $this->hasMany(MemberGroup::class);
    }

    public function members()
    {
        return $this->hasMany(Member::class);
    }

    public function cashbooks()
    {
        return $this->hasMany(Cashbook::class);
    }

    public function cashTransfers()
    {
        return $this->hasMany(CashTransfer::class);
    }

    public function transactionCategories()
    {
        return $this->hasMany(TransactionCategory::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function bills()
    {
        return $this->hasMany(Bill::class);
    }

    public function billMembers()
    {
        return $this->hasMany(BillMember::class);
    }

    public function paymentChannels()
    {
        return $this->hasMany(PaymentChannel::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function approvalFlows()
    {
        return $this->hasMany(ApprovalFlow::class);
    }

    public function approvalRequests()
    {
        return $this->hasMany(ApprovalRequest::class);
    }

    public function donationCampaigns()
    {
        return $this->hasMany(DonationCampaign::class);
    }

    public function donations()
    {
        return $this->hasMany(Donation::class);
    }

    public function assetCategories()
    {
        return $this->hasMany(AssetCategory::class);
    }

    public function assets()
    {
        return $this->hasMany(Asset::class);
    }

    public function assetDepreciations()
    {
        return $this->hasMany(AssetDepreciation::class);
    }

    public function inventoryCategories()
    {
        return $this->hasMany(InventoryCategory::class);
    }

    public function inventoryItems()
    {
        return $this->hasMany(InventoryItem::class);
    }

    public function inventoryMovements()
    {
        return $this->hasMany(InventoryMovement::class);
    }

    public function itemLoans()
    {
        return $this->hasMany(ItemLoan::class);
    }

    public function events()
    {
        return $this->hasMany(Event::class);
    }

    public function accounts()
    {
        return $this->hasMany(Account::class);
    }

    public function journals()
    {
        return $this->hasMany(Journal::class);
    }

    public function budgets()
    {
        return $this->hasMany(Budget::class);
    }

    public function bankReconciliations()
    {
        return $this->hasMany(BankReconciliation::class);
    }

    public function closingPeriods()
    {
        return $this->hasMany(ClosingPeriod::class);
    }

    public function notificationTemplates()
    {
        return $this->hasMany(NotificationTemplate::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function reminderSettings()
    {
        return $this->hasMany(ReminderSetting::class);
    }

    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function loginHistories()
    {
        return $this->hasMany(LoginHistory::class);
    }
}