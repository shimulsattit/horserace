@extends('layouts.app')

@section('title', config('seo.pages.home.title'))
@section('meta_description', config('seo.pages.home.meta'))
@section('meta_keywords', config('seo.pages.home.keyword'))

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
            @include('partials.guide-card', ['guide' => $guide])
        @endforeach
    </div>
</section>
@endsection
