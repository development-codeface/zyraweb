<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RehabTabSection extends Model
{
    protected $fillable = [
        'pages_id',
        'title',
        'description',
    ];
}
