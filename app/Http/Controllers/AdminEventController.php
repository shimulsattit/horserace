<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesThumbnailUpload;
use App\Models\Event;
use App\Models\Racecourse;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Manual event schedule management (no API).
 *
 * Protected by the `auth` + `admin` middleware in routes/web.php.
 * Non-betting site: ticket, travel and legal how-to-watch links only —
 * never betting, tips or odds links.
 */
class AdminEventController extends Controller
{
    use HandlesThumbnailUpload;

    /** CSV columns accepted by the importer, in template order. */
    public const CSV_COLUMNS = [
        'name', 'slug', 'country_code', 'racecourse', 'city', 'timezone',
        'starts_at', 'ends_at', 'description', 'guide_body', 'official_url',
        'ticket_url', 'affiliate_url', 'seo_title', 'meta_description',
        'focus_keyword', 'status', 'is_featured', 'image_url', 'image_alt',
    ];

    public function index(Request $request): View
    {
        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'status' => (string) $request->query('status', ''),
            'country' => (string) $request->query('country', ''),
        ];

        $events = Event::with('racecourse')
            ->when($filters['q'] !== '', fn ($query) => $query->where(
                fn ($sub) => $sub->where('name', 'like', '%'.$filters['q'].'%')
                    ->orWhere('slug', 'like', '%'.$filters['q'].'%')
            ))
            ->when(in_array($filters['status'], ['draft', 'published'], true),
                fn ($query) => $query->where('status', $filters['status']))
            ->when(in_array($filters['country'], ['UK', 'US'], true),
                fn ($query) => $query->where('country_code', $filters['country']))
            ->orderBy('starts_at')
            ->get();

        return view('admin.events.index', [
            'events' => $events,
            'filters' => $filters,
            'totalEvents' => Event::count(),
            'csvColumns' => self::CSV_COLUMNS,
            'importReport' => session('import_report'),
        ]);
    }

    public function create(): View
    {
        return view('admin.events.create', [
            'event' => new Event(['status' => 'draft', 'country_code' => 'UK']),
            'racecourses' => Racecourse::orderBy('name')->get(),
            'timezones' => $this->timezoneOptions(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $event = Event::create($this->validatedEventData($request));
        $this->applyThumbnail($request, $event, 'thumbnails/events');

        return redirect()->route('admin.manual-events.index')
            ->with('status', "Event \"{$event->name}\" created ({$event->status}).");
    }

    public function edit(Event $event): View
    {
        return view('admin.events.edit', [
            'event' => $event,
            'racecourses' => Racecourse::orderBy('name')->get(),
            'timezones' => $this->timezoneOptions(),
        ]);
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        $event->update($this->validatedEventData($request, $event));
        $this->applyThumbnail($request, $event, 'thumbnails/events');

        return redirect()->route('admin.manual-events.index')
            ->with('status', "Event \"{$event->name}\" updated ({$event->status}).");
    }

    public function destroy(Event $event): RedirectResponse
    {
        $name = $event->name;
        $this->deleteUploadedThumbnail($event);
        $event->delete();

        return redirect()->route('admin.manual-events.index')
            ->with('status', "Event \"{$name}\" deleted.");
    }

    /** Downloadable CSV template with one example row. */
    public function template(): Response
    {
        $rows = [
            self::CSV_COLUMNS,
            [
                'Example Race Day 2027', 'example-race-day-2027', 'UK',
                'Example Racecourse', 'Example City', 'Europe/London',
                '2027-06-15 14:00', '2027-06-15 18:00',
                'Short description shown on cards and in search results.',
                'Longer visitor guide text. Plain text only.',
                'https://example.com/official', '', '',
                'Example Race Day 2027 Guide | RaceDay Journal',
                'Example Race Day 2027 schedule, tickets, travel and how to watch.',
                'example race day 2027', 'draft', '0', '', 'Example race day thumbnail',
            ],
        ];

        $csv = collect($rows)
            ->map(fn (array $row) => collect($row)
                ->map(fn ($value) => '"'.str_replace('"', '""', (string) $value).'"')
                ->implode(','))
            ->implode("\n")."\n";

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="raceday-events-template.csv"',
        ]);
    }

    /**
     * Import events from CSV. Rows are upserted by slug: an existing
     * slug updates that event, a new slug creates one.
     */
    public function import(Request $request): RedirectResponse
    {
        $request->validate([
            'csv_file' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
        ]);

        $handle = fopen($request->file('csv_file')->getRealPath(), 'r');
        $header = $handle ? fgetcsv($handle) : false;

        if ($header === false) {
            return back()->withErrors(['csv_file' => 'The CSV file is empty or unreadable.']);
        }

        $header = array_map(fn ($column) => Str::slug(trim((string) $column), '_'), $header);
        $missing = array_diff(['name', 'country_code', 'racecourse', 'starts_at'], $header);
        if ($missing !== []) {
            fclose($handle);

            return back()->withErrors([
                'csv_file' => 'Missing required column(s): '.implode(', ', $missing).'. Download the template for the correct format.',
            ]);
        }

        $report = ['created' => 0, 'updated' => 0, 'failed' => 0, 'errors' => []];
        $line = 1;

        while (($row = fgetcsv($handle)) !== false) {
            $line++;
            if ($row === [null] || collect($row)->every(fn ($value) => trim((string) $value) === '')) {
                continue;
            }

            $data = [];
            foreach ($header as $index => $column) {
                $data[$column] = isset($row[$index]) ? trim((string) $row[$index]) : '';
            }

            try {
                $existing = ! empty($data['slug'])
                    ? Event::where('slug', Str::slug($data['slug']))->first()
                    : null;

                $attributes = $this->eventAttributes($data, $existing);

                if ($existing) {
                    $existing->update($attributes);
                    $report['updated']++;
                } else {
                    Event::create($attributes);
                    $report['created']++;
                }
            } catch (\Throwable $e) {
                $report['failed']++;
                $report['errors'][] = "Line {$line}: ".$e->getMessage();
            }
        }

        fclose($handle);

        return redirect()->route('admin.manual-events.index')
            ->with('import_report', $report)
            ->with('status', "CSV import finished: {$report['created']} created, {$report['updated']} updated, {$report['failed']} failed.");
    }

    /** Validate the admin form and return model-ready attributes. */
    private function validatedEventData(Request $request, ?Event $event = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('events', 'slug')->ignore($event?->id)],
            'country_code' => ['required', Rule::in(['UK', 'US'])],
            'racecourse_id' => ['nullable', 'integer', 'exists:racecourses,id'],
            'new_racecourse_name' => ['nullable', 'string', 'max:255'],
            'new_racecourse_city' => ['nullable', 'string', 'max:255'],
            'timezone' => ['nullable', 'string', Rule::in(timezone_identifiers_list())],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date', 'after:starts_at'],
            'description' => ['required', 'string', 'max:2000'],
            'guide_body' => ['nullable', 'string', 'max:50000'],
            'official_url' => ['nullable', 'url', 'max:2048'],
            'ticket_url' => ['nullable', 'url', 'max:2048'],
            'affiliate_url' => ['nullable', 'url', 'max:2048'],
            'affiliate_button_text' => ['nullable', 'string', 'max:60'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'focus_keyword' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'is_featured' => ['nullable', 'boolean'],
        ] + $this->thumbnailRules());

        return $this->eventAttributes([
            'name' => $data['name'],
            'slug' => $data['slug'] ?? '',
            'country_code' => $data['country_code'],
            'racecourse_id' => $data['racecourse_id'] ?? null,
            'racecourse' => $data['new_racecourse_name'] ?? '',
            'city' => $data['new_racecourse_city'] ?? '',
            'timezone' => $data['timezone'] ?? '',
            'starts_at' => $data['starts_at'],
            'ends_at' => $data['ends_at'] ?? '',
            'description' => $data['description'],
            'guide_body' => $data['guide_body'] ?? '',
            'official_url' => $data['official_url'] ?? '',
            'ticket_url' => $data['ticket_url'] ?? '',
            'affiliate_url' => $data['affiliate_url'] ?? '',
            'affiliate_button_text' => $data['affiliate_button_text'] ?? '',
            'seo_title' => $data['seo_title'] ?? '',
            'meta_description' => $data['meta_description'] ?? '',
            'focus_keyword' => $data['focus_keyword'] ?? '',
            'status' => $data['status'],
            'is_featured' => ! empty($data['is_featured']) ? '1' : '0',
        ], $event);
    }

    /**
     * Shared normalisation for the form and CSV import. Throws
     * InvalidArgumentException with a readable message on bad input.
     */
    private function eventAttributes(array $data, ?Event $existing = null): array
    {
        $validator = Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'country_code' => ['required', Rule::in(['UK', 'US'])],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date'],
            'description' => ['nullable', 'string', 'max:2000'],
            'official_url' => ['nullable', 'url', 'max:2048'],
            'ticket_url' => ['nullable', 'url', 'max:2048'],
            'affiliate_url' => ['nullable', 'url', 'max:2048'],
            'status' => ['nullable', Rule::in(['draft', 'published'])],
            'timezone' => ['nullable', 'string', Rule::in(timezone_identifiers_list())],
            'image_url' => ['nullable', 'url', 'max:2048'],
            'image_alt' => ['nullable', 'string', 'max:255'],
        ]);

        if ($validator->fails()) {
            throw new \InvalidArgumentException(implode(' ', $validator->errors()->all()));
        }

        $country = $data['country_code'];
        $timezone = ! empty($data['timezone'])
            ? $data['timezone']
            : ($country === 'UK' ? 'Europe/London' : 'America/New_York');

        $racecourse = $this->resolveRacecourse($data, $country, $timezone);

        $startsAt = Carbon::parse($data['starts_at'], $timezone)->utc();
        $endsAt = ! empty($data['ends_at'])
            ? Carbon::parse($data['ends_at'], $timezone)->utc()
            : $startsAt->copy()->addHours(4);

        if ($endsAt->lte($startsAt)) {
            throw new \InvalidArgumentException('End date/time must be after the start date/time.');
        }

        $slug = ! empty($data['slug']) ? Str::slug($data['slug']) : Str::slug($data['name']);
        if ($slug === '') {
            throw new \InvalidArgumentException('Could not build a slug from the event name.');
        }
        if (! $existing) {
            $slug = $this->uniqueSlug($slug);
        } elseif ($existing->slug !== $slug
            && Event::where('slug', $slug)->where('id', '!=', $existing->id)->exists()) {
            throw new \InvalidArgumentException("Slug \"{$slug}\" is already used by another event.");
        }

        return [
            'name' => $data['name'],
            'slug' => $slug,
            'country_code' => $country,
            'racecourse_id' => $racecourse->id,
            'timezone' => $timezone,
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
            'description' => ! empty($data['description'])
                ? $data['description']
                : $data['name'].' at '.$racecourse->name.'. Schedule, tickets, travel and how to watch.',
            'guide_body' => ($data['guide_body'] ?? '') !== '' ? $data['guide_body'] : null,
            'official_url' => ($data['official_url'] ?? '') !== '' ? $data['official_url'] : null,
            'ticket_url' => ($data['ticket_url'] ?? '') !== '' ? $data['ticket_url'] : null,
            'affiliate_url' => ($data['affiliate_url'] ?? '') !== '' ? $data['affiliate_url'] : null,
            'affiliate_button_text' => ($data['affiliate_button_text'] ?? '') !== '' ? $data['affiliate_button_text'] : null,
            'seo_title' => ($data['seo_title'] ?? '') !== '' ? $data['seo_title'] : null,
            'meta_description' => ($data['meta_description'] ?? '') !== '' ? $data['meta_description'] : null,
            'focus_keyword' => ($data['focus_keyword'] ?? '') !== '' ? $data['focus_keyword'] : null,
            'status' => ($data['status'] ?? '') !== '' ? $data['status'] : 'draft',
            'is_featured' => in_array(strtolower((string) ($data['is_featured'] ?? '0')), ['1', 'true', 'yes'], true),
            'time_status' => 'time_confirmed',
        ] + (array_key_exists('image_url', $data) ? [
            'image_url' => ($data['image_url'] ?? '') !== '' ? $data['image_url'] : null,
            'image_alt' => ($data['image_alt'] ?? '') !== '' ? $data['image_alt'] : null,
        ] : []);
    }

    private function resolveRacecourse(array $data, string $country, string $timezone): Racecourse
    {
        if (! empty($data['racecourse_id'])) {
            return Racecourse::findOrFail($data['racecourse_id']);
        }

        $name = trim((string) ($data['racecourse'] ?? ''));
        if ($name === '') {
            throw new \InvalidArgumentException('Choose an existing racecourse or enter a new racecourse name.');
        }

        return Racecourse::firstOrCreate(
            ['slug' => Str::slug($name)],
            [
                'name' => $name,
                'city' => trim((string) ($data['city'] ?? '')) ?: $name,
                'country_code' => $country,
                'timezone' => $timezone,
                'description' => $name.' racecourse visitor information, upcoming meetings, tickets and travel.',
            ]
        );
    }

    private function uniqueSlug(string $slug): string
    {
        $candidate = $slug;
        $suffix = 2;
        while (Event::where('slug', $candidate)->exists()) {
            $candidate = $slug.'-'.$suffix++;
        }

        return $candidate;
    }

    private function timezoneOptions(): array
    {
        return [
            'Europe/London', 'America/New_York', 'America/Chicago',
            'America/Denver', 'America/Los_Angeles', 'America/Phoenix',
            'Pacific/Honolulu', 'America/Anchorage',
        ];
    }
}
