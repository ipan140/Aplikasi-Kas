<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClosingPeriod extends Model
{
    protected $fillable = [
        'tenant_id',
        'period_type',
        'period_year',
        'period_month',
        'closing_balance',
        'notes',
        'closed_by',
        'closed_at',
        'status',
    ];

    protected $casts = [
        'closing_balance' => 'decimal:2',
        'closed_at'       => 'datetime',
        'created_at'      => 'datetime',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    // null = yearly closing
    public function closedBy()
    {
        return $this->belongsTo(User::class, 'closed_by');
    }
}
