<?php

namespace App\Http\Controllers\frondend;

use App\Http\Controllers\Controller;
use App\Models\RehabBanner;
use App\Models\RehabOperation;
use App\Models\RehabTab;
use App\Models\RehabTabSection;
use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Facility;
use App\Models\FeatureService;

class RehabController extends Controller
{
    public function index()
    {
        $data['facility'] = Facility::with('content')->first();
        $data['banner'] = RehabBanner::first();
        $data['menu'] = Menu::with('contents')->get();
        $data['content'] = FeatureService::with('subContents')->first();
        $pageId = $data['banner']?->pages_id;
        $data['tabs'] = RehabTab::when($pageId, function ($query) use ($pageId) {
                $query->where('pages_id', $pageId);
            })
            ->orderBy('sort_order')
            ->get();
        $data['tabSection'] = RehabTabSection::when($pageId, function ($query) use ($pageId) {
                $query->where('pages_id', $pageId);
            })
            ->first();
        $data['operation'] = RehabOperation::with('items')
            ->when($pageId, function ($query) use ($pageId) {
                $query->where('pages_id', $pageId);
            })
            ->first();
        
        return view('frondend.rehab.index', $data);
    }
}
