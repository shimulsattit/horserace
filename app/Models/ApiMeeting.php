<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use App\Support\AffiliateLink;

class ApiMeeting extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'meeting_date' => 'date',
            'raw_payload' => 'array',
            'synced_at' => 'datetime',
        ];
    }

    /** Individual races from the synced payload, in race order. */
    public function races(): array
    {
        $races = $this->raw_payload['races'] ?? [];

        return is_array($races) ? array_values($races) : [];
    }

    public function firstRaceAt(): ?Carbon
    {
        $times = $this->raceTimes();

        return $times ? min($times) : null;
    }

    public function lastRaceAt(): ?Carbon
    {
        $times = $this->raceTimes();

        return $times ? max($times) : null;
    }

    /** @return Carbon[] */
    private function raceTimes(): array
    {
        $times = [];
        foreach ($this->races() as $race) {
            if (! empty($race['startTime'])) {
                $times[] = Carbon::parse($race['startTime']);
            }
        }

        return $times;
    }

    /** FormFav uses gb/us; the site labels them UK/US. */
    public function countryLabel(): string
    {
        return strtolower((string) $this->country_code) === 'gb' ? 'UK' : 'US';
    }

    /**
     * Same state machine as Event, based on first/last race times:
     * finished / live / starting_soon (within 24h) / upcoming.
     * Meetings without race times fall back to the meeting date.
     */
    public function status(?Carbon $now = null): string
    {
        $now ??= now();
        $first = $this->firstRaceAt();
        $last = $this->lastRaceAt();

        if ($first && $last) {
            if ($now->gt($last->copy()->addMinutes(45))) {
                return 'finished';
            }
            if ($now->gte($first)) {
                return 'live';
            }
            if ($first->diffInHours($now, absolute: true) <= 24) {
                return 'starting_soon';
            }

            return 'upcoming';
        }

        return $this->meeting_date->isPast() && ! $this->meeting_date->isToday()
            ? 'finished'
            : 'upcoming';
    }

    /** Watch Live button appears from 24h before the first race. */
    public function showWatchLive(): bool
    {
        return in_array($this->status(), ['starting_soon', 'live'], true);
    }

    public function affiliateUrl(): ?string
    {
        return AffiliateLink::real(Setting::get('default_affiliate_url'));
    }

    public function affiliateButtonText(): string
    {
        return Setting::get('default_button_text', 'Watch Live');
    }

    public function ticketUrl(): ?string
    {
        return AffiliateLink::real(Setting::get('default_ticket_url'));
    }
}
