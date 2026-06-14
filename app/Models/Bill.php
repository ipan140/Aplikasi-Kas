<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bill extends Model
{
    protected $fillable = [
        'tenant_id',
        'cashbook_id',
        'title',
        'description',
        'amount',
        'due_date',
        'recurring',
        'recurring_interval',
        'penalty_type',
        'penalty_amount',
        'penalty_grace_days',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'penalty_amount' => 'decimal:2',
        'due_date' => 'date',
        'recurring' => 'boolean',
        'created_at' => 'datetime',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function cashbook()
    {
        return $this->belongsTo(Cashbook::class);
    }

    public function billMembers()
    {
        return $this->hasMany(BillMember::class);
    }
}
