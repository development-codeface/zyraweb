<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QualityFaqItem extends Model
{
    public $table = 'quality_faq_items';

    protected $fillable = [
        'quality_faq_section_id',
        'question',
        'answer',
    ];
}