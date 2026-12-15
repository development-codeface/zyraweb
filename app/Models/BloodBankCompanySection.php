<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BloodBankCompanySection extends Model
{
    public $table = 'blood_bank_company_sections';

    protected $fillable = [
        'pages_id',
        'title',
        'description',
        'button_text',
        'button_url',
        'created_at',
        'updated_at',
    ];
}
