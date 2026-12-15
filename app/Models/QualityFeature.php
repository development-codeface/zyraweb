<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QualityFeature extends Model
{
    public $table = 'quality_feature_items';

    protected $fillable = [
        'quality_feature_section_id',
        'icon',
        'image',
        'title',
        'description',
    ];
}
