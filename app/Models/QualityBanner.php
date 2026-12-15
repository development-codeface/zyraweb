<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QualityBanner extends Model
{
    public $table = 'quality_banners';

    protected $fillable = [
        'pages_id',
        'badge_text',
        'title',
        'image',
    ];
}
