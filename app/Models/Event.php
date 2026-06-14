<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'tenant_id',
        'branch_id',
        'cashbook_id',
        'name',
        'description',
        'location',
        'start_date',
        'end_date',
        'budget_amount',
        'image',
        'status',
    ];

    protected $casts = [
        'start_date'    => 'datetime',
        'end_date'      => 'datetime',
        'budget_amount' => 'decimal:2',
        'created_at'    => 'datetime',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function cashbook()
    {
        return $this->belongsTo(Cashbook::class);
    }

    public function budgets()
    {
        return $this->hasMany(EventBudget::class);
    }

    public function participants()
    {
        return $this->hasMany(EventParticipant::class);
    }
}
