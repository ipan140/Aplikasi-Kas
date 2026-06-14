<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'tenant_id',
        'bill_member_id',
        'installment_id',
        'payment_channel_id',
        'created_by',
        'amount',
        'payment_date',
        'proof_file',
        'receipt_number',
        'receipt_file',
        'notes',
        'status',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payment_date' => 'datetime',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function billMember()
    {
        return $this->belongsTo(BillMember::class);
    }

    public function installment()
    {
        return $this->belongsTo(BillInstallment::class, 'installment_id');
    }

    public function paymentChannel()
    {
        return $this->belongsTo(PaymentChannel::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function verification()
    {
        return $this->hasOne(PaymentVerification::class);
    }
}
