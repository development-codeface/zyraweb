<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\VisionBanner;
use App\Models\VisionSection;
use App\Models\VisionContent;
use App\Models\VisionSubContent;
use App\Models\pages;
use App\Models\VisionProjectSection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class VisionController extends Controller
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
        $edit_banner = VisionBanner::where('pages_id', $id)->first();
        $edit_section = VisionSection::where('pages_id', $id)->orderBy('sort_order')->orderBy('id')->get();
        $edit_content = VisionContent::where('pages_id',$id)->with('subContent')->first();
        $seo = $page->seo;
        $projectSection = VisionProjectSection::with('projects')->where('pages_id', $id)->first();
        return view('admin.vision.create', compact('id', 'edit_banner', 'edit_section','edit_content','seo', 'projectSection'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validation
        \App\Support\CmsValidation::validate($request, [
            'title' => 'required|string|max:255',
            'button_text' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp',
        ]);

        // 🔥 Check if update or insert
        if ($request->banner_id) {
            $banner = VisionBanner::findOrFail($request->banner_id);
        } else {
            $banner = new VisionBanner();
        }

        // Assign values
        $banner->pages_id = $request->pages_id;
        $banner->title = $request->title;
        $banner->button_text = $request->button_text;

        // ✅ Image Upload (only update if new image)
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();

            $destinationPath = public_path('images/vision/banner');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            $image->move($destinationPath, $imageName);

            $banner->image = 'images/vision/banner/' . $imageName;
        }

        $banner->save();

        return $this->redirectToBuilder($request->pages_id, 'Vision banner saved successfully.', 'bannerSection');
    }


    public function SectionStore(Request $request)
    {
        $pageId = \App\Support\CmsValidation::validate($request, ['pages_id' => 'required|integer|exists:pages,id'])['pages_id'];
        $rules = [
            'section_descriptions' => 'sometimes|array',
            'section_descriptions.*' => 'required|string',
            'section_headings' => 'sometimes|array',
            'section_icons' => 'sometimes|array',
            'section_id' => 'sometimes|array',
            'section_id.*' => ['nullable', 'integer', 'distinct', Rule::exists('vision_sections', 'id')->where('pages_id', $pageId)],
        ];
        \App\Support\CmsValidation::validate($request, $rules);
        foreach (array_keys($request->input('section_headings', [])) as $key) {
            $rules["section_icons.$key"] = 'required|string';
            $rules["section_headings.$key"] = 'required|string';
        }
        \App\Support\CmsValidation::validate($request, $rules);

        DB::transaction(function () use ($request, $pageId) {
            $savedIds = [];
            foreach (array_keys($request->input('section_headings', [])) as $order => $key) {
                $section = $request->filled("section_id.$key")
                    ? VisionSection::where('pages_id', $pageId)->findOrFail($request->input("section_id.$key"))
                    : new VisionSection(['pages_id' => $pageId]);
                $section->icon = $request->input("section_icons.$key");
                $section->heading = $request->input("section_headings.$key");
                $section->description = $request->input("section_descriptions.$key");
                $section->sort_order = $order;
                $section->save();
                $savedIds[] = $section->id;
            }
            VisionSection::where('pages_id', $pageId)->whereNotIn('id', $savedIds)->delete();
        });
        return $this->redirectToBuilder($pageId, 'Vision section 2 saved successfully.', 'Section');
    }

    public function contentSection(Request $request)
    {
        $pageId = \App\Support\CmsValidation::validate($request, ['pages_id' => 'required|integer|exists:pages,id'])['pages_id'];
        $content = VisionContent::where('pages_id', $pageId)->first();
        $rules = [
            'title' => 'required|string',
            'sub_title' => 'required|string',
            'content_descriptions' => 'sometimes|array',
            'content_descriptions.*' => 'required|string',
            'content_titles' => 'sometimes|array',
            'sub_content_id' => 'sometimes|array',
            'sub_content_id.*' => ['nullable', 'integer', 'distinct', Rule::exists('vision_sub_contents', 'id')->where('vision_contents_id', $content?->id ?? 0)],
            'images' => 'nullable|array',
            'images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp',
        ];
        \App\Support\CmsValidation::validate($request, $rules);
        foreach (array_keys($request->input('content_titles', [])) as $key) {
            $rules["content_titles.$key"] = 'required|string|max:255';
            $rules["images.$key"] = empty($request->input("sub_content_id.$key"))
                ? 'required|image|mimes:jpg,jpeg,png,webp'
                : 'nullable|image|mimes:jpg,jpeg,png,webp';
        }
        \App\Support\CmsValidation::validate($request, $rules);

        DB::transaction(function () use ($request, $pageId) {
            $content = VisionContent::updateOrCreate(['pages_id' => $pageId], $request->only('title', 'sub_title'));
            $savedIds = [];
            foreach (array_keys($request->input('content_titles', [])) as $order => $key) {
                $row = $request->filled("sub_content_id.$key")
                    ? $content->subContent()->findOrFail($request->input("sub_content_id.$key"))
                    : $content->subContent()->make();
                $row->title = $request->input("content_titles.$key");
                $row->description = $request->input("content_descriptions.$key");
                $row->sort_order = $order;
                if ($request->hasFile("images.$key")) {
                    $row->image = $this->storeImage($request->file("images.$key"), 'content');
                }
                $row->save();
                $savedIds[] = $row->id;
            }
            $content->subContent()->whereNotIn('id', $savedIds)->delete();
        });
        return $this->redirectToBuilder($pageId, 'Vision section 3 saved successfully.', 'contentSection');
    }

    public function projectStore(Request $request)
    {
        $pageId = \App\Support\CmsValidation::validate($request, ['pages_id' => 'required|integer|exists:pages,id'])['pages_id'];
        $section = VisionProjectSection::where('pages_id', $pageId)->first();
        $rules = [
            'project_title' => 'required|string|max:255',
            'project_sub_title' => 'required|string',
            'project_heading' => 'sometimes|array',
            'project_heading.*' => 'required|string|max:255',
            'project_id' => 'sometimes|array',
            'project_id.*' => ['nullable', 'integer', 'distinct', Rule::exists('vision_projects', 'id')->where('vision_project_section_id', $section?->id ?? 0)],
            'project_button_text' => 'sometimes|array',
            'project_url' => 'sometimes|array',
            'project_url.*' => ['nullable', 'string', 'max:2048', function ($attribute, $value, $fail) {
                $valid = filter_var($value, FILTER_VALIDATE_URL) && preg_match('~^https?://~i', $value);
                $valid = $valid || preg_match('~^/(?!/)[^\\\\\s]*$~', $value);
                if (!$valid) {
                    $fail('Enter an http(s) URL or a path starting with /.');
                }
            }],
            'project_image' => 'nullable|array',
            'project_image.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
        \App\Support\CmsValidation::validate($request, $rules);
        foreach (array_keys($request->input('project_heading', [])) as $key) {
            $rules["project_button_text.$key"] = 'required|string|max:255';
            $rules["project_image.$key"] = empty($request->input("project_id.$key"))
                ? 'required|image|mimes:jpg,jpeg,png,webp|max:2048'
                : 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048';
        }
        \App\Support\CmsValidation::validate($request, $rules);
        DB::transaction(function () use ($request, $pageId) {
            $section = VisionProjectSection::updateOrCreate(['pages_id' => $pageId], [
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
        return $this->redirectToBuilder($pageId, 'Vision section 4 saved successfully.', 'projectSection');
    }

    private function storeImage(\Illuminate\Http\UploadedFile $image, string $folder): string
    {
        $directory = 'images/vision/' . $folder;
        if (!is_dir(public_path($directory))) {
            mkdir(public_path($directory), 0755, true);
        }
        $name = Str::uuid() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path($directory), $name);
        return $directory . '/' . $name;
    }

    private function redirectToBuilder(int $pageId, string $message, string $activeTab)
    {
        return redirect()->route('admin.our-vision.create', $pageId)
            ->with('success', $message)->with('active_tab', $activeTab);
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
