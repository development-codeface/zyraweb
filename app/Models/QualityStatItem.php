<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QualityStatItem extends Model
{
    public $table = 'quality_stat_items';

    protected $fillable = [
        'quality_stat_section_id',
        'title',
        'value',
        'benchmark',
        'label',
    ];
}
