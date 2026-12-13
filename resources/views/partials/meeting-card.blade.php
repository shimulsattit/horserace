{{-- Real synced meeting card. Expects $meeting (ApiMeeting). --}}
@php
    $status = $meeting->status();
    $first = $meeting->firstRaceAt();
    $last = $meeting->lastRaceAt();
    $tz = $meeting->timezone ?: 'UTC';
@endphp
<article class="event-card">
    <div class="event-card-top">
        <span class="badge badge-country">{{ $meeting->countryLabel() }}</span>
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

    <h3>{{ $meeting->venue_name }}</h3>
    <p class="event-meta">
        {{ $meeting->meeting_date->format('D, M j, Y') }} · {{ $meeting->races_count }} races<br>
        @if ($first)
            First race {{ $first->copy()->setTimezone($tz)->format('g:i A') }} local time ({{ $tz }})
            @if ($last) · last race {{ $last->copy()->setTimezone($tz)->format('g:i A') }} @endif
        @endif
    </p>

    @if ($status === 'starting_soon' && $first)
        <p class="countdown" data-countdown-to="{{ $first->toIso8601String() }}">Starts soon</p>
    @endif

    @if (count($meeting->races()))
        <details class="race-list">
            <summary>View races</summary>
            <ul>
                @foreach ($meeting->races() as $race)
                    <li>
                        @if (!empty($race['startTime']))
                            <strong>{{ \Carbon\Carbon::parse($race['startTime'])->setTimezone($tz)->format('g:i A') }}</strong>
                        @endif
                        {{ $race['raceName'] ?? ('Race ' . ($race['raceNumber'] ?? '')) }}
                        @if (!empty($race['distance'])) · {{ $race['distance'] }} @endif
                    </li>
                @endforeach
            </ul>
        </details>
    @endif

    <div class="event-actions">
        @if ($meeting->showWatchLive() && $meeting->affiliateUrl())
            {{-- Visible from 24h before the first race; LIVE badge only while live. --}}
            <a class="btn btn-live" href="{{ $meeting->affiliateUrl() }}" target="_blank" rel="sponsored nofollow noopener">
                @if ($status === 'live') ● @endif{{ $meeting->affiliateButtonText() }}
            </a>
        @endif
        @if ($status !== 'finished' && $meeting->ticketUrl())
            <a class="btn btn-primary" href="{{ $meeting->ticketUrl() }}" target="_blank" rel="sponsored nofollow noopener">Tickets</a>
        @endif
    </div>

    @if ($status !== 'finished' && ($meeting->affiliateUrl() || $meeting->ticketUrl()))
        <p class="affiliate-note">Partner link — we may earn a commission. <a href="{{ url('/affiliate-disclosure') }}">Disclosure</a></p>
    @endif
</article>
