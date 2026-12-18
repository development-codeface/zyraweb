<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\pages;
use App\Models\Seo;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PagesController extends Controller
{
    private const RESERVED_DEPARTMENT_SCOPED_SLUGS = ['spaciality', 'speciality', 'specialities'];

    public function index()
    {
        $data['pages'] = pages::get();
        return view('admin.pages.index', $data);
    }

    public function create()
    {
        return view('admin.pages.create');
    }

    public function store(Request $request)
    {
        \App\Support\CmsValidation::validate($request, [
            'title' => 'required|string|max:255',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string',
            'seo_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'seo_author' => 'nullable|string|max:255',
            'seo_robots' => 'nullable|string|max:255',
            'seo_canonical_url' => 'nullable|url|max:255',
        ]);

        $slug = Str::slug($request->input('title'));
        $this->ensurePageSlugIsAllowed($slug);

        $page = pages::create([
            'title' => $request->input('title'),
            'slug'  => $slug,
        ]);

        $page->seo()->create([
            'title' => $request->input('seo_title'),
            'description' => $request->input('seo_description'),
            'image' => $this->uploadSeoImage($request),
            'author' => $request->input('seo_author'),
            'robots' => $request->input('seo_robots'),
            'canonical_url' => $request->input('seo_canonical_url'),
        ]);

        return redirect()->route('admin.pages.index')->with('success', 'Page created successfully.');
    }

    public function edit($id)
    {
        $page = pages::with('seo')->findOrFail($id);
        return view('admin.pages.edit', compact('page'));
    }

    public function update(Request $request, $id)
    {
        \App\Support\CmsValidation::validate($request, [
            'title' => 'required|string|max:255',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string',
            'seo_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'seo_author' => 'nullable|string|max:255',
            'seo_robots' => 'nullable|string|max:255',
            'seo_canonical_url' => 'nullable|url|max:255',
            'existing_seo_image' => 'nullable|string|max:255',
        ]);

        $page = pages::with('seo')->findOrFail($id);
        $slug = Str::slug($request->input('title'));

        $this->ensurePageSlugIsAllowed($slug, $page);

        $page->update([
            'title' => $request->input('title'),
            'slug'  => $slug,
        ]);

        $seoImagePath = $request->input('existing_seo_image');

        if ($request->hasFile('seo_image')) {
            $this->deleteImageIfExists($page->seo->image ?? null);
            $seoImagePath = $this->uploadSeoImage($request);
        }

        $page->seo()->updateOrCreate([], [
            'title' => $request->input('seo_title'),
            'description' => $request->input('seo_description'),
            'image' => $seoImagePath,
            'author' => $request->input('seo_author'),
            'robots' => $request->input('seo_robots'),
            'canonical_url' => $request->input('seo_canonical_url'),
        ]);

        return redirect()->route('admin.pages.index')->with('success', 'Page updated successfully.');
    }

    public function destroy($id)
    {
        $page = pages::with('seo')->findOrFail($id);

        if ($page->seo) {
            $this->deleteImageIfExists($page->seo->image);
            $page->seo->delete();
        }

        $page->delete();

        return redirect()->route('admin.pages.index')->with('success', 'Page deleted successfully.');
    }

    public function updateSeo(Request $request, $id)
    {
        \App\Support\CmsValidation::validate($request, [
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string',
            'seo_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'seo_author' => 'nullable|string|max:255',
            'seo_robots' => 'nullable|string|max:255',
            'seo_canonical_url' => 'nullable|url|max:255',
            'existing_seo_image' => 'nullable|string|max:255',
        ]);

        $page = pages::with('seo')->findOrFail($id);
        $seoImagePath = $request->input('existing_seo_image');

        if ($request->hasFile('seo_image')) {
            $this->deleteImageIfExists($page->seo->image ?? null);
            $seoImagePath = $this->uploadSeoImage($request);
        }

        $page->seo()->updateOrCreate([], [
            'title' => $request->input('seo_title'),
            'description' => $request->input('seo_description'),
            'image' => $seoImagePath,
            'author' => $request->input('seo_author'),
            'robots' => $request->input('seo_robots'),
            'canonical_url' => $request->input('seo_canonical_url'),
        ]);

        return back()->with('success', 'SEO settings saved successfully.');
    }

    private function uploadSeoImage(Request $request): ?string
    {
        if (!$request->hasFile('seo_image')) {
            return null;
        }

        $image = $request->file('seo_image');
        $imageName = time() . '.' . $image->getClientOriginalExtension();
        $destinationPath = public_path('images/seo');

        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        $image->move($destinationPath, $imageName);

        return 'images/seo/' . $imageName;
    }

    private function deleteImageIfExists(?string $imagePath): void
    {
        if ($imagePath && file_exists(public_path($imagePath))) {
            unlink(public_path($imagePath));
        }
    }

    private function ensurePageSlugIsAllowed(string $slug, ?pages $page = null): void
    {
        if (in_array($slug, self::RESERVED_DEPARTMENT_SCOPED_SLUGS, true) && !($page && $page->isDepartmentScoped())) {
            throw ValidationException::withMessages([
                'title' => 'Speciality pages are department based. Create and manage speciality content from Departments instead of Pages.',
            ]);
        }
    }
}
