<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategories;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $blog = Blog::with('category')->get();
        return view('admin.blog.index', compact('blog'));
    }

    public function categoryPage()
    {
        $category = BlogCategories::get();
        return view('admin.blog.category.index', compact('category'));
    }

    public function categoryCreate(Request $request)
    {
        return view('admin.blog.category.create');
    }

    public function categoryStore(Request $request)
    {
        $request->validate([
            'name'              => 'required|string|max:255',
            'seo_title'         => 'nullable|string|max:255',
            'seo_description'   => 'nullable|string',
            'seo_author'        => 'nullable|string|max:255',
            'seo_robots'        => 'nullable|string|max:255',
            'seo_canonical_url' => 'nullable|url|max:2048',
            'seo_image'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $category = BlogCategories::create([
            'name' => $request->name,
        ]);

        $this->syncSeoData($category, $request, 'images/blog/category/seo');

        return redirect()->route('admin.blog.category.index')->with('success', 'Category created successfully.');
    }

    public function categoryEdit($id)
    {
        $edit = BlogCategories::find($id);
        return view('admin.blog.category.edit', compact('edit'));
    }

    public function categoryUpdate(Request $request, $id)
    {
        $request->validate([
            'name'              => 'required|string|max:255',
            'seo_title'         => 'nullable|string|max:255',
            'seo_description'   => 'nullable|string',
            'seo_author'        => 'nullable|string|max:255',
            'seo_robots'        => 'nullable|string|max:255',
            'seo_canonical_url' => 'nullable|url|max:2048',
            'seo_image'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $category = BlogCategories::findOrFail($id);

        $category->update([
            'name' => $request->name,
        ]);

        $this->syncSeoData($category, $request, 'images/blog/category/seo');

        return redirect()->route('admin.blog.category.index')->with('success', 'Category update successfully.');
    }

    public function categoryDestroy($id)
    {
        $category = BlogCategories::find($id);
        $category->delete();
        return redirect()->route('admin.blog.category.index')->with('success', 'Category deleted successfully.');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $category = BlogCategories::get();
        return view('admin.blog.create', compact('category'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $blog = $this->savePost($request, new Blog());

        return redirect()->route('admin.blog.post.edit', $blog->id)->with('success', 'Blog created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $edit = Blog::with(['sections', 'seo'])->findOrFail($id);
        $category = BlogCategories::get();
        return view('admin.blog.edit', compact('edit', 'category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $blog = Blog::findOrFail($id);
        $this->savePost($request, $blog);

        return redirect()->route('admin.blog.post.edit', $blog->id)->with('success', 'Blog updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $blog = Blog::findOrFail($id);
        DB::transaction(function () use ($blog) {
            $blog->sections()->delete();
            $blog->seo()->delete();
            $blog->delete();
        });

        return redirect()->route('admin.blog.post.index')->with('success', 'Blog deleted successfully.');
    }

    private function savePost(Request $request, Blog $blog): Blog
    {
        $data = $request->validate([
            'category' => 'required|exists:blog_categories,id',
            'title' => 'required|string|max:255',
            'slug' => ['nullable', 'string', 'max:191', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('blogs', 'slug')->ignore($blog->id)],
            'heading' => 'nullable|string|max:2000',
            'content' => 'nullable|string',
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => 'nullable|boolean',
            'remove_article_image' => 'nullable|boolean',
            'article_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'published_at' => 'nullable|date_format:Y-m-d',
            'last_updated_at' => 'nullable|date_format:Y-m-d',
            'read_time' => 'nullable|string|max:255',
            'sidebar_title' => 'nullable|string|max:255',
            'sections' => 'nullable|array',
            'sections.*' => 'array',
            'sections.*.id' => ['nullable', 'integer', 'distinct', Rule::exists('blog_sections', 'id')->where('blog_id', $blog->id ?? 0)],
            'sections.*.anchor_id' => 'nullable|string|max:170',
            'sections.*.toc_label' => 'nullable|string|max:255',
            'sections.*.heading' => 'required|string|max:2000',
            'sections.*.content' => 'nullable|string',
            'sections.*.image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'sections.*.remove_image' => 'nullable|boolean',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string',
            'seo_author' => 'nullable|string|max:255',
            'seo_robots' => 'nullable|string|max:255',
            'seo_canonical_url' => 'nullable|url|max:2048',
            'seo_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        return DB::transaction(function () use ($request, $data, $blog) {
            $payload = collect($data)->only(['title', 'heading', 'published_at', 'last_updated_at', 'read_time', 'sidebar_title'])->all();
            $payload['content'] = $this->cleanContent($data['content'] ?? '');
            $payload['blog_category_id'] = $data['category'] ?? null;
            $payload['slug'] = $request->filled('slug') ? $data['slug'] : ($blog->slug ?: $this->uniqueSlug($data['title']));
            if (!$blog->exists) $payload['image'] = '';
            foreach (['image', 'article_image'] as $field) {
                // An empty article image records explicit removal; null retains the existing featured-image fallback.
                if ($request->boolean('remove_' . $field)) $payload[$field] = '';
                if ($request->hasFile($field)) {
                    $payload[$field] = $this->storeUploadedImage($request->file($field), 'images/blog');
                }
            }
            $blog->fill($payload)->save();

            $keptIds = [];
            $anchors = [];
            // Release old anchors so rows can be renamed or reordered without collisions.
            foreach ($blog->sections as $existing) {
                $existing->update(['anchor_id' => 'temporary-' . Str::uuid()]);
            }
            foreach ($data['sections'] ?? [] as $index => $row) {
                $base = Str::limit(Str::slug($row['anchor_id'] ?? $row['heading']), 170, '') ?: 'section';
                $anchor = $base;
                for ($suffix = 2; in_array($anchor, $anchors, true); $suffix++) {
                    $anchor = $base . '-' . $suffix;
                }
                $anchors[] = $anchor;
                $section = !empty($row['id']) ? $blog->sections()->findOrFail($row['id']) : $blog->sections()->make();
                $section->fill([
                    'anchor_id' => $anchor,
                    'toc_label' => $row['toc_label'] ?? null,
                    'heading' => $row['heading'],
                    'content' => $this->cleanContent($row['content'] ?? ''),
                    'sort_order' => count($keptIds),
                ]);
                if (!empty($row['remove_image'])) $section->image = null;
                if ($request->hasFile("sections.$index.image")) {
                    $section->image = $this->storeUploadedImage($request->file("sections.$index.image"), 'images/blog/sections');
                }
                $section->save();
                $keptIds[] = $section->id;
            }
            $blog->sections()->whereNotIn('id', $keptIds)->delete();
            $this->syncSeoData($blog, $request, 'images/blog/seo');

            return $blog;
        });
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::limit(Str::slug($title), 170, '') ?: 'blog';
        $slug = $base;
        for ($suffix = 2; Blog::where('slug', $slug)->exists(); $suffix++) {
            $slug = $base . '-' . $suffix;
        }

        return $slug;
    }

    private function cleanContent(string $content): string
    {
        $config = \HTMLPurifier_Config::createDefault();
        $config->set('Cache.DefinitionImpl', null);

        return (new \HTMLPurifier($config))->purify($content);
    }

    private function syncSeoData(Model $model, Request $request, string $directory): void
    {
        $existingSeo = $model->seo()->first();
        $seoImagePath = $existingSeo?->image;

        if ($request->hasFile('seo_image')) {
            $this->deleteUploadedImage($seoImagePath);
            $seoImagePath = $this->storeUploadedImage($request->file('seo_image'), $directory);
        }

        $seoPayload = [
            'title'         => $request->filled('seo_title') ? $request->input('seo_title') : null,
            'description'   => $request->filled('seo_description') ? $request->input('seo_description') : null,
            'author'        => $request->filled('seo_author') ? $request->input('seo_author') : null,
            'robots'        => $request->filled('seo_robots') ? $request->input('seo_robots') : null,
            'canonical_url' => $request->filled('seo_canonical_url') ? $request->input('seo_canonical_url') : null,
            'image'         => $seoImagePath,
        ];

        $hasSeoData = collect($seoPayload)->contains(fn ($value) => filled($value));

        if (! $hasSeoData) {
            if ($existingSeo) {
                $this->deleteUploadedImage($existingSeo->image);
                $existingSeo->delete();
            }

            return;
        }

        if ($existingSeo) {
            $existingSeo->update($seoPayload);
            return;
        }

        $model->seo()->create($seoPayload);
    }

    private function storeUploadedImage(UploadedFile $image, string $directory): string
    {
        $imageName = Str::uuid() . '.' . $image->getClientOriginalExtension();
        $destinationPath = public_path($directory);

        if (! file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        $image->move($destinationPath, $imageName);

        return trim($directory, '/\\') . '/' . $imageName;
    }

    private function deleteUploadedImage(?string $path): void
    {
        if ($path && file_exists(public_path($path))) {
            unlink(public_path($path));
        }
    }
}
