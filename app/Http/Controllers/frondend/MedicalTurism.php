<?php

namespace App\Http\Controllers\frondend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Facility;
use App\Models\Menu;
use App\Models\TurismBanner;
use App\Models\TurismContent;
use App\Models\MedicalTrip;
use App\Models\MedicalTurismSupportSection;
use App\Models\MedicalTurismTab;
use App\Models\pages;

class MedicalTurism extends Controller
{
    public function index()
    {
        $page = pages::where('slug', 'medical-turism')->first();

        $data['facility'] = Facility::with('content')->first();
        $data['banner'] = TurismBanner::first();
        $data['menu'] = Menu::with('contents')->get();
        $data['tabs'] = MedicalTurismTab::where('pages_id', $page?->id)
            ->orderBy('sort_order')
            ->get();
        $data['tabData'] = $data['tabs']->map(function ($tab) {
            return [
                'id' => $tab->id,
                'heading' => $tab->heading,
                'bed_count' => $tab->bed_count,
                'content' => $tab->content,
            ];
        })->values();
        $data['content'] = TurismContent::with('subContents')
            ->where('pages_id', $page?->id)
            ->first();
        $data['trip'] = MedicalTrip::with('contents.subcontents')
            ->where('pages_id', $page?->id)
            ->first();
        $data['support'] = MedicalTurismSupportSection::where('pages_id', $page?->id)->first();
        
       
        return view('frondend.medical-turism.index', $data);
    }
}
