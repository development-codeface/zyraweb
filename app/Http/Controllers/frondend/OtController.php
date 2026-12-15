<?php

namespace App\Http\Controllers\frondend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Facility;
use App\Models\OtBanner;
use App\Models\OtCountup;
use App\Models\Menu;
use App\Models\OtOperation;
use App\Models\OtTab;
use App\Models\OtTabSection;

class OtController extends Controller
{
    public function index()
    {
        $data['facility'] = Facility::with('content')->first();
        $data['banner'] = OtBanner::first();
        $pageId = $data['banner']->pages_id ?? null;
        $data['countups'] = OtCountup::when($pageId, function ($query) use ($pageId) {
                $query->where('pages_id', $pageId);
            })
            ->orderBy('sort_order')
            ->get();
        $data['menu'] = Menu::with('contents')->get();
        $data['tabs'] = OtTab::when($pageId, function ($query) use ($pageId) {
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
        $data['tabSection'] = OtTabSection::when($pageId, function ($query) use ($pageId) {
                $query->where('pages_id', $pageId);
            })
            ->first();
        $data['operation'] = OtOperation::with('stats')
            ->when($pageId, function ($query) use ($pageId) {
                $query->where('pages_id', $pageId);
            })
            ->first();

        return view('frondend.hospital_ot.index', $data);
    }
}
