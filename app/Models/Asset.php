<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    protected $fillable = [
        'tenant_id',
        'branch_id',
        'category_id',
        'name',
        'code',
        'location',
        'purchase_date',
        'purchase_price',
        'current_value',
        'depreciation_type',
        'depreciation_rate',
        'status',
        'image',
        'notes',
    ];

    protected $casts = [
        'purchase_date'     => 'date',
        'purchase_price'    => 'decimal:2',
        'current_value'     => 'decimal:2',
        'depreciation_rate' => 'decimal:4',
        'created_at'        => 'datetime',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function category()
    {
        return $this->belongsTo(AssetCategory::class, 'category_id');
    }

    public function depreciations()
    {
        return $this->hasMany(AssetDepreciation::class);
    }

    public function maintenances()
    {
        return $this->hasMany(AssetMaintenance::class);
    }
}
