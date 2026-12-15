<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IcuTab extends Model
{
    protected $fillable = [
        'pages_id',
        'heading',
        'bed_count',
        'content',
        'sort_order',
    ];
}
