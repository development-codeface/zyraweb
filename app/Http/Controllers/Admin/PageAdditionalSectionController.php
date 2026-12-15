<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageAdditionalSection;
use App\Models\pages;
use App\Support\CmsSectionHtml;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PageAdditionalSectionController extends Controller
{
    public function store(Request $request, int $page, string $kind)
    {
        abort_unless(in_array($kind, ['commitment', 'faq'], true), 404);
        $page = pages::findOrFail($page);

        $data = $request->validate([
            'badge' => 'nullable|string|max:255',
            'section_title' => 'nullable|string|max:255',
            'section_description' => 'nullable|string|max:50000',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'remove_image' => 'nullable|boolean',
            'items' => 'nullable|array|max:100',
            'items.*' => 'array:title,description',
            'items.*.title' => 'nullable|string|max:5000',
            'items.*.description' => 'nullable|string|max:50000',
        ]);

        $items = [];
        foreach ($data['items'] ?? [] as $index => $item) {
            $title = CmsSectionHtml::clean($item['title'] ?? '', true);
            $description = CmsSectionHtml::clean($item['description'] ?? '');
            $hasTitle = PageAdditionalSection::hasText($title);
            $hasDescription = PageAdditionalSection::hasText($description);
            if (!$hasTitle && !$hasDescription) {
                continue;
            }
            if (!$hasTitle || !$hasDescription) {
                throw ValidationException::withMessages([
                    'items.' . $index . '.' . ($hasTitle ? 'description' : 'title') => 'Enter both a title and description, or remove this row.',
                ]);
            }
            $items[] = compact('title', 'description');
        }

        $section = PageAdditionalSection::firstOrNew(['pages_id' => $page->id, 'kind' => $kind]);
        $oldImage = $section->image;
        if ($request->boolean('remove_image')) {
            $section->image = null;
        }
        if ($request->hasFile('image')) {
            $upload = $request->file('image');
            $directory = public_path('images/cms-sections');
            File::ensureDirectoryExists($directory);
            $filename = Str::uuid() . '.' . $upload->extension();
            $upload->move($directory, $filename);
            $section->image = 'images/cms-sections/' . $filename;
        }
        $section->fill([
            'badge' => $data['badge'] ?? null,
            'title' => $data['section_title'] ?? null,
            'description' => CmsSectionHtml::clean($data['section_description'] ?? ''),
            'items' => $items,
        ])->save();

        if ($oldImage && $oldImage !== $section->image && str_starts_with($oldImage, 'images/cms-sections/')) {
            File::delete(public_path($oldImage));
        }

        return back()->with('success', 'Additional ' . $kind . ' section saved successfully.')
            ->with('active_tab', 'additional-' . $kind);
    }
}
