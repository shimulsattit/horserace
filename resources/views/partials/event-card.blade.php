{{-- Event card with live-button state logic. Expects $event with racecourse loaded. --}}
@php $status = $event->status(); @endphp
<article class="event-card">
    <div class="event-card-top">
        <span class="badge badge-country">{{ $event->country_code }}</span>
        @if ($status === 'live')
            <span class="badge badge-live"><span class="live-dot"></span> LIVE</span>
        @elseif ($status === 'starting_soon')
            <span class="badge badge-soon">Starting soon</span>
        @elseif ($status === 'finished')
            <span class="badge badge-finished">Finished</span>
        @else
            <span class="badge badge-upcoming">Upcoming</span>
        @endif
    </div>

    <h3><a href="{{ route('events.show', $event->slug) }}">{{ $event->name }}</a></h3>
    <p class="event-meta">
        {{ $event->racecourse->name }}, {{ $event->racecourse->city }}<br>
        @if ($event->dateOnly())
            {{ $event->localDateRange() }} · Start time to be confirmed
        @else
            {{ $event->localStart()->format('D, M j, Y · g:i A') }} local time ({{ $event->racecourse->timezone }})
        @endif
        @if ($event->distance) · {{ $event->distance }} @endif
        @if ($event->surface) · {{ $event->surface }} @endif
    </p>
    <p>{{ \Illuminate\Support\Str::limit($event->description, 140) }}</p>

    @if ($status === 'starting_soon')
        <p class="countdown" data-countdown-to="{{ $event->starts_at->toIso8601String() }}">Starts soon</p>
    @endif

    <div class="event-actions">
        <a class="btn btn-secondary" href="{{ route('events.show', $event->slug) }}">View Details</a>

        @if ($event->showWatchLive())
            {{-- Visible from 24h before start; LIVE badge only while actually live. --}}
            <a class="btn btn-live" href="{{ $event->affiliateUrl() }}" target="_blank" rel="{{ $event->affiliate_url ? 'sponsored nofollow noopener' : 'noopener' }}">
                @if ($status === 'live') ● @endif{{ $event->affiliateButtonText() }}
            </a>
        @elseif ($status === 'finished')
            <a class="btn btn-primary" href="{{ route('events.show', $event->slug) }}#results">View Results</a>
        @else
            <a class="btn btn-primary" href="{{ $event->ticketUrl() }}" target="_blank" rel="{{ $event->ticket_url ? 'sponsored nofollow noopener' : 'noopener' }}">{{ $event->ticket_url ? 'Tickets' : 'Official event page' }}</a>
        @endif
    </div>

    @if ($event->affiliate_url || $event->ticket_url)
        <p class="affiliate-note">Partner link — we may earn a commission. <a href="{{ url('/affiliate-disclosure') }}">Disclosure</a></p>
    @endif
</article>
