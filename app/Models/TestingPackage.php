<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TestingPackage extends Model
{
    protected $fillable = [
        'pages_id',
        'title',
        'book_button_text',
        'book_button_url',
        'details_button_text',
        'details_button_url',
        'sort_order',
    ];

    public function features()
    {
        return $this->hasMany(TestingPackageFeature::class)->orderBy('sort_order');
    }
}
