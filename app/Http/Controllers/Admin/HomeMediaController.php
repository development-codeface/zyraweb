<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomeMediaSection;
use App\Models\HomeMediaTab;
use App\Models\pages;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class HomeMediaController extends Controller
{
    public function tabs(Request $request, int $page)
    {
        $page = pages::findOrFail($page);
        $data = $request->validate([
            'tabs' => 'nullable|array',
            'tabs.*' => 'array',
            'tabs.*.id' => ['nullable', 'integer', 'distinct', Rule::exists('home_media_tabs', 'id')->where('pages_id', $page->id)],
            'tabs.*.name' => 'required|string|max:255',
        ]);
        DB::transaction(function () use ($page, $data) {
            $ids = [];
            foreach ($data['tabs'] ?? [] as $row) {
                $tab = !empty($row['id']) ? HomeMediaTab::where('pages_id', $page->id)->findOrFail($row['id']) : new HomeMediaTab(['pages_id' => $page->id]);
                $tab->fill(['name' => $row['name'], 'sort_order' => count($ids)])->save();
                $ids[] = $tab->id;
            }
            HomeMediaTab::where('pages_id', $page->id)->whereNotIn('id', $ids)->delete();
        });

        return $this->back($page, 'mediaTabs', 'Tabs saved successfully.');
    }

    public function sections(Request $request, int $page)
    {
        $page = pages::findOrFail($page);
        $request = $this->prepareSections($request);
        $tabIds = HomeMediaTab::where('pages_id', $page->id)->pluck('id');
        $sectionIds = HomeMediaSection::whereIn('home_media_tab_id', $tabIds)->pluck('id');
        $data = $request->validate([
            'sections' => 'nullable|array',
            'sections.*' => 'array',
            'sections.*.id' => ['nullable', 'integer', 'distinct', Rule::in($sectionIds)],
            'sections.*.home_media_tab_id' => ['required', 'integer', Rule::in($tabIds)],
            'sections.*.title' => 'required|string|max:255',
            'sections.*.subtitle' => 'required|string|max:255',
            'sections.*.type' => 'required|in:blog,video,news',
            'sections.*.editor_group' => 'nullable|uuid',
            'sections.*.items' => 'nullable|array',
            'sections.*.items.*' => 'array',
            'sections.*.items.*.id' => 'nullable|integer',
            'sections.*.items.*.blog_id' => 'nullable|integer|exists:blogs,id',
            'sections.*.items.*.title' => 'nullable|string|max:255',
            'sections.*.items.*.url' => 'nullable|url:http,https|max:2048',
            'sections.*.items.*.published_at' => 'nullable|date_format:Y-m-d',
            'sections.*.items.*.image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'sections.*.items.*.video' => 'nullable|file|mimetypes:video/mp4,video/webm,video/quicktime|max:102400',
            'sections.*.items.*.remove_image' => 'nullable|boolean',
            'sections.*.items.*.remove_video' => 'nullable|boolean',
        ]);
        // Check ownership and type-specific fields before saving any uploads or records.
        foreach ($data['sections'] ?? [] as $index => $row) {
            $section = !empty($row['id']) ? HomeMediaSection::findOrFail($row['id']) : null;
            if ($section && $section->type !== $row['type']) {
                throw ValidationException::withMessages(["sections.$index.type" => 'Reload the editor before saving a different content type.']);
            }
            $seenIds = [];
            foreach ($row['items'] ?? [] as $key => $item) {
                $prefix = "sections.$index.items.$key";
                $saved = !empty($item['id']) ? $section?->items()->find($item['id']) : null;
                if (!empty($item['id']) && (!$saved || in_array($item['id'], $seenIds))) {
                    throw ValidationException::withMessages(["$prefix.id" => 'This row does not belong to this section or was submitted twice.']);
                }
                $seenIds[] = $item['id'] ?? null;
                if ($row['type'] === 'blog' && empty($item['blog_id'])) {
                    throw ValidationException::withMessages(["$prefix.blog_id" => 'Please select a blog.']);
                }
                if ($row['type'] === 'news' && (empty($item['title']) || empty($item['url']))) {
                    throw ValidationException::withMessages(["$prefix.url" => 'News needs a title and a link.']);
                }
                if ($row['type'] === 'video' && !$request->hasFile("$prefix.video") && (!$saved?->video || !empty($item['remove_video']))) {
                    throw ValidationException::withMessages(["$prefix.video" => 'Please upload a video or remove this row.']);
                }
            }
        }
        DB::transaction(function () use ($request, $data, $sectionIds) {
            $existingSections = HomeMediaSection::whereIn('id', $sectionIds)->get()->keyBy('id');
            $submittedTypes = [];
            foreach ($data['sections'] ?? [] as $row) {
                $existing = $existingSections->get($row['id'] ?? null);
                $group = $existing?->editor_group ?: ($row['editor_group'] ?? null);
                if ($group) $submittedTypes[$group][] = $row['type'];
            }
            // Missing inactive types are preserved. Clearing their rows or removing the whole group remains explicit.
            $preservedIds = $existingSections->filter(fn ($section) =>
                isset($submittedTypes[$section->editor_group]) && !in_array($section->type, $submittedTypes[$section->editor_group], true)
            )->pluck('id')->all();
            $keptSections = [];
            foreach ($data['sections'] ?? [] as $index => $row) {
                $section = !empty($row['id']) ? HomeMediaSection::findOrFail($row['id']) : new HomeMediaSection();
                $section->fill(collect($row)->only(['home_media_tab_id', 'title', 'subtitle', 'type', 'editor_group'])->all());
                $section->editor_group ??= (string) Str::uuid();
                $section->sort_order = count($keptSections);
                $section->save();
                $keptSections[] = $section->id;
                $keptItems = [];
                foreach ($row['items'] ?? [] as $key => $values) {
                    $item = !empty($values['id']) ? $section->items()->findOrFail($values['id']) : $section->items()->make();
                    $item->fill([
                        'blog_id' => $row['type'] === 'blog' ? $values['blog_id'] : null,
                        'title' => $row['type'] === 'news' ? $values['title'] : null,
                        'url' => $row['type'] === 'news' ? $values['url'] : null,
                        'published_at' => $row['type'] === 'news' ? ($values['published_at'] ?? null) : null,
                        'sort_order' => count($keptItems),
                    ]);
                    foreach (['image', 'video'] as $field) {
                        if (!empty($values['remove_' . $field])) $item->$field = null;
                        if (($row['type'] === 'news' && $field === 'image') || ($row['type'] === 'video' && $field === 'video')) {
                            if ($request->hasFile("sections.$index.items.$key.$field")) {
                                $file = $request->file("sections.$index.items.$key.$field");
                                $name = Str::uuid() . '.' . $file->extension();
                                $directory = 'uploads/home-media/' . $field;
                                $file->move(public_path($directory), $name);
                                $item->$field = "$directory/$name";
                            }
                        } else {
                            $item->$field = null;
                        }
                    }
                    $item->save();
                    $keptItems[] = $item->id;
                }
                $section->items()->whereNotIn('id', $keptItems)->delete();
            }
            HomeMediaSection::whereIn('id', $sectionIds)->whereNotIn('id', array_merge($keptSections, $preservedIds))->delete();
        });

        return $this->back($page, 'mediaBlog', 'Blog section saved successfully.');
    }

    private function back(pages $page, string $tab, string $message)
    {
        return redirect()->route('admin.home.create', $page->id)->with('active_tab', $tab)->with('success', $message);
    }

    private function prepareSections(Request $request): Request
    {
        $request->validate([
            'sections' => 'nullable|array',
            'sections.*' => 'array',
            'sections.*.type' => 'required|in:blog,video,news',
            'sections.*.editor_group' => 'nullable|uuid',
            'sections.*.variants' => 'sometimes|array:blog,video,news',
            'sections.*.variants.*' => 'array',
        ]);
        $rows = [];
        $files = [];
        $originalFiles = $request->allFiles()['sections'] ?? [];
        foreach ($request->input('sections', []) as $index => $group) {
            if (!isset($group['variants'])) {
                $rows[] = $group;
                $files[] = $originalFiles[$index] ?? [];
                continue;
            }
            $groupId = !empty($group['editor_group']) ? $group['editor_group'] : (string) Str::uuid();
            // Keep the selected type first so the same panel opens after saving.
            $types = array_unique([$group['type'], 'blog', 'video', 'news']);
            foreach ($types as $type) {
                $variant = $group['variants'][$type] ?? [];
                if (empty($variant['id']) && empty($variant['items']) && $type !== $group['type']) continue;
                if ($type === $group['type']) {
                    foreach (['home_media_tab_id', 'title', 'subtitle'] as $field) $variant[$field] = $group[$field] ?? null;
                }
                $variant['type'] = $type;
                $variant['editor_group'] = $groupId;
                $rows[] = $variant;
                $files[] = $originalFiles[$index]['variants'][$type] ?? [];
            }
        }
        $request->merge(['sections' => $rows]);
        $request->files->set('sections', $files);

        return Request::createFrom($request);
    }
}
