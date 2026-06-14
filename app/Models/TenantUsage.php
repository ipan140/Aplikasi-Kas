<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TenantUsage extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'tenant_id',
        'current_users',
        'current_members',
        'current_branches',
        'current_cashbooks',
        'current_transactions',
    ];

    protected $casts = [
        'updated_at' => 'datetime',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
}
