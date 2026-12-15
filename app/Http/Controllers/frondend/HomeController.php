<?php

namespace App\Http\Controllers\frondend;

use App\Http\Controllers\Controller;
use App\Models\banner;
use Illuminate\Http\Request;
use App\Models\features;
use App\Models\Doctor;
use App\Models\Content;
use App\Models\slider;
use App\Models\Section;
use App\Models\Blog;
use App\Models\Facility;
use App\Models\HomeTeamSection;

class HomeController extends Controller
{
    //
    public function index()
    {
        $data['banner'] = banner::first();
        $data['features'] = features::with('featureContents')->get();
        $data['edit_content'] = Content::with('subContent')->first();
        $data['slider'] = slider::get();
        $data['edit_section'] = Section::with('subContent')->first();
        $data['blog'] = Blog::with('category')->get();
        $data['dcotor_data'] = Doctor::with('doctorDepartments.department')->where('status', 'active')->get();
        $homePageId = $data['banner']?->pages_id;
        $homePageId ??= \App\Models\pages::whereIn('slug', ['home', 'homepage'])->value('id');
        $data['mediaTabs'] = \App\Models\HomeMediaTab::where('pages_id', $homePageId)
            ->with('sections.items.blog.category')->orderBy('sort_order')->orderBy('id')->get()
            ->each(function ($tab) {
                $tab->sections->each(function ($section) {
                    $section->setRelation('items', $section->items->filter(fn ($item) => match ($section->type) {
                        'blog' => $item->blog !== null,
                        'video' => filled($item->video),
                        'news' => filled($item->url),
                        default => false,
                    }));
                });
                $tab->setRelation('sections', $tab->sections->filter(fn ($section) => $section->items->isNotEmpty()));
            })->filter(fn ($tab) => $tab->sections->isNotEmpty())->values();
        $teamSectionQuery = HomeTeamSection::query()->with([
            'items' => function ($query) {
                $query->orderBy('sort_order')->with([
                    'doctor' => function ($doctorQuery) {
                        $doctorQuery->where('status', 'active')->with('doctorDepartments.department');
                    },
                ]);
            },
        ]);
        $data['teamSection'] = $homePageId
            ? $teamSectionQuery->where('pages_id', $homePageId)->first()
            : $teamSectionQuery->first();
        $data['facility'] = Facility::with('content')->first();
        $data['doctors_count'] = Doctor::where('status', 'active')->count();
        $data['display_count'] = $data['doctors_count'] > 0 ? $data['doctors_count'] - 1 : 0;
        return view('frondend.home', $data);
    }
}
