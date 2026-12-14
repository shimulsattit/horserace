<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_indexable_page_has_unique_title_meta_and_single_h1(): void
    {
        $this->seed();

        $urls = [
            '/', '/schedule', '/uk/schedule', '/us/schedule', '/events', '/guides',
            '/about', '/contact', '/privacy-policy', '/terms',
            '/affiliate-disclosure', '/editorial-policy',
        ];
        foreach (array_keys(config('seo.events')) as $slug) {
            $urls[] = '/events/'.$slug;
        }
        foreach (array_keys(config('seo.racecourses')) as $slug) {
            $urls[] = '/racecourses/'.$slug;
        }
        foreach (array_keys(config('seo.guides')) as $slug) {
            $urls[] = '/guides/'.$slug;
        }

        $titles = $metas = [];
        foreach ($urls as $url) {
            $html = $this->get($url)->assertStatus(200)->getContent();

            preg_match('/<title>(.*?)<\/title>/s', $html, $t);
            preg_match('/<meta name="description" content="(.*?)">/s', $html, $d);
            $this->assertNotEmpty($t[1] ?? null, "Missing title on {$url}");
            $this->assertNotEmpty($d[1] ?? null, "Missing meta description on {$url}");
            $this->assertSame(1, substr_count($html, '<h1'), "Expected one H1 on {$url}");
            $this->assertStringContainsString('rel="canonical"', $html, "Missing canonical on {$url}");
            // Blade treats @context as a directive even inside a PHP string;
            // the JSON-LD key must survive compilation intact.
            $this->assertMatchesRegularExpression('/"@context"\s*:\s*"https:\/\/schema\.org"/', $html, "Broken JSON-LD @context on {$url}");
            $this->assertStringNotContainsString('__contextArgs', $html, "Blade @context leak on {$url}");

            $titles[] = $t[1];
            $metas[] = $d[1];
        }

        $this->assertCount(count($urls), array_unique($titles), 'Duplicate SEO titles');
        $this->assertCount(count($urls), array_unique($metas), 'Duplicate meta descriptions');
    }

    public function test_seo_map_meets_title_meta_and_keyword_standard(): void
    {
        $keywords = [];
        foreach (config('seo') as $section => $items) {
            foreach ($items as $slug => $seo) {
                $title = mb_strlen($seo['title']);
                $meta = mb_strlen($seo['meta']);
                $this->assertGreaterThanOrEqual(50, $title, "Title too short: {$section}/{$slug} ({$title})");
                $this->assertLessThanOrEqual(60, $title, "Title too long: {$section}/{$slug} ({$title})");
                $this->assertGreaterThanOrEqual(140, $meta, "Meta too short: {$section}/{$slug} ({$meta})");
                $this->assertLessThanOrEqual(160, $meta, "Meta too long: {$section}/{$slug} ({$meta})");
                $keywords[] = mb_strtolower($seo['keyword']);
            }
        }
        $this->assertCount(count($keywords), array_unique($keywords), 'Duplicate focus keywords (cannibalization)');
    }

    public function test_seo_fix_command_updates_meeting_pattern_seo(): void
    {
        $this->seed();

        $course = \App\Models\Racecourse::create([
            'name' => 'Plumpton Racecourse', 'slug' => 'plumpton-test',
            'city' => 'Plumpton', 'country_code' => 'UK',
            'description' => 'Jump racing in East Sussex.',
        ]);
        $event = \App\Models\Event::create([
            'name' => 'Plumpton December Meeting',
            'slug' => 'plumpton-14-december-2026',
            'racecourse_id' => $course->id,
            'country_code' => 'UK',
            'timezone' => 'Europe/London',
            'starts_at' => '2026-12-14 12:30:00',
            'ends_at' => '2026-12-14 16:00:00',
            'description' => 'Seven jump races at Plumpton.',
            'status' => 'published',
            'seo_title' => 'Plumpton Races',
            'meta_description' => 'Short.',
            'focus_keyword' => 'plumpton',
        ]);

        $this->artisan('raceday:seo-fix')->assertExitCode(0);

        $event->refresh();
        $this->assertGreaterThanOrEqual(50, mb_strlen($event->seo_title));
        $this->assertLessThanOrEqual(60, mb_strlen($event->seo_title));
        $this->assertGreaterThanOrEqual(140, mb_strlen($event->meta_description));
        $this->assertLessThanOrEqual(160, mb_strlen($event->meta_description));
        $this->assertSame('plumpton races 14 december 2026', $event->focus_keyword);
        // Content untouched.
        $this->assertSame('Seven jump races at Plumpton.', $event->description);
    }

    public function test_event_posts_have_faq_schema_and_no_invented_times(): void
    {
        $this->seed();

        foreach (array_keys(config('seo.events')) as $slug) {
            $this->get('/events/'.$slug)
                ->assertStatus(200)
                ->assertSee('SportsEvent')
                ->assertSee('"organizer"')
                ->assertSee('"performer"')
                ->assertSee('"offers"')
                ->assertSee('FAQPage')
                ->assertSee('Frequently Asked Questions')
                ->assertSee('To be confirmed');
        }

        // Preakness 2027 is Sunday 23 May, not the traditional Saturday.
        $this->get('/events/preakness-stakes-2027')
            ->assertSee('Sunday 23 May 2027');
    }
}
