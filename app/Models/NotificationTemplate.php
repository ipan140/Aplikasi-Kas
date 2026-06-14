<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationTemplate extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'tenant_id',
        'name',
        'channel',
        'subject',
        'body',
        'trigger_event',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
}
