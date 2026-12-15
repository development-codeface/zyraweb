<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Leader extends Model
{
    protected $fillable = ['leadership_section_id', 'name', 'designation', 'description', 'image', 'linkedin_url', 'email_url', 'sort_order'];
}
