<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RehabBanner;
use App\Models\RehabOperation;
use App\Models\RehabOperationItem;
use App\Models\RehabTab;
use App\Models\RehabTabSection;
use App\Models\pages;
use Illuminate\Http\Request;

class RehabController extends Controller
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
        $data['banner'] = RehabBanner::where('pages_id', $id)->first();
        $data['tabs'] = RehabTab::where('pages_id', $id)->orderBy('sort_order')->get();
        $data['tabSection'] = RehabTabSection::where('pages_id', $id)->first();
        $data['operation'] = RehabOperation::with('items')->where('pages_id', $id)->first();
        $data['seo'] = $page->seo;
        $data['activeTab'] = old('active_tab', session('active_tab', 'bannerSection'));
        return view('admin.rehab.create', $data);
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

        // Check if updating
        if ($request->banner_id) {
            $banner = RehabBanner::findOrFail($request->banner_id);
            $banner->image = $banner->image;
        } else {
            $banner = new RehabBanner();
        }

        // Handle Image Upload
        if ($request->hasFile('image')) {

            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('images/rehab/banner');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            $image->move($destinationPath, $imageName);

            $banner->image = 'images/rehab/banner/' . $imageName;
        }

        // Common Fields
        $banner->pages_id    = $request->pages_id;
        $banner->title       = $request->title;
        $banner->button_text = $request->button_text;
        $banner->description = $request->description;
        $banner->save();

        return $this->redirectToBuilder($request->pages_id, 'Rehabilitation banner saved successfully.', 'bannerSection');
    }

    public function tabsStore(Request $request)
    {
        \App\Support\CmsValidation::validate($request, [
            'pages_id' => 'required|integer|exists:pages,id',
            'section_title' => 'required|string|max:255',
            'section_description' => 'required|string',
            'tabs' => 'required|array|min:1',
            'tabs.*.id' => 'nullable|integer',
            'tabs.*.heading' => 'required|string|max:255',
            'tabs.*.content' => 'required|string',
        ]);

        RehabTabSection::updateOrCreate(
            ['pages_id' => $request->pages_id],
            [
                'title' => $request->section_title,
                'description' => $request->section_description,
            ],
        );

        $submittedIds = [];

        foreach ($request->tabs as $index => $tabData) {
            $tab = !empty($tabData['id'])
                ? RehabTab::where('pages_id', $request->pages_id)->findOrFail($tabData['id'])
                : new RehabTab();

            $tab->fill([
                'pages_id' => $request->pages_id,
                'heading' => $tabData['heading'],
                'content' => $tabData['content'],
                'sort_order' => $index + 1,
            ]);
            $tab->save();

            $submittedIds[] = $tab->id;
        }

        RehabTab::where('pages_id', $request->pages_id)
            ->whereNotIn('id', $submittedIds)
            ->delete();

        return $this->redirectToBuilder($request->pages_id, 'Rehabilitation tabs saved successfully.', 'tabsSection');
    }

    public function operationStore(Request $request)
    {
        \App\Support\CmsValidation::validate($request, [
            'pages_id' => 'required|integer|exists:pages,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'items' => 'required|array|min:1',
            'items.*.id' => 'nullable|integer',
            'items.*.title' => 'required|string|max:255',
            'items.*.description' => 'required|string',
        ]);

        $operation = RehabOperation::updateOrCreate(
            ['pages_id' => $request->pages_id],
            [
                'title' => $request->title,
                'description' => $request->description,
            ],
        );

        $submittedIds = [];

        foreach ($request->items as $index => $itemData) {
            $item = !empty($itemData['id'])
                ? RehabOperationItem::where('rehab_operation_id', $operation->id)->findOrFail($itemData['id'])
                : new RehabOperationItem();

            $item->fill([
                'rehab_operation_id' => $operation->id,
                'title' => $itemData['title'],
                'description' => $itemData['description'],
                'sort_order' => $index + 1,
            ]);
            $item->save();

            $submittedIds[] = $item->id;
        }

        RehabOperationItem::where('rehab_operation_id', $operation->id)
            ->whereNotIn('id', $submittedIds)
            ->delete();

        return $this->redirectToBuilder($request->pages_id, 'Rehabilitation operation section saved successfully.', 'operationSection');
    }

    private function redirectToBuilder(int $pageId, string $message, string $activeTab)
    {
        return redirect()->route('admin.rehabilitation.create', $pageId)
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
