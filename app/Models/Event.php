<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Concerns\HasThumbnail;
use App\Support\AffiliateLink;

class Event extends Model
{
    use HasThumbnail;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'is_featured' => 'boolean',
        ];
    }

    /** Only published manual events are visible on the public site. */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    public function isPublished(): bool
    {
        return ($this->status ?? 'published') === 'published';
    }

    /** Event timezone wins; otherwise fall back to the racecourse. */
    public function effectiveTimezone(): string
    {
        return $this->timezone ?: ($this->racecourse?->timezone ?? 'UTC');
    }

    public function racecourse(): BelongsTo
    {
        return $this->belongsTo(Racecourse::class);
    }

    public function runners(): HasMany
    {
        return $this->hasMany(Runner::class)->orderBy('number');
    }

    /**
     * Event state machine:
     *  - finished:      now > ends_at
     *  - live:          starts_at <= now <= ends_at
     *  - starting_soon: starts within the next 24 hours (Watch Live visible + countdown)
     *  - upcoming:      starts more than 24 hours from now (no Watch Live button)
     */
    public function status(?Carbon $now = null): string
    {
        $now ??= now();

        if ($now->gt($this->ends_at)) {
            return 'finished';
        }
        if ($now->gte($this->starts_at)) {
            return 'live';
        }
        if ($this->starts_at->diffInHours($now, absolute: true) <= 24) {
            return 'starting_soon';
        }

        return 'upcoming';
    }

    public function isLive(): bool
    {
        return $this->status() === 'live';
    }

    /**
     * True when the event falls on "today" at the racecourse: it either
     * starts on the current date in its own timezone, or is already under
     * way (multi-day festivals count on every day they run).
     */
    public function isToday(?Carbon $now = null): bool
    {
        $now ??= now();

        if ($this->status($now) === 'live') {
            return true;
        }

        $tz = $this->effectiveTimezone();

        return $this->starts_at->copy()->setTimezone($tz)->toDateString()
            === $now->copy()->setTimezone($tz)->toDateString();
    }

    /** Watch Live button appears from 24h before start until the event ends. */
    public function showWatchLive(): bool
    {
        return in_array($this->status(), ['starting_soon', 'live'], true);
    }

    /** Real affiliate Watch Live URL, or null (placeholder links are hidden). */
    public function affiliateUrl(): ?string
    {
        return AffiliateLink::real($this->affiliate_url)
            ?: AffiliateLink::real(Setting::get('default_affiliate_url'));
    }

    /** Honest watch link: affiliate if set, otherwise official page. */
    public function watchUrl(): ?string
    {
        return $this->affiliateUrl() ?: $this->official_url;
    }

    public function affiliateButtonText(): string
    {
        return $this->affiliate_button_text
            ?: Setting::get('default_button_text', 'Watch Live');
    }

    public function ticketAffiliateUrl(): ?string
    {
        return AffiliateLink::real($this->ticket_url);
    }

    public function ticketUrl(): ?string
    {
        return $this->ticketAffiliateUrl() ?: $this->official_url;
    }

    /** True when only the date is confirmed, not a publishable start time. */
    public function dateOnly(): bool
    {
        return $this->time_status !== null && $this->time_status !== 'time_confirmed';
    }

    /** e.g. "Tue, Mar 16 – Fri, Mar 19, 2027" in racecourse local time. */
    public function localDateRange(): string
    {
        $start = $this->localStart();
        $end = $this->localEnd();

        return $start->isSameDay($end)
            ? $start->format('D, M j, Y')
            : $start->format('D, M j').' – '.$end->format('D, M j, Y');
    }

    public function localStart(): Carbon
    {
        return $this->starts_at->copy()->setTimezone($this->effectiveTimezone());
    }

    public function localEnd(): Carbon
    {
        return $this->ends_at->copy()->setTimezone($this->effectiveTimezone());
    }

    public function countryName(): string
    {
        return $this->country_code === 'UK' ? 'United Kingdom' : 'United States';
    }
}
