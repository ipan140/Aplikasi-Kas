<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BillInstallment extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'bill_member_id',
        'installment_number',
        'amount',
        'due_date',
        'status',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'due_date' => 'date',
    ];

    public function billMember()
    {
        return $this->belongsTo(BillMember::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'installment_id');
    }
}
