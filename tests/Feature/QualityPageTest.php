<?php

namespace Tests\Feature;

use App\Models\pages;
use App\Models\QualityBanner;
use App\Models\QualityFeature;
use App\Models\QualityFeatureSection;
use App\Models\QualityMissionItem;
use App\Models\QualityMissionSection;
use App\Models\QualityStatItem;
use App\Models\QualityStatSection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QualityPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_quality_page_renders_with_default_fallback_content(): void
    {
        $response = $this->get('/quality');

        $response->assertOk();
        $response->assertSee('Committed to quality in every patient journey');
        $response->assertSee('We focus on safer care, stronger systems, and better outcomes.');
    }

    public function test_quality_page_renders_saved_quality_content(): void
    {
        $page = pages::create([
            'title' => 'Quality Excellence',
            'slug' => 'quality',
        ]);

        QualityBanner::create([
            'pages_id' => $page->id,
            'badge_text' => 'Clinical Quality',
            'title' => 'Quality you can trust',
        ]);

        $missionSection = QualityMissionSection::create([
            'pages_id' => $page->id,
            'badge_text' => 'Choose the Best',
            'title' => 'Discover Our Centres of Clinical Excellence',
        ]);

        QualityMissionItem::create([
            'quality_mission_section_id' => $missionSection->id,
            'icon' => 'tji-innovative',
            'title' => 'Innovative Solutions',
            'description' => 'We stay ahead with practical improvements that support better care delivery.',
        ]);

        $featureSection = QualityFeatureSection::create([
            'pages_id' => $page->id,
            'title' => 'How we strengthen quality every day',
            'description' => 'We use practical systems that help teams deliver safer care.',
        ]);

        QualityFeature::create([
            'quality_feature_section_id' => $featureSection->id,
            'icon' => 'tji-award',
            'title' => 'Patient safety',
            'description' => 'Processes are reviewed continuously to reduce risk and improve outcomes.',
        ]);

        $statSection = QualityStatSection::create([
            'pages_id' => $page->id,
            'title' => 'Metrics that guide better care',
            'description' => 'We track meaningful indicators to keep quality visible.',
        ]);

        QualityStatItem::create([
            'quality_stat_section_id' => $statSection->id,
            'value' => '95%',
            'label' => 'Patient safety compliance',
        ]);

        $response = $this->get('/quality');

        $response->assertOk();
        $response->assertSee('Clinical Quality');
        $response->assertSee('Quality you can trust');
        $response->assertSee('Choose the Best');
        $response->assertSee('Innovative Solutions');
        $response->assertSee('We focus on safer care, stronger systems, and better outcomes.');
        $response->assertSee('Patient safety');
        $response->assertSee('Patient safety compliance');
        $response->assertSee('95', false);
    }
}
