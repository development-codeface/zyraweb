<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TestingHeroBadge extends Model
{
    protected $fillable = [
        'testing_hero_id',
        'label',
        'sort_order',
    ];
}
