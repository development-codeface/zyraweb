<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TestingBanner;
use App\Models\TestingCountup;
use App\Models\TestingHero;
use App\Models\TestingHeroBadge;
use App\Models\TestingPackage;
use App\Models\TestingPackageFeature;
use App\Models\TestingPackageSection;
use App\Models\TestingQuickBooking;
use App\Models\TestingService;
use App\Models\TestingSubService;
use App\Models\TestingTab;
use App\Models\pages;
use Illuminate\Http\Request;

class TestingController extends Controller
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
        $data['banner'] = TestingBanner::where('pages_id', $id)->first();
        $data['countups'] = TestingCountup::where('pages_id', $id)->orderBy('sort_order')->get();
        $data['content'] = TestingService::with('subContents')->where('pages_id', $id)->first();
        $data['hero'] = TestingHero::with('badges')->where('pages_id', $id)->first();
        $data['tabs'] = TestingTab::where('pages_id', $id)->orderBy('sort_order')->get();
        $data['packageSection'] = TestingPackageSection::where('pages_id', $id)->first();
        $data['packages'] = TestingPackage::with('features')->where('pages_id', $id)->orderBy('sort_order')->get();
        $data['quickBooking'] = TestingQuickBooking::where('pages_id', $id)->first();
        $data['seo'] = $page->seo;
        $data['activeTab'] = old('active_tab', session('active_tab', 'bannerSection'));
        return view('admin.testing.create', $data);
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
            $banner = TestingBanner::findOrFail($request->banner_id);
            $banner->image = $banner->image;
        } else {
            $banner = new TestingBanner();
        }

        if ($request->hasFile('image')) {

            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('images/testing/banner');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            $image->move($destinationPath, $imageName);

            $banner->image = 'images/testing/banner/' . $imageName;
        }

        $banner->pages_id    = $request->pages_id;
        $banner->title       = $request->title;
        $banner->button_text = $request->button_text;
        $banner->description = $request->description;
        $banner->save();

        return $this->redirectToBuilder($request->pages_id, 'Hospital testing banner saved successfully.', 'bannerSection');
    }

    public function heroStore(Request $request)
    {
        \App\Support\CmsValidation::validate($request, [
            'pages_id' => 'required|integer|exists:pages,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'primary_button_text' => 'required|string|max:255',
            'primary_button_url' => 'required|string|max:2048',
            'badges' => 'required|array|min:1',
            'badges.*.id' => 'nullable|integer',
            'badges.*.label' => 'required|string|max:255',
        ]);

        $hero = TestingHero::updateOrCreate(
            ['pages_id' => $request->pages_id],
            [
                'title' => $request->title,
                'description' => $request->description,
                'primary_button_text' => $request->primary_button_text,
                'primary_button_url' => $request->primary_button_url,
            ],
        );

        $submittedIds = [];

        foreach ($request->badges as $index => $badgeData) {
            $badge = !empty($badgeData['id'])
                ? TestingHeroBadge::where('testing_hero_id', $hero->id)->findOrFail($badgeData['id'])
                : new TestingHeroBadge();

            $badge->fill([
                'testing_hero_id' => $hero->id,
                'label' => $badgeData['label'],
                'sort_order' => $index + 1,
            ]);
            $badge->save();

            $submittedIds[] = $badge->id;
        }

        TestingHeroBadge::where('testing_hero_id', $hero->id)
            ->whereNotIn('id', $submittedIds)
            ->delete();

        return $this->redirectToBuilder($request->pages_id, 'Diagnostic hero section saved successfully.', 'heroSection');
    }

    public function tabsStore(Request $request)
    {
        \App\Support\CmsValidation::validate($request, [
            'pages_id' => 'required|integer|exists:pages,id',
            'tabs' => 'required|array|min:1',
            'tabs.*.id' => 'nullable|integer',
            'tabs.*.heading' => 'required|string|max:255',
            'tabs.*.content' => 'required|string',
        ]);

        $submittedIds = [];

        foreach ($request->tabs as $index => $tabData) {
            $tab = !empty($tabData['id'])
                ? TestingTab::where('pages_id', $request->pages_id)->findOrFail($tabData['id'])
                : new TestingTab();

            $tab->fill([
                'pages_id' => $request->pages_id,
                'heading' => $tabData['heading'],
                'content' => $tabData['content'],
                'sort_order' => $index + 1,
            ]);
            $tab->save();

            $submittedIds[] = $tab->id;
        }

        TestingTab::where('pages_id', $request->pages_id)
            ->whereNotIn('id', $submittedIds)
            ->delete();

        return $this->redirectToBuilder($request->pages_id, 'Diagnostic tabs saved successfully.', 'tabsSection');
    }

    public function packagesStore(Request $request)
    {
        \App\Support\CmsValidation::validate($request, [
            'pages_id' => 'required|integer|exists:pages,id',
            'section_title' => 'required|string|max:255',
            'packages' => 'required|array|min:1',
            'packages.*.id' => 'nullable|integer',
            'packages.*.title' => 'required|string|max:255',
            'packages.*.book_button_text' => 'required|string|max:255',
            'packages.*.book_button_url' => 'required|string|max:2048',
            'packages.*.details_button_text' => 'required|string|max:255',
            'packages.*.details_button_url' => 'required|string|max:2048',
            'packages.*.features' => 'required|array|min:1',
            'packages.*.features.*.id' => 'nullable|integer',
            'packages.*.features.*.label' => 'required|string|max:255',
        ]);

        TestingPackageSection::updateOrCreate(
            ['pages_id' => $request->pages_id],
            ['title' => $request->section_title],
        );

        $submittedPackageIds = [];

        foreach ($request->packages as $packageIndex => $packageData) {
            $package = !empty($packageData['id'])
                ? TestingPackage::where('pages_id', $request->pages_id)->findOrFail($packageData['id'])
                : new TestingPackage();

            $package->fill([
                'pages_id' => $request->pages_id,
                'title' => $packageData['title'],
                'book_button_text' => $packageData['book_button_text'],
                'book_button_url' => $packageData['book_button_url'],
                'details_button_text' => $packageData['details_button_text'],
                'details_button_url' => $packageData['details_button_url'],
                'sort_order' => $packageIndex + 1,
            ]);
            $package->save();

            $submittedFeatureIds = [];

            foreach ($packageData['features'] as $featureIndex => $featureData) {
                $feature = !empty($featureData['id'])
                    ? TestingPackageFeature::where('testing_package_id', $package->id)->findOrFail($featureData['id'])
                    : new TestingPackageFeature();

                $feature->fill([
                    'testing_package_id' => $package->id,
                    'label' => $featureData['label'],
                    'sort_order' => $featureIndex + 1,
                ]);
                $feature->save();

                $submittedFeatureIds[] = $feature->id;
            }

            TestingPackageFeature::where('testing_package_id', $package->id)
                ->whereNotIn('id', $submittedFeatureIds)
                ->delete();

            $submittedPackageIds[] = $package->id;
        }

        TestingPackage::where('pages_id', $request->pages_id)
            ->whereNotIn('id', $submittedPackageIds)
            ->delete();

        return $this->redirectToBuilder($request->pages_id, 'Health packages saved successfully.', 'packagesSection');
    }

    public function quickBookingStore(Request $request)
    {
        \App\Support\CmsValidation::validate($request, [
            'pages_id' => 'required|integer|exists:pages,id',
            'eyebrow' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'image' => TestingQuickBooking::where('pages_id', $request->pages_id)->exists()
                ? 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096'
                : 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $quickBooking = TestingQuickBooking::firstOrNew(['pages_id' => $request->pages_id]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('images/testing/quick-booking');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            $image->move($destinationPath, $imageName);
            $quickBooking->image = 'images/testing/quick-booking/' . $imageName;
        }

        $quickBooking->eyebrow = $request->eyebrow;
        $quickBooking->title = $request->title;
        $quickBooking->save();

        return $this->redirectToBuilder($request->pages_id, 'Quick test booking section saved successfully.', 'quickBookingSection');
    }

    private function redirectToBuilder(int $pageId, string $message, string $activeTab)
    {
        return redirect()->route('admin.hospital-testing.create', $pageId)
            ->with('success', $message)
            ->with('active_tab', $activeTab);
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
                ? TestingCountup::where('pages_id', $request->pages_id)->findOrFail($countupId)
                : new TestingCountup();

            $countup->pages_id = $request->pages_id;
            $countup->value = $value;
            $countup->label = $request->countup_label[$index] ?? '';
            $countup->sort_order = $index + 1;
            $countup->save();

            $submittedIds[] = $countup->id;
        }

        TestingCountup::where('pages_id', $request->pages_id)
            ->whereNotIn('id', $submittedIds)
            ->delete();

        return redirect()->route('admin.pages.index')
            ->with('success', 'Hospital testing countup section saved successfully.');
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

            $content = TestingService::findOrFail($request->content_id);

            $content->update([
                'pages_id'  => $request->pages_id,
                'title'     => $request->title,
                'description' => $request->content_description,
            ]);
        } else {

            $content = TestingService::create([
                'pages_id'  => $request->pages_id,
                'title'     => $request->title,
                'description' => $request->content_description,
            ]);
        }

        if ($request->hasFile('images')) {

            $image = $request->file('images');
            $imageName = time() . '.' . $image->getClientOriginalExtension();

            $destinationPath = public_path('images/service/testing/content');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            if (!empty($content->image) && file_exists(public_path($content->image))) {
                unlink(public_path($content->image));
            }

            $image->move($destinationPath, $imageName);

            $content->update([
                'image' => 'images/service/testing/content/' . $imageName
            ]);
        }

        foreach ($request->heading as $index => $heading) {

            $subId = $request->sub_content_id[$index] ?? null;

            if ($subId) {
                TestingSubService::where('id', $subId)->update([
                    'heading'     => $heading,
                    'description' => $request->sub_description[$index] ?? null,
                ]);
            } else {
                TestingSubService::create([
                    'testing_services_id'    => $content->id,
                    'heading'                => $heading,
                    'description'            => $request->sub_description[$index] ?? null,
                ]);
            }
        }

        return redirect()->route('admin.pages.index')
            ->with('success', 'saved successfully.');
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
