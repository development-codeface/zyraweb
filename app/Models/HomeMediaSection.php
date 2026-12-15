<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeMediaSection extends Model
{
    protected $fillable = ['home_media_tab_id', 'title', 'subtitle', 'type', 'sort_order', 'editor_group'];

    public function items()
    {
        return $this->hasMany(HomeMediaItem::class)->orderBy('sort_order')->orderBy('id');
    }
}
