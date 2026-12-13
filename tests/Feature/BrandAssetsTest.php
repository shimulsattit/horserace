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

    public function test_homepage_shows_logo_and_favicon_links(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('/images/logo-mark.png', false)
            ->assertSee('alt="RaceDay Journal logo"', false)
            ->assertSee('/favicon-32.png', false)
            ->assertSee('/apple-touch-icon.png', false);
    }
}
