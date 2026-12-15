<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QualityAboutTag extends Model
{
    public $table = 'quality_about_tags';

    protected $fillable = [
        'quality_about_section_id',
        'label',
    ];
}
