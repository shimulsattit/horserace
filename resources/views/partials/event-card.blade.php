{{-- Event card with live-button state logic. Expects $event with racecourse loaded. --}}
@php $status = $event->status(); @endphp
<article class="event-card">
    @include('partials.thumbnail', ['item' => $event, 'title' => $event->name, 'label' => $event->country_code.' · '.$event->racecourse->name, 'href' => route('events.show', $event->slug)])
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

        @if ($event->showWatchLive() && $event->watchUrl())
            {{-- Visible from 24h before start; honest label if only official page. --}}
            <a class="btn btn-live" href="{{ $event->watchUrl() }}" target="_blank" rel="{{ $event->affiliateUrl() ? 'sponsored nofollow noopener' : 'noopener' }}">
                @if ($status === 'live') ● @endif{{ $event->affiliateUrl() ? $event->affiliateButtonText() : 'How to watch' }}
            </a>
        @elseif ($status === 'finished')
            <a class="btn btn-primary" href="{{ route('events.show', $event->slug) }}#results">View Results</a>
        @else
            @if ($event->ticketUrl())<a class="btn btn-primary" href="{{ $event->ticketUrl() }}" target="_blank" rel="{{ $event->ticketAffiliateUrl() ? 'sponsored nofollow noopener' : 'noopener' }}">{{ $event->ticketAffiliateUrl() ? 'Tickets' : 'Official event page' }}</a>@endif
        @endif
    </div>

    @if ($event->affiliateUrl() || $event->ticketAffiliateUrl())
        <p class="affiliate-note">Partner link — we may earn a commission. <a href="{{ url('/affiliate-disclosure') }}">Disclosure</a></p>
    @endif
</article>
