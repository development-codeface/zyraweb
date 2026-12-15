<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DirectorProjectSection extends Model
{
    protected $fillable = ['pages_id', 'title', 'sub_title'];

    public function projects()
    {
        return $this->hasMany(DirectorProject::class)->orderBy('sort_order')->orderBy('id');
    }
}
