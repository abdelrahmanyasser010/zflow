<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ResourcesTest extends TestCase
{
    use RefreshDatabase;

    public function test_english_resources_translations_are_available_at_the_expected_namespace(): void
    {
        $this->get('/en/resources')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Resources')
            ->where('t.resources.intro_label', 'Learning center')
            ->where('t.resources.title', 'Resources & Learning')
            ->where('t.resources.subtitle', 'Practical guides on ERP, automation, integrations and custom software — built from real implementation experience.')
            ->where('t.resources.no_videos_title', 'No videos yet')
            ->where('t.resources.follow_youtube', 'Follow @ZFlow.Solutions on YouTube')
            ->missing('t.meta.resources')
        );
    }

    public function test_arabic_resources_translations_are_available_at_the_expected_namespace(): void
    {
        $this->get('/ar/resources')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Resources')
            ->where('t.resources.intro_label', 'مركز التعلم')
            ->where('t.resources.title', 'الموارد والتعلم')
            ->where('t.resources.subtitle', 'أدلة عملية حول ERP، الأتمتة، التكاملات والبرمجيات المخصّصة — مبنية على خبرة تنفيذية حقيقية.')
            ->where('t.resources.no_videos_title', 'لا توجد فيديوهات بعد')
            ->where('t.resources.follow_youtube', 'تابع @ZFlow.Solutions على يوتيوب')
            ->missing('t.meta.resources')
        );
    }

    public function test_resources_page_contains_exactly_one_h1(): void
    {
        $source = file_get_contents(resource_path('js/Pages/Resources.vue'));

        $this->assertSame(1, substr_count($source, '<h1'));
        $this->assertStringContainsString('as="h2"', $source);
    }
}
