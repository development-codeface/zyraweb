<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QualityMissionItem extends Model
{
    public $table = 'quality_mission_items';

    protected $fillable = [
        'quality_mission_section_id',
        'icon',
        'title',
        'description',
    ];
}