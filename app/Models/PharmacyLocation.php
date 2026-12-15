<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PharmacyLocation extends Model
{
    protected $fillable = [
        'pharmacy_choose_section_id',
        'title',
        'hours',
        'description',
        'sort_order',
    ];
}
