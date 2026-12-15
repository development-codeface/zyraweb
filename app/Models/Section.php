<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
    public $table = 'sections';

    protected $fillable = [
        'pages_id',
        'image',
        'heading',
        'sub_heading',
        'title',
        'sub_title',
        'badge_text',
        'left_kicker_text',
        'primary_button_text',
        'primary_button_url',
        'secondary_button_text',
        'secondary_button_url',
        'right_kicker_text',
    ];

    public function subContent()
    {
        return $this->hasMany(SubSection::class, 'sections_id', 'id');
    }
}
