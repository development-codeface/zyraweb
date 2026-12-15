<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OtOperationStat extends Model
{
    protected $fillable = [
        'ot_operation_id',
        'value',
        'label',
        'sort_order',
    ];
}
