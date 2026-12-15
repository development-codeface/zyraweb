<?php

namespace App\Http\Controllers\frondend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\VisionBanner;
use App\Models\VisionSection;
use App\Models\VisionContent;
use App\Models\VisionProjectSection;
use App\Models\pages;

class VisionController extends Controller
{
    //
    public function index()
    {
        $edit_banner = VisionBanner::first();
        $pageId = $edit_banner?->pages_id ?? pages::whereIn('slug', ['our-vision', 'vision'])->value('id');
        $edit_section = VisionSection::where('pages_id', $pageId)->orderBy('sort_order')->orderBy('id')->get();
        $edit_content = VisionContent::with('subContent')->where('pages_id', $pageId)->first();
        $projectSection = VisionProjectSection::with('projects')->where('pages_id', $pageId)->first();
        
        return view('frondend.vision.index', compact('edit_banner', 'edit_section','edit_content','projectSection'));
    }
}
