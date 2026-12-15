<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpacialityClientSectionItem extends Model
{
    public $table = 'spaciality_client_section_items';

    protected $fillable = [
        'spaciality_client_section_id',
        'image',
        'sort_order',
    ];
}
