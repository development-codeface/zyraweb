<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AmbulanceFeatureContent extends Model
{
    public $table = 'ambulance_feature_contents';

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'ambulance_contents_id',
        'heading',
        'description',
        'sort_order',
        'created_at',
        'updated_at',
    ];
}
