<?php

namespace Tests\Feature;

use App\Models\NewsletterSubscriber;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContentAccuracyTest extends TestCase
{
    use RefreshDatabase;

    private function translations(string $locale): array
    {
        return require base_path("lang/{$locale}/site.php");
    }

    private function strings(array $values): array
    {
        $flat = [];
        array_walk_recursive($values, function ($value) use (&$flat) {
            if (is_string($value)) {
                $flat[] = $value;
            }
        });

        return $flat;
    }

    public function test_known_misleading_statements_are_absent_from_all_copy(): void
    {
        $banned = [
            'work hands-on with the Zoho suite daily',
            'work daily across the Zoho suite',
            'unsubscribe anytime',
            'no spam',
            'إلغاء الاشتراك في أي وقت',
            'لا رسائل مزعجة',
            'نعمل يوميًا عبر منظومة Zoho',
            'نعمل مع تطبيقات Zoho بشكل يومي',
        ];

        foreach (['en', 'ar'] as $locale) {
            $copy = mb_strtolower(implode("\n", $this->strings($this->translations($locale))));

            foreach ($banned as $phrase) {
                $this->assertStringNotContainsString(
                    mb_strtolower($phrase),
                    $copy,
                    "Banned phrase '{$phrase}' is present in {$locale} copy."
                );
            }
        }
    }

    public function test_about_status_states_services_without_operational_frequency_claims(): void
    {
        $en = $this->translations('en')['about']['status'];
        $ar = $this->translations('ar')['about']['status'];

        $this->assertStringNotContainsStringIgnoringCase('daily', $en);
        $this->assertStringNotContainsString('يومي', $ar);
        $this->assertStringContainsString('do not claim any official Zoho partnership or reseller status', $en);
        $this->assertStringContainsString('لا ندعي أي شراكة رسمية أو صفة موزع معتمد من Zoho', $ar);
    }

    public function test_ecosystem_subtitle_makes_no_operational_frequency_claim(): void
    {
        foreach (['en', 'ar'] as $locale) {
            $subtitle = $this->translations($locale)['ecosystem']['subtitle'];
            $this->assertStringNotContainsStringIgnoringCase('daily', $subtitle);
            $this->assertStringNotContainsString('يومي', $subtitle);
        }
    }

    public function test_homepage_sections_do_not_repeat_the_same_headings(): void
    {
        foreach (['en', 'ar'] as $locale) {
            $t = $this->translations($locale);
            $trust = array_column($t['trust']['items'], 'title');
            $why = array_column($t['why']['points'], 'title');

            $this->assertSame([], array_values(array_intersect($trust, $why)), "{$locale} homepage repeats a heading across two sections.");
            $this->assertSame($trust, array_values(array_unique($trust)), "{$locale} trust items contain duplicate headings.");
        }
    }

    public function test_about_page_lists_the_six_service_families(): void
    {
        $keys = ['zoho', 'software', 'ai', 'mobile', 'data', 'it'];
        $en = $this->translations('en')['families'];
        $ar = $this->translations('ar')['families'];

        $this->assertSame(['Zoho & ERP Solutions', 'Software & Web Development', 'AI & Intelligent Automation', 'Mobile App Development', 'Data Analytics & BI', 'IT & Cloud Solutions'], array_map(fn ($key) => $en[$key], $keys));
        $this->assertSame(['حلول Zoho وERP', 'تطوير البرمجيات والويب', 'الذكاء الاصطناعي والأتمتة', 'تطوير تطبيقات الهاتف', 'تحليل البيانات وذكاء الأعمال', 'البنية التحتية والخدمات السحابية'], array_map(fn ($key) => $ar[$key], $keys));
    }

    public function test_about_metadata_retains_the_original_service_lines(): void
    {
        $en = $this->translations('en')['meta']['about_desc'];
        $ar = $this->translations('ar')['meta']['about_desc'];

        $this->assertStringContainsString('Zoho & ERP consulting', $en);
        $this->assertStringContainsString('software engineering', $en);
        $this->assertStringContainsString('IT services', $en);
        $this->assertStringContainsString('Zoho وERP', $ar);
        $this->assertStringContainsString('هندسة البرمجيات', $ar);
        $this->assertStringContainsString('تقنية المعلومات', $ar);
    }

    public function test_footer_describes_an_interest_list_without_promising_unsubscribe(): void
    {
        $en = $this->translations('en')['footer'];
        $ar = $this->translations('ar')['footer'];

        $this->assertStringContainsString('interest list', $en['newsletter_desc']);
        $this->assertStringContainsString('قائمة اهتماماتنا', $ar['newsletter_desc']);
        $this->assertStringNotContainsStringIgnoringCase('unsubscribe', $en['newsletter_desc'].$en['newsletter_title'].$en['newsletter_ok']);
        $this->assertStringNotContainsString('إلغاء الاشتراك', $ar['newsletter_desc'].$ar['newsletter_title'].$ar['newsletter_ok']);
    }

    public function test_interest_list_signup_preserves_existing_subscriber_records(): void
    {
        NewsletterSubscriber::create(['email' => 'lead@example.com', 'locale' => 'en']);

        $this->post('/en/newsletter', ['email' => 'lead@example.com'])->assertRedirect();

        $this->assertDatabaseCount('newsletter_subscribers', 1);
        $this->assertDatabaseHas('newsletter_subscribers', ['email' => 'lead@example.com', 'locale' => 'en']);
    }
}
