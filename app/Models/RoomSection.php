<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoomSection extends Model
{
    protected $fillable = [
        'pages_id',
        'title',
        'sub_title',
    ];
}
