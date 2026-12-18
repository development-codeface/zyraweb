<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PharmacyBanner;
use App\Models\PharmacyContent;
use App\Models\PharmacySubContent;
use App\Models\PharmacyPlans;
use App\Models\PharmacyPlansContent;
use App\Models\PharmacyChooseBenefit;
use App\Models\PharmacyChooseSection;
use App\Models\PharmacyLocation;
use App\Models\PharmacyService;
use App\Models\PharmacyServiceSection;
use App\Models\pages;
use Illuminate\Support\Facades\DB;

class PharmacyController extends Controller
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
        $edit_banner = PharmacyBanner::where('pages_id', $id)->first();
        $serviceSection = PharmacyServiceSection::with('services')
            ->where('pages_id', $id)
            ->first();
        $chooseSection = PharmacyChooseSection::with(['benefits', 'locations'])
            ->where('pages_id', $id)
            ->first();
        $seo = $page->seo;
        $activeTab = old('active_tab', session('active_tab', 'bannerSection'));

        return view('admin.pharmacy.create', compact(
            'id',
            'edit_banner',
            'serviceSection',
            'chooseSection',
            'page',
            'seo',
            'activeTab',
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        \App\Support\CmsValidation::validate($request, [
            'pages_id'    => 'required',
            'title'       => 'required|string|max:255',
            'button_text' => 'required|string|max:255',
            'image'              => $request->banner_id
                ? 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
                : 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->banner_id) {
            $banner = PharmacyBanner::findOrFail($request->banner_id);
            $banner->image = $banner->image;
        } else {
            $banner = new PharmacyBanner();
        }

        if ($request->hasFile('image')) {

            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();

            // Your Custom Folder
            $destinationPath = public_path('images/pharmacy/banner');

            // Create Folder If Not Exists
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            // Move Image
            $image->move($destinationPath, $imageName);

            $banner->image = 'images/pharmacy/banner/' . $imageName;
        }
        $banner->pages_id    = $request->pages_id;
        $banner->title       = $request->title;
        $banner->button_text = $request->button_text;
        $banner->save();

        return $this->redirectToBuilder($request->pages_id, 'Pharmacy banner saved successfully.', 'bannerSection');
    }

    public function servicesStore(Request $request)
    {
        \App\Support\CmsValidation::validate($request, [
            'pages_id' => 'required|integer|exists:pages,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'services' => 'required|array|min:1',
            'services.*.id' => 'nullable|integer',
            'services.*.icon' => 'required|string|max:255',
            'services.*.title' => 'required|string|max:255',
            'services.*.description' => 'required|string',
        ]);

        $section = PharmacyServiceSection::updateOrCreate(
            ['pages_id' => $request->pages_id],
            [
                'title' => $request->title,
                'description' => $request->description,
            ],
        );

        $submittedIds = [];

        foreach ($request->services as $index => $serviceData) {
            $service = !empty($serviceData['id'])
                ? PharmacyService::where('pharmacy_service_section_id', $section->id)->findOrFail($serviceData['id'])
                : new PharmacyService();

            $service->fill([
                'pharmacy_service_section_id' => $section->id,
                'icon' => $serviceData['icon'],
                'title' => $serviceData['title'],
                'description' => $serviceData['description'],
                'sort_order' => $index + 1,
            ]);
            $service->save();

            $submittedIds[] = $service->id;
        }

        PharmacyService::where('pharmacy_service_section_id', $section->id)
            ->whereNotIn('id', $submittedIds)
            ->delete();

        return $this->redirectToBuilder($request->pages_id, 'Pharmacy services saved successfully.', 'servicesSection');
    }

    public function chooseStore(Request $request)
    {
        \App\Support\CmsValidation::validate($request, [
            'pages_id' => 'required|integer|exists:pages,id',
            'benefits_title' => 'required|string|max:255',
            'locations_title' => 'required|string|max:255',
            'benefits' => 'required|array|min:1',
            'benefits.*.id' => 'nullable|integer',
            'benefits.*.label' => 'required|string|max:255',
            'locations' => 'required|array|min:1',
            'locations.*.id' => 'nullable|integer',
            'locations.*.title' => 'required|string|max:255',
            'locations.*.hours' => 'required|string|max:255',
            'locations.*.description' => 'required|string',
        ]);

        $section = PharmacyChooseSection::updateOrCreate(
            ['pages_id' => $request->pages_id],
            [
                'benefits_title' => $request->benefits_title,
                'locations_title' => $request->locations_title,
            ],
        );

        $submittedBenefitIds = [];

        foreach ($request->benefits as $index => $benefitData) {
            $benefit = !empty($benefitData['id'])
                ? PharmacyChooseBenefit::where('pharmacy_choose_section_id', $section->id)->findOrFail($benefitData['id'])
                : new PharmacyChooseBenefit();

            $benefit->fill([
                'pharmacy_choose_section_id' => $section->id,
                'label' => $benefitData['label'],
                'sort_order' => $index + 1,
            ]);
            $benefit->save();

            $submittedBenefitIds[] = $benefit->id;
        }

        PharmacyChooseBenefit::where('pharmacy_choose_section_id', $section->id)
            ->whereNotIn('id', $submittedBenefitIds)
            ->delete();

        $submittedLocationIds = [];

        foreach ($request->locations as $index => $locationData) {
            $location = !empty($locationData['id'])
                ? PharmacyLocation::where('pharmacy_choose_section_id', $section->id)->findOrFail($locationData['id'])
                : new PharmacyLocation();

            $location->fill([
                'pharmacy_choose_section_id' => $section->id,
                'title' => $locationData['title'],
                'hours' => $locationData['hours'],
                'description' => $locationData['description'],
                'sort_order' => $index + 1,
            ]);
            $location->save();

            $submittedLocationIds[] = $location->id;
        }

        PharmacyLocation::where('pharmacy_choose_section_id', $section->id)
            ->whereNotIn('id', $submittedLocationIds)
            ->delete();

        return $this->redirectToBuilder($request->pages_id, 'Why choose pharmacy section saved successfully.', 'chooseSection');
    }

    private function redirectToBuilder(int $pageId, string $message, string $activeTab)
    {
        return redirect()->route('admin.pharmacy.create', $pageId)
            ->with('success', $message)
            ->with('active_tab', $activeTab);
    }

    public function pharmacyStore(Request $request)
    {
        \App\Support\CmsValidation::validate($request, [
            'title'             => 'required|string|max:255',
            'sub_title'         => 'required|string|max:255',
            'description'       => 'required',
            'icon.*'            => 'required|string|max:255',
            'heading.*'         => 'required|string|max:255',
            'sub_description.*' => 'required|string',
        ]);

        /*
    |--------------------------------------------------------------------------
    | 1️⃣ CREATE OR UPDATE MAIN CONTENT
    |--------------------------------------------------------------------------
    */

        $content = PharmacyContent::updateOrCreate(
            ['id' => $request->content_id], // hidden input
            [
                'pages_id'    => $request->pages_id,
                'title'       => $request->title,
                'sub_title'   => $request->sub_title,
                'button_text' => $request->button_text ?? null,
                'description' => $request->description,
            ]
        );

        /*
    |--------------------------------------------------------------------------
    | 2️⃣ HANDLE MULTIPLE SUB CONTENT
    |--------------------------------------------------------------------------
    */

        $submittedIds = [];

        if ($request->heading) {

            foreach ($request->heading as $index => $heading) {

                $subId = $request->sub_id[$index] ?? null;

                $data = [
                    'pharmacy_contents_id' => $content->id,
                    'icon'                 => $request->icon[$index] ?? null,
                    'heading'              => $request->heading[$index] ?? null,
                    'description'          => $request->sub_description[$index] ?? null,
                ];

                if ($subId) {
                    // UPDATE
                    PharmacySubContent::where('id', $subId)->update($data);
                    $submittedIds[] = $subId;
                } else {
                    // CREATE
                    $new = PharmacySubContent::create($data);
                    $submittedIds[] = $new->id;
                }
            }
        }

        /*
    |--------------------------------------------------------------------------
    | 3️⃣ DELETE REMOVED SUB ROWS
    |--------------------------------------------------------------------------
    */

        // PharmacySubContent::where('pharmacy_contents_id', $content->id)
        //     ->whereNotIn('id', $submittedIds)
        //     ->delete();

        return redirect()
            ->route('admin.pages.index')
            ->with('success', 'Pharmacy content saved successfully.');
    }

    public function pharmacyPlanStore(Request $request)
    {
        // dd($request->all());
        \App\Support\CmsValidation::validate($request, [

            // text section
            'basic_plan.*'    => 'required|string|max:255',
            'standard_plan.*' => 'required|string|max:255',

            // plans section
            'plan_title.*'     => 'required|string|max:255',
            'plan_sub_title.*' => 'required|string|max:255',
            'from_time.*' => 'required|string|max:255',
            'to_time.*'   => 'required|string|max:255',
        ]);

        $pagesId = $request->pages_id;

        /*
    |--------------------------------------------------------------------------
    | 1️⃣ TEXT SECTION (Basic / Standard Plan)
    |--------------------------------------------------------------------------
    */

        $submittedTextIds = [];

        if ($request->basic_plan) {

            foreach ($request->basic_plan as $index => $text) {

                $contentId = $request->plan_content_id[$index] ?? null;

                $data = [
                    'pages_id'      => $pagesId,
                    'basic_plan'    => $request->basic_plan[$index] ?? null,
                    'standard_plan' => $request->standard_plan[$index] ?? null,
                ];

                if ($contentId) {
                    // UPDATE
                    PharmacyPlansContent::where('id', $contentId)->update($data);
                    $submittedTextIds[] = $contentId;
                } elseif (!empty($text)) {
                    // CREATE
                    $new = PharmacyPlansContent::create($data);
                    $submittedTextIds[] = $new->id;
                }
            }
        }

        // DELETE REMOVED TEXT ROWS
        // PharmacyPlansContent::where('pages_id', $pagesId)
        //     ->whereNotIn('id', $submittedTextIds)
        //     ->delete();


        /*
    |--------------------------------------------------------------------------
    | 2️⃣ PLANS SECTION
    |--------------------------------------------------------------------------
    */

        $submittedPlanIds = [];

        if ($request->title) {

            foreach ($request->plan_title as $index => $title) {

                $planId = $request->plan_id[$index] ?? null;

                $data = [
                    'pages_id'  => $pagesId,
                    'title'     => $title,
                    'sub_title' => $request->plan_sub_title[$index] ?? null,
                    'from_time' => $request->from_time[$index] ?? null,
                    'to_time'   => $request->to_time[$index] ?? null,
                ];

                if ($planId) {
                    // UPDATE
                    PharmacyPlans::where('id', $planId)->update($data);
                    $submittedPlanIds[] = $planId;
                } else {
                    // CREATE
                    $new = PharmacyPlans::create($data);
                    $submittedPlanIds[] = $new->id;
                }
            }
        }

        // DELETE REMOVED PLAN ROWS
        // PharmacyPlans::where('pages_id', $pagesId)
        //     ->whereNotIn('id', $submittedPlanIds)
        //     ->delete();


        return redirect()
            ->route('admin.pages.index')
            ->with('success', 'Pharmacy plan saved successfully.');
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
