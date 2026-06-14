<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalRequest extends Model
{
    protected $fillable = [
        'tenant_id',
        'flow_id',
        'reference_type',
        'reference_id',
        'current_step',
        'status',
        'requested_by',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function flow()
    {
        return $this->belongsTo(
            ApprovalFlow::class,
            'flow_id'
        );
    }

    public function requestedBy()
    {
        return $this->belongsTo(
            User::class,
            'requested_by'
        );
    }

    public function logs()
    {
        return $this->hasMany(
            ApprovalRequestLog::class,
            'request_id'
        );
    }
}
