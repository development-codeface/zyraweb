<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class MedicalTurismValidationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:']);
        DB::purge('sqlite');
        $this->withoutMiddleware();

        Schema::create('pages', function (Blueprint $table) {
            $table->id();
        });
        DB::table('pages')->insert(['id' => 20]);

        $tables = [
            'turism_banners' => ['pages_id', 'title', 'button_text', 'description', 'image'],
            'medical_turism_tabs' => ['pages_id', 'heading', 'bed_count', 'content', 'sort_order'],
            'turism_contents' => ['pages_id', 'title', 'sub_title'],
            'turism_sub_contents' => ['turism_contents_id', 'icon', 'heading', 'description'],
            'medical_trips' => ['pages_id', 'title', 'sub_title'],
            'medical_trip_contents' => ['medical_trips_id', 'icon', 'heading', 'description'],
            'medical_trip_sub_contents' => ['medical_trip_contents_id', 'text'],
            'medical_turism_support_sections' => [
                'pages_id', 'title', 'description', 'background_image', 'call_number',
                'whatsapp_number', 'call_button_text', 'whatsapp_button_text',
            ],
        ];

        foreach ($tables as $name => $columns) {
            Schema::create($name, function (Blueprint $table) use ($name, $columns) {
                $table->id();
                foreach ($columns as $column) {
                    $definition = $table->text($column);
                    // Match the existing database's non-null tab content column.
                    if ($name !== 'medical_turism_tabs' || $column !== 'content') {
                        $definition->nullable();
                    }
                }
                $table->timestamps();
            });
        }
    }

    public static function sections(): array
    {
        return [
            'banner' => ['banner', ['title' => 'Medical tourism'], ['title'], 'turism_banners', 'banner_id', 'bannerSection'],
            'tabs' => ['tabs', ['tabs' => [2 => ['heading' => 'Care'], 7 => ['heading' => 'Travel']]],
                ['tabs.2.heading', 'tabs.7.heading'], 'medical_turism_tabs', null, 'tabsSection'],
            'content' => ['content', ['title' => 'Why visit', 'sub_title' => 'Quality care', 'heading' => [2 => 'Expertise', 7 => 'Support']],
                ['title', 'sub_title', 'heading.2', 'heading.7'], 'turism_contents', 'content_id', 'contentSection'],
            'medical trip' => ['medical', ['title' => 'Your journey', 'sub_title' => 'Better health',
                'medical' => [2 => ['heading' => 'Enquiry'], 7 => ['heading' => 'Treatment']]],
                ['title', 'sub_title', 'medical.2.heading', 'medical.7.heading'], 'medical_trips', 'medical_id', 'medicalTripSection'],
            'support' => ['support', ['title' => 'Patient support'], ['title'],
                'medical_turism_support_sections', 'support_id', 'supportSection'],
        ];
    }

    #[DataProvider('sections')]
    public function test_sections_create_and_update_with_optional_fields_omitted(
        string $section, array $payload, array $required, string $table, ?string $idField, string $activeTab
    ): void {
        $payload['pages_id'] = 20;
        $route = 'admin.medical-turism.' . $section . '.store';
        $this->post(route($route), $payload)
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.medical-turism.create', 20))
            ->assertSessionHas('active_tab', $activeTab);

        $recordId = DB::table($table)->value('id');
        $this->assertNotNull($recordId);
        if ($idField) {
            $payload[$idField] = $recordId;
        }

        if ($section === 'banner') {
            DB::table($table)->update(['image' => 'existing-banner.jpg']);
        } elseif ($section === 'support') {
            DB::table($table)->update(['background_image' => 'existing-support.jpg']);
        } elseif ($section === 'content') {
            foreach ([2, 7] as $index) {
                $payload['sub_content_id'][$index] = DB::table('turism_sub_contents')
                    ->where('heading', $payload['heading'][$index])->value('id');
            }
        } elseif ($section === 'medical') {
            foreach ([2, 7] as $index) {
                $payload['medical'][$index]['content_id'] = DB::table('medical_trip_contents')
                    ->where('heading', $payload['medical'][$index]['heading'])->value('id');
            }
        } elseif ($section === 'tabs') {
            foreach ([2, 7] as $index) {
                $payload['tabs'][$index]['id'] = DB::table($table)
                    ->where('heading', $payload['tabs'][$index]['heading'])->value('id');
                $payload['tabs'][$index]['content'] = null;
            }
        }

        $this->post(route($route), $payload)->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseCount($table, $section === 'tabs' ? 2 : 1);

        if ($section === 'banner') {
            $this->assertDatabaseHas($table, ['id' => $recordId, 'image' => 'existing-banner.jpg']);
        } elseif ($section === 'support') {
            $this->assertDatabaseHas($table, ['id' => $recordId, 'background_image' => 'existing-support.jpg']);
        } elseif ($section === 'tabs') {
            $this->assertDatabaseHas($table, ['heading' => 'Care', 'content' => '']);
        } elseif ($section === 'content') {
            $this->assertDatabaseCount('turism_sub_contents', 2);
            $this->assertDatabaseHas('turism_sub_contents', ['heading' => 'Expertise', 'icon' => null, 'description' => null]);
        } elseif ($section === 'medical') {
            $this->assertDatabaseCount('medical_trip_contents', 2);
            $this->assertDatabaseHas('medical_trip_contents', ['heading' => 'Enquiry', 'description' => null]);
        }
    }

    #[DataProvider('sections')]
    public function test_titles_subtitles_and_each_heading_remain_required(
        string $section, array $payload, array $required, string $table, ?string $idField, string $activeTab
    ): void {
        foreach ($required as $field) {
            data_set($payload, $field, null);
        }
        $payload['pages_id'] = 20;

        $this->post(route('admin.medical-turism.' . $section . '.store'), $payload)
            ->assertSessionHasErrors($required);
        $this->assertDatabaseCount($table, 0);
    }

    public function test_medical_trip_saves_optional_content_and_clears_blank_text_rows(): void
    {
        $payload = [
            'pages_id' => 20, 'title' => 'Your journey', 'sub_title' => 'Better health',
            'medical' => [3 => [
                'heading' => 'Enquiry', 'icon' => '<svg></svg>', 'description' => 'Send your records',
                'texts' => [2 => ['text' => null], 5 => ['text' => 'Get specialist advice']],
            ]],
        ];
        $route = route('admin.medical-turism.medical.store');
        $this->post($route, $payload)->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseHas('medical_trip_contents', [
            'heading' => 'Enquiry', 'icon' => '<svg></svg>', 'description' => 'Send your records',
        ]);
        $this->assertDatabaseCount('medical_trip_sub_contents', 1);
        $this->assertDatabaseHas('medical_trip_sub_contents', ['text' => 'Get specialist advice']);

        $payload['medical_id'] = DB::table('medical_trips')->value('id');
        $payload['medical'][3]['content_id'] = DB::table('medical_trip_contents')->value('id');
        $payload['medical'][3]['description'] = null;
        $payload['medical'][3]['texts'] = [5 => [
            'sub_content_id' => DB::table('medical_trip_sub_contents')->value('id'), 'text' => null,
        ]];
        $this->post($route, $payload)->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseCount('medical_trip_sub_contents', 0);
        $this->assertDatabaseCount('medical_trip_contents', 1);
        $this->assertDatabaseHas('medical_trip_contents', ['heading' => 'Enquiry', 'description' => null]);
    }
}
