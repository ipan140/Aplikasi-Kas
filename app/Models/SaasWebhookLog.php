<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaasWebhookLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'tenant_id',
        'provider',
        'event_type',
        'payload',
        'processed',
    ];

    protected $casts = [
        'payload' => 'array',
        'processed' => 'boolean',
        'created_at' => 'datetime',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
}
