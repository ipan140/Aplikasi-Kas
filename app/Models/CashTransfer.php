<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CashTransfer extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'tenant_id',
        'from_cashbook_id',
        'to_cashbook_id',
        'amount',
        'transfer_date',
        'proof_file',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'transfer_date' => 'datetime',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function fromCashbook()
    {
        return $this->belongsTo(Cashbook::class, 'from_cashbook_id');
    }

    public function toCashbook()
    {
        return $this->belongsTo(Cashbook::class, 'to_cashbook_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
