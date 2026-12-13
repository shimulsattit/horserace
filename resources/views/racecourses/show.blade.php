@extends('layouts.app')

@php $seo = config('seo.racecourses.'.$racecourse->slug); @endphp
@section('title', $seo['title'] ?? $racecourse->name . ' — Events & Visitor Guide | RaceDay Journal')
@section('meta_description', $seo['meta'] ?? \Illuminate\Support\Str::limit($racecourse->description, 155))
@if (!empty($seo['keyword']))@section('meta_keywords', $seo['keyword'])@endif

@push('head')
<script type="application/ld+json">
{!! json_encode([
    '@'.'context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'Place',
            'name' => $racecourse->name,
            'description' => $racecourse->description,
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => $racecourse->city,
                'addressCountry' => $racecourse->country_code === 'UK' ? 'GB' : 'US',
            ],
            'url' => url()->current(),
        ],
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Schedule', 'item' => url('/schedule')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $racecourse->name, 'item' => url()->current()],
            ],
        ],
    ],
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
@endpush

@section('content')
<div class="container section">
    <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a> ›
        <a href="{{ route('schedule') }}">Schedule</a> ›
        <span>{{ $racecourse->name }}</span>
    </nav>

    <span class="badge badge-country">{{ $racecourse->country_code }}</span>
    <h1>{{ $racecourse->name }}</h1>
    <p class="lead">{{ $racecourse->description }}</p>
    <p class="event-meta">{{ $racecourse->city }}, {{ $racecourse->countryName() }} · Local time zone: {{ $racecourse->timezone }}</p>

    @if ($racecourse->visitor_guide)
        <section class="prose">
            <h2>Visitor Guide</h2>
            {!! $racecourse->visitor_guide !!}
        </section>
    @endif

    @include('partials.ad-slot')

    <h2>Events at {{ $racecourse->name }}</h2>
    <div class="card-grid">
        @forelse ($racecourse->events as $event)
            @include('partials.event-card', ['event' => $event])
        @empty
            <p>No events listed for this racecourse yet. See the <a href="{{ route('schedule') }}">upcoming race schedule</a> for daily meetings.</p>
        @endforelse
    </div>
    <p>Planning a visit? Read our <a href="{{ url('/guides/how-to-buy-horse-racing-tickets') }}">ticket-buying guide</a>, <a href="{{ url('/guides/horse-racing-dress-code') }}">dress code guide</a> and <a href="{{ url('/guides/hotels-travel-major-race-meetings') }}">hotels and travel guide</a>.</p>
</div>
@endsection
