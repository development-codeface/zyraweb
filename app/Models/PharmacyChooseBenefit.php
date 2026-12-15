<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PharmacyChooseBenefit extends Model
{
    protected $fillable = [
        'pharmacy_choose_section_id',
        'label',
        'sort_order',
    ];
}
