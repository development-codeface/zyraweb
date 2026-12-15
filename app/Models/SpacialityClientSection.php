<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpacialityClientSection extends Model
{
    public $table = 'spaciality_client_sections';

    protected $fillable = [
        'pages_id',
        'department_id',
        'title',
    ];

    public function items()
    {
        return $this->hasMany(SpacialityClientSectionItem::class, 'spaciality_client_section_id')
            ->orderBy('sort_order')
            ->orderBy('id');
    }
}
