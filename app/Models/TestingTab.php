<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TestingTab extends Model
{
    protected $fillable = [
        'pages_id',
        'heading',
        'content',
        'sort_order',
    ];
}
