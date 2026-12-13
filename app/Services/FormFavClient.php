<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * FormFav free-tier horse racing API client (demo/testing only).
 *
 * Free tier: 1,000 requests/day, no credit card. Meetings, venues and runner
 * form (horse, jockey, trainer, weight, form string, career stats).
 *
 * LICENCE: FormFav Free/Pro/Premium plans are personal, non-commercial use
 * only. Commercial display/republishing needs an Enterprise licence, so this
 * integration must not power a public affiliate/AdSense launch as-is.
 *
 * All responses are cached server-side so visitors never trigger raw API
 * calls repeatedly, and every failure is handled gracefully (the site keeps
 * showing curated fixtures only).
 */
class FormFavClient
{
    public function configured(): bool
    {
        return filled(config('services.formfav.key'));
    }

    public function dataSource(): string
    {
        return (string) config('services.racing.data_source', 'sample');
    }

    /**
     * Race meetings for one date/country.
     * GET /form/meetings?date=YYYY-MM-DD&country=gb&timezone=Europe/London
     *
     * @return array{ok: bool, data: array, error: ?string}
     */
    public function meetings(string $date, string $country, string $timezone): array
    {
        return $this->get('/form/meetings', [
            'date' => $date,
            'country' => strtolower($country),
            'timezone' => $timezone,
            'race_code' => 'gallops',
        ]);
    }

    /**
     * Full race form for one race.
     * GET /form?date=...&track=...&race=1&race_code=gallops&country=gb&timezone=...
     *
     * @return array{ok: bool, data: array, error: ?string}
     */
    public function raceForm(string $date, string $track, int $race, string $country, string $timezone): array
    {
        return $this->get('/form', [
            'date' => $date,
            'track' => $track,
            'race' => $race,
            'race_code' => 'gallops',
            'country' => strtolower($country),
            'timezone' => $timezone,
        ]);
    }

    /**
     * Venue/track lookup.
     * GET /form/venues?country=gb
     *
     * @return array{ok: bool, data: array, error: ?string}
     */
    public function venues(string $country): array
    {
        return $this->get('/form/venues', ['country' => strtolower($country)]);
    }

    /**
     * Normalise a meetings payload into rows for the api_meetings table.
     * Defensive: the API may wrap lists in meetings/data/results keys and
     * venue naming varies (track/venue/course/name).
     *
     * @return array<int, array{venue_name: string, venue_slug: ?string, races_count: int, raw_payload: array}>
     */
    public function normalizeMeetings(array $payload, ?string $country = null): array
    {
        $meetings = $payload['meetings'] ?? $payload['data'] ?? $payload['results'] ?? $payload;

        if (! is_array($meetings)) {
            return [];
        }

        // Single meeting object instead of a list.
        if (isset($meetings['track']) || isset($meetings['venue']) || isset($meetings['name'])) {
            $meetings = [$meetings];
        }

        $rows = [];
        foreach ($meetings as $meeting) {
            if (! is_array($meeting)) {
                continue;
            }

            // Verified 2026-12-12: /form/meetings returns all countries
            // and appears to ignore the country parameter, so filter here.
            if ($country !== null && isset($meeting['country'])
                && strtolower((string) $meeting['country']) !== strtolower($country)) {
                continue;
            }

            $venue = $meeting['track_name'] ?? $meeting['venue_name'] ?? $meeting['track']
                ?? $meeting['venue'] ?? $meeting['course'] ?? $meeting['name'] ?? null;

            if (is_array($venue)) {
                $venue = $venue['name'] ?? $venue['slug'] ?? null;
            }

            if (! filled($venue)) {
                continue;
            }

            $races = $meeting['races'] ?? $meeting['race_numbers'] ?? [];

            $rows[] = [
                'venue_name' => (string) $venue,
                'venue_slug' => isset($meeting['track_slug']) ? (string) $meeting['track_slug']
                    : (isset($meeting['slug']) ? (string) $meeting['slug'] : Str::slug((string) $venue)),
                'races_count' => is_array($races) ? count($races) : (int) ($meeting['races_count'] ?? 0),
                'raw_payload' => $meeting,
            ];
        }

        return $rows;
    }

    /**
     * Cached GET with graceful failure. Never throws to callers.
     *
     * @return array{ok: bool, data: array, error: ?string}
     */
    protected function get(string $path, array $query): array
    {
        if (! $this->configured()) {
            return ['ok' => false, 'data' => [], 'error' => 'FORMFAV_API_KEY is not configured.'];
        }

        $cacheKey = 'formfav:'.md5($path.'?'.http_build_query($query));
        $ttl = (int) config('services.formfav.cache_ttl', 3600);

        $cached = Cache::get($cacheKey);
        if (is_array($cached)) {
            return ['ok' => true, 'data' => $cached, 'error' => null];
        }

        try {
            $response = Http::baseUrl(rtrim((string) config('services.formfav.base_url'), '/'))
                ->withHeaders(['X-API-Key' => config('services.formfav.key')])
                ->acceptJson()
                ->timeout((int) config('services.formfav.timeout', 15))
                ->get($path, $query);
        } catch (ConnectionException $e) {
            Log::warning('FormFav API connection failed', ['path' => $path, 'error' => $e->getMessage()]);

            return ['ok' => false, 'data' => [], 'error' => 'Could not connect to FormFav API.'];
        }

        if (! $response->successful()) {
            Log::warning('FormFav API error response', ['path' => $path, 'status' => $response->status()]);

            return ['ok' => false, 'data' => [], 'error' => "FormFav API returned HTTP {$response->status()}."];
        }

        $data = $response->json();
        if (! is_array($data)) {
            return ['ok' => false, 'data' => [], 'error' => 'FormFav API returned an unexpected response.'];
        }

        Cache::put($cacheKey, $data, $ttl);

        return ['ok' => true, 'data' => $data, 'error' => null];
    }
}
