<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Racecourse;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WatchPageTest extends TestCase
{
    use RefreshDatabase;

    private function makeEvent(array $overrides = []): Event
    {
        $course = Racecourse::create([
            'name' => 'Watch Test Racecourse', 'slug' => 'watch-test-course',
            'city' => 'Testville', 'country_code' => 'UK',
            'timezone' => 'Europe/London', 'description' => 'Test course.',
        ]);
        $start = Carbon::now('Europe/London')->addHours(6);

        return Event::create(array_merge([
            'racecourse_id' => $course->id, 'country_code' => 'UK',
            'timezone' => 'Europe/London', 'name' => 'Watch Test Meeting',
            'slug' => 'watch-test-meeting',
            'starts_at' => $start->copy()->utc(),
            'ends_at' => $start->copy()->addHours(4)->utc(),
            'description' => 'Test meeting.', 'status' => 'published',
            'official_url' => 'https://example-racecourse.test/watch',
        ], $overrides));
    }

    public function test_watch_page_is_noindex_with_canonical_to_event_and_play_opens_signup_modal(): void
    {
        $event = $this->makeEvent(['affiliate_url' => 'https://partner.example.test/signup']);

        $this->get('/events/watch-test-meeting/watch')->assertOk()
            ->assertSee('noindex, follow')
            ->assertSee('rel="canonical" href="'.url('/events/watch-test-meeting').'"', false)
            ->assertSee('How to Watch Watch Test Meeting')
            ->assertSee('id="watch-play"', false)
            ->assertSee('aria-haspopup="dialog"', false)
            ->assertSee('id="watch-modal"', false)
            ->assertSee('role="dialog"', false)
            ->assertSee('data-watch-close', false)
            ->assertSee('RaceDay Journal does not stream races itself')
            ->assertSee('Sign Up / Watch Now')
            ->assertSee('https://partner.example.test/signup')
            ->assertSee('rel="sponsored nofollow noopener"', false)
            ->assertSee('Affiliate disclosure')
            // Branded placeholders when no banners are configured.
            ->assertSee('Race-Day Tickets')
            ->assertSee('Hotels &amp; Travel', false)
            // Honest page: no fake free-stream claim.
            ->assertDontSee('Free to Watch');
    }

    public function test_watch_page_without_affiliate_link_uses_official_page(): void
    {
        $this->makeEvent();

        $this->get('/events/watch-test-meeting/watch')->assertOk()
            ->assertSee('Official How to Watch')
            ->assertSee('https://example-racecourse.test/watch')
            ->assertDontSee('Sign Up / Watch Now');
    }

    public function test_admin_banners_replace_placeholders(): void
    {
        $this->makeEvent();
        Setting::set('watch_banner_left_image_url', 'https://cdn.example.test/left.png');
        Setting::set('watch_banner_left_link', 'https://partner.example.test/left');
        Setting::set('watch_banner_left_alt', 'Left partner banner');

        $this->get('/events/watch-test-meeting/watch')->assertOk()
            ->assertSee('https://cdn.example.test/left.png')
            ->assertSee('Left partner banner')
            ->assertDontSee('Race-Day Tickets')
            ->assertSee('Hotels &amp; Travel', false);
    }

    public function test_draft_event_watch_page_is_404_and_cards_link_to_watch_page(): void
    {
        $this->makeEvent(['status' => 'draft']);
        $this->get('/events/watch-test-meeting/watch')->assertNotFound();

        Event::where('slug', 'watch-test-meeting')->update(['status' => 'published']);
        $this->get('/schedule')->assertOk()
            ->assertSee(url('/events/watch-test-meeting/watch'));
        $this->get('/events/watch-test-meeting')->assertOk()
            ->assertSee(url('/events/watch-test-meeting/watch'));
    }
}
