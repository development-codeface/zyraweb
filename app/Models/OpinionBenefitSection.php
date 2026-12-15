<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OpinionBenefitSection extends Model
{
    protected $fillable = ['pages_id', 'heading', 'image', 'image_alt'];

    public function benefits()
    {
        return $this->hasMany(OpinionBenefit::class)->orderBy('sort_order')->orderBy('id');
    }
}
