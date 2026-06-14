<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TenantTrial extends Model
{
    protected $fillable = [
        'tenant_id',
        'started_at',
        'ended_at',
        'status',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'ended_at'   => 'datetime',
        'created_at' => 'datetime',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
}
