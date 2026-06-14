<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemLoan extends Model
{
    protected $fillable = [
        'tenant_id',
        'item_id',
        'member_id',
        'quantity',
        'loan_date',
        'expected_return_date',
        'actual_return_date',
        'notes',
        'status',
    ];

    protected $casts = [
        'loan_date'            => 'date',
        'expected_return_date' => 'date',
        'actual_return_date'   => 'date',
        'created_at'           => 'datetime',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function item()
    {
        return $this->belongsTo(InventoryItem::class, 'item_id');
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }
}
