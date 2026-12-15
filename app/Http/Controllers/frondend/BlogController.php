<?php

namespace App\Http\Controllers\frondend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogBanner;
use App\Models\pages;

class BlogController extends Controller
{
    public function index()
    {
        $page = pages::whereIn('slug', ['blog', 'blogs'])->first();
        $banner = $page ? BlogBanner::where('pages_id', $page->id)->first() : null;
        $blogs = Blog::with('category')->orderByDesc('published_at')->orderByDesc('id')->paginate(6);

        return view('frondend.blog.index', compact('page', 'banner', 'blogs'));
    }

    public function show(string $slug)
    {
        $blogPost = Blog::with(['category', 'sections', 'seo'])->where('slug', $slug)->firstOrFail();

        return view('frondend.blog.show', compact('blogPost'));
    }
}
