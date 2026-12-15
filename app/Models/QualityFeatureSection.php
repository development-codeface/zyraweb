<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QualityFeatureSection extends Model
{
    public $table = 'quality_feature_sections';

    protected $fillable = [
        'pages_id',
        'badge_text',
        'title',
        'description',
    ];

    public function items()
    {
        return $this->hasMany(QualityFeature::class, 'quality_feature_section_id')
            ->orderBy('id');
    }
}
