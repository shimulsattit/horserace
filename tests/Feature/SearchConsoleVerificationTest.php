<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchConsoleVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_no_verification_meta_tag_when_no_code_is_set(): void
    {
        config(['seo.google_site_verification' => null]);

        $this->get('/')->assertStatus(200)
            ->assertDontSee('google-site-verification', false);
    }

    public function test_env_code_renders_verification_meta_tag(): void
    {
        config(['seo.google_site_verification' => 'envCode_123-abc']);

        $this->get('/')->assertStatus(200)
            ->assertSee('<meta name="google-site-verification" content="envCode_123-abc">', false);
    }

    public function test_admin_setting_wins_over_env_and_full_meta_tag_is_parsed(): void
    {
        config(['seo.google_site_verification' => 'envCode_123']);
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->put(route('admin.settings.update'), [
            'hero_heading' => 'UK & US Horse Racing Schedule, Events and Race Guides',
            'google_site_verification' => '<meta name="google-site-verification" content="adminCode_456-xyz" />',
        ])->assertRedirect(route('admin.settings.edit'));

        $this->assertSame('adminCode_456-xyz', Setting::get('google_site_verification'));

        $this->get('/')->assertStatus(200)
            ->assertSee('<meta name="google-site-verification" content="adminCode_456-xyz">', false)
            ->assertDontSee('envCode_123', false);
    }

    public function test_invalid_verification_code_is_rejected(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->put(route('admin.settings.update'), [
            'hero_heading' => 'Heading',
            'google_site_verification' => 'not a valid code!',
        ])->assertSessionHasErrors('google_site_verification');

        $this->assertNull(Setting::get('google_site_verification'));
    }

    public function test_sitemap_and_robots_are_search_console_ready(): void
    {
        $this->seed();

        $sitemap = $this->get('/sitemap.xml')->assertStatus(200)->getContent();
        $this->assertStringContainsString('<urlset', $sitemap);
        $this->assertStringContainsString(url('/events/cheltenham-festival-2027'), $sitemap);
        $this->assertStringNotContainsString('/admin', $sitemap);

        $robots = $this->get('/robots.txt')->assertStatus(200)->getContent();
        $this->assertStringContainsString('Disallow: /admin', $robots);
        $this->assertStringContainsString('Sitemap: '.url('/sitemap.xml'), $robots);
    }
}
