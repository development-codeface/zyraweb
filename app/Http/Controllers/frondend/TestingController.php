<?php

namespace App\Http\Controllers\frondend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Facility;
use App\Models\Menu;
use App\Models\TestingBanner;
use App\Models\TestingCountup;
use App\Models\TestingHero;
use App\Models\TestingPackage;
use App\Models\TestingPackageSection;
use App\Models\TestingQuickBooking;
use App\Models\TestingService;
use App\Models\TestingTab;

class TestingController extends Controller
{
    public function index()
    {
        $data['facility'] = Facility::with('content')->first();
        $data['banner'] = TestingBanner::first();
        $pageId = $data['banner']->pages_id ?? null;
        $data['countups'] = TestingCountup::when($pageId, function ($query) use ($pageId) {
                $query->where('pages_id', $pageId);
            })
            ->orderBy('sort_order')
            ->get();
        $data['menu'] = Menu::with('contents')->get();
        $data['content'] = TestingService::with('subContents')->first();
        $data['hero'] = TestingHero::with('badges')
            ->when($pageId, function ($query) use ($pageId) {
                $query->where('pages_id', $pageId);
            })
            ->first();
        $data['tabs'] = TestingTab::when($pageId, function ($query) use ($pageId) {
                $query->where('pages_id', $pageId);
            })
            ->orderBy('sort_order')
            ->get();
        $data['tabData'] = $data['tabs']->map(function ($tab) {
            return [
                'id' => $tab->id,
                'heading' => $tab->heading,
                'content' => $tab->content,
            ];
        })->values();
        $data['packageSection'] = TestingPackageSection::when($pageId, function ($query) use ($pageId) {
                $query->where('pages_id', $pageId);
            })
            ->first();
        $data['packages'] = TestingPackage::with('features')
            ->when($pageId, function ($query) use ($pageId) {
                $query->where('pages_id', $pageId);
            })
            ->orderBy('sort_order')
            ->get();
        $data['quickBooking'] = TestingQuickBooking::when($pageId, function ($query) use ($pageId) {
                $query->where('pages_id', $pageId);
            })
            ->first();
        return view('frondend.testing.index', $data);
    }
}
