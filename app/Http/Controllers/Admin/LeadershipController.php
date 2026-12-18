<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LeadershipBanner;
use App\Models\LeadershipSection;
use App\Models\pages;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class LeadershipController extends Controller
{
    public function create(int $id)
    {
        $page = pages::with('seo')->where('slug', 'leadership')->findOrFail($id);
        $banner = LeadershipBanner::where('pages_id', $id)->first();
        $section = LeadershipSection::with('leaders')->where('pages_id', $id)->first();
        $seo = $page->seo;

        return view('admin.leadership.create', compact('id', 'page', 'banner', 'section', 'seo'));
    }

    public function bannerStore(Request $request)
    {
        $pageId = $this->pageId($request);
        $banner = LeadershipBanner::where('pages_id', $pageId)->first();
        $data = \App\Support\CmsValidation::validate($request, [
            'title' => 'required|string|max:255',
            'button_text' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => [$banner?->image ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
        $payload = collect($data)->only(['title', 'button_text', 'description'])->all();
        if ($request->hasFile('image')) {
            $payload['image'] = $this->storeImage($request->file('image'), 'banner');
        }
        LeadershipBanner::updateOrCreate(['pages_id' => $pageId], $payload);

        return $this->redirectToBuilder($pageId, 'Leadership banner saved successfully.', 'bannerSection');
    }

    public function leadersStore(Request $request)
    {
        $pageId = $this->pageId($request);
        $section = LeadershipSection::where('pages_id', $pageId)->first();
        $rules = [
            'section_subtitle' => 'nullable|string|max:255',
            'section_title' => 'required|string|max:255',
            'section_description' => 'required|string',
            'leaders' => 'sometimes|array',
            'leaders.*' => 'required|array',
            'leaders.*.id' => ['nullable', 'integer', 'distinct', Rule::exists('leaders', 'id')->where('leadership_section_id', $section?->id ?? 0)],
            'leaders.*.name' => 'required|string|max:255',
            'leaders.*.designation' => 'required|string|max:255',
            'leaders.*.description' => 'required|string',
            'leaders.*.linkedin_url' => 'nullable|url:http,https|max:2048',
            'leaders.*.email_url' => ['nullable', 'string', 'max:2048', function ($attribute, $value, $fail) {
                $valid = filter_var($value, FILTER_VALIDATE_URL) && preg_match('~^https?://~i', $value);
                $valid = $valid || (str_starts_with($value, 'mailto:') && filter_var(substr($value, 7), FILTER_VALIDATE_EMAIL));
                if (!$valid) {
                    $fail('Enter an http(s) URL or mailto:email@example.com.');
                }
            }],
            'leaders.*.image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
        \App\Support\CmsValidation::validate($request, $rules);
        foreach ($request->input('leaders', []) as $key => $leader) {
            if (empty($leader['id'])) {
                $rules["leaders.$key.image"] = 'required|image|mimes:jpg,jpeg,png,webp|max:2048';
            }
        }
        \App\Support\CmsValidation::validate($request, $rules);

        DB::transaction(function () use ($request, $pageId) {
            $section = LeadershipSection::updateOrCreate(['pages_id' => $pageId], [
                'subtitle' => $request->section_subtitle,
                'title' => $request->section_title,
                'description' => $request->section_description,
            ]);
            $savedIds = [];
            foreach (array_keys($request->input('leaders', [])) as $order => $key) {
                $data = $request->input("leaders.$key");
                $leader = !empty($data['id']) ? $section->leaders()->findOrFail($data['id']) : $section->leaders()->make();
                $leader->fill(collect($data)->only(['name', 'designation', 'description'])->all());
                $leader->linkedin_url = ($data['linkedin_url'] ?? null) ?: null;
                $leader->email_url = ($data['email_url'] ?? null) ?: null;
                $leader->sort_order = $order;
                if ($request->hasFile("leaders.$key.image")) {
                    $leader->image = $this->storeImage($request->file("leaders.$key.image"), 'leaders');
                }
                $leader->save();
                $savedIds[] = $leader->id;
            }
            $section->leaders()->whereNotIn('id', $savedIds)->delete();
        });

        return $this->redirectToBuilder($pageId, 'Leadership team saved successfully.', 'leadersSection');
    }

    private function pageId(Request $request): int
    {
        $data = \App\Support\CmsValidation::validate($request, ['pages_id' => 'required|integer|exists:pages,id']);
        return pages::where('slug', 'leadership')->findOrFail($data['pages_id'])->id;
    }

    private function storeImage(UploadedFile $image, string $folder): string
    {
        $directory = 'images/leadership/' . $folder;
        if (!is_dir(public_path($directory))) {
            mkdir(public_path($directory), 0755, true);
        }
        $name = Str::uuid() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path($directory), $name);
        return $directory . '/' . $name;
    }

    private function redirectToBuilder(int $pageId, string $message, string $activeTab)
    {
        return redirect()->route('admin.leadership.create', $pageId)
            ->with('success', $message)->with('active_tab', $activeTab);
    }
}
