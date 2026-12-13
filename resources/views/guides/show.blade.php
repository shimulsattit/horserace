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
    '@context' => 'https://schema.org',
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
<div class="container section narrow">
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

    @if (!empty($relatedGuides) && $relatedGuides->isNotEmpty())
    <section class="related-guides">
        <h2>Related Guides</h2>
        <div class="card-grid">
            @foreach ($relatedGuides as $related)
                <article class="guide-card">
                    <span class="badge badge-country">{{ $related->category }}</span>
                    <h3><a href="{{ route('guides.show', $related->slug) }}">{{ $related->title }}</a></h3>
                    <p>{{ $related->excerpt }}</p>
                </article>
            @endforeach
        </div>
        <p><a href="{{ route('schedule') }}">See the upcoming race schedule →</a></p>
    </section>
    @endif
</div>
@endsection
