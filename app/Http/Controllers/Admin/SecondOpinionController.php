<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\OpinionBanner;
use App\Models\OpinionContent;
use App\Models\OpinionProcessSection;
use App\Models\OpinionBenefitSection;
use App\Models\OpinionBenefit;
use App\Models\OpinionRequestSection;
use App\Models\pages;
use Illuminate\Support\Facades\DB;

class SecondOpinionController extends Controller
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
        $banner = OpinionBanner::where('pages_id', $id)->first();
        $contents = OpinionContent::where('pages_id', $id)->get();
        $processSection = OpinionProcessSection::where('pages_id', $id)->first();
        $benefitSection = OpinionBenefitSection::with('benefits')->where('pages_id', $id)->first();
        $requestSection = OpinionRequestSection::where('pages_id', $id)->first();
        $seo = $page->seo;

        return view('admin.opinion.create', compact('id', 'banner', 'contents', 'seo', 'processSection', 'benefitSection', 'requestSection'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        \App\Support\CmsValidation::validate($request, [
            'title' => 'required|string|max:255',
            'button_text' => 'required|string|max:255',
            'banner_description' => 'required',
            'image'              => $request->banner_id
                ? 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
                : 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->banner_id) {
            $banner = OpinionBanner::findOrFail($request->banner_id);
            $banner->image = $banner->image;
        } else {
            $banner = new OpinionBanner();
        }

        if ($request->hasFile('image')) {

            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();

            $destinationPath = public_path('images/opinion/banner');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            $image->move($destinationPath, $imageName);

            $banner->image = 'images/opinion/banner/' . $imageName;
        }

        $banner->pages_id    = $request->pages_id;
        $banner->title       = $request->title;
        $banner->button_text = $request->button_text;
        $banner->description = $request->banner_description;
        $banner->save();

        return $this->redirectToBuilder($request->pages_id, 'Second opinion banner saved successfully.', 'bannerSection');
    }

    public function contentStore(Request $request)
    {
        \App\Support\CmsValidation::validate($request, [
            'section_subtitle' => 'required|string|max:255',
            'section_heading' => 'required|string|max:255',
            'section_description' => 'required|string',
            'heading' => 'required|array|min:1',
            'heading.*'     => 'required|string|max:255',
            'description.*' => 'required|string',
        ]);

        OpinionProcessSection::updateOrCreate(['pages_id' => $request->pages_id], [
            'subtitle' => $request->section_subtitle,
            'heading' => $request->section_heading,
            'description' => $request->section_description,
        ]);

        $submittedIds = [];

        foreach ($request->heading as $index => $heading) {

            $contentId = $request->content_id[$index] ?? null;

            $data = [
                'pages_id'    => $request->pages_id,
                'heading'     => $heading,
                'description' => $request->description[$index] ?? null,
            ];

            if ($contentId) {

                // UPDATE
                OpinionContent::where('id', $contentId)->update($data);
                $submittedIds[] = $contentId;
            } else {

                // CREATE
                $new = OpinionContent::create($data);
                $submittedIds[] = $new->id;
            }
        }

        // 🔥 DELETE removed rows
        OpinionContent::where('pages_id', $request->pages_id)
            ->whereNotIn('id', $submittedIds)
            ->delete();

        return $this->redirectToBuilder($request->pages_id, 'Second opinion process saved successfully.', 'contentSection');
    }

    public function benefitStore(Request $request)
    {
        $headings = $request->input('benefit_heading', []);
        $rowCount = is_array($headings) ? count($headings) : 0;
        \App\Support\CmsValidation::validate($request, [
            'pages_id' => 'required|integer|exists:pages,id',
            'benefit_section_heading' => 'required|string|max:255',
            'benefit_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'benefit_image_alt' => 'nullable|string|max:255',
            'benefit_id' => 'nullable|array',
            'benefit_id.*' => 'nullable|integer',
            'benefit_heading' => 'required|array|min:1',
            'benefit_heading.*' => 'required|string|max:255',
            'benefit_description' => 'required|array|size:' . $rowCount,
            'benefit_description.*' => 'required|string',
        ]);

        DB::transaction(function () use ($request) {
            $section = OpinionBenefitSection::firstOrNew(['pages_id' => $request->pages_id]);
            $section->heading = $request->benefit_section_heading;
            $section->image_alt = $request->benefit_image_alt;
            if ($request->hasFile('benefit_image')) {
                $image = $request->file('benefit_image');
                $imageName = uniqid('opinion_', true) . '.' . $image->getClientOriginalExtension();
                $destination = public_path('images/opinion/benefits');
                if (!is_dir($destination)) {
                    mkdir($destination, 0755, true);
                }
                $image->move($destination, $imageName);
                $section->image = 'images/opinion/benefits/' . $imageName;
            }
            $section->save();

            $submittedIds = [];
            foreach ($request->benefit_heading as $index => $heading) {
                $benefitId = $request->input('benefit_id.' . $index);
                $benefit = $benefitId
                    ? $section->benefits()->findOrFail($benefitId)
                    : new OpinionBenefit(['opinion_benefit_section_id' => $section->id]);
                $benefit->fill([
                    'heading' => $heading, 'description' => $request->benefit_description[$index] ?? null,
                    'sort_order' => $index,
                ])->save();
                $submittedIds[] = $benefit->id;
            }
            $section->benefits()->whereNotIn('id', $submittedIds)->delete();
        });

        return $this->redirectToBuilder($request->pages_id, 'Why Second Opinion saved successfully.', 'benefitSection');
    }

    public function requestSectionStore(Request $request)
    {
        \App\Support\CmsValidation::validate($request, [
            'pages_id' => 'required|integer|exists:pages,id',
            'request_subtitle' => 'required|string|max:255',
            'request_heading' => 'required|string|max:255',
            'request_description' => 'required|string',
            'request_help_heading' => 'required|string|max:255',
            'request_help_description' => 'required|string',
            'request_button_text' => 'required|string|max:255',
            'request_button_link' => ['required', 'string', 'max:2048', 'regex:~^(?:https?://|/(?!/)|\#|mailto:|tel:)[^\s]*$~i'],
        ]);

        OpinionRequestSection::updateOrCreate(['pages_id' => $request->pages_id], [
            'subtitle' => $request->request_subtitle,
            'heading' => $request->request_heading,
            'description' => $request->request_description,
            'help_heading' => $request->request_help_heading,
            'help_description' => $request->request_help_description,
            'button_text' => $request->request_button_text,
            'button_link' => $request->request_button_link,
        ]);

        return $this->redirectToBuilder($request->pages_id, 'Request section saved successfully.', 'requestSection');
    }

    private function redirectToBuilder(int $pageId, string $message, string $activeTab)
    {
        return redirect()->route('admin.second-opinion.create', $pageId)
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
    public function edit(string $id) {}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
