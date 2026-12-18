<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\IcuAccreditation;
use App\Models\IcuAccreditationItem;
use App\Models\Icu;
use App\Models\IcuCountup;
use App\Models\IcuTab;
use App\Models\Menu;
use App\Models\pages;
use Illuminate\Http\Request;

class IcuController extends Controller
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
        $banner = Icu::where('pages_id', $id)->first();
        $countups = IcuCountup::where('pages_id', $id)->orderBy('sort_order')->get();
        $tabs = IcuTab::where('pages_id', $id)->orderBy('sort_order')->get();
        $accreditation = IcuAccreditation::with('items')->where('pages_id', $id)->first();
        $menu = Menu::where('pages_id', $id)->get();
        $seo = $page->seo;

        return view('admin.icu.create', compact('id', 'menu', 'banner', 'countups', 'tabs', 'accreditation', 'seo'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if ($request->input('active_tab') === 'countupSection') {
            return $this->storeCountupSection($request);
        }

        if ($request->input('active_tab') === 'tabsSection') {
            return $this->tabsStore($request);
        }

        if ($request->input('active_tab') === 'accreditationsSection') {
            return $this->accreditationsStore($request);
        }

        return $this->storeBannerSection($request);
    }

    private function storeBannerSection(Request $request)
    {
        \App\Support\CmsValidation::validate($request, [
            'title' => 'required|string|max:255',
            'button_text' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->banner_id) {
            $banner = Icu::findOrFail($request->banner_id);
        } else {
            $banner = new Icu();
        }

        if ($request->hasFile('image')) {
            if ($banner->image && file_exists(public_path($banner->image))) {
                unlink(public_path($banner->image));
            }

            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();

            $destinationPath = public_path('images/icu/banner');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            $image->move($destinationPath, $imageName);
            $banner->image = 'images/icu/banner/' . $imageName;
        }

        $banner->pages_id = $request->pages_id;
        $banner->title = $request->title;
        $banner->button_text = $request->button_text;
        $banner->description = $request->description;
        $banner->save();

        return $this->redirectToBuilder($request->pages_id, 'ICU banner saved successfully.', 'bannerSection');
    }

    private function storeCountupSection(Request $request)
    {
        \App\Support\CmsValidation::validate($request, [
            'pages_id' => 'required|integer|exists:pages,id',
            'countup_id' => 'nullable|array',
            'countup_id.*' => 'nullable|integer',
            'countup_value' => 'nullable|array',
            'countup_value.*' => 'nullable|string|max:255',
            'countup_label' => 'nullable|array',
            'countup_label.*' => 'nullable|string|max:255',
        ]);

        $submittedIds = [];

        $countupIndexes = array_unique(array_merge(
            array_keys($request->countup_value ?? []),
            array_keys($request->countup_label ?? []),
        ));

        foreach ($countupIndexes as $index) {
            $value = $request->countup_value[$index] ?? '';
            $label = $request->countup_label[$index] ?? '';

            if (blank($value) && blank($label)) {
                continue;
            }

            $countupId = $request->countup_id[$index] ?? null;
            $countup = $countupId
                ? IcuCountup::where('pages_id', $request->pages_id)->findOrFail($countupId)
                : new IcuCountup();

            $countup->pages_id = $request->pages_id;
            $countup->value = $value;
            $countup->label = $label;
            $countup->sort_order = $index + 1;
            $countup->save();

            $submittedIds[] = $countup->id;
        }

        IcuCountup::where('pages_id', $request->pages_id)
            ->whereNotIn('id', $submittedIds)
            ->delete();

        return $this->redirectToBuilder($request->pages_id, 'ICU countup section saved successfully.', 'countupSection');
    }

    public function tabsStore(Request $request)
    {
        \App\Support\CmsValidation::validate($request, [
            'pages_id' => 'required|integer|exists:pages,id',
            'tabs' => 'required|array|min:1',
            'tabs.*.id' => 'nullable|integer',
            'tabs.*.heading' => 'required|string|max:255',
            'tabs.*.bed_count' => 'nullable|string|max:255',
            'tabs.*.content' => 'nullable|string',
        ]);

        $submittedIds = [];

        foreach ($request->tabs as $index => $tabData) {
            $tab = !empty($tabData['id'])
                ? IcuTab::where('pages_id', $request->pages_id)->findOrFail($tabData['id'])
                : new IcuTab();

            $tab->fill([
                'pages_id' => $request->pages_id,
                'heading' => $tabData['heading'],
                'bed_count' => $tabData['bed_count'] ?? null,
                'content' => $tabData['content'] ?? '',
                'sort_order' => $index + 1,
            ]);
            $tab->save();

            $submittedIds[] = $tab->id;
        }

        IcuTab::where('pages_id', $request->pages_id)
            ->whereNotIn('id', $submittedIds)
            ->delete();

        return $this->redirectToBuilder($request->pages_id, 'ICU tabs saved successfully.', 'tabsSection');
    }

    public function accreditationsStore(Request $request)
    {
        \App\Support\CmsValidation::validate($request, [
            'pages_id' => 'required|integer|exists:pages,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.id' => 'nullable|integer',
            'items.*.title' => 'required|string|max:255',
            'items.*.description' => 'nullable|string',
            'items.*.card_theme' => 'nullable|in:teal-card,navy-card',
            'items.*.icon' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $accreditation = IcuAccreditation::updateOrCreate(
            ['pages_id' => $request->pages_id],
            [
                'title' => $request->title,
                'description' => $request->description ?? '',
            ],
        );

        $submittedIds = [];

        foreach ($request->items as $index => $itemData) {
            $item = !empty($itemData['id'])
                ? IcuAccreditationItem::where('icu_accreditation_id', $accreditation->id)->findOrFail($itemData['id'])
                : new IcuAccreditationItem();

            $iconPath = $item->icon;
            $uploadedIcon = $request->file("items.$index.icon");

            if ($uploadedIcon) {
                $this->deleteImageIfExists($item->icon);
                $iconPath = $this->uploadAccreditationIcon($uploadedIcon);
            }

            $item->fill([
                'icu_accreditation_id' => $accreditation->id,
                'icon' => $iconPath ?? '',
                'title' => $itemData['title'],
                'description' => $itemData['description'] ?? '',
                'card_theme' => $itemData['card_theme'] ?? $item->card_theme ?? 'teal-card',
                'sort_order' => $index + 1,
            ]);
            $item->save();

            $submittedIds[] = $item->id;
        }

        $removedItems = IcuAccreditationItem::where('icu_accreditation_id', $accreditation->id)
            ->whereNotIn('id', $submittedIds)
            ->get();

        foreach ($removedItems as $removedItem) {
            $this->deleteImageIfExists($removedItem->icon);
            $removedItem->delete();
        }

        return $this->redirectToBuilder($request->pages_id, 'ICU accreditations saved successfully.', 'accreditationsSection');
    }

    private function uploadAccreditationIcon($icon): string
    {
        $imageName = uniqid('icu-accreditation-', true) . '.' . $icon->getClientOriginalExtension();
        $destinationPath = public_path('images/icu/accreditation-icons');

        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        $icon->move($destinationPath, $imageName);

        return 'images/icu/accreditation-icons/' . $imageName;
    }

    private function redirectToBuilder(int $pageId, string $message, string $activeTab)
    {
        return redirect()->route('admin.icu.create', $pageId)
            ->with('success', $message)
            ->with('active_tab', $activeTab);
    }

    private function deleteImageIfExists(?string $imagePath): void
    {
        if ($imagePath && file_exists(public_path($imagePath))) {
            unlink(public_path($imagePath));
        }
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
