<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalRequestLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'request_id',
        'step_order',
        'acted_by',
        'action',
        'notes',
        'acted_at',
    ];

    protected $casts = [
        'acted_at' => 'datetime',
    ];

    public function request()
    {
        return $this->belongsTo(
            ApprovalRequest::class,
            'request_id'
        );
    }

    public function actedBy()
    {
        return $this->belongsTo(
            User::class,
            'acted_by'
        );
    }
}
