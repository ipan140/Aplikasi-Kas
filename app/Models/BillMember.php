<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BillMember extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'tenant_id',
        'bill_id',
        'member_id',
        'amount',
        'discount_amount',
        'penalty_amount',
        'status',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'penalty_amount' => 'decimal:2',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function bill()
    {
        return $this->belongsTo(Bill::class);
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function installments()
    {
        return $this->hasMany(BillInstallment::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
