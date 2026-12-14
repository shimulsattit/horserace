@extends('layouts.app')

@php
    $status = $event->status();
    $affiliateUrl = $event->affiliateUrl();
    $watchTarget = $event->watchUrl();
    $thumbUrl = $event->thumbnailUrl();
@endphp

@section('title', 'How to Watch ' . $event->name . ' | RaceDay Journal')
@section('meta_description', 'How to watch ' . $event->name . ' legally: official broadcast and streaming options, tickets and race-day details from RaceDay Journal.')
@section('robots', 'noindex, follow')
@section('canonical', route('events.show', $event->slug))
@section('og_type', 'article')
@section('og_image', $event->ogImageUrl())

@section('content')
<div class="container section watch-page">
    <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a> ›
        <a href="{{ route('events') }}">Events</a> ›
        <a href="{{ route('events.show', $event->slug) }}">{{ $event->name }}</a> ›
        <span>How to watch</span>
    </nav>

    <div class="watch-layout">
        @include('partials.watch-banner', ['banner' => $banners['left'] ?? [], 'side' => 'left'])

        <div class="watch-main">
            {{-- Player-style hero banner. This is not a video player:
                 RaceDay Journal does not stream races. Pressing play
                 reveals the honest sign-up / watch button below. --}}
            <section class="watch-hero" @if ($thumbUrl) style="background-image: url('{{ $thumbUrl }}')" @endif aria-label="How to watch {{ $event->name }}">
                <div class="watch-hero-overlay">
                    <div class="event-card-top watch-hero-badges">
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

                    <p class="watch-eyebrow">Official viewing guide</p>
                    <h1>How to Watch {{ $event->name }}</h1>

                    @if ($status === 'starting_soon')
                        <p class="countdown watch-countdown" data-countdown-to="{{ $event->starts_at->toIso8601String() }}">Starts soon</p>
                    @endif

                    @if ($status !== 'finished' && $watchTarget)
                        <div class="watch-play-wrap" id="watch-play-wrap">
                            <button type="button" class="watch-play" id="watch-play" aria-haspopup="dialog" aria-controls="watch-modal" aria-label="Show how to watch {{ $event->name }}">
                                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M8 5v14l11-7z" fill="currentColor"/></svg>
                            </button>
                            <p class="watch-play-hint" id="watch-play-hint">Press play to see where to watch legally</p>
                        </div>
                        <noscript>
                            <p class="watch-signup-noscript">
                                @if ($affiliateUrl)
                                    <a class="btn btn-live btn-large" href="{{ $affiliateUrl }}" target="_blank" rel="sponsored nofollow noopener">Sign Up / Watch Now</a>
                                @else
                                    <a class="btn btn-live btn-large" href="{{ $watchTarget }}" target="_blank" rel="noopener">Official How to Watch</a>
                                @endif
                            </p>
                        </noscript>
                    @elseif ($status === 'finished')
                        <p class="watch-hero-note">This meeting has finished. Official replays and highlights are usually published by the racecourse and broadcasters the same day.</p>
                        <p><a class="btn btn-primary btn-large" href="{{ route('events.show', $event->slug) }}#results">View Results</a></p>
                    @else
                        <p class="watch-hero-note">Official viewing details are confirmed closer to race day. Check the organiser's page and our legal viewing guide below.</p>
                    @endif

                    <p class="watch-hero-meta">
                        <span class="watch-meta-pill">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 21s-7-5.5-7-11a7 7 0 1 1 14 0c0 5.5-7 11-7 11z"/><circle cx="12" cy="10" r="2.6"/></svg>
                            {{ $event->racecourse->name }}, {{ $event->racecourse->city }}
                        </span>
                        <span class="watch-meta-pill">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg>
                            @if ($event->dateOnly())
                                {{ $event->localDateRange() }} · Start time to be confirmed
                            @else
                                {{ $event->localStart()->format('D, M j, Y · g:i A') }} local time ({{ $event->effectiveTimezone() }})
                            @endif
                        </span>
                    </p>
                </div>
            </section>

            <section class="prose watch-info">
                <h2>Watching {{ $event->name }} legally</h2>
                <p>RaceDay Journal is an independent guide and does not stream races itself. Live coverage is provided by the official broadcasters and streaming services that hold the rights in each country, and availability varies by region — a service showing racing in the {{ $event->countryName() }} may not be available elsewhere.</p>
                <ul>
                    <li><strong>Check the official listing first:</strong> the racecourse and organiser publish which channels and services carry the meeting, usually confirmed during race week.</li>
                    <li><strong>Use legitimate services only:</strong> sites promising unofficial streams typically infringe broadcast rights and are a common source of malware and unwanted subscriptions.</li>
                    <li><strong>Mind the time zone:</strong> this meeting starts at {{ $event->dateOnly() ? 'a time still to be confirmed' : $event->localStart()->format('g:i A') . ' local time (' . $event->effectiveTimezone() . ')' }}. Convert carefully if you are watching from another country, or catch the official replay.</li>
                </ul>
                <p>Our full guide explains how broadcast rights work and what to look for: <a href="{{ url('/guides/how-to-watch-horse-racing-live') }}">How to watch horse racing live, legally</a>.</p>

                <h2>Going in person instead?</h2>
                <p>Nothing beats being at {{ $event->racecourse->name }}. Read the <a href="{{ route('events.show', $event->slug) }}">{{ $event->name }} event guide</a> for enclosures, dress code and travel, and our <a href="{{ url('/guides/how-to-buy-horse-racing-tickets') }}">ticket-buying guide</a> before you book.</p>
                @if ($status !== 'finished' && $event->ticketUrl())
                    <p><a class="btn btn-primary" href="{{ $event->ticketUrl() }}" target="_blank" rel="{{ $event->ticketAffiliateUrl() ? 'sponsored nofollow noopener' : 'noopener' }}">{{ $event->ticketAffiliateUrl() ? 'Tickets' : 'Official event page' }}</a></p>
                @endif

                <p class="affiliate-note">Some links on this page are partner (affiliate) links. If you sign up or book through them we may earn a commission at no extra cost to you. See our <a href="{{ url('/affiliate-disclosure') }}">Affiliate Disclosure</a>.</p>
            </section>
        </div>

        @include('partials.watch-banner', ['banner' => $banners['right'] ?? [], 'side' => 'right'])
    </div>
</div>

@if ($status !== 'finished' && $watchTarget)
<div class="watch-modal" id="watch-modal" hidden>
    <div class="watch-modal-backdrop" data-watch-close></div>
    <div class="watch-modal-card" role="dialog" aria-modal="true" aria-labelledby="watch-modal-title">
        <button type="button" class="watch-modal-close" data-watch-close aria-label="Close">&times;</button>
        @if ($thumbUrl)
            <div class="watch-modal-thumb" style="background-image: url('{{ $thumbUrl }}')"></div>
        @endif
        <div class="watch-modal-body">
            <p class="watch-eyebrow watch-modal-eyebrow">Official viewing guide</p>
            <h2 id="watch-modal-title">Watch {{ $event->name }}</h2>
            <p class="watch-modal-meta">{{ $event->racecourse->name }}, {{ $event->racecourse->city }} · @if ($event->dateOnly()){{ $event->localDateRange() }}@else{{ $event->localStart()->format('D, M j, Y · g:i A') }} local time ({{ $event->effectiveTimezone() }})@endif</p>
            @if ($affiliateUrl)
                <a class="btn btn-live btn-large watch-signup-btn watch-modal-btn" href="{{ $affiliateUrl }}" target="_blank" rel="sponsored nofollow noopener">Sign Up / Watch Now</a>
                <p class="watch-modal-note">Partner link — we may earn a commission at no extra cost to you. <a href="{{ url('/affiliate-disclosure') }}">Affiliate disclosure</a></p>
            @else
                <a class="btn btn-live btn-large watch-signup-btn watch-modal-btn" href="{{ $watchTarget }}" target="_blank" rel="noopener">Official How to Watch</a>
                <p class="watch-modal-note">Opens the organiser's official page with broadcast and viewing details.</p>
            @endif
            <p class="watch-modal-disclaimer">RaceDay Journal does not stream races itself. Coverage is provided by the official broadcasters and streaming services that hold the rights in each country.</p>
        </div>
    </div>
</div>

<script>
(function () {
    var play = document.getElementById('watch-play');
    var modal = document.getElementById('watch-modal');
    if (!play || !modal) return;
    var closeBtn = modal.querySelector('.watch-modal-close');
    function openModal() {
        modal.hidden = false;
        requestAnimationFrame(function () { modal.classList.add('is-open'); });
        document.body.classList.add('watch-modal-open');
        var btn = modal.querySelector('.watch-modal-btn');
        if (btn) btn.focus();
    }
    function closeModal() {
        modal.classList.remove('is-open');
        document.body.classList.remove('watch-modal-open');
        setTimeout(function () { modal.hidden = true; }, 220);
        play.focus();
    }
    play.addEventListener('click', openModal);
    modal.querySelectorAll('[data-watch-close]').forEach(function (el) {
        el.addEventListener('click', closeModal);
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !modal.hidden) closeModal();
    });
})();
</script>
@endif
@endsection
