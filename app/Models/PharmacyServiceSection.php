<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PharmacyServiceSection extends Model
{
    protected $fillable = [
        'pages_id',
        'title',
        'description',
    ];

    public function services()
    {
        return $this->hasMany(PharmacyService::class)->orderBy('sort_order');
    }
}
