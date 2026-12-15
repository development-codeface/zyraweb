<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OpinionBenefit extends Model
{
    protected $fillable = ['opinion_benefit_section_id', 'heading', 'description', 'sort_order'];
}
