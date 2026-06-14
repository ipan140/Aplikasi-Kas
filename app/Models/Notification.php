<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'tenant_id',
        'user_id',
        'member_id',
        'channel',
        'subject',
        'message',
        'reference_type',
        'reference_id',
        'is_read',
        'sent_at',
    ];

    protected $casts = [
        'is_read'    => 'boolean',
        'sent_at'    => 'datetime',
        'created_at' => 'datetime',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }
}
