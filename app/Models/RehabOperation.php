<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RehabOperation extends Model
{
    protected $fillable = [
        'pages_id',
        'title',
        'description',
    ];

    public function items()
    {
        return $this->hasMany(RehabOperationItem::class)->orderBy('sort_order');
    }
}
