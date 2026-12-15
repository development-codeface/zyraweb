<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DirectorBlog extends Model
{
    //
    public $table = 'director_blogs';

    protected $fillable = [
        'director_contents_id',
        'heading',
        'designation',
        'image',
        'text',
        'linkedin_text',
        'linkedin_url',
        'email_text',
        'email_url',
        'sort_order',
        'created_at',
        'updated_at'
    ];
}
