@extends('layouts.app')

@section('title', config('seo.pages.home.title'))
@section('meta_description', config('seo.pages.home.meta'))
@section('meta_keywords', config('seo.pages.home.keyword'))
{{-- Date-filtered homepage URLs (?date=…) are shareable but must not
     be indexed as duplicate homepages. --}}
@section('canonical', route('home'))
@if (!empty($selectedDate))
    @section('robots', 'noindex, follow')
@endif

@section('content')
@php $heroImage = \App\Http\Controllers\AdminSettingsController::heroImageUrl(); @endphp
<section class="hero">
    @if ($heroImage)
        <img class="hero-bg" src="{{ $heroImage }}" alt="{{ \App\Models\Setting::get('hero_image_alt', '') }}" loading="eager" decoding="async">
        <div class="hero-overlay" aria-hidden="true"></div>
    @else
        <svg class="hero-pattern" viewBox="0 0 640 640" aria-hidden="true"><g fill="none" stroke="#c9a227" stroke-opacity=".5" stroke-width="3"><ellipse cx="520" cy="560" rx="460" ry="300"/><ellipse cx="520" cy="560" rx="340" ry="215"/><ellipse cx="520" cy="560" rx="225" ry="135"/></g></svg>
    @endif
    <div class="container">
        <p class="eyebrow">{{ \App\Http\Controllers\AdminSettingsController::heroText('hero_eyebrow') }}</p>
        <h1>{{ \App\Http\Controllers\AdminSettingsController::heroText('hero_heading') }}</h1>
        <p class="hero-sub">{{ \App\Http\Controllers\AdminSettingsController::heroText('hero_subheading') }}</p>
        <div class="hero-actions">
            <a class="btn btn-primary" href="{{ route('schedule') }}">{{ \App\Http\Controllers\AdminSettingsController::heroText('hero_button_primary_text') }}</a>
            <a class="btn btn-ghost" href="{{ route('events') }}">{{ \App\Http\Controllers\AdminSettingsController::heroText('hero_button_secondary_text') }}</a>
        </div>
    </div>
</section>

<section class="trust-strip"><div class="container trust-grid">
<div><strong>Independent guide</strong><span>Not an official racecourse site</span></div>
<div><strong>No betting, no tips</strong><span>Schedules, tickets, travel &amp; viewing</span></div>
<div><strong>Local start times</strong><span>UK &amp; US meetings in racecourse time</span></div>
<div><strong>Visitor-first guides</strong><span>Dress code, hotels &amp; how to watch</span></div>
</div></section>

<section class="container section narrow">
    <h2>Plan a Race Day in the UK or US</h2>
    <p>RaceDay Journal is an independent guide to horse racing in Britain and America. We list upcoming meetings with start times in each racecourse's local time zone, publish visitor guides for the meetings that shape the racing year — the Cheltenham Festival, Grand National, Royal Ascot, Kentucky Derby and Breeders' Cup among them — and explain the practical side of a race day: tickets, enclosures, dress codes, travel, hotels and how to watch legally from home.</p>
    <p>New to racing? Start with our <a href="{{ route('guides') }}">beginner-friendly guides</a>, then check the <a href="{{ route('schedule.uk') }}">UK schedule</a> or <a href="{{ route('schedule.us') }}">US schedule</a> for meetings near you. We do not publish betting tips or odds; this site is for racegoers and viewers.</p>
</section>

<section class="container section" id="today-upcoming">
    <div class="section-head">
        <h2>Today &amp; Upcoming Races</h2>
        <a href="{{ route('schedule', !empty($selectedDate) ? ['date' => $selectedDate->toDateString()] : []) }}">Full schedule →</a>
    </div>
    @include('partials.date-filter', ['filterRoute' => 'home', 'selectedDate' => $selectedDate ?? null, 'dateOptions' => $dateOptions, 'today' => $today, 'anchor' => 'today-upcoming', 'pickerId' => 'home-date'])
    @if (!empty($selectedDate))
        <p class="section-note">Racing on {{ $selectedDate->format('l j F Y') }} — start times shown in each racecourse's local time.</p>
        @if ($dateEvents->isNotEmpty() || $dateMeetings->isNotEmpty())
            <div class="card-grid">
                @foreach ($dateEvents as $event)
                    @include('partials.event-card', ['event' => $event])
                @endforeach
                @foreach ($dateMeetings as $event)
                    @include('partials.meeting-card', ['meeting' => $event])
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <svg class="empty-state-pattern" viewBox="0 0 640 640" aria-hidden="true"><g fill="none" stroke="#c9a227" stroke-opacity=".45" stroke-width="3"><ellipse cx="560" cy="600" rx="460" ry="300"/><ellipse cx="560" cy="600" rx="340" ry="215"/><ellipse cx="560" cy="600" rx="225" ry="135"/></g></svg>
                <p class="empty-state-icon" aria-hidden="true">🏇</p>
                <h3>No racing listed for {{ $selectedDate->format('l j F Y') }}</h3>
                <p>We have no meetings or events on this date yet. Schedules are updated daily, so check a nearby date or browse all upcoming racing.</p>
                <div class="empty-state-actions">
                    @if (!empty($previousDate))
                        <a class="btn btn-secondary" href="{{ route('home', ['date' => $previousDate->toDateString()]) }}#today-upcoming">← {{ $previousDate->format('D j M Y') }}</a>
                    @endif
                    @if (!empty($nextDate))
                        <a class="btn btn-primary" href="{{ route('home', ['date' => $nextDate->toDateString()]) }}#today-upcoming">{{ $nextDate->format('D j M Y') }} →</a>
                    @endif
                    <a class="btn btn-secondary" href="{{ route('home') }}#today-upcoming">All upcoming</a>
                </div>
            </div>
        @endif
    @elseif ($soonEvents->isNotEmpty() || $upcoming->isNotEmpty())
        <p class="section-note">{{ $hasTodayMeetings
            ? "Today's meetings and what's coming next — start times shown in each racecourse's local time."
            : "The next meetings on the calendar — start times shown in each racecourse's local time." }}</p>
        <div class="card-grid">
            @foreach ($soonEvents->take(6) as $event)
                @include('partials.event-card', ['event' => $event])
            @endforeach
            @foreach ($upcoming->take(max(0, 6 - $soonEvents->count())) as $event)
                @include('partials.meeting-card', ['meeting' => $event])
            @endforeach
        </div>
    @elseif ($upcomingEvents->isNotEmpty())
        <p class="section-note">No meetings are listed for today yet — here are the next major events on the calendar.</p>
        <div class="card-grid">
            @foreach ($upcomingEvents as $event)
                @include('partials.event-card', ['event' => $event])
            @endforeach
        </div>
    @else
        <div class="empty-state">
            <svg class="empty-state-pattern" viewBox="0 0 640 640" aria-hidden="true"><g fill="none" stroke="#c9a227" stroke-opacity=".45" stroke-width="3"><ellipse cx="560" cy="600" rx="460" ry="300"/><ellipse cx="560" cy="600" rx="340" ry="215"/><ellipse cx="560" cy="600" rx="225" ry="135"/></g></svg>
            <p class="empty-state-icon" aria-hidden="true">🏇</p>
            <h3>The next race days are being added</h3>
            <p>Our manually updated schedule is refreshed every day. In the meantime, explore the major events and visitor guides to plan your next race day.</p>
            <div class="empty-state-actions">
                <a class="btn btn-primary" href="{{ route('events') }}">Major Events</a>
                <a class="btn btn-secondary" href="{{ route('guides') }}">Read the Guides</a>
            </div>
        </div>
    @endif
</section>

@include('partials.affiliate-disclosure')
@include('partials.ad-slot')

<section class="container section two-col">
    <div class="country-panel">
        <div class="section-head"><h2>UK Racing</h2><a href="{{ route('schedule.uk') }}">UK schedule →</a></div>
        <div class="card-stack">
            @if ($ukSoon->isNotEmpty())
                @foreach ($ukSoon as $event)
                    @include('partials.event-card', ['event' => $event])
                @endforeach
            @elseif ($uk->isNotEmpty())
                @foreach ($uk as $event)
                    @include('partials.meeting-card', ['meeting' => $event])
                @endforeach
            @elseif ($ukEvents->isNotEmpty())
                @foreach ($ukEvents as $event)
                    @include('partials.event-card', ['event' => $event])
                @endforeach
            @else
                <div class="empty-state empty-state-small">
                    <p class="empty-state-icon" aria-hidden="true">🏇</p>
                    <h3>No UK races listed yet</h3>
                    <p>New UK meetings are added as fixtures are confirmed.</p>
                    <div class="empty-state-actions">
                        <a class="btn btn-primary" href="{{ route('events') }}">Major Events</a>
                        <a class="btn btn-secondary" href="{{ route('guides') }}">UK Guides</a>
                    </div>
                </div>
            @endif
        </div>
    </div>
    <div class="country-panel">
        <div class="section-head"><h2>US Racing</h2><a href="{{ route('schedule.us') }}">US schedule →</a></div>
        <div class="card-stack">
            @if ($usSoon->isNotEmpty())
                @foreach ($usSoon as $event)
                    @include('partials.event-card', ['event' => $event])
                @endforeach
            @elseif ($us->isNotEmpty())
                @foreach ($us as $event)
                    @include('partials.meeting-card', ['meeting' => $event])
                @endforeach
            @elseif ($usEvents->isNotEmpty())
                @foreach ($usEvents as $event)
                    @include('partials.event-card', ['event' => $event])
                @endforeach
            @else
                <div class="empty-state empty-state-small">
                    <p class="empty-state-icon" aria-hidden="true">🏇</p>
                    <h3>No US races listed yet</h3>
                    <p>New US meetings are added as fixtures are confirmed.</p>
                    <div class="empty-state-actions">
                        <a class="btn btn-primary" href="{{ route('events') }}">Major Events</a>
                        <a class="btn btn-secondary" href="{{ route('guides') }}">US Guides</a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>

<section class="container section">
    <div class="section-head"><h2>Major Events in 2027</h2><a href="{{ route('events') }}">All major events →</a></div>
    <p>Confirmed dates and visitor guides for the meetings that shape the racing year, from the Cheltenham Festival and Grand National to the Kentucky Derby, Royal Ascot and the Breeders' Cup.</p>
    <div class="card-grid">
        @foreach ($fixtures as $event)
            @include('partials.event-card', ['event' => $event])
        @endforeach
    </div>
</section>

<section class="container section">
    <div class="section-head"><h2>Latest Guides</h2><a href="{{ route('guides') }}">All guides →</a></div>
    <div class="card-grid">
        @foreach ($guides as $guide)
            @include('partials.guide-card', ['guide' => $guide])
        @endforeach
    </div>
</section>
@endsection
