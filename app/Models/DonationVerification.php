<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DonationVerification extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'donation_id',
        'verified_by',
        'verified_at',
        'notes'
    ];

    protected $casts = [
        'verified_at' => 'datetime',
    ];

    public function donation()
    {
        return $this->belongsTo(Donation::class);
    }

    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
