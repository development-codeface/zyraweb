<?php

namespace App\Http\Controllers\frondend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Facility;
use App\Models\InterMedicalTrip;
use App\Models\Menu;
use App\Models\FeatureService;
use App\Models\InterContent;
use App\Models\Internationalbanner;
use App\Models\InterService;
use App\Models\InternationalSupportSection;
use App\Models\InternationalIcuTab;
use App\Models\pages;

class InternationalController extends Controller
{
    public function index()
    {
        $page = pages::where('slug', 'hospital-international')->first();

        $data['facility'] = Facility::with('content')->first();
        $data['banner'] = Internationalbanner::first();
        $data['menu'] = Menu::with('contents')->get();
        $data['content'] = FeatureService::with('subContents')->first();
        $data['trip'] = InterMedicalTrip::with('contents.subcontents')
            ->where('pages_id', $page?->id)
            ->first();
        $data['content'] = InterService::with('subContents')
            ->where('pages_id', $page?->id)
            ->first();
        $data['icuTabs'] = InternationalIcuTab::where('pages_id', $page?->id)
            ->orderBy('sort_order')
            ->get();
        $data['icuTabData'] = $data['icuTabs']->map(function ($tab) {
            return [
                'id' => $tab->id,
                'heading' => $tab->heading,
                'bed_count' => $tab->bed_count,
                'content' => $tab->content,
            ];
        })->values();
        $data['section'] = InterContent::with('subContents')
            ->where('pages_id', $page?->id)
            ->first();
        $data['support'] = InternationalSupportSection::where('pages_id', $page?->id)->first();
        return view('frondend.hospital-international.index', $data);
    }
}
