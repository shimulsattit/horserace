@extends('layouts.app')

@section('title', config('seo.pages.guides.title'))
@section('meta_description', config('seo.pages.guides.meta'))
@section('meta_keywords', config('seo.pages.guides.keyword'))

@section('content')
<div class="container section">
    <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a> › <span>Guides</span>
    </nav>
    <h1>Horse Racing Guides</h1>
    <p class="lead">Original, practical guides for racegoers and viewers in the UK and US: buying tickets, dress codes, reading a racecard, planning travel and hotels, and watching racing legally at home. New guides are added as major meetings approach, and existing guides are updated when event details change.</p>

    <div class="card-grid">
        @foreach ($guides as $guide)
            @include('partials.guide-card', ['guide' => $guide])
        @endforeach
    </div>

    @include('partials.affiliate-disclosure')
    @include('partials.ad-slot')
</div>
@endsection
