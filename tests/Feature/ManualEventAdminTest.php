<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Racecourse;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ManualEventAdminTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Test Race Day 2027',
            'country_code' => 'UK',
            'new_racecourse_name' => 'Test Racecourse',
            'new_racecourse_city' => 'Test City',
            'timezone' => 'Europe/London',
            'starts_at' => '2027-06-15T14:00',
            'ends_at' => '2027-06-15T18:00',
            'description' => 'A manually uploaded test event.',
            'status' => 'published',
        ], $overrides);
    }

    public function test_guest_and_non_admin_cannot_access_manual_events(): void
    {
        $this->get('/admin/manual-events')->assertRedirect(route('admin.login'));

        $user = User::factory()->create(['is_admin' => false]);
        $this->actingAs($user)->get('/admin/manual-events')->assertForbidden();
    }

    public function test_admin_can_create_edit_and_delete_event(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post('/admin/manual-events', $this->payload())
            ->assertRedirect(route('admin.manual-events.index'));

        $event = Event::where('slug', 'test-race-day-2027')->firstOrFail();
        $this->assertSame('published', $event->status);
        $this->assertSame('Test Racecourse', $event->racecourse->name);
        // 14:00 Europe/London in June (BST) is 13:00 UTC.
        $this->assertSame('13:00', $event->starts_at->format('H:i'));

        $this->actingAs($admin)
            ->put('/admin/manual-events/'.$event->id, $this->payload([
                'name' => 'Test Race Day Updated',
                'slug' => 'test-race-day-2027',
                'racecourse_id' => $event->racecourse_id,
                'new_racecourse_name' => '',
                'status' => 'draft',
            ]))
            ->assertRedirect(route('admin.manual-events.index'));

        $this->assertSame('draft', $event->fresh()->status);

        $this->actingAs($admin)
            ->delete('/admin/manual-events/'.$event->id)
            ->assertRedirect(route('admin.manual-events.index'));

        $this->assertDatabaseMissing('events', ['id' => $event->id]);
    }

    public function test_draft_event_is_hidden_publicly_and_published_is_visible(): void
    {
        $course = Racecourse::create([
            'name' => 'Hidden Course', 'slug' => 'hidden-course', 'city' => 'York',
            'country_code' => 'UK', 'timezone' => 'Europe/London',
            'description' => 'Test course.',
        ]);
        $base = [
            'racecourse_id' => $course->id, 'country_code' => 'UK',
            'timezone' => 'Europe/London',
            'starts_at' => now()->addDays(30), 'ends_at' => now()->addDays(30)->addHours(4),
            'description' => 'Manual event.',
        ];
        Event::create($base + ['name' => 'Draft Secret Event', 'slug' => 'draft-secret-event', 'status' => 'draft']);
        Event::create($base + ['name' => 'Published Public Event', 'slug' => 'published-public-event', 'status' => 'published']);

        $this->get('/events/draft-secret-event')->assertNotFound();
        $this->get('/events/published-public-event')->assertOk()->assertSee('Published Public Event');
        $this->get('/schedule')->assertOk()
            ->assertSee('Published Public Event')
            ->assertDontSee('Draft Secret Event');
        $this->get('/sitemap.xml')->assertOk()
            ->assertSee('published-public-event')
            ->assertDontSee('draft-secret-event');
    }

    public function test_csv_import_creates_updates_and_reports_failures(): void
    {
        $admin = $this->admin();

        $csv = implode("\n", [
            'name,slug,country_code,racecourse,city,timezone,starts_at,ends_at,description,status,is_featured',
            'CSV Race Day,csv-race-day,US,CSV Park,CSV City,America/New_York,2027-07-01 13:00,2027-07-01 17:00,Imported event,published,1',
            'Bad Row,bad-row,XX,Nowhere,Nowhere,Europe/London,2027-07-01 13:00,,Bad country,published,0',
        ]);

        $file = UploadedFile::fake()->createWithContent('events.csv', $csv);

        $this->actingAs($admin)
            ->post('/admin/manual-events/import', ['csv_file' => $file])
            ->assertRedirect(route('admin.manual-events.index'))
            ->assertSessionHas('import_report', fn (array $report) => $report['created'] === 1
                && $report['failed'] === 1
                && $report['errors'] !== []);

        $this->assertDatabaseHas('events', ['slug' => 'csv-race-day', 'status' => 'published']);

        // Re-importing the same slug updates instead of duplicating.
        $csv2 = implode("\n", [
            'name,slug,country_code,racecourse,city,timezone,starts_at,description,status',
            'CSV Race Day Renamed,csv-race-day,US,CSV Park,CSV City,America/New_York,2027-07-02 13:00,Updated event,draft',
        ]);
        $file2 = UploadedFile::fake()->createWithContent('events.csv', $csv2);

        $this->actingAs($admin)
            ->post('/admin/manual-events/import', ['csv_file' => $file2])
            ->assertSessionHas('import_report', fn (array $report) => $report['updated'] === 1 && $report['created'] === 0);

        $this->assertSame(1, Event::where('slug', 'csv-race-day')->count());
        $this->assertSame('draft', Event::where('slug', 'csv-race-day')->value('status'));
    }

    public function test_csv_template_downloads(): void
    {
        $this->actingAs($this->admin())
            ->get('/admin/manual-events/template')
            ->assertOk()
            ->assertSee('name,slug,country_code', false);
    }
}
