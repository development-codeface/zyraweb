<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpacialityTeamSection extends Model
{
    public $table = 'spaciality_team_sections';

    protected $fillable = [
        'pages_id',
        'department_id',
        'title',
        'sub_title',
        'description',
    ];
}
