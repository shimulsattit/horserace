<?php

namespace Tests\Feature;

use App\Models\ApiMeeting;
use App\Models\Event;
use App\Models\Racecourse;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicMeetingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_show_real_meetings_not_demo_events(): void
    {
        $this->seed(); // curated 2027 fixtures exist in the database

        ApiMeeting::create([
            'source' => 'formfav',
            'country_code' => 'gb',
            'timezone' => 'Europe/London',
            'meeting_date' => now()->toDateString(),
            'venue_name' => 'Carlisle',
            'venue_slug' => 'carlisle',
            'races_count' => 1,
            'raw_payload' => ['races' => [[
                'raceNumber' => 1,
                'raceName' => 'Test Novices Hurdle',
                'distance' => '3420m',
                'startTime' => now()->addHours(3)->toIso8601String(),
            ]]],
            'synced_at' => now(),
        ]);

        foreach (['/', '/schedule', '/uk/schedule', '/events'] as $path) {
            $this->get($path)
                ->assertStatus(200)
                ->assertSee('Carlisle')
                ->assertDontSee('Demo data — sample events');
        }

        // Watch Live appears within 24h of the first race.
        $this->get('/schedule')->assertSee('Watch Live');

        // Curated real fixture pages are in the sitemap.
        $this->get('/sitemap.xml')->assertStatus(200)
            ->assertSee('/events/cheltenham-festival-2027')
            ->assertSee('/events/preakness-stakes-2027');
    }

    public function test_todays_manual_meeting_replaces_no_meetings_fallback_copy(): void
    {
        $this->seed(); // 2027 major fixtures exist as the fallback

        // Without a meeting in the next 7 days the fallback copy is honest.
        $this->get('/')->assertOk()
            ->assertSee('No meetings are listed for today yet');

        $course = Racecourse::create([
            'name' => 'Lingfield Park Racecourse', 'slug' => 'lingfield-park',
            'city' => 'Lingfield', 'country_code' => 'UK',
            'timezone' => 'Europe/London', 'description' => 'All-weather course.',
        ]);
        // Under way now, so it is unambiguously "today" at the racecourse
        // whatever the local clock says when the test runs.
        $startLocal = Carbon::now('Europe/London')->subHour();
        Event::create([
            'racecourse_id' => $course->id, 'country_code' => 'UK',
            'timezone' => 'Europe/London',
            'name' => 'Lingfield Park December Meeting',
            'slug' => 'lingfield-park-today',
            'starts_at' => $startLocal->copy()->utc(),
            'ends_at' => $startLocal->copy()->addHours(4)->utc(),
            'description' => 'Nine all-weather races.',
            'status' => 'published',
        ]);

        $this->get('/')->assertOk()
            ->assertSee("Today's meetings and what's coming next")
            ->assertSee('Lingfield Park December Meeting')
            ->assertDontSee('No meetings are listed for today yet');
    }

    public function test_curated_fixtures_have_no_fictional_runners_or_sample_text(): void
    {
        $this->seed();

        $this->assertDatabaseCount('events', 8);
        $this->assertDatabaseCount('runners', 0);

        // Preakness 2027 moved to Sunday 23 May; date shown, no fake time.
        $this->get('/events/preakness-stakes-2027')->assertStatus(200)
            ->assertSee('Sun, May 23, 2027')
            ->assertSee('To be confirmed')
            ->assertDontSee('sample data')
            ->assertDontSee('Sample Star');

        $this->get('/guides/triple-crown-guide')->assertStatus(200)
            ->assertSee('Sunday 23 May');
    }
}
