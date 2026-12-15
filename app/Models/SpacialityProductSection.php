<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpacialityProductSection extends Model
{
    public $table = 'spaciality_product_sections';

    protected $fillable = [
        'pages_id',
        'department_id',
        'title',
        'intro_text',
        'description_content',
    ];

    public function items()
    {
        return $this->hasMany(SpacialityProductSectionItem::class, 'spaciality_product_section_id')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function tabs()
    {
        return $this->items()->where('type', SpacialityProductSectionItem::TYPE_TAB);
    }
}
