<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DirectorProject extends Model
{
    protected $fillable = ['director_project_section_id', 'heading', 'button_text', 'url', 'image', 'sort_order'];
}
