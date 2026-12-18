<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InterContent;
use Illuminate\Http\Request;
use App\Models\InterMedicalTrip;
use App\Models\InterMedicalTripContent;
use App\Models\InterMedicalTripSubContent;
use App\Models\Internationalbanner;
use App\Models\InterService;
use App\Models\InterSubService;
use App\Models\InterSubContent;
use App\Models\InternationalIcuTab;
use App\Models\InternationalSupportSection;
use App\Models\pages;


class InternationalController extends Controller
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
        $data['banner'] = Internationalbanner::where('pages_id', $id)->first();
        $data['icuTabs'] = InternationalIcuTab::where('pages_id', $id)->orderBy('sort_order')->get();
        $data['content'] = InterService::with('subContents')->where('pages_id', $id)->first();
        $data['section'] = InterContent::with('subContents')->where('pages_id', $id)->first();
        $data['medical'] = InterMedicalTrip::with('contents.subcontents')->where('pages_id', $id)->first();
        $data['support'] = InternationalSupportSection::where('pages_id', $id)->first();
        $data['seo'] = $page->seo;
        $data['activeTab'] = old('active_tab', session('active_tab', 'bannerSection'));
        return view('admin.hospital-international.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        \App\Support\CmsValidation::validate($request, [
            'title'              => 'required|string|max:255',
            'button_text'        => 'required|string|max:255',
            'banner_description' => 'required|string',
            'image'              => $request->banner_id
                ? 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
                : 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Check if updating
        if ($request->banner_id) {
            $banner = Internationalbanner::findOrFail($request->banner_id);
            $banner->image = $banner->image;
        } else {
            $banner = new Internationalbanner();
        }

        // Handle Image Upload
        if ($request->hasFile('image')) {

            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('images/International/banner');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }
            $image->move($destinationPath, $imageName);
            $banner->image = 'images/International/banner/' . $imageName;
        }

        // Common Fields
        $banner->pages_id    = $request->pages_id;
        $banner->title       = $request->title;
        $banner->button_text = $request->button_text;
        $banner->description = $request->banner_description;
        $banner->save();

        return $this->redirectToBuilder($request->pages_id, 'Hospital International banner saved successfully.', 'bannerSection');
    }


    public function contentStore(Request $request)
    {
        // dd($request->all());
        \App\Support\CmsValidation::validate($request, [
            'title' => 'required|string|max:255',
            'content_description' => 'required|string|max:255',
            'opinion_button_text' => 'required|string|max:255',
            'opinion_button_url' => 'required|string|max:255',
            'whatsapp_number' => 'required|string|max:255',
            'services_title' => 'required|string|max:255',

            'images' => $request->content_id
                ? 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
                : 'required|image|mimes:jpg,jpeg,png,webp|max:2048',

            'decoration_svg' => 'nullable|string',

            'heading' => 'required|array|min:1',
            'heading.*' => 'required|string|max:255',

            'sub_description' => 'required|array|min:1',
            'sub_description.*' => 'required|string',
        ]);



        if ($request->content_id) {

            $content = InterService::findOrFail($request->content_id);

            $content->update([
                'pages_id'  => $request->pages_id,
                'title'     => $request->title,
                'description' => $request->content_description,
                'opinion_button_text' => $request->opinion_button_text,
                'opinion_button_url' => $request->opinion_button_url,
                'whatsapp_number' => $request->whatsapp_number,
                'services_title' => $request->services_title,
                'decoration_svg' => $request->decoration_svg,
            ]);
        } else {

            $content = InterService::create([
                'pages_id'  => $request->pages_id,
                'title'     => $request->title,
                'description' => $request->content_description,
                'opinion_button_text' => $request->opinion_button_text,
                'opinion_button_url' => $request->opinion_button_url,
                'whatsapp_number' => $request->whatsapp_number,
                'services_title' => $request->services_title,
                'decoration_svg' => $request->decoration_svg,
            ]);
        }



        if ($request->hasFile('images')) {

            $image = $request->file('images');
            $imageName = time() . '.' . $image->getClientOriginalExtension();

            $destinationPath = public_path('images/service/international/content');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            // delete old image if update
            if (!empty($content->image) && file_exists(public_path($content->image))) {
                unlink(public_path($content->image));
            }

            $image->move($destinationPath, $imageName);

            $content->update([
                'image' => 'images/service/international/content/' . $imageName
            ]);
        }

        $submittedIds = [];
        foreach ($request->heading as $index => $heading) {

            $subId = $request->sub_content_id[$index] ?? null;

            if ($subId) {

                // UPDATE EXISTING
                InterSubService::where('id', $subId)->update([
                    'heading'     => $heading,
                    'description' => $request->sub_description[$index] ?? null,
                ]);
                $submittedIds[] = $subId;
            } else {
                // CREATE NEW
                $subContent = InterSubService::create([
                    'inter_services_id'    => $content->id,
                    'heading'                => $heading,
                    'description'            => $request->sub_description[$index] ?? null,
                ]);
                $submittedIds[] = $subContent->id;
            }
        }

        InterSubService::where('inter_services_id', $content->id)
            ->whereNotIn('id', $submittedIds)
            ->delete();

        return $this->redirectToBuilder($request->pages_id, 'Hospital International service content saved successfully.', 'contentSection');
    }

    public function SectionStore(Request $request)
    {
        // ✅ Validation
        \App\Support\CmsValidation::validate($request, [
            'title' => 'required|string|max:255',
            'sub_title' => 'required|string|max:255',
            'text.*' => 'required|string|max:255',
        ]);

        // ✅ Create or Update Main Content
        $content = InterContent::updateOrCreate(
            ['id' => $request->content_id], // if exists → update
            [
                'pages_id' => $request->pages_id,
                'title' => $request->title,
                'sub_title' => $request->sub_title,
            ]
        );

        // ✅ Track existing IDs (for delete check)
        $existingIds = [];

        if ($request->text) {
            foreach ($request->text as $index => $text) {

                $subId = $request->sub_contents_id[$index] ?? null;

                if ($subId) {
                    // ✅ Update existing
                    $sub = InterSubContent::where('id', $subId)->first();
                    if ($sub) {
                        $sub->update([
                            'text' => $text
                        ]);
                        $existingIds[] = $subId;
                    }
                } else {
                    // ✅ Create new
                    $new = InterSubContent::create([
                        'inter_contents_id' => $content->id,
                        'text' => $text
                    ]);
                    $existingIds[] = $new->id;
                }
            }
        }

        // ✅ Delete removed rows
        InterSubContent::where('inter_contents_id', $content->id)
            ->whereNotIn('id', $existingIds)
            ->delete();


        return $this->redirectToBuilder($request->pages_id, 'Hospital International help section saved successfully.', 'medicalSection');
    }

    public function medicalStore(Request $request)
    {
        \App\Support\CmsValidation::validate($request, [
            'title' => 'required',
            'sub_title' => 'required',
            'medical' => 'nullable|array',
            'medical.*.heading' => 'required',
            'medical.*.description' => 'nullable|string',
            'medical.*.texts.*.text' => 'required',
            'medical.*.icon' => 'nullable|string',
        ]);

        $main = InterMedicalTrip::updateOrCreate(
            ['id' => $request->medical_id],
            [
                'pages_id' => $request->pages_id,
                'title' => $request->title,
                'sub_title' => $request->sub_title,
            ]
        );

        $submittedMedicalIds = [];

        foreach ($request->input('medical', []) as $medicalItem) {
            $medicalData = [
                'inter_medical_trips_id' => $main->id,
                'heading' => $medicalItem['heading'],
                'description' => $medicalItem['description'] ?? '',
                'icon' => $medicalItem['icon'] ?? null,
            ];

            $medical = InterMedicalTripContent::updateOrCreate(
                ['id' => $medicalItem['content_id'] ?? null],
                $medicalData
            );

            $submittedMedicalIds[] = $medical->id;

            $submittedTextIds = [];

            foreach ($medicalItem['texts'] ?? [] as $textItem) {
                $subContent = InterMedicalTripSubContent::updateOrCreate(
                    ['id' => $textItem['sub_content_id'] ?? null],
                    [
                        'inter_medical_trip_contents_id' => $medical->id,
                        'text' => $textItem['text'],
                    ]
                );

                $submittedTextIds[] = $subContent->id;
            }

            $textQuery = InterMedicalTripSubContent::where('inter_medical_trip_contents_id', $medical->id);

            if ($submittedTextIds) {
                $textQuery->whereNotIn('id', $submittedTextIds)->delete();
            } else {
                $textQuery->delete();
            }
        }

        $removedMedicalRows = InterMedicalTripContent::where('inter_medical_trips_id', $main->id)
            ->whereNotIn('id', $submittedMedicalIds)
            ->get();

        foreach ($removedMedicalRows as $removedMedicalRow) {
            InterMedicalTripSubContent::where('inter_medical_trip_contents_id', $removedMedicalRow->id)->delete();
            $removedMedicalRow->delete();
        }

        return $this->redirectToBuilder($request->pages_id, 'Hospital International medical trip saved successfully.', 'medicalTripSection');
    }

    public function tabsStore(Request $request)
    {
        \App\Support\CmsValidation::validate($request, [
            'pages_id' => 'required|integer|exists:pages,id',
            'tabs' => 'required|array|min:1',
            'tabs.*.id' => 'nullable|integer',
            'tabs.*.heading' => 'required|string|max:255',
            'tabs.*.bed_count' => 'nullable|string|max:255',
            'tabs.*.content' => 'required|string',
        ]);

        $submittedIds = [];

        foreach ($request->tabs as $index => $tabData) {
            $tab = !empty($tabData['id'])
                ? InternationalIcuTab::where('pages_id', $request->pages_id)->findOrFail($tabData['id'])
                : new InternationalIcuTab();

            $tab->fill([
                'pages_id' => $request->pages_id,
                'heading' => $tabData['heading'],
                'bed_count' => $tabData['bed_count'] ?? null,
                'content' => $tabData['content'],
                'sort_order' => $index + 1,
            ]);
            $tab->save();

            $submittedIds[] = $tab->id;
        }

        InternationalIcuTab::where('pages_id', $request->pages_id)
            ->whereNotIn('id', $submittedIds)
            ->delete();

        return $this->redirectToBuilder($request->pages_id, 'Hospital International ICU tabs saved successfully.', 'tabsSection');
    }

    public function supportStore(Request $request)
    {
        \App\Support\CmsValidation::validate($request, [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'background_image' => $request->support_id
                ? 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
                : 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'call_number' => 'required|string|max:255',
            'whatsapp_number' => 'required|string|max:255',
            'call_button_text' => 'required|string|max:255',
            'whatsapp_button_text' => 'required|string|max:255',
        ]);

        $support = InternationalSupportSection::updateOrCreate(
            ['id' => $request->support_id],
            [
                'pages_id' => $request->pages_id,
                'title' => $request->title,
                'description' => $request->description,
                'call_number' => $request->call_number,
                'whatsapp_number' => $request->whatsapp_number,
                'call_button_text' => $request->call_button_text,
                'whatsapp_button_text' => $request->whatsapp_button_text,
            ]
        );

        if ($request->hasFile('background_image')) {
            $image = $request->file('background_image');
            $imageName = uniqid('international-support-', true) . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('images/international/support');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            if (!empty($support->background_image) && file_exists(public_path($support->background_image))) {
                unlink(public_path($support->background_image));
            }

            $image->move($destinationPath, $imageName);
            $support->update([
                'background_image' => 'images/international/support/' . $imageName,
            ]);
        }

        return $this->redirectToBuilder($request->pages_id, 'Hospital International support banner saved successfully.', 'supportSection');
    }

    private function redirectToBuilder(int $pageId, string $message, string $activeTab)
    {
        return redirect()->route('admin.hospital-international.create', $pageId)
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
