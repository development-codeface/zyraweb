<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OtCountup extends Model
{
    public $table = 'ot_countups';

    protected $fillable = [
        'pages_id',
        'value',
        'label',
        'sort_order',
    ];
}