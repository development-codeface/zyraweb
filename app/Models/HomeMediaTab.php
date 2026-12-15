<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeMediaTab extends Model
{
    protected $fillable = ['pages_id', 'name', 'sort_order'];

    public function sections()
    {
        return $this->hasMany(HomeMediaSection::class)->orderBy('sort_order')->orderBy('id');
    }
}
