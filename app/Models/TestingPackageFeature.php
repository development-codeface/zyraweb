<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TestingPackageFeature extends Model
{
    protected $fillable = [
        'testing_package_id',
        'label',
        'sort_order',
    ];
}
