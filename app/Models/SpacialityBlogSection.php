<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpacialityBlogSection extends Model
{
    protected $fillable = [
        'pages_id',
        'department_id',
        'title',
    ];

    public function blogs()
    {
        return $this->belongsToMany(Blog::class, 'spaciality_blog_selections', 'section_id', 'blog_id')
            ->withPivot('sort_order')->orderByPivot('sort_order');
    }
}
