<?php

namespace App\Http\Controllers\frondend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DirectorBanner;
use App\Models\DirectorContent;
use App\Models\DirectorPlanSection;
use App\Models\DirectorProjectSection;
use App\Models\pages;

class DirectorsController extends Controller
{
    //
    public function index()
    {
        $data['banner'] = DirectorBanner::first();
        $pageId = $data['banner']?->pages_id ?? pages::where('slug', 'directors')->value('id');
        $data['blogs_data'] = DirectorContent::with('directorBlog')->where('pages_id', $pageId)->first();
        $data['planSection'] = DirectorPlanSection::where('pages_id', $pageId)->first();
        $data['projectSection'] = DirectorProjectSection::with('projects')->where('pages_id', $pageId)->first();
        
        return view('frondend.directors.index',$data);
    }
}
