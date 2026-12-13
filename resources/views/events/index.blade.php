@extends('layouts.app')

@section('title', config('seo.pages.events.title'))
@section('meta_description', config('seo.pages.events.meta'))
@section('meta_keywords', config('seo.pages.events.keyword'))

@section('content')
<div class="container section">
    <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a> › <span>Events</span>
    </nav>
    <h1>Major Horse Racing Events</h1>
    <p class="lead">The major horse racing events of 2027 in Britain and America, with confirmed dates, visitor guides, ticket and travel planning, and legal viewing information. Start times marked provisional or to be confirmed are updated when organisers announce them.</p>

    <h2>Major Events in 2027</h2>
    <div class="card-grid">
        @foreach ($fixtures as $event)
            @include('partials.event-card', ['event' => $event])
        @endforeach
    </div>

    @include('partials.affiliate-disclosure')
    @include('partials.ad-slot')

    <h2>Upcoming Meetings</h2>
    <p>Daily UK and US meetings from the <a href="{{ route('schedule') }}">race schedule</a>, shown in each racecourse's local time.</p>
    <div class="card-grid">
        @forelse ($events as $event)
            @include('partials.meeting-card', ['meeting' => $event])
        @empty
            <p>No upcoming meetings are listed yet. Check the <a href="{{ route('schedule') }}">schedule</a> soon.</p>
        @endforelse
    </div>

</div>
@endsection
