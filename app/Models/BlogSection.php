<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogSection extends Model
{
    protected $fillable = ['anchor_id', 'toc_label', 'heading', 'content', 'image', 'sort_order'];
}
