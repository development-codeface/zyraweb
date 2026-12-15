<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpacialityProductSectionItem extends Model
{
    public const TYPE_TAB = 'tab';
    public const TYPE_ADDITIONAL_INFORMATION = 'additional_information';
    public const TYPE_REVIEW = 'review';

    public $table = 'spaciality_product_section_items';

    protected $fillable = [
        'spaciality_product_section_id',
        'type',
        'label',
        'value',
        'sort_order',
    ];
}
