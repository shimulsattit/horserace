@extends('layouts.app')

@php $seo = config('seo.guides.'.$guide->slug); @endphp
@section('title', $guide->seo_title ?: ($seo['title'] ?? $guide->title . ' | RaceDay Journal'))
@section('meta_description', $guide->meta_description ?: ($seo['meta'] ?? $guide->excerpt))
@if (!empty($guide->focus_keyword) || !empty($seo['keyword']))@section('meta_keywords', $guide->focus_keyword ?: $seo['keyword'])@endif
@section('og_type', 'article')
@section('og_image', $guide->ogImageUrl())

@push('head')
<script type="application/ld+json">
{!! json_encode([
    '@'.'context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'Article',
            'headline' => $guide->title,
            'description' => $guide->excerpt,
            'image' => $guide->ogImageUrl(),
            'author' => ['@type' => 'Organization', 'name' => $guide->author],
            'publisher' => [
                '@type' => 'Organization',
                'name' => 'RaceDay Journal',
                'logo' => ['@type' => 'ImageObject', 'url' => asset('images/og-default.png')],
            ],
            'datePublished' => $guide->published_at?->toIso8601String(),
            'dateModified' => ($guide->updated_at ?? $guide->published_at)?->toIso8601String(),
            'articleSection' => $guide->category,
            'mainEntityOfPage' => url()->current(),
        ],
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Guides', 'item' => url('/guides')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $guide->title, 'item' => url()->current()],
            ],
        ],
    ],
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
@endpush

@section('content')
<div class="container section article-page">
  <div class="article-layout">
    <article class="article-main">
    <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a> ›
        <a href="{{ route('guides') }}">Guides</a> ›
        <span>{{ $guide->title }}</span>
    </nav>

    <span class="badge badge-country">{{ $guide->category }}</span>
    <h1>{{ $guide->title }}</h1>
    <p class="event-meta">By {{ $guide->author }} · Published {{ $guide->published_at?->format('M j, Y') }}@if ($guide->updated_at && $guide->published_at && $guide->updated_at->gt($guide->published_at)) · Updated {{ $guide->updated_at->format('M j, Y') }}@endif</p>
    <p class="lead">{{ $guide->excerpt }}</p>
    @include('partials.thumbnail', ['item' => $guide, 'title' => $guide->title, 'label' => $guide->category, 'hero' => true])
    @include('partials.affiliate-disclosure')

    <section class="prose">
        {!! $guide->renderedBody() !!}
    </section>

    @include('partials.ad-slot')

    </article>
    <aside class="article-sidebar" aria-label="Related content">
        @if (!empty($relatedGuides) && $relatedGuides->isNotEmpty())
        <section class="sidebar-card">
            <h2>Related Guides</h2>
            @foreach ($relatedGuides as $related)
                <article class="sidebar-item">
                    <span class="badge badge-country">{{ $related->category }}</span>
                    <h3><a href="{{ route('guides.show', $related->slug) }}">{{ $related->title }}</a></h3>
                    <p>{{ $related->excerpt }}</p>
                </article>
            @endforeach
            <p><a href="{{ route('guides') }}">All guides →</a></p>
        </section>
        @endif
        <section class="sidebar-card sidebar-cta">
            <h2>Upcoming Races</h2>
            <p>Plan your next race day with the UK and US schedule, major events and visitor guides.</p>
            <p><a class="btn btn-primary" href="{{ route('schedule') }}">View Race Schedule</a></p>
            <p><a href="{{ route('events') }}">Major events →</a></p>
        </section>
        <section class="sidebar-card sidebar-note">
            <h2>Affiliate Disclosure</h2>
            <p>Some ticket and streaming buttons are partner links. We may earn a commission at no extra cost to you.</p>
            <p><a href="{{ url('/affiliate-disclosure') }}">Read the disclosure</a></p>
        </section>
    </aside>
  </div>
</div>
@endsection
