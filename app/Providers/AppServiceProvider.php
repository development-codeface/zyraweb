<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use App\Models\Department;
use App\Models\MenuLocations;
use App\Models\pages;
use App\Models\Blog;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Schema::defaultStringLength(191);
        \App\Support\CmsValidation::boot();

        View::composer('*', function ($view) {
            $route = request()->route();
            $routeName = $route ? $route->getName() : null;
            $pageSlugMap = [
                'home' => 'home',
                'blog.index' => ['blog', 'blogs'],
                'doctors.index' => 'doctors',
                'about.index' => 'about',
                'career.index' => 'career',
                'pharmacy.index' => 'pharmacy',
                'ambulance.index' => 'ambulance',
                'quality.index' => 'quality',
                'blood_bank.index' => ['blood_bank', 'blood-bank'],
                'directors.index' => 'directors',
                'leadership.index' => 'leadership',
                'insurance.index' => 'insurance',
                'health_packages.index' => 'health-packages',
                'icu.index' => 'icu',
                'second_opinion.index' => 'second-opinion',
                'spaciality.index' => ['specialities', 'speciality', 'spaciality'],
                'Specialities.index' => ['specialities', 'speciality', 'spaciality'],
                'rehab.index' => 'rehabilitation',
                'hospital-ot.index' => 'hospital-ot',
                'hospital-testing.index' => 'hospital-testing',
                'medical-turism.index' => 'medical-turism',
                'hospital-international.index' => 'hospital-international',
                'vision.index' => 'our-vision',
                'room.index' => 'rooms',
            ];

            $currentPage = null;
            if (isset($pageSlugMap[$routeName])) {
                $pageSlugs = (array) $pageSlugMap[$routeName];
                $currentPage = pages::with('seo')->whereIn('slug', $pageSlugs)->first();
            }
            if ($routeName === 'blog.show') {
                $currentPage = Blog::with('seo')->where('slug', $route->parameter('slug'))->first();
            }

            $menus = MenuLocations::with('menuItems.submenus')
                ->whereIn('slug', ['main-menu', 'header-menu'])
                ->get()
                ->keyBy('slug'); // ðŸ”¥ use first, not get

            $departmentSpecialityUrls = Department::query()
                ->orderBy('name')
                ->get()
                ->mapWithKeys(fn($department) => [
                    $department->name => route('Specialities.index', ['department_id' => $department->id], false),
                ])
                ->all();
            $defaultSpecialityUrl = !empty($departmentSpecialityUrls)
                ? reset($departmentSpecialityUrls)
                : route('Specialities.index', [], false);

            $view->with('menus', $menus);
            $view->with('currentSeoPage', $currentPage);
            $view->with('currentSeo', optional($currentPage)->seo);
            $view->with('departmentSpecialityUrls', $departmentSpecialityUrls);
            $view->with('defaultSpecialityUrl', $defaultSpecialityUrl);
        });
    }
}

