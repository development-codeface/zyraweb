<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QualityAboutSection extends Model
{
    public $table = 'quality_about_sections';

    protected $fillable = [
        'pages_id',
        'badge_text',
        'title',
        'description',
        'image',
    ];

    public function tags()
    {
        return $this->hasMany(QualityAboutTag::class, 'quality_about_section_id')
            ->orderBy('id');
    }
}
