<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalStep extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'flow_id',
        'step_order',
        'role_id',
        'action_if_rejected',
    ];

    public function flow()
    {
        return $this->belongsTo(
            ApprovalFlow::class,
            'flow_id'
        );
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }
}
