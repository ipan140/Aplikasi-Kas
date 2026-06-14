<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cashbook extends Model
{
    protected $fillable = [
        'tenant_id',
        'branch_id',
        'name',
        'type',
        'balance',
        'initial_balance',
    ];

    protected $casts = [
        'balance' => 'decimal:2',
        'initial_balance' => 'decimal:2',
        'created_at' => 'datetime',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function transfersFrom()
    {
        return $this->hasMany(CashTransfer::class, 'from_cashbook_id');
    }

    public function transfersTo()
    {
        return $this->hasMany(CashTransfer::class, 'to_cashbook_id');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function bills()
    {
        return $this->hasMany(Bill::class);
    }

    public function paymentChannels()
    {
        return $this->hasMany(PaymentChannel::class);
    }

    public function donationCampaigns()
    {
        return $this->hasMany(DonationCampaign::class);
    }

    public function events()
    {
        return $this->hasMany(Event::class);
    }

    public function bankReconciliations()
    {
        return $this->hasMany(BankReconciliation::class);
    }
}
