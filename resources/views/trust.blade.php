@extends('layouts.app')

@php $seo = config('seo.pages.'.$slug); @endphp
@section('title', $seo['title'] ?? $page['title'] . ' | RaceDay Journal')
@section('meta_description', $seo['meta'] ?? $page['description'])
@if (!empty($seo['keyword']))@section('meta_keywords', $seo['keyword'])@endif

@push('head')
<script type="application/ld+json">
{!! json_encode([
    '@'.'context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => $page['title'], 'item' => url()->current()],
    ],
], JSON_UNESCAPED_SLASHES) !!}
</script>
@endpush

@section('content')
<div class="container section article-page trust-page">
    <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a> › <span aria-current="page">{{ $page['title'] }}</span>
    </nav>
    <div class="article-layout">
        <article class="article-main trust-article">
            <h1>{{ $page['title'] }}</h1>
            @if (!empty($page['updated']))
                <p class="trust-updated">Last updated: {{ $page['updated'] }}</p>
            @endif
            <section class="prose">
                {!! $page['body'] !!}
            </section>
        </article>
        <aside class="article-sidebar" aria-label="About and policies">
            <div class="sidebar-card trust-nav">
                <h2>About &amp; Policies</h2>
                @foreach ([
                    'about' => 'About Us',
                    'contact' => 'Contact',
                    'privacy-policy' => 'Privacy Policy',
                    'terms' => 'Terms & Conditions',
                    'affiliate-disclosure' => 'Affiliate Disclosure',
                    'editorial-policy' => 'Editorial Policy',
                ] as $trustSlug => $trustLabel)
                    <a class="trust-nav-link{{ $slug === $trustSlug ? ' is-active' : '' }}"
                       href="{{ url('/'.$trustSlug) }}"
                       @if ($slug === $trustSlug) aria-current="page" @endif>{{ $trustLabel }}</a>
                @endforeach
            </div>
            <div class="sidebar-card sidebar-cta">
                <h2>Plan your race day</h2>
                <p>Upcoming UK and US meetings, major events and visitor guides.</p>
                <p><a class="btn btn-primary" href="{{ route('schedule') }}">View Race Schedule</a></p>
                <p><a class="trust-cta-link" href="{{ route('guides') }}">Browse the guides →</a></p>
            </div>
        </aside>
    </div>
</div>
@endsection
