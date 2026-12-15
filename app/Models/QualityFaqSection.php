<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QualityFaqSection extends Model
{
    public $table = 'quality_faq_sections';

    protected $fillable = [
        'pages_id',
        'badge_text',
        'title',
        'description',
        'image',
        'image_badge_text',
        'image_title',
    ];

    public function items()
    {
        return $this->hasMany(QualityFaqItem::class, 'quality_faq_section_id')
            ->orderBy('id');
    }
}
