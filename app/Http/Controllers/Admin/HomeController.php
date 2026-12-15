<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\banner;
use App\Models\Content;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\DoctorDepartment;
use App\Models\FeatureContent;
use App\Models\HomeTeamSection;
use App\Models\HomeTeamSectionItem;
use App\Models\pages;
use App\Models\Section;
use App\Models\SubContent;
use App\Models\SubSection;
use App\Models\features;

class HomeController extends Controller
{
    //
    public function create($id)
    {
        $page = pages::with('seo')->findOrFail($id);
        $edit_content = Content::where('pages_id', $id)->with('subContent')->first();
        $features = features::where('pages_id', $id)->with('featureContents')->first();
        $edit_banner = banner::where('pages_id', $id)->first();
        $edit_section = Section::where('pages_id', $id)->with('subContent')->first();
        $teamSection = HomeTeamSection::where('pages_id', $id)->with('items')->first();
        $teamDepartments = Department::query()->orderBy('name')->get(['id', 'name']);
        $teamDoctors = Doctor::query()
            ->where('status', 'active')
            ->with('doctorDepartments:id,doctor_id,department_id')
            ->orderBy('name')
            ->get(['id', 'name']);
        $seo = $page->seo;

        $mediaTabs = \App\Models\HomeMediaTab::where('pages_id', $id)->orderBy('sort_order')->orderBy('id')->get();
        $mediaSections = \App\Models\HomeMediaSection::whereIn('home_media_tab_id', $mediaTabs->pluck('id'))->with('items')->orderBy('sort_order')->orderBy('id')->get();
        $mediaBlogs = \App\Models\Blog::orderBy('title')->get(['id', 'title']);

        return view('admin.home.create', compact(
            'id',
            'edit_banner',
            'edit_content',
            'edit_section',
            'features',
            'teamSection',
            'teamDepartments',
            'teamDoctors',
            'page',
            'mediaTabs',
            'mediaSections',
            'mediaBlogs',
            'seo'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'button_text' => 'required|string|max:255',
            'appointment_button_text' => 'nullable|string|max:255',
            'appointment_button_url' => 'nullable|url:http,https|max:2048',
            'checkup_button_text' => 'nullable|string|max:255',
            'checkup_button_url' => 'nullable|url:http,https|max:2048',
            'image'              => $request->banner_id
                ? 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
                : 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->banner_id) {
            $banner = banner::findOrFail($request->banner_id);
            $banner->image = $banner->image;
        } else {
            $banner = new banner();
        }

        if ($request->hasFile('image')) {

            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();

            $destinationPath = public_path('images/banners');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            $image->move($destinationPath, $imageName);

            $banner->image = 'images/banners/' . $imageName;
        }

        $banner->pages_id    = $request->pages_id;
        $banner->title       = $request->title;
        $banner->button_text = $request->button_text;
        $banner->appointment_button_text = $request->input('appointment_button_text');
        $banner->appointment_button_url = $request->input('appointment_button_url');
        $banner->checkup_button_text = $request->input('checkup_button_text');
        $banner->checkup_button_url = $request->input('checkup_button_url');
        $banner->save();

        return $this->redirectToBuilder($request->pages_id, 'banner created successfully.', 'bannerSection');
    }

    public function contentStore(Request $request)
    {
        $request->validate([
            'content_btn_text' => 'required|string|max:255',
            'content_heading' => 'required|string|max:255',
            'content_sub_heading' => 'required',
            'content_action_button_text' => 'nullable|string|max:255',
            'content_action_button_url' => 'nullable|url|max:2048',
            'content_title' => 'required|string|max:255',
            // 'content_description' => 'required|string',
            'content_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'content_image_2' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'content_image_3' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // ✅ STORE OR UPDATE CONTENT
        if ($request->content_id) {
            $content = Content::findOrFail($request->content_id);

            $content->update([
                'button_text' => $request->content_btn_text,
                'heading' => $request->content_heading,
                'sub_heading' => $request->content_sub_heading,
                'action_button_text' => $request->content_action_button_text,
                'action_button_url' => $request->content_action_button_url,
            ]);
        } else {
            $content = Content::create([
                'pages_id' => $request->pages_id,
                'button_text' => $request->content_btn_text,
                'heading' => $request->content_heading,
                'sub_heading' => $request->content_sub_heading,
                'action_button_text' => $request->content_action_button_text,
                'action_button_url' => $request->content_action_button_url,
            ]);
        }

        $subContent = null;

        if ($request->sub_content_id) {
            $subContent = SubContent::where('contents_id', $content->id)->find($request->sub_content_id);
        }

        if (!$subContent) {
            $subContent = SubContent::where('contents_id', $content->id)->orderBy('id')->first();
        }

        if (!$subContent) {
            $subContent = new SubContent();
        }

        $legacySubContents = SubContent::where('contents_id', $content->id)
            ->where('id', '!=', $subContent->id)
            ->orderBy('id')
            ->get()
            ->values();

        $subContent->contents_id = $content->id;
        $subContent->title = $request->content_title;
        $subContent->description = $request->content_description;
        $subContent->image_2 = $subContent->image_2 ?: optional($legacySubContents->get(0))->image;
        $subContent->image_3 = $subContent->image_3 ?: optional($legacySubContents->get(1))->image;
        $subContent->image = $this->uploadHomeContentImage($request, 'content_image', $subContent->image);
        $subContent->image_2 = $this->uploadHomeContentImage($request, 'content_image_2', $subContent->image_2);
        $subContent->image_3 = $this->uploadHomeContentImage($request, 'content_image_3', $subContent->image_3);
        $subContent->save();

        $retainedImages = array_filter([
            $subContent->image,
            $subContent->image_2,
            $subContent->image_3,
        ]);

        $removedSubContents = SubContent::where('contents_id', $content->id)
            ->where('id', '!=', $subContent->id)
            ->get();

        foreach ($removedSubContents as $removedSubContent) {
            if (!in_array($removedSubContent->image, $retainedImages, true)) {
                $this->deleteHomeContentImage($removedSubContent->image);
            }

            if (!in_array($removedSubContent->image_2, $retainedImages, true)) {
                $this->deleteHomeContentImage($removedSubContent->image_2);
            }

            if (!in_array($removedSubContent->image_3, $retainedImages, true)) {
                $this->deleteHomeContentImage($removedSubContent->image_3);
            }

            $removedSubContent->delete();
        }

        return $this->redirectToBuilder($request->pages_id, 'Content created successfully.', 'contentSection');
    }

    public function sectionStore(Request $request)
    {
        $request->validate([
            'section_heading' => 'required|string|max:255',
            'section_sub_heading' => 'required|string|max:255',
            'section_title' => 'required|string|max:255',
            'section_sub_title' => 'required|string|max:255',
            'section_badge_text' => 'nullable|string|max:255',
            'section_left_kicker_text' => 'nullable|string|max:255',
            'section_primary_button_text' => 'nullable|string|max:255',
            'section_primary_button_url' => 'nullable|url|max:2048',
            'section_secondary_button_text' => 'nullable|string|max:255',
            'section_secondary_button_url' => 'nullable|url|max:2048',
            'section_right_kicker_text' => 'nullable|string|max:255',

            'name' => 'nullable|array',
            'name.*' => 'required|string|max:255',
            'section_description' => 'nullable|array',
            'section_description.*' => 'required|string',

            'imagess' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'sub_section_image.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // ✅ STORE OR UPDATE SECTION
        if ($request->section_id) {
            $section = Section::findOrFail($request->section_id);

            $section->update([
                'heading' => $request->section_heading,
                'sub_heading' => $request->section_sub_heading,
                'title' => $request->section_title,
                'sub_title' => $request->section_sub_title,
                'badge_text' => $request->section_badge_text,
                'left_kicker_text' => $request->section_left_kicker_text,
                'primary_button_text' => $request->section_primary_button_text,
                'primary_button_url' => $request->section_primary_button_url,
                'secondary_button_text' => $request->section_secondary_button_text,
                'secondary_button_url' => $request->section_secondary_button_url,
                'right_kicker_text' => $request->section_right_kicker_text,
            ]);
        } else {
            $section = Section::create([
                'pages_id' => $request->pages_id,
                'heading' => $request->section_heading,
                'sub_heading' => $request->section_sub_heading,
                'title' => $request->section_title,
                'sub_title' => $request->section_sub_title,
                'badge_text' => $request->section_badge_text,
                'left_kicker_text' => $request->section_left_kicker_text,
                'primary_button_text' => $request->section_primary_button_text,
                'primary_button_url' => $request->section_primary_button_url,
                'secondary_button_text' => $request->section_secondary_button_text,
                'secondary_button_url' => $request->section_secondary_button_url,
                'right_kicker_text' => $request->section_right_kicker_text,
            ]);
        }

        // ✅ IMAGE UPLOAD (Single)
        if ($request->hasFile('imagess')) {

            if ($section->image && file_exists(public_path($section->image))) {
                unlink(public_path($section->image));
            }

            $image = $request->file('imagess');
            $imageName = time() . '.' . $image->getClientOriginalExtension();

            $destinationPath = public_path('images/section');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            $image->move($destinationPath, $imageName);

            $section->image = 'images/section/' . $imageName;
            $section->save();
        }

        $savedIds = [];

        // ✅ MULTIPLE SUB SECTION
        foreach ($request->input('name', []) as $key => $value) {

            $subId = $request->sub_section_id[$key] ?? null;

            if ($subId) {
                $subSection = SubSection::find($subId);
            } else {
                $subSection = new SubSection();
            }

            if (!$subSection) {
                $subSection = new SubSection();
            }

            $imagePath = $subSection->image ?? null;

            if ($request->hasFile('sub_section_image') && isset($request->file('sub_section_image')[$key])) {

                if ($subSection->image && file_exists(public_path($subSection->image))) {
                    unlink(public_path($subSection->image));
                }

                $image = $request->file('sub_section_image')[$key];
                $imageName = time() . '_' . $key . '.' . $image->getClientOriginalExtension();

                $destinationPath = public_path('images/section/subsection');

                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0755, true);
                }

                $image->move($destinationPath, $imageName);
                $imagePath = 'images/section/subsection/' . $imageName;
            }

            $subSection->sections_id = $section->id;
            $subSection->name = $request->name[$key];
            $subSection->description = $request->section_description[$key];
            $subSection->image = $imagePath;
            $subSection->save();

            $savedIds[] = $subSection->id;
        }

        // ✅ DELETE REMOVED ROWS
        $removedSubSections = SubSection::where('sections_id', $section->id)
            ->when(!empty($savedIds), function ($query) use ($savedIds) {
                $query->whereNotIn('id', $savedIds);
            })
            ->get();

        foreach ($removedSubSections as $removedSubSection) {
            if ($removedSubSection->image && file_exists(public_path($removedSubSection->image))) {
                unlink(public_path($removedSubSection->image));
            }

            $removedSubSection->delete();
        }

        return $this->redirectToBuilder($request->pages_id, 'Section created successfully.', 'Section');
    }

    public function storeFeatureSection(Request $request)
    {
        $request->validate([
            'feature_title' => 'required|string|max:255',
            'feature_sub_title' => 'required|string|max:255',
            'feature_icon' => 'nullable|array',
            'feature_icon.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'existing_feature_icon' => 'nullable|array',
            'existing_feature_icon.*' => 'nullable|string|max:255',
            'content_id' => 'nullable|array',
            'content_id.*' => 'nullable|integer',
            'names' => 'required|array|min:1',
            'names.*' => 'required|string|max:255',
            'feature_description' => 'required|array|min:1',
            'feature_description.*' => 'required|string',
            'feature_button_text' => 'nullable|array',
            'feature_button_text.*' => 'nullable|string|max:255',
            'feature_button_url' => 'nullable|array',
            'feature_button_url.*' => 'nullable|url|max:2048',
        ], [
            'feature_icon.*.uploaded' => 'The icon image failed to upload. Please choose an image smaller than 2MB.',
        ]);

        $feature = features::updateOrCreate(
            ['id' => $request->feature_id],
            [
                'pages_id' => $request->pages_id,
                'title' => $request->feature_title,
                'sub_title' => $request->feature_sub_title,
            ]
        );

        $savedContentIds = [];
        $contentIds = $request->input('content_id', []);
        $existingIcons = $request->input('existing_feature_icon', []);
        $featureDescriptions = $request->input('feature_description', []);
        $featureButtonTexts = $request->input('feature_button_text', []);
        $featureButtonUrls = $request->input('feature_button_url', []);
        $uploadedFeatureIcons = $request->file('feature_icon', []);

        foreach ($request->input('names', []) as $key => $name) {
            $contentId = $contentIds[$key] ?? null;
            $featureContent = $contentId ? FeatureContent::find($contentId) : new FeatureContent();

            if (!$featureContent) {
                $featureContent = new FeatureContent();
            }

            $iconPath = $existingIcons[$key] ?? $featureContent->icon ?? null;
            $uploadedIcon = $uploadedFeatureIcons[$key] ?? null;

            if ($uploadedIcon) {
                $this->deleteImageIfExists($featureContent->icon ?? null);
                $iconPath = $this->uploadFeatureIcon($uploadedIcon, $key);
            }

            if (!$iconPath) {
                return back()
                    ->withErrors(['feature_icon.' . $key => 'The icon image field is required.'])
                    ->withInput();
            }

            $featureContent->feature_id = $feature->id;
            $featureContent->icon = $iconPath;
            $featureContent->name = $name;
            $featureContent->description = $featureDescriptions[$key] ?? '';
            $featureContent->button_text = $featureButtonTexts[$key] ?? null;
            $featureContent->button_url = $featureButtonUrls[$key] ?? null;
            $featureContent->save();

            $savedContentIds[] = $featureContent->id;
        }

        $removedContents = FeatureContent::where('feature_id', $feature->id)
            ->when(!empty($savedContentIds), function ($query) use ($savedContentIds) {
                $query->whereNotIn('id', $savedContentIds);
            })
            ->get();

        foreach ($removedContents as $removedContent) {
            $this->deleteImageIfExists($removedContent->icon);
            $removedContent->delete();
        }

        return $this->redirectToBuilder($request->pages_id, 'Home core values saved successfully.', 'feature_Section');
    }

    public function storeTeamSection(Request $request)
    {
        $request->validate([
            'team_title' => 'required|string|max:255',
            'team_sub_title' => 'required|string',
            'team_button_text' => 'nullable|string|max:255',
            'team_button_url' => 'nullable|url|max:2048',
            'team_item_id' => 'nullable|array',
            'team_item_id.*' => 'nullable|integer',
            'team_department_id' => 'required|array|min:1',
            'team_department_id.*' => 'required|integer|exists:departments,id',
            'team_doctor_id' => 'required|array|min:1',
            'team_doctor_id.*' => 'required|integer|distinct|exists:doctors,id',
        ]);

        $departmentIds = $request->input('team_department_id', []);
        $doctorIds = $request->input('team_doctor_id', []);

        foreach ($doctorIds as $index => $doctorId) {
            $departmentId = $departmentIds[$index] ?? null;
            $isDepartmentDoctorMatch = DoctorDepartment::query()
                ->where('department_id', $departmentId)
                ->where('doctor_id', $doctorId)
                ->exists();
            $isActiveDoctor = Doctor::query()
                ->whereKey($doctorId)
                ->where('status', 'active')
                ->exists();

            if (! $isDepartmentDoctorMatch || ! $isActiveDoctor) {
                return back()
                    ->withErrors(['team_doctor_id.' . $index => 'Select an active doctor from the selected department.'])
                    ->withInput();
            }
        }

        $teamSection = HomeTeamSection::updateOrCreate(
            ['id' => $request->team_section_id],
            [
                'pages_id' => $request->pages_id,
                'title' => $request->team_title,
                'sub_title' => $request->team_sub_title,
                'button_text' => $request->team_button_text,
                'button_url' => $request->team_button_url,
            ]
        );

        $submittedItemIds = [];

        foreach ($doctorIds as $index => $doctorId) {
            $itemId = $request->input('team_item_id.' . $index);
            $item = $itemId ? HomeTeamSectionItem::find($itemId) : new HomeTeamSectionItem();

            if (! $item) {
                $item = new HomeTeamSectionItem();
            }

            $item->home_team_section_id = $teamSection->id;
            $item->department_id = $departmentIds[$index];
            $item->doctor_id = $doctorId;
            $item->sort_order = $index;
            $item->save();

            $submittedItemIds[] = $item->id;
        }

        HomeTeamSectionItem::where('home_team_section_id', $teamSection->id)
            ->whereNotIn('id', $submittedItemIds)
            ->delete();

        return $this->redirectToBuilder($request->pages_id, 'Home team section saved successfully.', 'teamSection');
    }

    private function redirectToBuilder(int $pageId, string $message, string $activeTab)
    {
        return redirect()->route('admin.home.create', $pageId)
            ->with('success', $message)
            ->with('active_tab', $activeTab);
    }

    private function uploadHomeContentImage(Request $request, string $field, ?string $currentPath = null): ?string
    {
        if (!$request->hasFile($field)) {
            return $currentPath;
        }

        $this->deleteHomeContentImage($currentPath);

        $image = $request->file($field);
        $imageName = time() . '_' . $field . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
        $destinationPath = public_path('images/content/subcontent');

        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        $image->move($destinationPath, $imageName);

        return 'images/content/subcontent/' . $imageName;
    }

    private function deleteHomeContentImage(?string $imagePath): void
    {
        if ($imagePath && file_exists(public_path($imagePath))) {
            unlink(public_path($imagePath));
        }
    }

    private function uploadFeatureIcon($icon, int $key): string
    {
        $imageName = time() . '_' . $key . '.' . $icon->getClientOriginalExtension();
        $destinationPath = public_path('images/feature-icons');

        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        $icon->move($destinationPath, $imageName);

        return 'images/feature-icons/' . $imageName;
    }

    private function deleteImageIfExists(?string $imagePath): void
    {
        if ($imagePath && file_exists(public_path($imagePath))) {
            unlink(public_path($imagePath));
        }
    }
}
