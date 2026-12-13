@extends('layouts.app')

@php $seo = config('seo.pages.'.$slug); @endphp
@section('title', $seo['title'] ?? $page['title'] . ' | RaceDay Journal')
@section('meta_description', $seo['meta'] ?? $page['description'])
@if (!empty($seo['keyword']))@section('meta_keywords', $seo['keyword'])@endif

@section('content')
<div class="container section narrow">
    <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a> › <span>{{ $page['title'] }}</span>
    </nav>
    <h1>{{ $page['title'] }}</h1>
    <section class="prose">
        {!! $page['body'] !!}
    </section>
</div>
@endsection
