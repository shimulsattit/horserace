<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Racecourse;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScheduleDateFilterTest extends TestCase
{
    use RefreshDatabase;

    private function makeEvent(string $name, string $slug, string $country, string $tz, Carbon $startLocal, int $hours = 4): Event
    {
        $course = Racecourse::create([
            'name' => $name.' Racecourse', 'slug' => $slug.'-course',
            'city' => 'Testville', 'country_code' => $country,
            'timezone' => $tz, 'description' => 'Test course.',
        ]);

        return Event::create([
            'racecourse_id' => $course->id, 'country_code' => $country,
            'timezone' => $tz, 'name' => $name, 'slug' => $slug,
            'starts_at' => $startLocal->copy()->utc(),
            'ends_at' => $startLocal->copy()->addHours($hours)->utc(),
            'description' => 'Test meeting.', 'status' => 'published',
        ]);
    }

    public function test_date_filter_shows_only_that_local_date_and_is_noindex(): void
    {
        // US evening meeting: 20:00 New York is already the next day in UTC.
        $start = Carbon::now('America/New_York')->addDays(3)->setTime(20, 0);
        $this->makeEvent('Evening Test Meeting', 'evening-test', 'US', 'America/New_York', $start);
        $this->makeEvent('Other Day Meeting', 'other-day', 'UK', 'Europe/London',
            Carbon::now('Europe/London')->addDays(5)->setTime(13, 0));

        $date = $start->toDateString();

        $this->get('/schedule?date='.$date)->assertOk()
            ->assertSee('Evening Test Meeting')
            ->assertDontSee('Other Day Meeting')
            ->assertSee('noindex, follow')
            ->assertSee('rel="canonical" href="'.url('/schedule').'"', false);

        // The UTC date (next day) must not claim the meeting.
        $this->get('/schedule?date='.$start->copy()->utc()->toDateString())
            ->assertOk()->assertDontSee('Evening Test Meeting');

        // Country schedule keeps the filter.
        $this->get('/us/schedule?date='.$date)->assertOk()->assertSee('Evening Test Meeting');
        $this->get('/uk/schedule?date='.$date)->assertOk()->assertDontSee('Evening Test Meeting');
    }

    public function test_empty_date_shows_empty_state_with_nearest_dates(): void
    {
        $start = Carbon::now('Europe/London')->addDays(4)->setTime(13, 0);
        $this->makeEvent('Nearest Test Meeting', 'nearest-test', 'UK', 'Europe/London', $start);

        $empty = Carbon::now('Europe/London')->addDays(2)->toDateString();

        $this->get('/uk/schedule?date='.$empty)->assertOk()
            ->assertSee('No racing listed for')
            ->assertSee('/uk/schedule?date='.$start->toDateString(), false);
    }

    public function test_homepage_date_filter_shows_only_that_date_and_is_noindex(): void
    {
        $start = Carbon::now('America/New_York')->addDays(3)->setTime(20, 0);
        $this->makeEvent('Homepage Evening Meeting', 'home-evening', 'US', 'America/New_York', $start);
        $this->makeEvent('Homepage Other Meeting', 'home-other', 'UK', 'Europe/London',
            Carbon::now('Europe/London')->addDays(5)->setTime(13, 0));

        $date = $start->toDateString();

        $this->get('/?date='.$date)->assertOk()
            ->assertSee('Homepage Evening Meeting')
            ->assertDontSee('Homepage Other Meeting')
            ->assertSee('noindex, follow')
            ->assertSee('rel="canonical" href="'.url('/').'"', false)
            ->assertSee('Today &amp; Upcoming Races', false);

        // Plain homepage keeps the filter UI and stays indexable.
        $this->get('/')->assertOk()
            ->assertSee('All upcoming')->assertSee('Today')->assertSee('Tomorrow')
            ->assertSee('type="date"', false)
            ->assertDontSee('noindex');
    }

    public function test_homepage_empty_date_shows_empty_state_with_nearest_dates(): void
    {
        $start = Carbon::now('Europe/London')->addDays(4)->setTime(13, 0);
        $this->makeEvent('Homepage Nearest Meeting', 'home-nearest', 'UK', 'Europe/London', $start);

        $empty = Carbon::now('Europe/London')->addDays(2)->toDateString();

        $this->get('/?date='.$empty)->assertOk()
            ->assertSee('No racing listed for')
            ->assertSee('/?date='.$start->toDateString(), false);
    }

    public function test_schedule_shows_date_buttons_picker_and_invalid_date_is_ignored(): void
    {
        $this->get('/schedule')->assertOk()
            ->assertSee('Today')->assertSee('Tomorrow')
            ->assertSee('type="date"', false)
            ->assertDontSee('noindex');

        $this->get('/schedule?date=not-a-date')->assertOk()
            ->assertSee('All upcoming')
            ->assertDontSee('No racing listed for');
    }
}
