<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IcuAccreditationItem extends Model
{
    protected $fillable = [
        'icu_accreditation_id',
        'icon',
        'title',
        'description',
        'card_theme',
        'sort_order',
    ];
}
