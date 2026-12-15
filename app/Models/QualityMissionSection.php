<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QualityMissionSection extends Model
{
    public $table = 'quality_mission_sections';

    protected $fillable = [
        'pages_id',
        'badge_text',
        'title',
        'description',
    ];

    public function items()
    {
        return $this->hasMany(QualityMissionItem::class, 'quality_mission_section_id')->orderBy('id');
    }
}
