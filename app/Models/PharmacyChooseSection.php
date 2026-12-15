<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PharmacyChooseSection extends Model
{
    protected $fillable = [
        'pages_id',
        'benefits_title',
        'locations_title',
    ];

    public function benefits()
    {
        return $this->hasMany(PharmacyChooseBenefit::class)->orderBy('sort_order');
    }

    public function locations()
    {
        return $this->hasMany(PharmacyLocation::class)->orderBy('sort_order');
    }
}
