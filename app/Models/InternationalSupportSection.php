<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InternationalSupportSection extends Model
{
    protected $fillable = [
        'pages_id',
        'title',
        'description',
        'background_image',
        'call_number',
        'whatsapp_number',
        'call_button_text',
        'whatsapp_button_text',
    ];
}
