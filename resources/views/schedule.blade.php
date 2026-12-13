@extends('layouts.app')

@php
    $heading = $country === 'UK' ? 'UK Horse Racing Schedule'
        : ($country === 'US' ? 'US Horse Racing Schedule' : 'Horse Racing Schedule');
@endphp

@php $seoKey = $country === 'UK' ? 'schedule-uk' : ($country === 'US' ? 'schedule-us' : 'schedule'); @endphp
@section('title', config("seo.pages.$seoKey.title"))
@section('meta_description', config("seo.pages.$seoKey.meta"))
@section('meta_keywords', config("seo.pages.$seoKey.keyword"))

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
        <a class="chip {{ !$country ? 'chip-active' : '' }}" href="{{ route('schedule') }}">All</a>
        <a class="chip {{ $country === 'UK' ? 'chip-active' : '' }}" href="{{ route('schedule.uk') }}">UK</a>
        <a class="chip {{ $country === 'US' ? 'chip-active' : '' }}" href="{{ route('schedule.us') }}">US</a>
    </div>

    @if (!empty($manualEvents) && $manualEvents->isNotEmpty())
        <h2>Upcoming Events</h2>
        <div class="card-grid">
            @foreach ($manualEvents as $event)
                @include('partials.event-card', ['event' => $event])
            @endforeach
        </div>
        <h2>Race Meetings</h2>
    @endif

    <div class="card-grid">
        @forelse ($events as $event)
            @include('partials.meeting-card', ['meeting' => $event])
        @empty
            <p>No races are listed yet.</p>
        @endforelse
    </div>

    @include('partials.ad-slot')
</div>
@endsection
