<?php

namespace Tests\Feature;

use App\Models\MenuItem;
use App\Models\MenuLocations;
use App\Models\SubMenu;
use App\Support\RelatedMenuPages;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Schema;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class RelatedMenuPagesTest extends TestCase
{
    private const PAGES = [
        ['ambulance', 'ambulance.index', 'ambulance_banners', 'Medical Services'],
        ['blood-bank', 'blood_bank.index', 'blood_banks', 'Medical Services'],
        ['insurance', 'insurance.index', 'insurance_banners', 'Medical Services'],
        ['hospital-international', 'hospital-international.index', 'internationalbanners', 'Medical Services'],
        ['medical-turism', 'medical-turism.index', 'turism_banners', 'Medical Services'],
        ['icu', 'icu.index', 'icus', 'Facilities'],
        ['hospital-ot', 'hospital-ot.index', 'ot_banners', 'Facilities'],
        ['rehabilitation', 'rehab.index', 'rehab_banners', 'Facilities'],
        ['hospital-testing', 'hospital-testing.index', 'testing_banners', 'Facilities'],
        ['pharmacy', 'pharmacy.index', 'pharmacy_banners', 'Facilities'],
        ['rooms', 'room.index', 'room_banners', 'Facilities'],
    ];

    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:']);
        DB::purge('sqlite');
        Event::forget('composing: *');

        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug');
            $table->string('title');
        });

        foreach (self::PAGES as $index => [$slug, $route, $bannerTable]) {
            DB::table('pages')->insert(['id' => $index + 1, 'slug' => $slug, 'title' => 'Page ' . $slug]);
            Schema::create($bannerTable, function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('pages_id');
                $table->string('title');
                $table->text('description')->nullable();
                $table->string('image')->nullable();
            });
            // A foreign page's banner must never leak into a related card.
            DB::table($bannerTable)->insert([
                ['pages_id' => 999, 'title' => 'Foreign banner', 'description' => 'Foreign description', 'image' => 'foreign.jpg'],
                ['pages_id' => $index + 1, 'title' => 'Banner ' . $slug, 'description' => 'Description ' . $slug, 'image' => 'images/' . $slug . '.jpg'],
            ]);
        }
    }

    private function menus(): Collection
    {
        $menuItems = collect(['Medical Services', 'Facilities'])->map(function ($name) {
            $submenus = collect(self::PAGES)->filter(fn ($page) => $page[3] === $name)
                ->map(fn ($page) => new SubMenu([
                    'name' => 'Menu ' . $page[0],
                    'url' => route($page[1], [], false),
                ]))->values();

            return (new MenuItem(['name' => $name]))->setRelation('submenus', $submenus);
        });

        return collect(['main-menu' => (new MenuLocations())->setRelation('menuItems', $menuItems)]);
    }

    private function requestFor(string $route): Request
    {
        $request = Request::create(route($route, [], false));
        $matchedRoute = app('router')->getRoutes()->match($request);
        $request->setRouteResolver(fn () => $matchedRoute);

        return $request;
    }

    public static function submenuPages(): array
    {
        return array_map(fn ($page) => [$page[0], $page[1], $page[3]], self::PAGES);
    }

    #[DataProvider('submenuPages')]
    public function test_every_submenu_page_shows_only_siblings_with_their_own_banner_data(string $slug, string $route, string $group): void
    {
        $section = app(RelatedMenuPages::class)->forRequest($this->requestFor($route), $this->menus());

        $this->assertSame($group === 'Facilities' ? 'Other Facilities' : 'Other Medical Service', $section['heading']);
        $expected = collect(self::PAGES)->filter(fn ($page) => $page[3] === $group && $page[0] !== $slug)->values();
        $this->assertSame($expected->map(fn ($page) => 'Page ' . $page[0])->all(), $section['items']->pluck('title')->all());

        foreach ($expected as $index => $page) {
            $this->assertSame('Description ' . $page[0], $section['items'][$index]['description']);
            $this->assertSame('images/' . $page[0] . '.jpg', $section['items'][$index]['image']);
            $this->assertSame(route($page[1], [], false), $section['items'][$index]['url']);
        }
    }

    public function test_saved_absolute_urls_order_duplicates_and_banner_updates_are_respected(): void
    {
        $menus = $this->menus();
        $medical = $menus['main-menu']->menuItems->first();
        $medical->submenus[1]->url = 'https://kpu.example/blood-bank/?source=menu#details';
        $medical->setRelation('submenus', $medical->submenus->reverse()->values());
        $medical->submenus->push(new SubMenu(['name' => 'Duplicate current page', 'url' => '/ambulance/?source=menu']));
        $medical->submenus->push(new SubMenu(['name' => 'Invalid link', 'url' => 'javascript:alert(1)']));
        DB::table('blood_banks')->where('pages_id', 2)->update(['description' => 'Updated banner description', 'image' => 'updated.jpg']);

        $section = app(RelatedMenuPages::class)->forRequest($this->requestFor('ambulance.index'), $menus);
        $this->assertCount(4, $section['items']);
        $this->assertSame('Page medical-turism', $section['items']->first()['title']);
        $blood = $section['items']->firstWhere('title', 'Page blood-bank');
        $this->assertSame('https://kpu.example/blood-bank/?source=menu#details', $blood['url']);
        $this->assertSame('Updated banner description', $blood['description']);
        $this->assertSame('updated.jpg', $blood['image']);
    }

    public function test_unrelated_pages_removed_submenus_and_empty_groups_render_no_section(): void
    {
        $service = app(RelatedMenuPages::class);
        $this->assertNull($service->forRequest($this->requestFor('vision.index'), $this->menus()));
        $this->assertNull($service->forRequest($this->requestFor('ambulance.index'), collect()));

        $menus = $this->menus();
        $medical = $menus['main-menu']->menuItems->first();
        $medical->setRelation('submenus', $medical->submenus->reject(fn ($item) => $item->url === '/ambulance')->values());
        $this->assertNull($service->forRequest($this->requestFor('ambulance.index'), $menus));
        $medical->setRelation('submenus', collect([new SubMenu(['name' => 'Ambulance', 'url' => '/ambulance'])]));
        $this->assertNull($service->forRequest($this->requestFor('ambulance.index'), $menus));

        $this->app->instance('request', $this->requestFor('vision.index'));
        $this->assertSame('', trim(view('frondend.partials.related-menu-pages', ['menus' => $menus])->render()));
    }

    public function test_missing_banners_are_skipped_and_the_section_renders_links_images_and_descriptions_without_icons(): void
    {
        DB::table('insurance_banners')->where('pages_id', 3)->delete();
        $this->app->instance('request', $this->requestFor('ambulance.index'));
        $html = view('frondend.partials.related-menu-pages', ['menus' => $this->menus()])->render();

        foreach (['Other Medical Service', 'Page blood-bank', 'Description blood-bank', 'href="/blood-bank"', '/images/blood-bank.jpg', 'swiper-pagination-area'] as $text) {
            $this->assertStringContainsString($text, $html);
        }
        foreach (['Page ambulance', 'Page insurance', 'Page icu', 'Foreign description', 'service-icon', '<i ', 'project-btn'] as $text) {
            $this->assertStringNotContainsString($text, $html);
        }
    }
}
