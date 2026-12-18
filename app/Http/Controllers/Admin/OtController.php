<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FeatureService;
use Illuminate\Http\Request;
use App\Models\OtBanner;
use App\Models\FeatureSubService;
use App\Models\OtCountup;
use App\Models\OtOperation;
use App\Models\OtOperationStat;
use App\Models\OtTab;
use App\Models\OtTabSection;
use App\Models\pages;

class OtController extends Controller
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
        $data['id'] = $id;
        $data['banner'] = OtBanner::where('pages_id', $id)->first();
        $data['countups'] = OtCountup::where('pages_id', $id)->orderBy('sort_order')->get();
        $data['content'] = FeatureService::with('subContents')->where('pages_id', $id)->first();
        $data['tabs'] = OtTab::where('pages_id', $id)->orderBy('sort_order')->get();
        $data['tabSection'] = OtTabSection::where('pages_id', $id)->first();
        $data['operation'] = OtOperation::with('stats')->where('pages_id', $id)->first();
        $data['seo'] = $page->seo;
        $data['activeTab'] = old('active_tab', session('active_tab', 'bannerSection'));
        return view('admin.hospital_ot.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        \App\Support\CmsValidation::validate($request, [
            'title'              => 'required|string|max:255',
            'button_text'        => 'required|string|max:255',
            'description' => 'required|string',
            'image'              => $request->banner_id
                ? 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
                : 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->banner_id) {
            $banner = OtBanner::findOrFail($request->banner_id);
            $banner->image = $banner->image;
        } else {
            $banner = new OtBanner();
        }

        if ($request->hasFile('image')) {

            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('images/ot/banner');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            $image->move($destinationPath, $imageName);

            $banner->image = 'images/ot/banner/' . $imageName;
        }

        $banner->pages_id    = $request->pages_id;
        $banner->title       = $request->title;
        $banner->button_text = $request->button_text;
        $banner->description = $request->description;
        $banner->save();

        return $this->redirectToBuilder($request->pages_id, 'Hospital OT banner saved successfully.', 'bannerSection');
    }

    public function countupStore(Request $request)
    {
        \App\Support\CmsValidation::validate($request, [
            'pages_id' => 'required|integer|exists:pages,id',
            'countup_id' => 'nullable|array',
            'countup_id.*' => 'nullable|integer',
            'countup_value' => 'required|array|min:1',
            'countup_value.*' => 'required|string|max:255',
            'countup_label' => 'required|array|min:1',
            'countup_label.*' => 'required|string|max:255',
        ]);

        $submittedIds = [];

        foreach ($request->countup_value as $index => $value) {
            $countupId = $request->countup_id[$index] ?? null;
            $countup = $countupId
                ? OtCountup::where('pages_id', $request->pages_id)->findOrFail($countupId)
                : new OtCountup();

            $countup->pages_id = $request->pages_id;
            $countup->value = $value;
            $countup->label = $request->countup_label[$index] ?? '';
            $countup->sort_order = $index + 1;
            $countup->save();

            $submittedIds[] = $countup->id;
        }

        OtCountup::where('pages_id', $request->pages_id)
            ->whereNotIn('id', $submittedIds)
            ->delete();

        return $this->redirectToBuilder($request->pages_id, 'Hospital OT countup section saved successfully.', 'countupSection');
    }

    public function tabsStore(Request $request)
    {
        \App\Support\CmsValidation::validate($request, [
            'pages_id' => 'required|integer|exists:pages,id',
            'section_title' => 'required|string|max:255',
            'tabs' => 'required|array|min:1',
            'tabs.*.id' => 'nullable|integer',
            'tabs.*.heading' => 'required|string|max:255',
            'tabs.*.content' => 'required|string',
        ]);

        OtTabSection::updateOrCreate(
            ['pages_id' => $request->pages_id],
            ['title' => $request->section_title],
        );

        $submittedIds = [];

        foreach ($request->tabs as $index => $tabData) {
            $tab = !empty($tabData['id'])
                ? OtTab::where('pages_id', $request->pages_id)->findOrFail($tabData['id'])
                : new OtTab();

            $tab->fill([
                'pages_id' => $request->pages_id,
                'heading' => $tabData['heading'],
                'content' => $tabData['content'],
                'sort_order' => $index + 1,
            ]);
            $tab->save();

            $submittedIds[] = $tab->id;
        }

        OtTab::where('pages_id', $request->pages_id)
            ->whereNotIn('id', $submittedIds)
            ->delete();

        return $this->redirectToBuilder($request->pages_id, 'Hospital OT tabs saved successfully.', 'tabsSection');
    }

    public function operationStore(Request $request)
    {
        \App\Support\CmsValidation::validate($request, [
            'pages_id' => 'required|integer|exists:pages,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'stats' => 'required|array|min:1',
            'stats.*.id' => 'nullable|integer',
            'stats.*.value' => 'required|string|max:255',
            'stats.*.label' => 'required|string',
        ]);

        $operation = OtOperation::updateOrCreate(
            ['pages_id' => $request->pages_id],
            [
                'title' => $request->title,
                'description' => $request->description,
            ],
        );

        $submittedIds = [];

        foreach ($request->stats as $index => $statData) {
            $stat = !empty($statData['id'])
                ? OtOperationStat::where('ot_operation_id', $operation->id)->findOrFail($statData['id'])
                : new OtOperationStat();

            $stat->fill([
                'ot_operation_id' => $operation->id,
                'value' => $statData['value'],
                'label' => $statData['label'],
                'sort_order' => $index + 1,
            ]);
            $stat->save();

            $submittedIds[] = $stat->id;
        }

        OtOperationStat::where('ot_operation_id', $operation->id)
            ->whereNotIn('id', $submittedIds)
            ->delete();

        return $this->redirectToBuilder($request->pages_id, 'Hospital OT operation section saved successfully.', 'operationSection');
    }

    public function contentStore(Request $request)
    {
        \App\Support\CmsValidation::validate($request, [
            'title' => 'required|string|max:255',
            'content_description' => 'required|string|max:255',

            'images' => $request->content_id
                ? 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
                : 'required|image|mimes:jpg,jpeg,png,webp|max:2048',

            'heading' => 'required|array|min:1',
            'heading.*' => 'required|string|max:255',

            'sub_description' => 'required|array|min:1',
            'sub_description.*' => 'required|string',
        ]);

        if ($request->content_id) {

            $content = FeatureService::findOrFail($request->content_id);

            $content->update([
                'pages_id'  => $request->pages_id,
                'title'     => $request->title,
                'description' => $request->content_description,
            ]);
        } else {

            $content = FeatureService::create([
                'pages_id'  => $request->pages_id,
                'title'     => $request->title,
                'description' => $request->content_description,
            ]);
        }

        if ($request->hasFile('images')) {

            $image = $request->file('images');
            $imageName = time() . '.' . $image->getClientOriginalExtension();

            $destinationPath = public_path('images/service/content');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            if (!empty($content->image) && file_exists(public_path($content->image))) {
                unlink(public_path($content->image));
            }

            $image->move($destinationPath, $imageName);

            $content->update([
                'image' => 'images/service/content/' . $imageName
            ]);
        }

        foreach ($request->heading as $index => $heading) {

            $subId = $request->sub_content_id[$index] ?? null;

            if ($subId) {
                FeatureSubService::where('id', $subId)->update([
                    'heading'     => $heading,
                    'description' => $request->sub_description[$index] ?? null,
                ]);
            } else {
                FeatureSubService::create([
                    'feature_services_id'    => $content->id,
                    'heading'                => $heading,
                    'description'            => $request->sub_description[$index] ?? null,
                ]);
            }
        }

        return $this->redirectToBuilder($request->pages_id, 'Hospital OT content saved successfully.', 'operationSection');
    }

    private function redirectToBuilder(int $pageId, string $message, string $activeTab)
    {
        return redirect()->route('admin.hospital-ot.create', $pageId)
            ->with('success', $message)
            ->with('active_tab', $activeTab);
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
