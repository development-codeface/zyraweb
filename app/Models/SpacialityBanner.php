<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpacialityBanner extends Model
{
    public $table = 'spaciality_banners';

    protected $fillable = [
        'pages_id',
        'department_id',
        'title',
        'description',
        'image',
        'contact_button_text',
        'contact_button_url',
        'primary_button_text',
        'primary_button_url',
    ];
}
