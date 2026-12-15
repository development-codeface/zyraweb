<?php

namespace App\Support;

use App\Models\PageAdditionalSection;
use App\Models\pages;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class PageAdditionalSections
{
    public static function forCurrentPage($currentPage = null): Collection
    {
        $routeName = request()->route()?->getName();
        if (!$routeName || !Schema::hasTable('page_additional_sections')) {
            return collect();
        }

        $page = $currentPage instanceof pages && $currentPage->frontendRouteName() === $routeName
            ? $currentPage
            : pages::query()->get(['id', 'slug', 'title'])->first(fn ($item) => $item->frontendRouteName() === $routeName);

        return $page
            ? PageAdditionalSection::where('pages_id', $page->id)->get()->keyBy('kind')
            : collect();
    }
}
