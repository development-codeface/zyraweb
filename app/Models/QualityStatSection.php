<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QualityStatSection extends Model
{
    public $table = 'quality_stat_sections';

    protected $fillable = [
        'pages_id',
        'badge_text',
        'title',
        'description',
    ];

    public function items()
    {
        return $this->hasMany(QualityStatItem::class, 'quality_stat_section_id')
            ->orderBy('id');
    }
}