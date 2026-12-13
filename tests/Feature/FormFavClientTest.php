<?php

namespace Tests\Feature;

use App\Models\ApiMeeting;
use App\Services\FormFavClient;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class FormFavClientTest extends TestCase
{
    use RefreshDatabase;

    public function test_meetings_parsing_and_caching_with_fake_http(): void
    {
        config(['services.formfav.key' => 'test-key-not-real']);

        Http::fake([
            'api.formfav.com/v1/form/meetings*' => Http::response([
                'meetings' => [
                    ['track' => 'Cheltenham', 'races' => [1, 2, 3]],
                    ['venue_name' => 'Churchill Downs', 'races_count' => 10],
                    ['no_venue' => true],
                ],
            ], 200),
        ]);

        $client = app(FormFavClient::class);
        $result = $client->meetings('2026-12-11', 'gb', 'Europe/London');

        $this->assertTrue($result['ok']);
        $rows = $client->normalizeMeetings($result['data']);
        $this->assertCount(2, $rows);
        $this->assertSame('Cheltenham', $rows[0]['venue_name']);
        $this->assertSame(3, $rows[0]['races_count']);
        $this->assertSame('Churchill Downs', $rows[1]['venue_name']);

        // Second call is served from cache — no extra API request.
        $client->meetings('2026-12-11', 'gb', 'Europe/London');
        Http::assertSentCount(1);
        Http::assertSent(fn ($request) => $request->hasHeader('X-API-Key', 'test-key-not-real'));
    }

    public function test_client_without_key_fails_gracefully(): void
    {
        config(['services.formfav.key' => null]);
        Http::fake();

        $result = app(FormFavClient::class)->meetings('2026-12-11', 'gb', 'Europe/London');

        $this->assertFalse($result['ok']);
        Http::assertNothingSent();
    }

    public function test_sync_command_without_key_exits_gracefully_and_keeps_fixtures(): void
    {
        config(['services.formfav.key' => null]);
        $this->seed();

        $this->artisan('racing:sync-formfav')
            ->expectsOutputToContain('FORMFAV_API_KEY is not set')
            ->assertExitCode(0);

        $this->assertSame(0, ApiMeeting::count());
        $this->assertDatabaseCount('events', 8); // curated 2027 fixtures untouched
    }

    public function test_sync_command_stores_meetings_with_fake_http(): void
    {
        config(['services.formfav.key' => 'test-key-not-real']);

        Http::fake([
            'api.formfav.com/v1/form/meetings*' => Http::response([
                'meetings' => [['track' => 'Ascot', 'races' => [1, 2]]],
            ], 200),
        ]);

        $this->artisan('racing:sync-formfav', ['--date' => '2026-12-11', '--country' => 'gb'])
            ->assertExitCode(0);

        $this->assertDatabaseHas('api_meetings', [
            'source' => 'formfav',
            'country_code' => 'gb',
            'venue_name' => 'Ascot',
            'races_count' => 2,
        ]);
    }
}
