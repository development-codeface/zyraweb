<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DirectorPlanSection extends Model
{
    protected $fillable = ['pages_id', 'title', 'left_title', 'right_title', 'left_items', 'right_items'];

    protected $casts = ['left_items' => 'array', 'right_items' => 'array'];
}
