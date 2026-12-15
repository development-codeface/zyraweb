<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeadershipSection extends Model
{
    protected $fillable = ['pages_id', 'subtitle', 'title', 'description'];

    public function leaders()
    {
        return $this->hasMany(Leader::class)->orderBy('sort_order')->orderBy('id');
    }
}
