<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ViewErrorBag;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class IcuValidationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:']);
        DB::purge('sqlite');
        $this->withoutMiddleware();
        Event::forget('composing: *');

        Schema::create('pages', function (Blueprint $table) {
            $table->id();
        });
        DB::table('pages')->insert(['id' => 20]);

        Schema::create('icus', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pages_id');
            foreach (['title', 'button_text', 'description', 'image'] as $column) {
                $table->string($column)->nullable();
            }
            $table->timestamps();
        });
        Schema::create('icu_countups', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pages_id');
            $table->string('value');
            $table->string('label');
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
        Schema::create('icu_tabs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pages_id');
            $table->string('heading');
            $table->string('bed_count')->nullable();
            $table->text('content');
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
        Schema::create('icu_accreditations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pages_id');
            $table->string('title');
            $table->text('description');
            $table->timestamps();
        });
        Schema::create('icu_accreditation_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('icu_accreditation_id');
            $table->string('title');
            $table->text('description');
            $table->string('icon');
            $table->string('card_theme')->default('teal-card');
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public static function titledSections(): array
    {
        return [
            'banner' => ['admin.icu.store', ['active_tab' => 'bannerSection', 'title' => 'Intensive care'], ['title'], 'bannerSection'],
            'tabs' => ['admin.icu.tabs.store', ['tabs' => [2 => ['heading' => 'Adult ICU'], 7 => ['heading' => 'Neonatal ICU']]],
                ['tabs.2.heading', 'tabs.7.heading'], 'tabsSection'],
            'accreditations' => ['admin.icu.accreditations.store', ['title' => 'Accreditations',
                'items' => [2 => ['title' => 'Quality'], 7 => ['title' => 'Safety']]],
                ['title', 'items.2.title', 'items.7.title'], 'accreditationsSection'],
        ];
    }

    #[DataProvider('titledSections')]
    public function test_sections_save_without_optional_fields(string $route, array $payload, array $required, string $activeTab): void
    {
        $this->post(route($route), $payload + ['pages_id' => 20])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.icu.create', 20))
            ->assertSessionHas('active_tab', $activeTab);

        if ($activeTab === 'bannerSection') {
            $this->assertDatabaseHas('icus', ['title' => 'Intensive care', 'image' => null, 'description' => null, 'button_text' => null]);
        } elseif ($activeTab === 'tabsSection') {
            $this->assertDatabaseCount('icu_tabs', 2);
            $this->assertDatabaseHas('icu_tabs', ['heading' => 'Adult ICU', 'content' => '', 'sort_order' => 3]);
        } else {
            $this->assertDatabaseHas('icu_accreditations', ['title' => 'Accreditations', 'description' => '']);
            $this->assertDatabaseCount('icu_accreditation_items', 2);
            $this->assertDatabaseHas('icu_accreditation_items', ['title' => 'Quality', 'icon' => '', 'description' => '', 'card_theme' => 'teal-card']);
        }
    }

    #[DataProvider('titledSections')]
    public function test_titles_and_every_tab_heading_remain_required(string $route, array $payload, array $required, string $activeTab): void
    {
        foreach ($required as $field) {
            data_set($payload, $field, null);
        }
        $this->post(route($route), $payload + ['pages_id' => 20])->assertSessionHasErrors($required);
        foreach (['icus', 'icu_tabs', 'icu_accreditations', 'icu_accreditation_items'] as $table) {
            $this->assertDatabaseCount($table, 0);
        }
    }

    public function test_updates_keep_existing_images_and_clear_optional_content(): void
    {
        $bannerId = DB::table('icus')->insertGetId([
            'pages_id' => 20, 'title' => 'ICU', 'image' => 'existing-banner.jpg', 'description' => 'Old copy', 'button_text' => 'Read more',
        ]);
        $this->post(route('admin.icu.store'), ['pages_id' => 20, 'banner_id' => $bannerId, 'title' => 'Updated ICU',
            'description' => null, 'button_text' => null])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseHas('icus', ['id' => $bannerId, 'image' => 'existing-banner.jpg', 'description' => null, 'button_text' => null]);

        $sectionId = DB::table('icu_accreditations')->insertGetId(['pages_id' => 20, 'title' => 'Quality', 'description' => 'Old copy']);
        $itemId = DB::table('icu_accreditation_items')->insertGetId([
            'icu_accreditation_id' => $sectionId, 'title' => 'Safety', 'description' => 'Old copy', 'icon' => 'existing-icon.png', 'card_theme' => 'navy-card',
        ]);
        $this->post(route('admin.icu.store'), ['active_tab' => 'accreditationsSection', 'pages_id' => 20,
            'title' => 'Updated quality', 'description' => null,
            'items' => [4 => ['id' => $itemId, 'title' => 'Updated safety', 'description' => null, 'card_theme' => null]],
        ])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseCount('icu_accreditations', 1);
        $this->assertDatabaseCount('icu_accreditation_items', 1);
        $this->assertDatabaseHas('icu_accreditation_items', ['id' => $itemId, 'title' => 'Updated safety',
            'description' => '', 'icon' => 'existing-icon.png', 'card_theme' => 'navy-card']);

        $tabId = DB::table('icu_tabs')->insertGetId(['pages_id' => 20, 'heading' => 'Adult ICU', 'content' => 'Old content']);
        $this->post(route('admin.icu.store'), ['active_tab' => 'tabsSection', 'pages_id' => 20,
            'tabs' => [3 => ['id' => $tabId, 'heading' => 'Updated adult ICU', 'content' => null]],
        ])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseCount('icu_tabs', 1);
        $this->assertDatabaseHas('icu_tabs', ['id' => $tabId, 'heading' => 'Updated adult ICU', 'content' => '']);
    }

    public function test_countups_allow_partial_and_blank_rows_and_can_be_cleared(): void
    {
        $route = route('admin.icu.store');
        $base = ['active_tab' => 'countupSection', 'pages_id' => 20];
        $this->post($route, $base + [
            'countup_value' => [2 => '12', 7 => null, 9 => '0', 12 => null],
            'countup_label' => [2 => null, 7 => 'ICU beds', 9 => null, 12 => null],
        ])->assertSessionHasNoErrors()->assertRedirect()->assertSessionHas('active_tab', 'countupSection');
        $this->assertDatabaseCount('icu_countups', 3);
        foreach ([['12', ''], ['', 'ICU beds'], ['0', '']] as [$value, $label]) {
            $this->assertDatabaseHas('icu_countups', ['value' => $value, 'label' => $label]);
        }
        $id = DB::table('icu_countups')->where('value', '12')->value('id');
        $this->post($route, $base + ['countup_id' => [2 => $id], 'countup_value' => [2 => '24']])
            ->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseCount('icu_countups', 1);
        $this->assertDatabaseHas('icu_countups', ['id' => $id, 'value' => '24', 'label' => '']);
        $this->post($route, $base)->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseCount('icu_countups', 0);
        $this->post($route, $base + ['countup_label' => [3 => 'Specialists']])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseHas('icu_countups', ['value' => '', 'label' => 'Specialists']);
    }

    public function test_optional_uploads_still_reject_invalid_files_when_supplied(): void
    {
        $this->post(route('admin.icu.store'), ['pages_id' => 20, 'title' => 'ICU',
            'image' => UploadedFile::fake()->create('invalid.txt', 1, 'text/plain')])->assertSessionHasErrors('image');
        $this->post(route('admin.icu.accreditations.store'), ['pages_id' => 20, 'title' => 'Quality',
            'items' => [['title' => 'Safety', 'icon' => UploadedFile::fake()->create('invalid.txt', 1, 'text/plain')]],
        ])->assertSessionHasErrors('items.0.icon');
    }

    public function test_countup_required_markers_change_only_when_the_icu_option_is_passed(): void
    {
        $data = ['formAction' => route('admin.icu.store'), 'id' => 20, 'countups' => collect(), 'errors' => new ViewErrorBag];
        $defaultHtml = view('admin.partials.countup-section', $data)->render();
        $icuHtml = view('admin.partials.countup-section', $data + ['countupOptional' => true])->render();
        $this->assertMatchesRegularExpression('/<label\s+class="required"\s*>Value<\/label>/', $defaultHtml);
        $this->assertMatchesRegularExpression('/<label\s+class="required"\s*>Label<\/label>/', $defaultHtml);
        $this->assertStringNotContainsString('class="required"', $icuHtml);
    }
}
