<?php

namespace App\Console\Commands;

use App\Models\ApiMeeting;
use App\Models\Setting;
use App\Services\FormFavClient;
use Carbon\Carbon;
use Illuminate\Console\Command;

/**
 * Sync meetings from the FormFav FREE API into api_meetings.
 *
 * Demo/testing only: the FormFav free tier is personal, non-commercial use.
 * Without FORMFAV_API_KEY this command exits gracefully and the seeded
 * curated fixture data is left completely untouched.
 */
class SyncFormFav extends Command
{
    protected $signature = 'racing:sync-formfav
        {--date= : Meeting date YYYY-MM-DD (default: today in each country timezone)}
        {--country=gb,us : Comma-separated FormFav country codes}';

    protected $description = 'Sync GB/US race meetings from the FormFav free API (demo/testing only)';

    /** FormFav country code => timezone used to scope the meeting date. */
    protected array $timezones = [
        'gb' => 'Europe/London',
        'us' => 'America/New_York',
    ];

    public function handle(FormFavClient $client): int
    {
        if (! $client->configured()) {
            $this->warn('FORMFAV_API_KEY is not set — skipping FormFav sync.');
            $this->line('The site keeps showing the curated fixtures. To try the free API,');
            $this->line('get a free key at https://formfav.com (no credit card), then set');
            $this->line('FORMFAV_API_KEY and RACING_DATA_SOURCE=formfav in your .env file.');

            return self::SUCCESS;
        }

        $countries = array_filter(array_map(
            fn ($c) => strtolower(trim($c)),
            explode(',', (string) $this->option('country'))
        ));

        $totalSynced = 0;
        $failures = [];

        foreach ($countries as $country) {
            $timezone = $this->timezones[$country] ?? 'UTC';
            $date = $this->option('date') ?: Carbon::now($timezone)->toDateString();

            $this->info("Fetching {$country} meetings for {$date} ({$timezone})…");
            $result = $client->meetings($date, $country, $timezone);

            if (! $result['ok']) {
                $failures[] = "{$country}: {$result['error']}";
                $this->error("  {$country} failed: {$result['error']} Existing data left untouched.");
                continue;
            }

            $rows = $client->normalizeMeetings($result['data'], $country);
            foreach ($rows as $row) {
                ApiMeeting::updateOrCreate(
                    [
                        'source' => 'formfav',
                        'country_code' => $country,
                        'meeting_date' => $date,
                        'venue_name' => $row['venue_name'],
                    ],
                    [
                        'timezone' => $timezone,
                        'venue_slug' => $row['venue_slug'],
                        'races_count' => $row['races_count'],
                        'raw_payload' => $row['raw_payload'],
                        'synced_at' => now(),
                    ]
                );
            }

            $totalSynced += count($rows);
            $this->line("  {$country}: stored ".count($rows).' meeting(s).');
        }

        Setting::set('formfav_last_sync_at', now()->toDateTimeString());
        Setting::set('formfav_last_sync_status', $failures
            ? 'Partial/failed: '.implode('; ', $failures)
            : "OK — {$totalSynced} meeting(s) synced");

        if ($failures && $totalSynced === 0) {
            $this->warn('Sync finished with errors; existing data is unchanged.');

            return self::FAILURE;
        }

        $this->info("Done. {$totalSynced} meeting(s) synced from FormFav (free tier, demo/testing only).");

        return self::SUCCESS;
    }
}
