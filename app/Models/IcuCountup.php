<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IcuCountup extends Model
{
    public $table = 'icu_countups';

    protected $fillable = [
        'pages_id',
        'value',
        'label',
        'sort_order',
    ];
}