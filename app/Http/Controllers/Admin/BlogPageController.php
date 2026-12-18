<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogBanner;
use App\Models\pages;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BlogPageController extends Controller
{
    public function create(int $id)
    {
        $page = pages::with('seo')->whereIn('slug', ['blog', 'blogs'])->findOrFail($id);
        $banner = BlogBanner::where('pages_id', $id)->first();
        $seo = $page->seo;

        return view('admin.blog.page', compact('page', 'banner', 'seo'));
    }

    public function store(Request $request)
    {
        \App\Support\CmsValidation::validate($request, ['pages_id' => 'required|integer']);
        $page = pages::whereIn('slug', ['blog', 'blogs'])->findOrFail($request->pages_id);
        $banner = BlogBanner::where('pages_id', $page->id)->first();
        $data = \App\Support\CmsValidation::validate($request, [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => [$banner?->image ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
        $payload = ['title' => $data['title'], 'description' => $data['description'] ?? null];
        if ($request->hasFile('image')) {
            $directory = 'images/blog/banner';
            if (!is_dir(public_path($directory))) {
                mkdir(public_path($directory), 0755, true);
            }
            $name = Str::uuid() . '.' . $request->file('image')->getClientOriginalExtension();
            $request->file('image')->move(public_path($directory), $name);
            $payload['image'] = $directory . '/' . $name;
        }
        BlogBanner::updateOrCreate(['pages_id' => $page->id], $payload);

        return redirect()->route('admin.blog.page.create', $page->id)
            ->with('success', 'Blog banner saved successfully.')->with('active_tab', 'bannerSection');
    }

    public function seoStore(Request $request, int $id)
    {
        pages::whereIn('slug', ['blog', 'blogs'])->findOrFail($id);
        app(PagesController::class)->updateSeo($request, $id);

        return redirect()->route('admin.blog.page.create', $id)
            ->with('success', 'SEO settings saved successfully.')->with('active_tab', 'seoSection');
    }
}
