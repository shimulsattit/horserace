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

            $titles[] = $t[1];
            $metas[] = $d[1];
        }

        $this->assertCount(count($urls), array_unique($titles), 'Duplicate SEO titles');
        $this->assertCount(count($urls), array_unique($metas), 'Duplicate meta descriptions');
    }

    public function test_event_posts_have_faq_schema_and_no_invented_times(): void
    {
        $this->seed();

        foreach (array_keys(config('seo.events')) as $slug) {
            $this->get('/events/'.$slug)
                ->assertStatus(200)
                ->assertSee('SportsEvent')
                ->assertSee('FAQPage')
                ->assertSee('Frequently Asked Questions')
                ->assertSee('To be confirmed');
        }

        // Preakness 2027 is Sunday 23 May, not the traditional Saturday.
        $this->get('/events/preakness-stakes-2027')
            ->assertSee('Sunday 23 May 2027');
    }
}
