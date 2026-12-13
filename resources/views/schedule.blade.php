@extends('layouts.app')

@php
    $heading = $country === 'UK' ? 'UK Horse Racing Schedule'
        : ($country === 'US' ? 'US Horse Racing Schedule' : 'Horse Racing Schedule');
    $routeName = $country === 'UK' ? 'schedule.uk' : ($country === 'US' ? 'schedule.us' : 'schedule');
    $selectedDate = $selectedDate ?? null;
@endphp

@php $seoKey = $country === 'UK' ? 'schedule-uk' : ($country === 'US' ? 'schedule-us' : 'schedule'); @endphp
@section('title', config("seo.pages.$seoKey.title"))
@section('meta_description', config("seo.pages.$seoKey.meta"))
@section('meta_keywords', config("seo.pages.$seoKey.keyword"))
{{-- Date-filtered URLs are shareable but must not be indexed as
     duplicate schedule pages: canonical points at the plain schedule. --}}
@section('canonical', route($routeName))
@if ($selectedDate)
    @section('robots', 'noindex, follow')
@endif

@section('content')
<div class="container section">
    <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a> › <span>{{ $heading }}</span>
    </nav>
    <h1>{{ $heading }}</h1>
    <p class="lead">Upcoming and recent race meetings{{ $country ? ' in the ' . ($country === 'UK' ? 'United Kingdom' : 'United States') : ' across the UK and US' }}, shown in each racecourse's local time. Watch Live buttons appear from 24 hours before an event starts.</p>
    @if ($country === 'UK')
        <p>British racing runs all year: jump racing (National Hunt) through the winter, headlined by the Cheltenham Festival and Grand National, and flat racing through the summer, headlined by Royal Ascot and the Derby at Epsom. Times below are local UK time. Planning a trip? See our <a href="{{ url('/guides/cheltenham-festival-visitor-guide') }}">Cheltenham Festival visitor guide</a> and <a href="{{ url('/guides/horse-racing-dress-code') }}">dress code guide</a>.</p>
    @elseif ($country === 'US')
        <p>American racing centres on the Triple Crown in spring — the Kentucky Derby, Preakness Stakes and Belmont Stakes — and the Breeders' Cup World Championships in the autumn, with major meets such as Saratoga and Del Mar through the summer. Times below are local to each track, which matters in a country with several time zones. See our <a href="{{ url('/guides/kentucky-derby-visitor-guide') }}">Kentucky Derby visitor guide</a> and <a href="{{ url('/guides/how-to-read-a-racecard') }}">how to read a racecard</a>.</p>
    @else
        <p>From Cheltenham and Royal Ascot to the Kentucky Derby and Breeders' Cup, this schedule brings UK and US meetings together in one place, each shown in its racecourse's local time so you can plan travel or viewing without time-zone guesswork. Use the UK and US filters above, or browse our <a href="{{ route('guides') }}">visitor guides</a> for tickets, dress codes and travel planning.</p>
    @endif

    @include('partials.affiliate-disclosure')
    <div class="filter-row">
        <a class="chip {{ !$country ? 'chip-active' : '' }}" href="{{ route('schedule', $selectedDate ? ['date' => $selectedDate->toDateString()] : []) }}">All</a>
        <a class="chip {{ $country === 'UK' ? 'chip-active' : '' }}" href="{{ route('schedule.uk', $selectedDate ? ['date' => $selectedDate->toDateString()] : []) }}">UK</a>
        <a class="chip {{ $country === 'US' ? 'chip-active' : '' }}" href="{{ route('schedule.us', $selectedDate ? ['date' => $selectedDate->toDateString()] : []) }}">US</a>
    </div>

    <div class="date-filter" aria-label="Filter schedule by date">
        <div class="date-filter-days">
            <a class="date-chip {{ !$selectedDate ? 'date-chip-active' : '' }}" href="{{ route($routeName) }}">All upcoming</a>
            @foreach ($dateOptions as $option)
                @php
                    $isActive = $selectedDate && $selectedDate->toDateString() === $option->toDateString();
                    $label = $option->isSameDay($today) ? 'Today'
                        : ($option->isSameDay($today->copy()->addDay()) ? 'Tomorrow' : $option->format('D j M'));
                @endphp
                <a class="date-chip {{ $isActive ? 'date-chip-active' : '' }}"
                   @if ($isActive) aria-current="date" @endif
                   href="{{ route($routeName, ['date' => $option->toDateString()]) }}">
                    <span class="date-chip-label">{{ $label }}</span>
                    <span class="date-chip-sub">{{ $option->format('j M') }}</span>
                </a>
            @endforeach
        </div>
        <form class="date-picker" method="get" action="{{ route($routeName) }}">
            <label for="schedule-date">Pick a date</label>
            <input type="date" id="schedule-date" name="date"
                   value="{{ $selectedDate?->toDateString() }}">
            <button class="btn btn-primary date-picker-btn" type="submit">Show</button>
            @if ($selectedDate)
                <a class="date-clear" href="{{ route($routeName) }}">Clear date</a>
            @endif
        </form>
    </div>

    @if ($selectedDate)
        <h2>Racing on {{ $selectedDate->format('l j F Y') }}{{ $country ? ' in the ' . ($country === 'UK' ? 'UK' : 'US') : '' }}</h2>
    @endif

    @if (!empty($manualEvents) && $manualEvents->isNotEmpty())
        <h2>{{ $selectedDate ? 'Events' : 'Upcoming Events' }}</h2>
        <div class="card-grid">
            @foreach ($manualEvents as $event)
                @include('partials.event-card', ['event' => $event])
            @endforeach
        </div>
        @if ($events->isNotEmpty())
            <h2>Race Meetings</h2>
        @endif
    @endif

    @if ($events->isNotEmpty())
        <div class="card-grid">
            @foreach ($events as $event)
                @include('partials.meeting-card', ['meeting' => $event])
            @endforeach
        </div>
    @elseif (!$selectedDate && (empty($manualEvents) || $manualEvents->isEmpty()))
        <p>No races are listed yet.</p>
    @endif

    @if ($selectedDate && $events->isEmpty() && (empty($manualEvents) || $manualEvents->isEmpty()))
        <div class="empty-state">
            <p class="empty-state-icon" aria-hidden="true">🏇</p>
            <h3>No racing listed for {{ $selectedDate->format('l j F Y') }}</h3>
            <p>We have no {{ $country ? ($country === 'UK' ? 'UK' : 'US') . ' ' : '' }}meetings or events on this date yet. Schedules are updated daily, so check a nearby date or browse all upcoming racing.</p>
            <div class="empty-state-actions">
                @if (!empty($previousDate))
                    <a class="btn btn-secondary" href="{{ route($routeName, ['date' => $previousDate->toDateString()]) }}">← {{ $previousDate->format('D j M Y') }}</a>
                @endif
                @if (!empty($nextDate))
                    <a class="btn btn-primary" href="{{ route($routeName, ['date' => $nextDate->toDateString()]) }}">{{ $nextDate->format('D j M Y') }} →</a>
                @endif
                <a class="btn btn-secondary" href="{{ route($routeName) }}">All upcoming</a>
            </div>
        </div>
    @endif

    @include('partials.ad-slot')
</div>
@endsection
