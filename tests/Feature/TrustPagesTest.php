<?php

namespace Tests\Feature;

use Tests\TestCase;

class TrustPagesTest extends TestCase
{
    public function test_trust_pages_render_with_updated_date_and_sidebar(): void
    {
        foreach (['about', 'contact', 'privacy-policy', 'terms', 'affiliate-disclosure', 'editorial-policy'] as $page) {
            $this->get('/'.$page)
                ->assertOk()
                ->assertSee('Last updated:')
                ->assertSee('About &amp; Policies', false)
                ->assertSee('All rights reserved');
        }
    }

    public function test_privacy_policy_covers_adsense_and_rights(): void
    {
        $this->get('/privacy-policy')
            ->assertSee('DoubleClick')
            ->assertSee('adssettings.google.com')
            ->assertSee('UK GDPR')
            ->assertSee('CCPA');
    }

    public function test_contact_page_shows_contact_email(): void
    {
        // Admin setting, then .env CONTACT_EMAIL, then hello@racedayjournal.com.
        $this->get('/contact')->assertOk()
            ->assertSee('mailto:', false)
            ->assertSee('@racedayjournal.com');
    }
}
