<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RehabOperationItem extends Model
{
    protected $fillable = [
        'rehab_operation_id',
        'title',
        'description',
        'sort_order',
    ];
}
