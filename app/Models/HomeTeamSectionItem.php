<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeTeamSectionItem extends Model
{
    protected $table = 'home_team_section_items';

    protected $fillable = [
        'home_team_section_id',
        'department_id',
        'doctor_id',
        'sort_order',
    ];

    public function section()
    {
        return $this->belongsTo(HomeTeamSection::class, 'home_team_section_id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }
}
