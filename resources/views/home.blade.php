@extends('layouts.app')

@section('title', config('seo.pages.home.title'))
@section('meta_description', config('seo.pages.home.meta'))
@section('meta_keywords', config('seo.pages.home.keyword'))

@section('content')
<section class="hero">
    <div class="container">
        <p class="eyebrow">Independent racing guide</p>
        <h1>UK &amp; US Horse Racing Schedule, Events and Race Guides</h1>
        <p class="hero-sub">Plan your race day: upcoming meetings, major festivals, racecourse visitor guides, tickets, travel and how to watch legally.</p>
        <div class="hero-actions">
            <a class="btn btn-primary" href="{{ route('schedule') }}">View Race Schedule</a>
            <a class="btn btn-ghost" href="{{ route('events') }}">Major Events</a>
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

<section class="container section">
    <div class="section-head">
        <h2>Today &amp; Upcoming Races</h2>
        <a href="{{ route('schedule') }}">Full schedule →</a>
    </div>
    <div class="card-grid">
        @forelse ($upcoming as $event)
            @include('partials.meeting-card', ['meeting' => $event])
        @empty
            <p>No upcoming races are listed yet. Check back soon.</p>
        @endforelse
    </div>
</section>

@include('partials.affiliate-disclosure')
@include('partials.ad-slot')

<section class="container section two-col">
    <div>
        <div class="section-head"><h2>UK Racing</h2><a href="{{ route('schedule.uk') }}">UK schedule →</a></div>
        <div class="card-stack">
            @forelse ($uk as $event)
                @include('partials.meeting-card', ['meeting' => $event])
            @empty
                <p>No upcoming UK races listed.</p>
            @endforelse
        </div>
    </div>
    <div>
        <div class="section-head"><h2>US Racing</h2><a href="{{ route('schedule.us') }}">US schedule →</a></div>
        <div class="card-stack">
            @forelse ($us as $event)
                @include('partials.meeting-card', ['meeting' => $event])
            @empty
                <p>No upcoming US races listed.</p>
            @endforelse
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
            <article class="guide-card">
                <span class="badge badge-country">{{ $guide->category }}</span>
                <h3><a href="{{ route('guides.show', $guide->slug) }}">{{ $guide->title }}</a></h3>
                <p>{{ $guide->excerpt }}</p>
                <p class="event-meta">By {{ $guide->author }} · {{ $guide->published_at?->format('M j, Y') }}</p>
            </article>
        @endforeach
    </div>
</section>
@endsection
