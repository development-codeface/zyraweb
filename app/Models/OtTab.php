<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OtTab extends Model
{
    protected $fillable = [
        'pages_id',
        'heading',
        'content',
        'sort_order',
    ];
}
