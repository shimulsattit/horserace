<?php

namespace Tests\Feature;

use Tests\TestCase;

class BrandAssetsTest extends TestCase
{
    public function test_logo_and_favicons_are_served_from_embedded_copies(): void
    {
        $this->get('/images/logo-mark.png')
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png');

        $this->get('/favicon.ico')
            ->assertOk()
            ->assertHeader('Content-Type', 'image/x-icon');

        $this->get('/favicon-32.png')
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png');

        $this->get('/apple-touch-icon.png')
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png');
    }

    public function test_versioned_extensionless_brand_urls_return_200(): void
    {
        // nginx/aaPanel static handling returned 404 for .png/.ico
        // routes; templates use these extensionless URLs instead.
        foreach (['/images/logo-v2', '/favicon-32-v2', '/apple-touch-icon-v2'] as $url) {
            $this->get($url)->assertOk()->assertHeader('Content-Type', 'image/png');
        }
        $this->get('/favicon-v2')->assertOk()->assertHeader('Content-Type', 'image/x-icon');
    }

    public function test_homepage_shows_logo_and_favicon_links(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('/images/logo-v2?v=2', false)
            ->assertSee('alt="RaceDay Journal logo"', false)
            ->assertSee('/favicon-32-v2?v=2', false)
            ->assertSee('/apple-touch-icon-v2?v=2', false);
    }
}
