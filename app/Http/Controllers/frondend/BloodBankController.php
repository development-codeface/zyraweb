<?php

namespace App\Http\Controllers\frondend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BloodBank;
use App\Models\BloodBankCompanySection;
use App\Models\BloodBankContent;
use App\Models\BloodGroup;
use App\Models\Facility;

class BloodBankController extends Controller
{
    //

    public function index()
    {
        $data['blood_banks'] = BloodBank::first();
        $data['blood_contents'] = BloodBankContent::with('sub_content')->first();
        $data['company_section'] = BloodBankCompanySection::first();
        $data['blood_groups'] = BloodGroup::whereIn('status', [0, 1, 2, 3])->get();
         $data['facility'] = Facility::with('content')->first();
        return view('frondend.blood_bank.index',$data);
    }
}
