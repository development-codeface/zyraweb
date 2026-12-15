<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TestingCountup extends Model
{
    public $table = 'testing_countups';

    protected $fillable = [
        'pages_id',
        'value',
        'label',
        'sort_order',
    ];
}