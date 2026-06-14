<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    protected $fillable = [
        'tenant_id',
        'campaign_id',
        'member_id',
        'donor_name',
        'donor_phone',
        'amount',
        'payment_channel_id',
        'proof_file',
        'receipt_file',
        'message',
        'is_anonymous',
        'certificate_file',
        'status',
        'donated_at',
    ];

    protected $casts = [
        'amount'       => 'decimal:2',
        'is_anonymous' => 'boolean',
        'donated_at'   => 'datetime',
        'created_at'   => 'datetime',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function campaign()
    {
        return $this->belongsTo(DonationCampaign::class, 'campaign_id');
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function paymentChannel()
    {
        return $this->belongsTo(PaymentChannel::class);
    }

    public function verification()
    {
        return $this->hasOne(DonationVerification::class);
    }
}
