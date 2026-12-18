<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CareerBanner;
use App\Models\CareerContent;
use App\Models\CareerSection;
use App\Models\pages;
use Illuminate\Support\Facades\DB;

class CareerController extends Controller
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
        $banner_edit = CareerBanner::where('pages_id', $id)->first();
        $content_edit = CareerContent::where('pages_id', $id)->get();
        $section_edit = CareerSection::where('pages_id', $id)->first();
        $seo = $page->seo;

        return view('admin.career.create', compact('id', 'banner_edit', 'content_edit', 'section_edit', 'page', 'seo'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        \App\Support\CmsValidation::validate($request, [
            'title' => 'required|string|max:255',
            'button_text' => 'required|string|max:255',
            'description' => 'required',
            'image'              => $request->banner_id
                ? 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
                : 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->banner_id) {
            $banner = CareerBanner::findOrFail($request->banner_id);
            $banner->image = $banner->image;
        } else {
            $banner = new CareerBanner();
        }

        if ($request->hasFile('image')) {

            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();

            $destinationPath = public_path('images/career/banner');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            $image->move($destinationPath, $imageName);

            $banner->image = 'images/career/banner/' . $imageName;
        }

        $banner->pages_id    = $request->pages_id;
        $banner->title       = $request->title;
        $banner->button_text = $request->button_text;
        $banner->description = $request->description;
        $banner->save();

        return $this->redirectToBuilder($request->pages_id, 'Career banner saved successfully.', 'bannerSection');
    }


    public function contentStore(Request $request)
    {
        $titles = $request->input('mid_title', []);
        $rowCount = is_array($titles) ? count($titles) : 0;
        \App\Support\CmsValidation::validate($request, [
            'pages_id' => 'required|integer|exists:pages,id',
            'section_subtitle' => 'required|string|max:255',
            'section_title' => 'required|string|max:255',
            'section_description' => 'required|string',
            'mid_title' => 'required|array|min:1',
            'content_id' => 'nullable|array',
            'content_id.*' => 'nullable|integer',
            'removed_content_ids' => 'nullable|array',
            'removed_content_ids.*' => 'integer',
            'mid_title.*'   => 'required|string|max:255',
            'job_type' => 'required|array|size:' . $rowCount,
            'job_type.*'    => 'required|string|max:255',
            'work_mode' => 'nullable|array',
            'work_mode.*'   => 'nullable|string|max:255',
            'experience' => 'nullable|array',
            'experience.*' => 'nullable|string|max:255',
            'urgent_label' => 'nullable|array',
            'urgent_label.*' => 'nullable|string|max:255',
            'job_description' => 'required|array|size:' . $rowCount,
            'job_description.*' => 'required|string',
            'job_button_text' => 'required|array|size:' . $rowCount,
            'job_button_text.*' => 'required|string|max:255',
            'job_button_link' => 'required|array|size:' . $rowCount,
            'job_button_link.*' => ['required', 'string', 'max:2048', 'regex:~^(?:https?://|/(?!/)|\#|mailto:|tel:)[^\s]*$~i'],
        ]);

        DB::transaction(function () use ($request) {
            CareerSection::updateOrCreate(['pages_id' => $request->pages_id], [
                'subtitle' => $request->section_subtitle,
                'title' => $request->section_title,
                'description' => $request->section_description,
            ]);

            $existingIds = [];

            foreach ($request->mid_title as $index => $title) {

                $contentId = $request->content_id[$index] ?? null;

                $data = [
                    'pages_id'    => $request->pages_id,
                    'title'       => $title,
                    'job_type'    => $request->job_type[$index] ?? null,
                    'work_mode'   => $request->work_mode[$index] ?? null,
                    'experience' => $request->experience[$index] ?? null,
                    'urgent_label' => $request->urgent_label[$index] ?? null,
                    'description' => $request->job_description[$index] ?? null,
                    'button_text' => $request->job_button_text[$index] ?? null,
                    'button_link' => $request->job_button_link[$index] ?? null,
                ];

                if ($contentId) {

                    CareerContent::where('pages_id', $request->pages_id)->findOrFail($contentId)->update($data);
                    $existingIds[] = $contentId;
                } else {

                    $new = CareerContent::create($data);
                    $existingIds[] = $new->id;
                }
            }

            // 🔥 Delete removed rows (important)
            // CareerContent::where('pages_id', $request->pages_id)
            //     ->whereNotIn('id', $existingIds)
            //     ->delete();

            CareerContent::where('pages_id', $request->pages_id)
                ->whereIn('id', $request->input('removed_content_ids', []))
                ->delete();

        });

        return $this->redirectToBuilder($request->pages_id, 'Career content saved successfully.', 'content_Section');
    }

    private function redirectToBuilder(int $pageId, string $message, string $activeTab)
    {
        return redirect()->route('admin.career.create', $pageId)
            ->with('success', $message)
            ->with('active_tab', $activeTab);
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id) {}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
