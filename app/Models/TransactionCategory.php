<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionCategory extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'tenant_id',
        'parent_id',
        'name',
        'type',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function parent()
    {
        return $this->belongsTo(TransactionCategory::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(TransactionCategory::class, 'parent_id');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'category_id');
    }

    public function eventBudgets()
    {
        return $this->hasMany(EventBudget::class, 'category_id');
    }

    public function budgetItems()
    {
        return $this->hasMany(BudgetItem::class, 'category_id');
    }
}
