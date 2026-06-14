<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalFlow extends Model
{
    protected $fillable = [
        'tenant_id',
        'name',
        'module',
        'min_amount',
        'is_active',
    ];

    protected $casts = [
        'min_amount' => 'decimal:2',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function steps()
    {
        return $this->hasMany(
            ApprovalStep::class,
            'flow_id'
        )->orderBy('step_order');
    }

    public function requests()
    {
        return $this->hasMany(
            ApprovalRequest::class,
            'flow_id'
        );
    }
}
