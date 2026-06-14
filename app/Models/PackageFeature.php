<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PackageFeature extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'package_id',
        'feature_code',
        'feature_name',
        'feature_value',
    ];

    public function package()
    {
        return $this->belongsTo(Package::class);
    }
}
