<?php

namespace App\Http\Controllers\frondend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PharmacyBanner;
use App\Models\PharmacyContent;
use App\Models\PharmacySubContent;
use App\Models\PharmacyPlans;
use App\Models\PharmacyPlansContent;
use App\Models\PharmacyChooseSection;
use App\Models\PharmacyServiceSection;
use App\Models\Facility;

class PharmacyController extends Controller
{
    //
    public function index()
    {
        $data['facility'] = Facility::with('content')->first();
        $data['plans_content'] = PharmacyPlansContent::get();
        $data['plans'] = PharmacyPlans::get();
        $data['content'] = PharmacyContent::with('subContents')->first();
        // dd($data['content']);
        $data['banner'] = PharmacyBanner::get()->first();
        $pageId = $data['banner']->pages_id ?? null;
        $data['serviceSection'] = PharmacyServiceSection::with('services')
            ->when($pageId, function ($query) use ($pageId) {
                $query->where('pages_id', $pageId);
            })
            ->first();
        $data['chooseSection'] = PharmacyChooseSection::with(['benefits', 'locations'])
            ->when($pageId, function ($query) use ($pageId) {
                $query->where('pages_id', $pageId);
            })
            ->first();
        
        return view('frondend.pharmacy.index', $data);
    }
}
