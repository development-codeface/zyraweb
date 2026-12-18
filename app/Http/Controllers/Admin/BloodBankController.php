<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BloodBank;
use App\Models\BloodBankCompanySection;
use App\Models\BloodBankContent;
use App\Models\BloodBankSubContent;
use App\Models\BloodGroup;
use App\Models\pages;

class BloodBankController extends Controller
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
        $edit_bannner = BloodBank::where('pages_id', $id)->first();
        $edit_content = BloodBankContent::with('sub_content')->where('pages_id', $id)->first();
        $blood_groups = BloodGroup::where('pages_id', $id)->get();
        $company_section = BloodBankCompanySection::where('pages_id', $id)->first();
        $seo = $page->seo;
        $activeTab = old('active_tab', session('active_tab', 'bannerSection'));

        return view('admin.blood_bank.create', compact('id', 'edit_bannner', 'edit_content', 'blood_groups', 'company_section', 'seo', 'activeTab'));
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
            $banner = BloodBank::findOrFail($request->banner_id);
            $banner->image = $banner->image;
        } else {
            $banner = new BloodBank();
        }

        if ($request->hasFile('image')) {

            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();

            $destinationPath = public_path('images/blood/banner');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            $image->move($destinationPath, $imageName);

            $banner->image = 'images/blood/banner/' . $imageName;
        }

        $banner->pages_id    = $request->pages_id;
        $banner->title       = $request->title;
        $banner->button_text = $request->button_text;
        $banner->description = $request->description;
        $banner->save();

        return $this->redirectToBuilder($request->pages_id, 'Blood Bank banner saved successfully.', 'bannerSection');
    }


    public function contentStore(Request $request)
    {
        // dd($request->all());
        \App\Support\CmsValidation::validate($request, [
            'title'       => 'required|string|max:255',
            'description' => 'required',
            'heading.*'   => 'required|string|max:255',
            'text.*'      => 'required|string',
        ]);

        $content = BloodBankContent::find($request->content_id);

        if ($content) {

            // UPDATE
            $content->update([
                'title'       => $request->title,
                'description' => $request->description,
            ]);
        } else {

            // CREATE
            $content = BloodBankContent::create([
                'pages_id'    => $request->pages_id,
                'title'       => $request->title,
                'description' => $request->description,
            ]);
        }


        $keepIds = [];

        foreach ($request->heading as $index => $heading) {

            $subId = $request->sub_content_id[$index] ?? null;

            $data = [
                'blood_bank_contents_id' => $content->id,
                'heading'                => $heading,
                'text'                   => $request->text[$index] ?? null,
            ];

            if ($subId) {

                BloodBankSubContent::where('id', $subId)->update($data);
                // $keepIds[] = $subId;
            } else {
                $new = BloodBankSubContent::create($data);
                // $keepIds[] = $new->id;
            }
        }

        // DELETE REMOVED ROWS
        // BloodBankSubContent::where('blood_bank_contents_id', $content->id)
        //     ->whereNotIn('id', $keepIds)
        //     ->delete();


        return $this->redirectToBuilder($request->pages_id, 'Blood Bank content saved successfully.', 'contentSection');
    }

    public function bloodGroupStore(Request $request)
    {

        \App\Support\CmsValidation::validate($request, [
            'blood_group.*' => 'required|string|max:10',
            'status.*'      => 'required|in:0,1,2,3',
        ]);

        $savedIds = [];
        foreach ($request->blood_group as $index => $group) {

            $id = $request->blood_group_id[$index] ?? null;

            if ($id) {
                // UPDATE
                $blood = BloodGroup::find($id);
                if ($blood) {
                    $blood->update([
                        'blood_group' => $group,
                        'status'      => $request->status[$index] ?? null,
                    ]);
                    $savedIds[] = $blood->id;
                }
            } else {
                // CREATE
                $new = BloodGroup::create([
                    'pages_id'    => $request->pages_id,
                    'blood_group' => $group,
                    'status'      => $request->status[$index] ?? null,
                ]);
                $savedIds[] = $new->id;
            }
        }

        // OPTIONAL DELETE REMOVED ROWS
        // BloodGroup::where('pages_id', $request->pages_id)
        //     ->whereNotIn('id', $savedIds)
        //     ->delete();

        return $this->redirectToBuilder($request->pages_id, 'Blood Group saved successfully.', 'mid_content_Section');
    }

    public function companySectionStore(Request $request)
    {
        \App\Support\CmsValidation::validate($request, [
            'title'       => 'required|string|max:255',
            'description' => 'required',
            'button_text' => 'required|string|max:255',
            'button_url'  => 'required|string|max:2048',
        ]);

        BloodBankCompanySection::updateOrCreate(
            ['pages_id' => $request->pages_id],
            [
                'title'       => $request->title,
                'description' => $request->description,
                'button_text' => $request->button_text,
                'button_url'  => $request->button_url,
            ]
        );

        return $this->redirectToBuilder($request->pages_id, 'Our Company section saved successfully.', 'companySection');
    }

    private function redirectToBuilder(int $pageId, string $message, string $activeTab)
    {
        return redirect()->route('admin.blood_bank.create', $pageId)
            ->with('success', $message)
            ->with('active_tab', $activeTab);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
