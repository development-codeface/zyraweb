<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BloodGroup extends Model
{
    public const STATUS_LABELS = [0 => 'Not Available', 1 => 'Available', 2 => 'Low', 3 => 'Critical'];

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[(int) $this->status] ?? 'Not Available';
    }

    //
    public $table = 'blood_groups';

    protected $fillable = [
        'pages_id',
        'blood_group',
        'status',
        'created_at',
        'updated_at',
    ];
}
