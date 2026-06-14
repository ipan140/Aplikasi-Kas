<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DonationCampaign extends Model
{
    protected $fillable = [
        'tenant_id',
        'cashbook_id',
        'title',
        'description',
        'target_amount',
        'collected_amount',
        'start_date',
        'end_date',
        'image',
        'is_public',
        'status',
    ];

    protected $casts = [
        'target_amount'    => 'decimal:2',
        'collected_amount' => 'decimal:2',
        'start_date'       => 'date',
        'end_date'         => 'date',
        'is_public'        => 'boolean',
        'created_at'       => 'datetime',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function cashbook()
    {
        return $this->belongsTo(Cashbook::class);
    }

    public function donations()
    {
        return $this->hasMany(Donation::class, 'campaign_id');
    }
}
