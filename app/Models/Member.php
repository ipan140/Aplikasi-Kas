<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $fillable = [
        'tenant_id',
        'branch_id',
        'group_id',
        'user_id',
        'member_code',
        'name',
        'photo',
        'phone',
        'email',
        'address',
        'status',
        'join_date',
        'card_number',
        'card_issued_at',
    ];

    protected $casts = [
        'join_date' => 'date',
        'card_issued_at' => 'date',
        'created_at' => 'datetime',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function group()
    {
        return $this->belongsTo(MemberGroup::class, 'group_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function billMembers()
    {
        return $this->hasMany(BillMember::class);
    }

    public function donations()
    {
        return $this->hasMany(Donation::class);
    }

    public function itemLoans()
    {
        return $this->hasMany(ItemLoan::class);
    }

    public function eventParticipants()
    {
        return $this->hasMany(EventParticipant::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }
}
