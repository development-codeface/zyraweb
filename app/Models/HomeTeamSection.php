<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeTeamSection extends Model
{
    protected $table = 'home_team_sections';

    protected $fillable = [
        'pages_id',
        'title',
        'sub_title',
        'button_text',
        'button_url',
    ];

    public function items()
    {
        return $this->hasMany(HomeTeamSectionItem::class, 'home_team_section_id');
    }
}
