<?php

namespace App\Http\Controllers\frondend;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\pages;
use App\Models\QualityAboutSection;
use App\Models\QualityBanner;
use App\Models\QualityFeatureSection;
use App\Models\QualityFaqSection;
use App\Models\QualityMissionSection;
use App\Models\QualityStatSection;

class QualityController extends Controller
{
    public function index()
    {
        $page = pages::with('seo')->where('slug', 'quality')->first();
        $pageId = $page?->id;

        return view('frondend.quality.index', [
            'page' => $page,
            'banner' => QualityBanner::where('pages_id', $pageId)->first(),
            'aboutSection' => QualityAboutSection::with('tags')->where('pages_id', $pageId)->first(),
            'missionSection' => QualityMissionSection::with('items')->where('pages_id', $pageId)->first(),
            'featureSection' => QualityFeatureSection::with('items')->where('pages_id', $pageId)->first(),
            'statSection' => QualityStatSection::with('items')->where('pages_id', $pageId)->first(),
            'faqSection' => QualityFaqSection::with('items')->where('pages_id', $pageId)->first(),
            'facility' => Facility::with('content')->first(),
        ]);
    }
}
