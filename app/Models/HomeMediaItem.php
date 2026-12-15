<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeMediaItem extends Model
{
    protected $fillable = ['blog_id', 'title', 'image', 'url', 'video', 'published_at', 'sort_order'];

    protected $casts = ['published_at' => 'date'];

    public function blog()
    {
        return $this->belongsTo(Blog::class);
    }
}
