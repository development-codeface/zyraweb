<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicalTurismTab extends Model
{
    protected $fillable = [
        'pages_id',
        'heading',
        'bed_count',
        'content',
        'sort_order',
    ];
}
