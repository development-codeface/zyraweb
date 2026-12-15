<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TestingQuickBooking extends Model
{
    protected $fillable = [
        'pages_id',
        'eyebrow',
        'title',
        'image',
    ];
}
