<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IcuAccreditation extends Model
{
    protected $fillable = [
        'pages_id',
        'title',
        'description',
    ];

    public function items()
    {
        return $this->hasMany(IcuAccreditationItem::class)->orderBy('sort_order');
    }
}
