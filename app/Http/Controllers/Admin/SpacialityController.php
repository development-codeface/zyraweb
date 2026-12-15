<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Department;
use App\Models\Blog;
use App\Models\SpacialityBanner;
use App\Models\SpacialityBlog;
use App\Models\SpacialityBlogSection;
use App\Models\SpacialityContent;
use App\Models\SpacialityFeature;
use App\Models\SpacialityFeatureContent;
use App\Models\SpacialityProductSection;
use App\Models\SpacialityProductSectionItem;
use App\Models\SpacialityTeamSection;
use App\Models\SpacialityClientSection;
use App\Models\SpacialityClientSectionItem;
use App\Models\SpacialitySubContent;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class SpacialityController extends Controller
{
    private const PAGE_KEY = 0;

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
    public function create(Department $department)
    {
        $departmentId = $department->id;

        $data['pageId'] = self::PAGE_KEY;
        $data['departmentId'] = $departmentId;
        $data['department'] = $department;
        $data['banner'] = $this->getSpacialityRecord(SpacialityBanner::class, $departmentId);
        $data['content'] = $this->getSpacialityRecord(SpacialityContent::class, $departmentId, ['subContents']);
        $data['productSection'] = $this->getSpacialityRecord(SpacialityProductSection::class, $departmentId, ['items']);
        $data['availableBlogs'] = Blog::query()->orderBy('title')->get();
        $data['blogSection'] = $this->getSpacialityRecord(SpacialityBlogSection::class, $departmentId, ['blogs']);
        $data['feature'] = $this->getSpacialityRecord(SpacialityFeature::class, $departmentId, ['featureContents']);
        $data['teamSection'] = $this->getSpacialityRecord(SpacialityTeamSection::class, $departmentId);

        return view('admin.spaciality.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $departmentId = $this->resolveDepartmentId($request);

        $request->validate([
            'department_id' => 'required|integer|exists:departments,id',
            'title' => 'required|string|max:255',
            'banner_description' => 'required|string',
            'contact_button_text' => 'required|string|max:255',
            'contact_button_url' => 'nullable|string|max:500',
            'primary_button_text' => 'required|string|max:255',
            'primary_button_url' => 'required|string|max:500',
            'image' => $request->filled('banner_id')
                ? 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
                : 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $banner = $request->filled('banner_id')
            ? SpacialityBanner::findOrFail($request->banner_id)
            : new SpacialityBanner();

        $banner->pages_id = self::PAGE_KEY;
        $banner->department_id = $departmentId;
        $banner->title = $request->title;
        $banner->description = $request->banner_description;
        $banner->contact_button_text = $request->contact_button_text;
        $banner->contact_button_url = $request->contact_button_url;
        $banner->primary_button_text = $request->primary_button_text;
        $banner->primary_button_url = $request->primary_button_url;

        if ($request->hasFile('image')) {
            if (!empty($banner->image) && file_exists(public_path($banner->image))) {
                unlink(public_path($banner->image));
            }

            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('images/spaciality/banner');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            $image->move($destinationPath, $imageName);
            $banner->image = 'images/spaciality/banner/' . $imageName;
        }

        $banner->save();

        return $this->redirectToBuilder($request, 'Spaciality saved successfully.');
    }

    public function contentStore(Request $request)
    {
        $departmentId = $this->resolveDepartmentId($request);

        $request->validate([
            'department_id' => 'required|integer|exists:departments,id',
            'title' => 'required|string|max:255',
            'sub_title' => 'required|string|max:255',
            'images' => $request->content_id
                ? 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
                : 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'heading' => 'required|array|min:1',
            'heading.*' => 'required|string|max:255',
            'description' => 'required|array|min:1',
            'description.*' => 'required|string',
        ]);

        if ($request->content_id) {
            $content = SpacialityContent::findOrFail($request->content_id);

            $content->update([
                'pages_id' => self::PAGE_KEY,
                'department_id' => $departmentId,
                'title' => $request->title,
                'sub_title' => $request->sub_title,
            ]);
        } else {
            $content = SpacialityContent::create([
                'pages_id' => self::PAGE_KEY,
                'department_id' => $departmentId,
                'title' => $request->title,
                'sub_title' => $request->sub_title,
            ]);
        }

        if ($request->hasFile('images')) {
            $image = $request->file('images');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('images/spaciality/content');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            if (!empty($content->image) && file_exists(public_path($content->image))) {
                unlink(public_path($content->image));
            }

            $image->move($destinationPath, $imageName);

            $content->update([
                'image' => 'images/spaciality/content/' . $imageName,
            ]);
        }

        foreach ($request->heading as $index => $heading) {
            $subId = $request->sub_content_id[$index] ?? null;

            if ($subId) {
                SpacialitySubContent::where('id', $subId)->update([
                    'heading' => $heading,
                    'description' => $request->description[$index],
                ]);
            } else {
                SpacialitySubContent::create([
                    'spaciality_contents_id' => $content->id,
                    'heading' => $heading,
                    'description' => $request->description[$index],
                ]);
            }
        }

        return $this->redirectToBuilder($request, 'Spaciality saved successfully.');
    }

    public function productStore(Request $request)
    {
        $departmentId = $this->resolveDepartmentId($request);
        $validated = $request->validate([
            'department_id' => 'required|integer|exists:departments,id',
            'product_title' => 'required|string|max:255',
            'product_intro' => 'required|string',
            'tabs' => 'nullable|array',
            'tabs.*.heading' => 'required|string|max:255',
            'tabs.*.content' => 'nullable|string',
        ]);

        $config = \HTMLPurifier_Config::createDefault();
        $config->set('Cache.DefinitionImpl', null);
        $purifier = new \HTMLPurifier($config);
        $tabs = collect($validated['tabs'] ?? [])->map(fn ($tab) => [
            'label' => $tab['heading'],
            'value' => $purifier->purify($tab['content'] ?? ''),
        ]);

        DB::transaction(function () use ($validated, $departmentId, $tabs) {
            $section = SpacialityProductSection::updateOrCreate(
                ['department_id' => $departmentId],
                ['pages_id' => self::PAGE_KEY, 'title' => $validated['product_title'], 'intro_text' => $validated['product_intro']]
            );
            $this->syncProductSectionItems($section, $tabs, SpacialityProductSectionItem::TYPE_TAB);
        });

        return $this->redirectToBuilder($request, 'Speciality tabs saved successfully.');
    }

    public function blogStore(Request $request)
    {
        $departmentId = $this->resolveDepartmentId($request);
        $validated = $request->validate([
            'department_id' => 'required|integer|exists:departments,id',
            'blog_section_title' => 'required|string|max:255',
            'selected_blog_ids' => 'nullable|array',
            'selected_blog_ids.*' => 'required|integer|distinct|exists:blogs,id',
        ]);

        DB::transaction(function () use ($validated, $departmentId) {
            $section = SpacialityBlogSection::updateOrCreate(
                ['department_id' => $departmentId],
                ['pages_id' => self::PAGE_KEY, 'title' => $validated['blog_section_title']]
            );
            $selections = [];
            foreach (array_values($validated['selected_blog_ids'] ?? []) as $position => $blogId) {
                $selections[$blogId] = ['sort_order' => $position];
            }
            $section->blogs()->sync($selections);
        });

        return $this->redirectToBuilder($request, 'Speciality blogs saved successfully.');
    }

    public function featureStore(Request $request)
    {
        $departmentId = $this->resolveDepartmentId($request);

        $request->validate([
            'department_id' => 'required|integer|exists:departments,id',
            'feature_title' => 'required|string|max:255',
            'feature_sub_title' => 'required|string',
            'feature_icon' => 'required|array|min:1',
            'feature_icon.*' => 'required|string|max:255',
            'content_id' => 'nullable|array',
            'content_id.*' => 'nullable|integer',
            'names' => 'required|array|min:1',
            'names.*' => 'required|string|max:255',
            'feature_description' => 'required|array|min:1',
            'feature_description.*' => 'required|string',
        ]);

        $feature = SpacialityFeature::updateOrCreate(
            ['id' => $request->feature_id],
            [
                'pages_id' => self::PAGE_KEY,
                'department_id' => $departmentId,
                'title' => $request->feature_title,
                'sub_title' => $this->sanitizeRichText($request->feature_sub_title),
            ]
        );

        $savedContentIds = [];
        $contentIds = $request->input('content_id', []);
        $featureIcons = $request->input('feature_icon', []);
        $featureDescriptions = $request->input('feature_description', []);
        
        foreach ($request->input('names', []) as $key => $name) {
            $contentId = $contentIds[$key] ?? null;
            $featureContent = $contentId ? SpacialityFeatureContent::find($contentId) : new SpacialityFeatureContent();

            if (!$featureContent) {
                $featureContent = new SpacialityFeatureContent();
            }

            $iconPath = trim((string) ($featureIcons[$key] ?? ''));

            if (!$iconPath) {
                return back()
                    ->withErrors(['feature_icon.' . $key => 'The icon class field is required.'])
                    ->withInput();
            }

            $featureContent->spaciality_feature_id = $feature->id;
            $featureContent->icon = $iconPath;
            $featureContent->name = $name;
            $featureContent->description = $featureDescriptions[$key] ?? '';
            $featureContent->save();

            $savedContentIds[] = $featureContent->id;
        }

        $removedContents = SpacialityFeatureContent::where('spaciality_feature_id', $feature->id)
            ->when(!empty($savedContentIds), function ($query) use ($savedContentIds) {
                $query->whereNotIn('id', $savedContentIds);
            })
            ->get();

        foreach ($removedContents as $removedContent) {
            $this->deleteFeatureIconIfExists($removedContent->icon);
            $removedContent->delete();
        }

        return $this->redirectToBuilder($request, 'Spaciality core values saved successfully.');
    }

    public function teamSectionStore(Request $request)
    {
        $departmentId = $this->resolveDepartmentId($request);

        $request->validate([
            'department_id' => 'required|integer|exists:departments,id',
            'team_title' => 'required|string|max:255',
            'team_sub_title' => 'required|string|max:255',
            'team_description' => 'required|string',
        ]);

        SpacialityTeamSection::updateOrCreate(
            ['department_id' => $departmentId],
            [
                'pages_id' => self::PAGE_KEY,
                'title' => $request->input('team_title'),
                'sub_title' => $request->input('team_sub_title'),
                'description' => $request->input('team_description'),
            ]
        );

        return $this->redirectToBuilder($request, 'Spaciality team section saved successfully.');
    }

    public function clientSectionStore(Request $request)
    {
        $departmentId = $this->resolveDepartmentId($request);

        $request->validate([
            'department_id' => 'required|integer|exists:departments,id',
            'client_title' => 'required|string|max:255',
            'client_section_id' => 'nullable|integer',
            'client_item_id' => 'nullable|array',
            'client_item_id.*' => 'nullable|integer',
            'client_existing_image' => 'nullable|array',
            'client_existing_image.*' => 'nullable|string',
            'client_images' => 'nullable|array',
            'client_images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
        ]);

        $clientRows = $this->prepareClientSectionRows($request);

        if ($clientRows->isEmpty()) {
            return back()
                ->withErrors(['client_images.0' => 'Add at least one logo image.'])
                ->withInput();
        }

        DB::transaction(function () use ($request, $departmentId, $clientRows) {
            $section = null;

            if ($request->filled('client_section_id')) {
                $section = SpacialityClientSection::query()
                    ->where('department_id', $departmentId)
                    ->find($request->input('client_section_id'));
            }

            if (!$section) {
                $section = SpacialityClientSection::query()->firstOrNew([
                    'department_id' => $departmentId,
                ]);
            }

            $section->pages_id = self::PAGE_KEY;
            $section->department_id = $departmentId;
            $section->title = $request->input('client_title');
            $section->save();

            $this->syncClientSectionItems($section, $clientRows);
        });

        return $this->redirectToBuilder($request, 'Spaciality client section saved successfully.');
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
        return view('admin.spaciality.edit');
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

    private function getSpacialityRecord(string $modelClass, int $departmentId, array $with = [])
    {
        $query = $modelClass::query();

        if (!empty($with)) {
            $query->with($with);
        }

        return $query->where('department_id', $departmentId)->first();
    }

    private function getSpacialityRecords(string $modelClass, int $departmentId, array $with = [])
    {
        $query = $modelClass::query();

        if (!empty($with)) {
            $query->with($with);
        }

        return $query->where('department_id', $departmentId)->get();
    }

    private function redirectToBuilder(Request $request, string $message)
    {
        return redirect()
            ->route('admin.Specialities.create', ['department' => $this->resolveDepartmentId($request)])
            ->with('success', $message)
            ->with('active_tab', $request->input('active_tab', 'bannerSection'));
    }

    private function resolveDepartmentId(Request $request): int
    {
        return (int) $request->department_id;
    }

    private function uploadClientSectionImage($image, int $key): string
    {
        $imageName = time() . '_client_' . $key . '.' . $image->getClientOriginalExtension();
        $destinationPath = public_path('images/spaciality/client-section');

        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        $image->move($destinationPath, $imageName);

        return 'images/spaciality/client-section/' . $imageName;
    }

    private function deleteClientSectionImageIfExists(?string $imagePath): void
    {
        if ($imagePath && file_exists(public_path($imagePath))) {
            unlink(public_path($imagePath));
        }
    }
    private function uploadFeatureIcon($icon, int $key): string
    {
        $imageName = time() . '_' . $key . '.' . $icon->getClientOriginalExtension();
        $destinationPath = public_path('images/spaciality/feature-icons');

        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        $icon->move($destinationPath, $imageName);

        return 'images/spaciality/feature-icons/' . $imageName;
    }

    private function deleteFeatureIconIfExists(?string $imagePath): void
    {
        if ($imagePath && file_exists(public_path($imagePath))) {
            unlink(public_path($imagePath));
        }
    }

    private function sanitizeRichText(?string $html): string
    {
        $html = trim((string) $html);

        if ($html === '') {
            return '';
        }

        $normalized = preg_replace([
            '/<\s*br\s*\/?>/i',
            '/<\s*\/p\s*>/i',
            '/<\s*\/div\s*>/i',
            '/<\s*li[^>]*>/i',
            '/<\s*\/li\s*>/i',
        ], ["\n", "\n\n", "\n\n", '- ', "\n"], $html) ?? '';

        $normalized = html_entity_decode(strip_tags((string) $normalized), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $normalized = preg_replace('/\r\n|\r/', "\n", $normalized) ?? '';
        $normalized = preg_replace('/[ \t]+\n/', "\n", $normalized) ?? '';
        $normalized = preg_replace('/\n[ \t]+/', "\n", $normalized) ?? '';
        $normalized = preg_replace('/\n{3,}/', "\n\n", $normalized) ?? '';

        return trim((string) $normalized);
    }

    private function prepareClientSectionRows(Request $request): Collection
    {
        $ids = $request->input('client_item_id', []);
        $existingImages = $request->input('client_existing_image', []);
        $uploadedImages = $request->file('client_images', []);
        $rows = [];
        $uploadedImageCount = is_array($uploadedImages) ? count($uploadedImages) : 0;
        $count = max(count($ids), count($existingImages), $uploadedImageCount);

        for ($index = 0; $index < $count; $index++) {
            $existingImage = trim((string) ($existingImages[$index] ?? ''));
            $uploadedImage = $uploadedImages[$index] ?? null;

            if ($existingImage === '' && !$uploadedImage) {
                continue;
            }

            $rows[] = [
                'id' => !empty($ids[$index]) ? (int) $ids[$index] : null,
                'existing_image' => $existingImage,
                'uploaded_image' => $uploadedImage,
            ];
        }

        return collect($rows);
    }
    private function prepareAdditionalInformationItems(Request $request): Collection
    {
        $ids = $request->input('additional_info_id', []);
        $labels = $request->input('additional_info_label', []);
        $values = $request->input('additional_info_value', []);
        $rows = [];

        $count = max(count($ids), count($labels), count($values));

        for ($index = 0; $index < $count; $index++) {
            $label = trim((string) ($labels[$index] ?? ''));
            $value = trim((string) ($values[$index] ?? ''));
            $hasAnyValue = $label !== '' || $value !== '';

            if (!$hasAnyValue) {
                continue;
            }

            if ($label === '' || $value === '') {
                return collect();
            }

            $rows[] = [
                'id' => !empty($ids[$index]) ? (int) $ids[$index] : null,
                'label' => $label,
                'value' => $value,
            ];
        }

        return collect($rows);
    }

    private function prepareReviewItems(Request $request): Collection
    {
        $ids = $request->input('review_id', []);
        $texts = $request->input('review_text', []);
        $rows = [];

        $count = max(count($ids), count($texts));

        for ($index = 0; $index < $count; $index++) {
            $value = trim((string) ($texts[$index] ?? ''));

            if ($value === '') {
                continue;
            }

            $rows[] = [
                'id' => !empty($ids[$index]) ? (int) $ids[$index] : null,
                'label' => null,
                'value' => $value,
            ];
        }

        return collect($rows);
    }

    private function syncClientSectionItems(SpacialityClientSection $section, Collection $items): void
    {
        $savedIds = [];

        foreach ($items->values() as $sortOrder => $itemData) {
            $item = null;

            if (!empty($itemData['id'])) {
                $item = SpacialityClientSectionItem::query()
                    ->where('spaciality_client_section_id', $section->id)
                    ->find($itemData['id']);
            }

            if (!$item) {
                $item = new SpacialityClientSectionItem();
            }

            if (!empty($itemData['uploaded_image'])) {
                if (!empty($item->image)) {
                    $this->deleteClientSectionImageIfExists($item->image);
                }

                $imagePath = $this->uploadClientSectionImage($itemData['uploaded_image'], $sortOrder);
            } else {
                $imagePath = $item->image ?? $itemData['existing_image'];
            }

            if (!$imagePath) {
                continue;
            }

            $item->spaciality_client_section_id = $section->id;
            $item->image = $imagePath;
            $item->sort_order = $sortOrder;
            $item->save();

            $savedIds[] = $item->id;
        }

        $removedItems = SpacialityClientSectionItem::query()
            ->where('spaciality_client_section_id', $section->id)
            ->when(!empty($savedIds), function ($query) use ($savedIds) {
                $query->whereNotIn('id', $savedIds);
            })
            ->get();

        foreach ($removedItems as $removedItem) {
            $this->deleteClientSectionImageIfExists($removedItem->image);
            $removedItem->delete();
        }
    }
    private function syncProductSectionItems(
        SpacialityProductSection $section,
        Collection $items,
        string $type
    ): void {
        $savedIds = [];

        foreach ($items->values() as $sortOrder => $itemData) {
            $item = null;

            if (!empty($itemData['id'])) {
                $item = SpacialityProductSectionItem::query()
                    ->where('spaciality_product_section_id', $section->id)
                    ->where('type', $type)
                    ->find($itemData['id']);
            }

            if (!$item) {
                $item = new SpacialityProductSectionItem();
            }

            $item->spaciality_product_section_id = $section->id;
            $item->type = $type;
            $item->label = $itemData['label'];
            $item->value = $itemData['value'];
            $item->sort_order = $sortOrder;
            $item->save();

            $savedIds[] = $item->id;
        }

        SpacialityProductSectionItem::query()
            ->where('spaciality_product_section_id', $section->id)
            ->where('type', $type)
            ->when(!empty($savedIds), function ($query) use ($savedIds) {
                $query->whereNotIn('id', $savedIds);
            })
            ->delete();
    }
}







