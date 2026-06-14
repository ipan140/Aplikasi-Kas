<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BankReconciliation extends Model
{
    protected $fillable = [
        'tenant_id',
        'cashbook_id',
        'period_year',
        'period_month',
        'bank_statement_balance',
        'system_balance',
        'difference',
        'statement_file',
        'notes',
        'reconciled_by',
        'reconciled_at',
        'status',
    ];

    protected $casts = [
        'bank_statement_balance' => 'decimal:2',
        'system_balance'         => 'decimal:2',
        'difference'             => 'decimal:2',
        'reconciled_at'          => 'datetime',
        'created_at'             => 'datetime',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function cashbook()
    {
        return $this->belongsTo(Cashbook::class);
    }

    public function reconciledBy()
    {
        return $this->belongsTo(User::class, 'reconciled_by');
    }
}
