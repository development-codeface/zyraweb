<?php

namespace App\Http\Controllers\frondend;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\IcuAccreditation;
use App\Models\Icu;
use App\Models\IcuCountup;
use App\Models\IcuTab;
use App\Models\Menu;

class IcuController extends Controller
{
    public function index()
    {
        $data['banner'] = Icu::first();
        $pageId = $data['banner']->pages_id ?? null;

        $data['facility'] = Facility::with('content')->first();
        $data['tabs'] = IcuTab::when($pageId, function ($query) use ($pageId) {
                $query->where('pages_id', $pageId);
            })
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
        $data['accreditation'] = IcuAccreditation::with('items')
            ->when($pageId, function ($query) use ($pageId) {
                $query->where('pages_id', $pageId);
            })
            ->first();
        $data['countups'] = IcuCountup::when($pageId, function ($query) use ($pageId) {
                $query->where('pages_id', $pageId);
            })
            ->orderBy('sort_order')
            ->get();
        $data['menu'] = Menu::with('contents')->get();
        return view('frondend.icu.index', $data);
    }
}
