<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Journal extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'tenant_id',
        'journal_date',
        'reference',
        'description',
        'attachment',
        'created_by',
        'approved_by',
        'status',
    ];

    protected $casts = [
        'journal_date' => 'date',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    // null = auto-generated sistem
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function details()
    {
        return $this->hasMany(JournalDetail::class);
    }
}
