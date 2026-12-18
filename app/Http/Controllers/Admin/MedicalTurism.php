<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MedicalTrip;
use App\Models\MedicalTripContent;
use App\Models\MedicalTripSubContent;
use App\Models\MedicalTurismSupportSection;
use App\Models\MedicalTurismTab;
use App\Models\pages;
use App\Models\TurismBanner;
use App\Models\TurismContent;
use App\Models\TurismSubContent;
use Illuminate\Http\Request;

class MedicalTurism extends Controller
{
    public function create($id)
    {
        $page = pages::with('seo')->findOrFail($id);

        $data['id'] = $id;
        $data['banner'] = TurismBanner::where('pages_id', $id)->first();
        $data['tabs'] = MedicalTurismTab::where('pages_id', $id)->orderBy('sort_order')->get();
        $data['content'] = TurismContent::where('pages_id', $id)->with('subContents')->first();
        $data['medical'] = MedicalTrip::with('contents.subcontents')->where('pages_id', $id)->first();
        $data['support'] = MedicalTurismSupportSection::where('pages_id', $id)->first();
        $data['seo'] = $page->seo;
        $data['activeTab'] = old('active_tab', session('active_tab', 'bannerSection'));

        return view('admin.medical-turism.create', $data);
    }

    public function store(Request $request)
    {
        \App\Support\CmsValidation::validate($request, [
            'pages_id' => 'required|integer|exists:pages,id',
            'title' => 'required|string|max:255',
            'button_text' => 'nullable|string|max:255',
            'banner_description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $banner = $request->filled('banner_id')
            ? TurismBanner::where('pages_id', $request->pages_id)->findOrFail($request->banner_id)
            : new TurismBanner();

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('images/turism/banner');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            $image->move($destinationPath, $imageName);
            $banner->image = 'images/turism/banner/' . $imageName;
        }

        $banner->pages_id = $request->pages_id;
        $banner->title = $request->title;
        $banner->button_text = $request->button_text;
        $banner->description = $request->banner_description;
        $banner->save();

        return $this->redirectToBuilder($request->pages_id, 'Hospital turism banner saved successfully.', 'bannerSection');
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
                ? MedicalTurismTab::where('pages_id', $request->pages_id)->findOrFail($tabData['id'])
                : new MedicalTurismTab();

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

        MedicalTurismTab::where('pages_id', $request->pages_id)
            ->whereNotIn('id', $submittedIds)
            ->delete();

        return $this->redirectToBuilder($request->pages_id, 'Medical Tourism tabs saved successfully.', 'tabsSection');
    }

    public function contentStore(Request $request)
    {
        \App\Support\CmsValidation::validate($request, [
            'pages_id' => 'required|integer|exists:pages,id',
            'title' => 'required|string|max:255',
            'sub_title' => 'required|string|max:255',
            'icon' => 'nullable|array',
            'icon.*' => 'nullable|string',
            'heading' => 'required|array|min:1',
            'heading.*' => 'required|string|max:255',
            'description' => 'nullable|array',
            'description.*' => 'nullable|string',
        ]);

        $content = $request->filled('content_id')
            ? TurismContent::where('pages_id', $request->pages_id)->findOrFail($request->content_id)
            : new TurismContent();

        $content->fill([
            'pages_id' => $request->pages_id,
            'title' => $request->title,
            'sub_title' => $request->sub_title,
        ]);
        $content->save();

        $submittedIds = [];

        foreach ($request->heading as $index => $heading) {
            $subContent = !empty($request->sub_content_id[$index])
                ? TurismSubContent::where('turism_contents_id', $content->id)
                    ->findOrFail($request->sub_content_id[$index])
                : new TurismSubContent();

            $subContent->fill([
                'turism_contents_id' => $content->id,
                'icon' => $request->icon[$index] ?? null,
                'heading' => $heading,
                'description' => $request->description[$index] ?? null,
            ]);
            $subContent->save();

            $submittedIds[] = $subContent->id;
        }

        TurismSubContent::where('turism_contents_id', $content->id)
            ->whereNotIn('id', $submittedIds)
            ->delete();

        return $this->redirectToBuilder($request->pages_id, 'Medical Tourism content saved successfully.', 'contentSection');
    }

    public function medicalStore(Request $request)
    {
        \App\Support\CmsValidation::validate($request, [
            'pages_id' => 'required|integer|exists:pages,id',
            'title' => 'required|string|max:255',
            'sub_title' => 'required|string|max:255',
            'medical' => 'required|array|min:1',
            'medical.*.content_id' => 'nullable|integer',
            'medical.*.icon' => 'nullable|string',
            'medical.*.heading' => 'required|string|max:255',
            'medical.*.description' => 'nullable|string',
            'medical.*.texts' => 'nullable|array',
            'medical.*.texts.*.sub_content_id' => 'nullable|integer',
            'medical.*.texts.*.text' => 'nullable|string|max:255',
        ]);

        $medicalTrip = $request->filled('medical_id')
            ? MedicalTrip::where('pages_id', $request->pages_id)->findOrFail($request->medical_id)
            : new MedicalTrip();

        $medicalTrip->fill([
            'pages_id' => $request->pages_id,
            'title' => $request->title,
            'sub_title' => $request->sub_title,
        ]);
        $medicalTrip->save();

        $submittedMedicalIds = [];

        foreach ($request->medical as $medicalItem) {
            $medicalContent = !empty($medicalItem['content_id'])
                ? MedicalTripContent::where('medical_trips_id', $medicalTrip->id)
                    ->findOrFail($medicalItem['content_id'])
                : new MedicalTripContent();

            $medicalContent->fill([
                'medical_trips_id' => $medicalTrip->id,
                'icon' => $medicalItem['icon'] ?? null,
                'heading' => $medicalItem['heading'],
                'description' => $medicalItem['description'] ?? null,
            ]);
            $medicalContent->save();

            $submittedMedicalIds[] = $medicalContent->id;
            $submittedTextIds = [];

            foreach ($medicalItem['texts'] ?? [] as $textItem) {
                if (blank($textItem['text'] ?? null)) {
                    continue;
                }

                $subContent = !empty($textItem['sub_content_id'])
                    ? MedicalTripSubContent::where('medical_trip_contents_id', $medicalContent->id)
                        ->findOrFail($textItem['sub_content_id'])
                    : new MedicalTripSubContent();

                $subContent->fill([
                    'medical_trip_contents_id' => $medicalContent->id,
                    'text' => $textItem['text'],
                ]);
                $subContent->save();

                $submittedTextIds[] = $subContent->id;
            }

            $subContentQuery = MedicalTripSubContent::where('medical_trip_contents_id', $medicalContent->id);

            if ($submittedTextIds) {
                $subContentQuery->whereNotIn('id', $submittedTextIds)->delete();
            } else {
                $subContentQuery->delete();
            }
        }

        $removedMedicalRows = MedicalTripContent::where('medical_trips_id', $medicalTrip->id)
            ->whereNotIn('id', $submittedMedicalIds)
            ->get();

        foreach ($removedMedicalRows as $removedMedicalRow) {
            MedicalTripSubContent::where('medical_trip_contents_id', $removedMedicalRow->id)->delete();
            $removedMedicalRow->delete();
        }

        return $this->redirectToBuilder($request->pages_id, 'Medical Tourism trip saved successfully.', 'medicalTripSection');
    }

    public function supportStore(Request $request)
    {
        \App\Support\CmsValidation::validate($request, [
            'pages_id' => 'required|integer|exists:pages,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'background_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'call_number' => 'nullable|string|max:255',
            'whatsapp_number' => 'nullable|string|max:255',
            'call_button_text' => 'nullable|string|max:255',
            'whatsapp_button_text' => 'nullable|string|max:255',
        ]);

        $support = $request->filled('support_id')
            ? MedicalTurismSupportSection::where('pages_id', $request->pages_id)->findOrFail($request->support_id)
            : new MedicalTurismSupportSection();

        $support->fill([
            'pages_id' => $request->pages_id,
            'title' => $request->title,
            'description' => $request->description,
            'call_number' => $request->call_number,
            'whatsapp_number' => $request->whatsapp_number,
            'call_button_text' => $request->call_button_text,
            'whatsapp_button_text' => $request->whatsapp_button_text,
        ]);
        $support->save();

        if ($request->hasFile('background_image')) {
            $image = $request->file('background_image');
            $imageName = uniqid('medical-turism-support-', true) . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('images/medical-turism/support');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            if (!empty($support->background_image) && file_exists(public_path($support->background_image))) {
                unlink(public_path($support->background_image));
            }

            $image->move($destinationPath, $imageName);
            $support->update([
                'background_image' => 'images/medical-turism/support/' . $imageName,
            ]);
        }

        return $this->redirectToBuilder($request->pages_id, 'Medical Tourism support banner saved successfully.', 'supportSection');
    }

    private function redirectToBuilder(int $pageId, string $message, string $activeTab)
    {
        return redirect()->route('admin.medical-turism.create', $pageId)
            ->with('success', $message)
            ->with('active_tab', $activeTab);
    }
}
