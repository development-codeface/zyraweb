<?php

namespace App\Http\Controllers\frondend;

use App\Http\Controllers\Controller;
use App\Models\LeadershipBanner;
use App\Models\LeadershipSection;
use App\Models\pages;

class LeadershipController extends Controller
{
    public function index()
    {
        $page = pages::where('slug', 'leadership')->firstOrFail();
        $banner = LeadershipBanner::where('pages_id', $page->id)->first();
        $section = LeadershipSection::with('leaders')->where('pages_id', $page->id)->first();

        return view('frondend.leadership.index', compact('banner', 'section'));
    }
}
