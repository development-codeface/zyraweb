<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\pages;
use App\Models\QualityAboutSection;
use App\Models\QualityAboutTag;
use App\Models\QualityBanner;
use App\Models\QualityFeature;
use App\Models\QualityFeatureSection;
use App\Models\QualityFaqItem;
use App\Models\QualityFaqSection;
use App\Models\QualityMissionItem;
use App\Models\QualityMissionSection;
use App\Models\QualityStatItem;
use App\Models\QualityStatSection;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

class QualityController extends Controller
{
    public function create($id)
    {
        $page = pages::with('seo')->findOrFail($id);

        return view('admin.quality.create', [
            'id' => $id,
            'page' => $page,
            'seo' => $page->seo,
            'banner' => QualityBanner::where('pages_id', $id)->first(),
            'aboutSection' => QualityAboutSection::with('tags')->where('pages_id', $id)->first(),
            'missionSection' => QualityMissionSection::with('items')->where('pages_id', $id)->first(),
            'featureSection' => QualityFeatureSection::with('items')->where('pages_id', $id)->first(),
            'statSection' => QualityStatSection::with('items')->where('pages_id', $id)->first(),
            'faqSection' => QualityFaqSection::with('items')->where('pages_id', $id)->first(),
        ]);
    }

    public function storeBanner(Request $request)
    {
        $request->validate([
            'pages_id' => 'required|integer|exists:pages,id',
            'banner_badge_text' => 'required|string|max:255',
            'banner_title' => 'required|string|max:255',
            'banner_image' => $request->banner_id
                ? 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
                : 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $banner = $request->banner_id ? QualityBanner::findOrFail($request->banner_id) : new QualityBanner();

        if ($request->hasFile('banner_image')) {
            $this->deleteImageIfExists($banner->image ?? null);
            $banner->image = $this->uploadImage($request->file('banner_image'), 'images/quality/banner');
        }

        $banner->pages_id = $request->pages_id;
        $banner->badge_text = $request->banner_badge_text;
        $banner->title = $request->banner_title;
        $banner->save();

        return $this->redirectToBuilder($request->pages_id, 'Quality banner saved successfully.', 'bannerSection');
    }

    public function storeAbout(Request $request)
    {
        $request->validate([
            'pages_id' => 'required|integer|exists:pages,id',
            'about_badge_text' => 'required|string|max:255',
            'about_title' => 'required|string|max:255',
            'about_description' => 'required|string',
            'about_image' => $request->about_section_id
                ? 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
                : 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'about_tag_ids' => 'nullable|array',
            'about_tag_ids.*' => 'nullable|integer',
            'about_tags' => 'nullable|array',
            'about_tags.*' => 'nullable|string|max:255',
        ]);

        $section = $request->about_section_id
            ? QualityAboutSection::findOrFail($request->about_section_id)
            : new QualityAboutSection();

        if ($request->hasFile('about_image')) {
            $this->deleteImageIfExists($section->image ?? null);
            $section->image = $this->uploadImage($request->file('about_image'), 'images/quality/about');
        }

        $section->pages_id = $request->pages_id;
        $section->badge_text = $request->about_badge_text;
        $section->title = $request->about_title;
        $section->description = $this->sanitizeRichText($request->about_description);
        $section->save();

        $submittedIds = [];
        $tags = $request->about_tags ?? [];

        foreach ($tags as $index => $tagLabel) {
            $tagLabel = trim((string) $tagLabel);

            if ($tagLabel === '') {
                continue;
            }

            $itemId = $request->about_tag_ids[$index] ?? null;
            $tag = $itemId
                ? QualityAboutTag::where('quality_about_section_id', $section->id)->findOrFail($itemId)
                : new QualityAboutTag();

            $tag->quality_about_section_id = $section->id;
            $tag->label = $tagLabel;
            $tag->save();

            $submittedIds[] = $tag->id;
        }

        $tagQuery = QualityAboutTag::where('quality_about_section_id', $section->id);

        if (!empty($submittedIds)) {
            $tagQuery->whereNotIn('id', $submittedIds);
        }

        $tagQuery->delete();

        return $this->redirectToBuilder($request->pages_id, 'Quality commitment section saved successfully.', 'aboutSection');
    }

    public function storeMission(Request $request)
    {
        $request->validate([
            'pages_id' => 'required|integer|exists:pages,id',
            'mission_title' => 'required|string|max:255',
            'mission_description' => 'required|string',
            'mission_item_ids' => 'nullable|array',
            'mission_item_ids.*' => 'nullable|integer',
            'mission_titles' => 'required|array|min:1',
            'mission_titles.*' => 'required|string|max:255',
            'mission_descriptions' => 'required|array|min:1',
            'mission_descriptions.*' => 'required|string',
        ]);

        $section = $request->mission_section_id
            ? QualityMissionSection::findOrFail($request->mission_section_id)
            : new QualityMissionSection();

        $section->pages_id = $request->pages_id;
        $section->title = $request->mission_title;
        $section->description = $request->mission_description;
        $section->save();

        $submittedIds = [];

        foreach ($request->mission_titles as $index => $title) {
            $itemId = $request->mission_item_ids[$index] ?? null;
            $item = $itemId
                ? QualityMissionItem::where('quality_mission_section_id', $section->id)->findOrFail($itemId)
                : new QualityMissionItem();

            $item->quality_mission_section_id = $section->id;
            $item->title = $title;
            $item->description = $request->mission_descriptions[$index] ?? '';
            $item->save();

            $submittedIds[] = $item->id;
        }

        QualityMissionItem::where('quality_mission_section_id', $section->id)
            ->whereNotIn('id', $submittedIds)
            ->delete();

        return $this->redirectToBuilder($request->pages_id, 'Quality mission section saved successfully.', 'missionSection');
    }

    public function storeFeatures(Request $request)
    {
        $request->validate([
            'pages_id' => 'required|integer|exists:pages,id',
            'feature_badge_text' => 'required|string|max:255',
            'feature_title' => 'required|string|max:255',
            'feature_description' => 'required|string',
            'feature_item_ids' => 'nullable|array',
            'feature_item_ids.*' => 'nullable|integer',
            'feature_images' => 'nullable|array',
            'feature_images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'feature_titles' => 'required|array|min:1',
            'feature_titles.*' => 'required|string|max:255',
            'feature_descriptions' => 'required|array|min:1',
            'feature_descriptions.*' => 'required|string',
        ]);

        $section = $request->feature_section_id
            ? QualityFeatureSection::findOrFail($request->feature_section_id)
            : new QualityFeatureSection();

        foreach ($request->feature_titles as $index => $title) {
            if ($request->hasFile('feature_images.' . $index)) {
                continue;
            }

            $itemId = $request->feature_item_ids[$index] ?? null;
            $hasStoredImage = $itemId && $section->exists && QualityFeature::where('quality_feature_section_id', $section->id)
                ->where('id', $itemId)
                ->whereNotNull('image')
                ->exists();

            if (!$hasStoredImage) {
                return back()
                    ->withErrors(['feature_images.' . $index => 'An accreditation image is required.'])
                    ->withInput();
            }
        }

        $section->pages_id = $request->pages_id;
        $section->badge_text = $request->feature_badge_text;
        $section->title = $request->feature_title;
        $section->description = $request->feature_description;
        $section->save();

        $submittedIds = [];

        foreach ($request->feature_titles as $index => $title) {
            $itemId = $request->feature_item_ids[$index] ?? null;
            $item = $itemId
                ? QualityFeature::where('quality_feature_section_id', $section->id)->findOrFail($itemId)
                : new QualityFeature();

            $image = $request->file('feature_images.' . $index);

            if ($image) {
                $this->deleteImageIfExists($item->image ?? null);
                $item->image = $this->uploadImage($image, 'images/quality/accreditations');
            }

            $item->quality_feature_section_id = $section->id;
            $item->icon = null;
            $item->title = $title;
            $item->description = $request->feature_descriptions[$index] ?? '';
            $item->save();

            $submittedIds[] = $item->id;
        }

        $removedItems = QualityFeature::where('quality_feature_section_id', $section->id)
            ->whereNotIn('id', $submittedIds);

        foreach ($removedItems->get() as $removedItem) {
            $this->deleteImageIfExists($removedItem->image ?? null);
        }

        $removedItems->delete();

        return $this->redirectToBuilder($request->pages_id, 'Quality feature section saved successfully.', 'featureSection');
    }

    public function storeStats(Request $request)
    {
        $request->validate([
            'pages_id' => 'required|integer|exists:pages,id',
            'stats_badge_text' => 'required|string|max:255',
            'stats_title' => 'required|string|max:255',
            'stats_description' => 'required|string',
            'stat_item_ids' => 'nullable|array',
            'stat_item_ids.*' => 'nullable|integer',
            'stat_titles' => 'required|array|min:1',
            'stat_titles.*' => 'required|string|max:255',
            'stat_values' => 'required|array|min:1',
            'stat_values.*' => 'required|string|max:255',
            'stat_benchmarks' => 'required|array|min:1',
            'stat_benchmarks.*' => 'required|string|max:255',
        ]);

        $section = $request->stat_section_id
            ? QualityStatSection::findOrFail($request->stat_section_id)
            : new QualityStatSection();

        $section->pages_id = $request->pages_id;
        $section->badge_text = $request->stats_badge_text;
        $section->title = $request->stats_title;
        $section->description = $request->stats_description;
        $section->save();

        $submittedIds = [];

        foreach ($request->stat_values as $index => $value) {
            $itemId = $request->stat_item_ids[$index] ?? null;
            $item = $itemId
                ? QualityStatItem::where('quality_stat_section_id', $section->id)->findOrFail($itemId)
                : new QualityStatItem();

            $item->quality_stat_section_id = $section->id;
            $item->title = $request->stat_titles[$index] ?? '';
            $item->value = $value;
            $item->benchmark = $request->stat_benchmarks[$index] ?? '';
            $item->save();

            $submittedIds[] = $item->id;
        }

        QualityStatItem::where('quality_stat_section_id', $section->id)
            ->whereNotIn('id', $submittedIds)
            ->delete();

        return $this->redirectToBuilder($request->pages_id, 'Quality stats section saved successfully.', 'statsSection');
    }

    public function storeFaq(Request $request)
    {
        $request->validate([
            'pages_id' => 'required|integer|exists:pages,id',
            'faq_badge_text' => 'required|string|max:255',
            'faq_title' => 'required|string|max:255',
            'faq_description' => 'required|string',
            'faq_image_badge_text' => 'required|string|max:255',
            'faq_image_title' => 'required|string|max:255',
            'faq_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'faq_item_ids' => 'nullable|array',
            'faq_item_ids.*' => 'nullable|integer',
            'faq_questions' => 'required|array|min:1',
            'faq_questions.*' => 'required|string|max:255',
            'faq_answers' => 'required|array|min:1',
            'faq_answers.*' => 'required|string',
        ]);

        $section = $request->faq_section_id
            ? QualityFaqSection::findOrFail($request->faq_section_id)
            : new QualityFaqSection();

        if ($request->hasFile('faq_image')) {
            $this->deleteImageIfExists($section->image ?? null);
            $section->image = $this->uploadImage($request->file('faq_image'), 'images/quality/faq');
        }

        $section->pages_id = $request->pages_id;
        $section->badge_text = $request->faq_badge_text;
        $section->title = $request->faq_title;
        $section->description = $request->faq_description;
        $section->image_badge_text = $request->faq_image_badge_text;
        $section->image_title = $request->faq_image_title;
        $section->save();

        $submittedIds = [];

        foreach ($request->faq_questions as $index => $question) {
            $itemId = $request->faq_item_ids[$index] ?? null;
            $item = $itemId
                ? QualityFaqItem::where('quality_faq_section_id', $section->id)->findOrFail($itemId)
                : new QualityFaqItem();

            $item->quality_faq_section_id = $section->id;
            $item->question = $question;
            $item->answer = $request->faq_answers[$index] ?? '';
            $item->save();

            $submittedIds[] = $item->id;
        }

        QualityFaqItem::where('quality_faq_section_id', $section->id)
            ->whereNotIn('id', $submittedIds)
            ->delete();

        return $this->redirectToBuilder($request->pages_id, 'Quality FAQ section saved successfully.', 'faqSection');
    }

    private function sanitizeRichText(?string $html): string
    {
        $html = trim((string) $html);

        if ($html === '') {
            return '';
        }

        $sanitized = strip_tags($html, '<p><br><strong><b><em><i><ul><ol><li><blockquote>');
        $sanitized = preg_replace('/<(p|strong|b|em|i|ul|ol|li|blockquote)\b[^>]*>/i', '<$1>', $sanitized ?? '');
        $sanitized = preg_replace('/<br\b[^>]*\/?>/i', '<br>', $sanitized ?? '');

        return trim((string) $sanitized);
    }

    private function redirectToBuilder(int $pageId, string $message, string $activeTab)
    {
        return redirect()->route('admin.quality.create', $pageId)
            ->with('success', $message)
            ->with('active_tab', $activeTab);
    }

    private function uploadImage(UploadedFile $image, string $directory): string
    {
        $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
        $destinationPath = public_path($directory);

        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        $image->move($destinationPath, $imageName);

        return $directory . '/' . $imageName;
    }

    private function deleteImageIfExists(?string $imagePath): void
    {
        if ($imagePath && file_exists(public_path($imagePath))) {
            unlink(public_path($imagePath));
        }
    }
}



