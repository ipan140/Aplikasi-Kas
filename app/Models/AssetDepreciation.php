<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssetDepreciation extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'tenant_id',
        'asset_id',
        'period_year',
        'period_month',
        'depreciation_amount',
        'book_value',
        'recorded_at',
    ];

    protected $casts = [
        'depreciation_amount' => 'decimal:2',
        'book_value'          => 'decimal:2',
        'recorded_at'         => 'date',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }
}
