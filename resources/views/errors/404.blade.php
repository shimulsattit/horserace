@extends('layouts.app')

@section('title', 'Page Not Found | RaceDay Journal')
@section('meta_description', 'The page you were looking for could not be found on RaceDay Journal.')
@section('robots', 'noindex, follow')

@section('content')
<div class="container section narrow">
    <h1>Page Not Found</h1>
    <p class="lead">Sorry — the page you were looking for does not exist or may have moved.</p>
    <p>You might find what you need here:</p>
    <ul>
        <li><a href="{{ route('schedule') }}">Upcoming race schedule</a></li>
        <li><a href="{{ route('events') }}">Major events</a></li>
        <li><a href="{{ route('guides') }}">Horse racing guides</a></li>
        <li><a href="{{ route('home') }}">RaceDay Journal home</a></li>
    </ul>
</div>
@endsection
