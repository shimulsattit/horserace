<?php

namespace Tests\Feature;

use App\Http\Controllers\AdminSettingsController;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactEmailTest extends TestCase
{
    use RefreshDatabase;

    public function test_default_contact_email_shows_everywhere(): void
    {
        config(['adsense.contact_email' => null]);

        foreach (['/contact', '/about', '/privacy-policy', '/terms', '/affiliate-disclosure', '/editorial-policy'] as $page) {
            $this->get($page)->assertOk()
                ->assertSee('mailto:hello@racedayjournal.com', false)
                ->assertSee('hello@racedayjournal.com');
        }
        // Footer carries it too.
        $this->get('/')->assertOk()->assertSee('mailto:hello@racedayjournal.com', false);
    }

    public function test_env_contact_email_is_fallback(): void
    {
        config(['adsense.contact_email' => 'team@example.org']);

        $this->assertSame('team@example.org', AdminSettingsController::contactEmail());
        $this->get('/contact')->assertOk()->assertSee('mailto:team@example.org', false);
    }

    public function test_admin_setting_wins_over_env_and_default(): void
    {
        config(['adsense.contact_email' => 'team@example.org']);
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->put(route('admin.settings.update'), [
            'hero_heading' => 'UK & US Horse Racing Schedule, Events and Race Guides',
            'contact_email' => 'support@racedayjournal.com',
        ])->assertRedirect(route('admin.settings.edit'));

        $this->assertSame('support@racedayjournal.com', Setting::get('contact_email'));
        $this->get('/contact')->assertOk()
            ->assertSee('mailto:support@racedayjournal.com', false)
            ->assertDontSee('mailto:hello@racedayjournal.com', false);
    }

    public function test_invalid_contact_email_is_rejected(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->put(route('admin.settings.update'), [
            'hero_heading' => 'UK & US Horse Racing Schedule, Events and Race Guides',
            'contact_email' => 'not-an-email',
        ])->assertSessionHasErrors('contact_email');
    }
}
