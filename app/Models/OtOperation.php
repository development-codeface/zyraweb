<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OtOperation extends Model
{
    protected $fillable = [
        'pages_id',
        'title',
        'description',
    ];

    public function stats()
    {
        return $this->hasMany(OtOperationStat::class)->orderBy('sort_order');
    }
}
