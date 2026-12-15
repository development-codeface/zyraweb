<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeadershipBanner extends Model
{
    protected $fillable = ['pages_id', 'title', 'button_text', 'description', 'image'];
}
