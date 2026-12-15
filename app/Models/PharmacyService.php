<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PharmacyService extends Model
{
    protected $fillable = [
        'pharmacy_service_section_id',
        'icon',
        'title',
        'description',
        'sort_order',
    ];
}
