<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DirectorBanner;
use App\Models\DirectorContent;
use App\Models\pages;
use App\Models\DirectorPlanSection;
use App\Models\DirectorProjectSection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class DirectorsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($id)
    {
        $page = pages::with('seo')->findOrFail($id);
        $edit_banner = DirectorBanner::where('pages_id', $id)->first();
        $edit_content = DirectorContent::where('pages_id', $id)->with('directorBlog')->first();
        $seo = $page->seo;
        $planSection = DirectorPlanSection::where('pages_id', $id)->first();
        $projectSection = DirectorProjectSection::with('projects')->where('pages_id', $id)->first();

        return view('admin.directors.create', compact('id', 'edit_banner', 'edit_content', 'seo', 'planSection', 'projectSection'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        \App\Support\CmsValidation::validate($request, [
            'title' => 'required|string|max:255',
            'button_text' => 'required|string|max:255',
            'image'              => $request->banner_id
                ? 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
                : 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->banner_id) {
            $banner = DirectorBanner::findOrFail($request->banner_id);
            $banner->image = $banner->image;
        } else {
            $banner = new DirectorBanner();
        }

        if ($request->hasFile('image')) {

            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();

            $destinationPath = public_path('images/directors/banner');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            $image->move($destinationPath, $imageName);

            $banner->image = 'images/directors/banner/' . $imageName;
        }

        $banner->pages_id    = $request->pages_id;
        $banner->title       = $request->title;
        $banner->button_text = $request->button_text;
        $banner->save();

        return $this->redirectToBuilder($request->pages_id, 'Director banner saved successfully.', 'bannerSection');
    }

    public function blogStore(Request $request)
    {
        $pageId = \App\Support\CmsValidation::validate($request, ['pages_id' => 'required|integer|exists:pages,id'])['pages_id'];
        $directorContent = DirectorContent::where('pages_id', $pageId)->first();
        \App\Support\CmsValidation::validate($request, [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'heading' => 'sometimes|array',
            'heading.*' => 'required|string|max:255',
            'designation.*' => 'required|string|max:255',
            'text.*' => 'required|string|max:255',
            'blog_image'     => 'nullable|array',
            'blog_image.*'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'blog_id' => 'sometimes|array',
            'blog_id.*' => ['nullable', 'integer', 'distinct', Rule::exists('director_blogs', 'id')->where('director_contents_id', $directorContent?->id ?? 0)],
            'linkedin_text.*' => 'nullable|string|max:255',
            'linkedin_url.*' => ['nullable', 'url:http,https', 'max:2048'],
            'email_text.*' => 'nullable|string|max:255',
            'email_url.*' => $this->linkRules(true),
        ]);

        foreach ($request->input('heading', []) as $key => $heading) {
            \App\Support\CmsValidation::validate($request, [
                "designation.$key" => 'required|string|max:255',
                "text.$key" => 'required|string|max:255',
                "blog_image.$key" => empty($request->input("blog_id.$key"))
                    ? 'required|image|mimes:jpg,jpeg,png,webp|max:2048'
                    : 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            ]);
        }

        DB::transaction(function () use ($request, $pageId) {
            $content = DirectorContent::updateOrCreate(['pages_id' => $pageId], $request->only('title', 'description'));
            $savedIds = [];
            foreach (array_keys($request->input('heading', [])) as $order => $key) {
                $blog = $request->filled("blog_id.$key")
                    ? $content->directorBlog()->findOrFail($request->input("blog_id.$key"))
                    : $content->directorBlog()->make();
                foreach (['heading', 'designation', 'text', 'linkedin_text', 'linkedin_url', 'email_text', 'email_url'] as $field) {
                    $blog->$field = $request->input("$field.$key");
                }
                if ($request->hasFile("blog_image.$key")) {
                    $blog->image = $this->storeImage($request->file("blog_image.$key"), 'blog');
                }
                $blog->sort_order = $order;
                $blog->save();
                $savedIds[] = $blog->id;
            }
            $content->directorBlog()->whereNotIn('id', $savedIds)->delete();
        });

        return $this->redirectToBuilder($pageId, 'Director content saved successfully.', 'contentSection');
    }

    public function planStore(Request $request)
    {
        $data = \App\Support\CmsValidation::validate($request, [
            'pages_id' => 'required|integer|exists:pages,id',
            'plan_title' => 'required|string|max:255',
            'left_title' => 'required|string|max:255',
            'right_title' => 'required|string|max:255',
            'left_items' => 'sometimes|array',
            'left_items.*' => 'required|string|max:2000',
            'right_items' => 'sometimes|array',
            'right_items.*' => 'required|string|max:2000',
        ]);
        DirectorPlanSection::updateOrCreate(['pages_id' => $data['pages_id']], [
            'title' => $data['plan_title'], 'left_title' => $data['left_title'], 'right_title' => $data['right_title'],
            'left_items' => array_values($data['left_items'] ?? []),
            'right_items' => array_values($data['right_items'] ?? []),
        ]);
        return $this->redirectToBuilder($data['pages_id'], 'Director section 3 saved successfully.', 'planSection');
    }

    public function projectStore(Request $request)
    {
        $pageId = \App\Support\CmsValidation::validate($request, ['pages_id' => 'required|integer|exists:pages,id'])['pages_id'];
        $section = DirectorProjectSection::where('pages_id', $pageId)->first();
        \App\Support\CmsValidation::validate($request, [
            'project_title' => 'required|string|max:255',
            'project_sub_title' => 'required|string',
            'project_heading' => 'sometimes|array',
            'project_heading.*' => 'required|string|max:255',
            'project_id' => 'sometimes|array',
            'project_id.*' => ['nullable', 'integer', 'distinct', Rule::exists('director_projects', 'id')->where('director_project_section_id', $section?->id ?? 0)],
            'project_button_text.*' => 'required|string|max:255',
            'project_url.*' => $this->linkRules(),
            'project_image.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        foreach (array_keys($request->input('project_heading', [])) as $key) {
            \App\Support\CmsValidation::validate($request, [
                "project_button_text.$key" => 'required|string|max:255',
                "project_image.$key" => empty($request->input("project_id.$key"))
                    ? 'required|image|mimes:jpg,jpeg,png,webp|max:2048'
                    : 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            ]);
        }
        DB::transaction(function () use ($request, $pageId) {
            $section = DirectorProjectSection::updateOrCreate(['pages_id' => $pageId], [
                'title' => $request->project_title, 'sub_title' => $request->project_sub_title,
            ]);
            $savedIds = [];
            foreach (array_keys($request->input('project_heading', [])) as $order => $key) {
                $project = $request->filled("project_id.$key")
                    ? $section->projects()->findOrFail($request->input("project_id.$key"))
                    : $section->projects()->make();
                $project->heading = $request->input("project_heading.$key");
                $project->button_text = $request->input("project_button_text.$key");
                $project->url = $request->input("project_url.$key");
                $project->sort_order = $order;
                if ($request->hasFile("project_image.$key")) {
                    $project->image = $this->storeImage($request->file("project_image.$key"), 'projects');
                }
                $project->save();
                $savedIds[] = $project->id;
            }
            $section->projects()->whereNotIn('id', $savedIds)->delete();
        });
        return $this->redirectToBuilder($pageId, 'Director section 4 saved successfully.', 'projectSection');
    }

    private function linkRules(bool $email = false): array
    {
        return ['nullable', 'string', 'max:2048', function ($attribute, $value, $fail) use ($email) {
            $valid = filter_var($value, FILTER_VALIDATE_URL) && preg_match('~^https?://~i', $value);
            $valid = $valid || (!$email && preg_match('~^/(?!/)[^\s]*$~', $value));
            $valid = $valid || ($email && str_starts_with($value, 'mailto:') && filter_var(substr($value, 7), FILTER_VALIDATE_EMAIL));
            if (!$valid) {
                $fail($email ? 'Enter an http(s) URL or mailto:email@example.com.' : 'Enter an http(s) URL or a path starting with /.');
            }
        }];
    }

    private function storeImage(\Illuminate\Http\UploadedFile $image, string $folder): string
    {
        $directory = 'images/directors/' . $folder;
        if (!is_dir(public_path($directory))) {
            mkdir(public_path($directory), 0755, true);
        }
        $name = Str::uuid() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path($directory), $name);
        return $directory . '/' . $name;
    }

    private function redirectToBuilder(int $pageId, string $message, string $activeTab)
    {
        return redirect()->route('admin.directors.create', $pageId)
            ->with('success', $message)->with('active_tab', $activeTab);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
