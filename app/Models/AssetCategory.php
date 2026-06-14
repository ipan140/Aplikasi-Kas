<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssetCategory extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'tenant_id',
        'name'
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function assets()
    {
        return $this->hasMany(Asset::class, 'category_id');
    }
}
