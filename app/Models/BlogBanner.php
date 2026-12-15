<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogBanner extends Model
{
    protected $fillable = ['pages_id', 'title', 'description', 'image'];
}
