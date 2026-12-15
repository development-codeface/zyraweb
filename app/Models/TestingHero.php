<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TestingHero extends Model
{
    protected $fillable = [
        'pages_id',
        'title',
        'description',
        'primary_button_text',
        'primary_button_url',
    ];

    public function badges()
    {
        return $this->hasMany(TestingHeroBadge::class)->orderBy('sort_order');
    }
}
