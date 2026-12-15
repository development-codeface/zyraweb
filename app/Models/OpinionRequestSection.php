<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OpinionRequestSection extends Model
{
    protected $fillable = [
        'pages_id', 'subtitle', 'heading', 'description', 'help_heading',
        'help_description', 'button_text', 'button_link',
    ];
}
