<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisionProjectSection extends Model
{
    protected $fillable = ['pages_id', 'title', 'sub_title'];

    public function projects()
    {
        return $this->hasMany(VisionProject::class)->orderBy('sort_order')->orderBy('id');
    }
}
