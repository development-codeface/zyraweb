<?php

namespace App\Support;

use App\Models\pages;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class RelatedMenuPages
{
    private const BANNERS = [
        'ambulance.index' => \App\Models\AmbulanceBanner::class,
        'blood_bank.index' => \App\Models\BloodBank::class,
        'insurance.index' => \App\Models\InsuranceBanner::class,
        'hospital-international.index' => \App\Models\Internationalbanner::class,
        'medical-turism.index' => \App\Models\TurismBanner::class,
        'icu.index' => \App\Models\Icu::class,
        'hospital-ot.index' => \App\Models\OtBanner::class,
        'rehab.index' => \App\Models\RehabBanner::class,
        'hospital-testing.index' => \App\Models\TestingBanner::class,
        'pharmacy.index' => \App\Models\PharmacyBanner::class,
        'room.index' => \App\Models\RoomBanner::class,
    ];

    public function forRequest(Request $request, Collection $menus): ?array
    {
        $currentRoute = $request->route()?->getName();
        if ($currentRoute === 'Specialities.index') {
            $items = \App\Models\Department::query()
                ->join('spaciality_banners', 'spaciality_banners.department_id', '=', 'departments.id')
                ->where('departments.id', '!=', $request->integer('department_id'))
                ->orderBy('departments.name')
                ->get(['departments.id', 'departments.name', 'spaciality_banners.image'])
                ->unique('id')
                ->map(fn ($department) => [
                    'title' => $department->name,
                    'description' => '',
                    'image' => $department->image ?? '',
                    'url' => route('Specialities.index', ['department_id' => $department->id], false),
                ])->values();

            return $items->isNotEmpty() ? ['heading' => 'Other Specialities', 'items' => $items] : null;
        }

        if (!isset(self::BANNERS[$currentRoute])) {
            return null;
        }

        $routesByPath = collect(array_keys(self::BANNERS))
            ->mapWithKeys(fn ($name) => [$this->path(route($name, [], false)) => $name]);

        $headings = [
            'medical services' => 'Other Medical Service',
            'facilities' => 'Other Facilities',
        ];

        foreach ($menus->get('main-menu')?->menuItems ?? [] as $menu) {
            $heading = $headings[strtolower(trim($menu->name))] ?? null;
            if (!$heading) {
                continue;
            }

            $siblings = $menu->submenus->map(function ($submenu) use ($routesByPath) {
                return [
                    'route' => $routesByPath->get($this->path($submenu->url ?? '')),
                    'url' => $submenu->url,
                    'name' => $submenu->name,
                ];
            })->filter(fn ($item) => $item['route']);

            if (!$siblings->contains('route', $currentRoute)) {
                continue;
            }

            $pages = pages::all()->keyBy(fn ($page) => $page->frontendRouteName());
            $items = $siblings->reject(fn ($item) => $item['route'] === $currentRoute)
                ->unique('route')->map(function ($item) use ($pages) {
                    $page = $pages->get($item['route']);
                    $model = self::BANNERS[$item['route']];
                    $banner = $model::query()
                        ->when($page, fn ($query) => $query->where('pages_id', $page->id))
                        ->first();

                    if (!$banner) {
                        return null;
                    }

                    return [
                        'title' => $page?->title ?: $item['name'],
                        'description' => $banner->description ?? '',
                        'image' => $banner->image ?? '',
                        'url' => $item['url'],
                    ];
                })->filter()->values();

            return $items->isNotEmpty() ? ['heading' => $heading, 'items' => $items] : null;
        }

        return null;
    }

    private function path(string $url): string
    {
        $scheme = parse_url(trim($url), PHP_URL_SCHEME);
        if ($scheme && !in_array(strtolower($scheme), ['http', 'https'], true)) {
            return '';
        }

        return trim((string) parse_url(trim($url), PHP_URL_PATH), '/');
    }
}
