<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InterService extends Model
{
     public $table = 'inter_services';

    protected $fillable = [
        'pages_id',
        'title',
        'description',
        'image',
        'opinion_button_text',
        'opinion_button_url',
        'whatsapp_number',
        'services_title',
        'decoration_svg',
    ];

    public function subContents()
    {
        return $this->hasMany(InterSubService::class, 'inter_services_id');
    }
}
