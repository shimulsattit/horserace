@extends('layouts.app')

@php
    $status = $event->status();
    $seo = config('seo.events.'.$event->slug);
    $faqs = $seo['faqs'] ?? [];
@endphp

@section('title', $event->seo_title ?? $seo['title'] ?? $event->name . ' — Schedule, Guide & How to Watch | RaceDay Journal')
@section('meta_description', $event->meta_description ?? $seo['meta'] ?? \Illuminate\Support\Str::limit($event->description, 155))
@if (!empty($event->focus_keyword ?? $seo['keyword'] ?? null))@section('meta_keywords', $event->focus_keyword ?? $seo['keyword'])@endif
@section('og_type', 'article')
@section('og_image', $event->ogImageUrl())

@push('head')
@php
    $organizer = array_filter([
        '@type' => 'Organization',
        'name' => $event->racecourse->name,
        'url' => $event->official_url ?: null,
    ]);
    $performers = $event->runners->isNotEmpty()
        ? $event->runners->map(fn ($runner) => array_filter([
            '@type' => 'Person',
            'name' => $runner->jockey ?: $runner->horse,
            'description' => $runner->jockey && $runner->horse ? 'Jockey of '.$runner->horse : null,
        ]))->values()->all()
        : [[
            '@type' => 'PerformingGroup',
            'name' => 'Racehorses and jockeys competing at '.$event->racecourse->name,
            'description' => 'The horses and jockeys contesting the races at '.$event->racecourse->name.' for '.$event->name.'. Final runners are confirmed by the organiser before race day.',
        ]];
    $ticketUrl = $event->ticketUrl();
    $offers = $ticketUrl ? array_filter([
        '@type' => 'Offer',
        'url' => $ticketUrl,
        'availability' => $status === 'finished' ? 'https://schema.org/SoldOut' : 'https://schema.org/InStock',
        'priceCurrency' => $event->country_code === 'UK' ? 'GBP' : 'USD',
        'validFrom' => $event->created_at?->toIso8601String(),
        // No price: ticket prices are set by the organiser and not stored
        // here, so we never publish an invented price. Google treats
        // offers.price as recommended, not required.
    ]) : null;
    $schemaGraph = [
        [
            '@type' => 'SportsEvent',
            'name' => $event->name,
            'description' => $event->description,
            'startDate' => $event->dateOnly() ? $event->localStart()->toDateString() : $event->starts_at->toIso8601String(),
            'endDate' => $event->dateOnly() ? $event->localEnd()->toDateString() : $event->ends_at->toIso8601String(),
            'eventStatus' => 'https://schema.org/EventScheduled',
            'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
            'image' => $event->ogImageUrl(),
            'location' => [
                '@type' => 'Place',
                'name' => $event->racecourse->name,
                'address' => [
                    '@type' => 'PostalAddress',
                    'addressLocality' => $event->racecourse->city,
                    'addressCountry' => $event->country_code === 'UK' ? 'GB' : 'US',
                ],
            ],
            'url' => url()->current(),
            'organizer' => $organizer,
            'performer' => $performers,
            'offers' => $offers,
        ],
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Events', 'item' => url('/events')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $event->name, 'item' => url()->current()],
            ],
        ],
    ];
    if (!empty($faqs)) {
        $schemaGraph[] = [
            '@type' => 'FAQPage',
            'mainEntity' => collect($faqs)->map(fn ($faq) => [
                '@type' => 'Question',
                'name' => $faq[0],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq[1]],
            ])->all(),
        ];
    }
@endphp
<script type="application/ld+json">
{!! json_encode([
    '@'.'context' => 'https://schema.org',
    '@graph' => $schemaGraph,
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
@endpush

@section('content')
<div class="container section article-page">
  <div class="article-layout">
    <article class="article-main">
    <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a> ›
        <a href="{{ route('events') }}">Events</a> ›
        <span>{{ $event->name }}</span>
    </nav>

    <div class="event-card-top">
        <span class="badge badge-country">{{ $event->country_code }}</span>
        @if ($status === 'live')
            <span class="badge badge-live"><span class="live-dot"></span> LIVE</span>
        @elseif ($status === 'starting_soon')
            <span class="badge badge-soon">Starting soon</span>
        @elseif ($status === 'finished')
            <span class="badge badge-finished">Finished</span>
        @else
            <span class="badge badge-upcoming">Upcoming</span>
        @endif
    </div>

    <h1>{{ $event->name }}</h1>
    <p class="lead">{{ $event->description }}</p>
    @include('partials.thumbnail', ['item' => $event, 'title' => $event->name, 'label' => $event->country_code.' · '.$event->racecourse->name, 'hero' => true])

    <dl class="fact-grid">
        <div><dt>Racecourse</dt><dd><a href="{{ route('racecourses.show', $event->racecourse->slug) }}">{{ $event->racecourse->name }}</a>, {{ $event->racecourse->city }}</dd></div>
        <div><dt>Country</dt><dd>{{ $event->countryName() }}</dd></div>
        @if ($event->dateOnly())
            <div><dt>Date</dt><dd>{{ $event->localDateRange() }} ({{ $event->racecourse->timezone }})</dd></div>
            <div><dt>Start time</dt><dd>To be confirmed — check the official event page</dd></div>
        @else
            <div><dt>Start (local)</dt><dd>{{ $event->localStart()->format('D, M j, Y · g:i A') }} ({{ $event->racecourse->timezone }})</dd></div>
            <div><dt>Start (UTC)</dt><dd>{{ $event->starts_at->format('D, M j, Y · H:i') }} UTC</dd></div>
        @endif
        @if ($event->official_url)
            <div><dt>Official page</dt><dd><a href="{{ $event->official_url }}" target="_blank" rel="noopener">Organiser's event page</a></dd></div>
        @endif
        @if ($event->distance)<div><dt>Distance</dt><dd>{{ $event->distance }}</dd></div>@endif
        @if ($event->surface)<div><dt>Surface</dt><dd>{{ $event->surface }}</dd></div>@endif
        @if ($event->race_type)<div><dt>Race type</dt><dd>{{ $event->race_type }}</dd></div>@endif
    </dl>

    @if ($status === 'starting_soon')
        <p class="countdown countdown-large" data-countdown-to="{{ $event->starts_at->toIso8601String() }}">Starts soon</p>
    @endif

    <div class="event-actions">
        @if ($event->showWatchLive() && $event->watchUrl())
            <a class="btn btn-live btn-large" href="{{ route('events.watch', $event->slug) }}">
                @if ($status === 'live') ● @endif{{ $event->affiliateUrl() ? $event->affiliateButtonText() : 'How to watch' }}
            </a>
        @endif
        @if ($status !== 'finished' && $event->ticketUrl())
            <a class="btn btn-primary btn-large" href="{{ $event->ticketUrl() }}" target="_blank" rel="{{ $event->ticketAffiliateUrl() ? 'sponsored nofollow noopener' : 'noopener' }}">{{ $event->ticketAffiliateUrl() ? 'Tickets' : 'Official event page' }}</a>
        @endif
    </div>
    @if ($status !== 'finished' && ($event->affiliateUrl() || $event->ticketAffiliateUrl()))
        <p class="affiliate-note">Partner links — we may earn a commission at no extra cost to you. <a href="{{ url('/affiliate-disclosure') }}">Affiliate disclosure</a></p>
    @endif

    @if (!empty($seo['body']))
        <section class="prose">
            {!! $seo['body'] !!}
        </section>
    @elseif ($event->guide_body)
        {{-- Manual admin content is plain text and always escaped. --}}
        <section class="prose">
            {!! nl2br(e($event->guide_body)) !!}
        </section>
    @endif

    @if (!empty($faqs))
    <section class="prose faq">
        <h2>{{ $event->name }} — Frequently Asked Questions</h2>
        @foreach ($faqs as $faq)
            <h3>{{ $faq[0] }}</h3>
            <p>{{ $faq[1] }}</p>
        @endforeach
        <p class="affiliate-note">RaceDay Journal is an independent guide, not an official event website. Dates were checked against official organiser pages; always confirm details with the organiser before travelling.</p>
    </section>
    @endif

    @include('partials.ad-slot')

    @if ($event->runners->isNotEmpty())
    <section id="results">
        <h2>{{ $status === 'finished' ? 'Results' : 'Runners' }}</h2>
        <div class="table-wrap">
            <table class="runners-table">
                <thead>
                    <tr>
                        <th>No.</th><th>Horse</th><th>Jockey</th><th>Trainer</th>
                        <th>Stable</th><th>Age</th><th>Form</th>
                        @if ($status === 'finished')<th>Result</th>@endif
                    </tr>
                </thead>
                <tbody>
                    @foreach ($event->runners as $runner)
                        <tr>
                            <td>{{ $runner->number }}</td>
                            <td><strong>{{ $runner->horse }}</strong></td>
                            <td>{{ $runner->jockey }}</td>
                            <td>{{ $runner->trainer }}</td>
                            <td>{{ $runner->stable }}</td>
                            <td>{{ $runner->age }}</td>
                            <td>{{ $runner->form }}</td>
                            @if ($status === 'finished')<td>{{ $runner->result }}</td>@endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
    @endif

    </article>
    <aside class="article-sidebar" aria-label="Related content">
        @if (!empty($relatedEvents) && $relatedEvents->isNotEmpty())
        <section class="sidebar-card">
            <h2>More Major Events</h2>
            @foreach ($relatedEvents as $relatedEvent)
                <article class="sidebar-item">
                    <span class="badge badge-country">{{ $relatedEvent->country_code }}</span>
                    <h3><a href="{{ route('events.show', $relatedEvent->slug) }}">{{ $relatedEvent->name }}</a></h3>
                    <p>{{ $relatedEvent->racecourse->name }} · {{ $relatedEvent->localDateRange() }}</p>
                </article>
            @endforeach
            <p><a href="{{ route('events') }}">All major events →</a></p>
        </section>
        @endif
        @if (!empty($relatedGuides) && $relatedGuides->isNotEmpty())
        <section class="sidebar-card">
            <h2>Planning Your Race Day</h2>
            @foreach ($relatedGuides as $related)
                <article class="sidebar-item">
                    <span class="badge badge-country">{{ $related->category }}</span>
                    <h3><a href="{{ route('guides.show', $related->slug) }}">{{ $related->title }}</a></h3>
                    <p>{{ $related->excerpt }}</p>
                </article>
            @endforeach
        </section>
        @endif
        <section class="sidebar-card sidebar-cta">
            <h2>Race Schedule</h2>
            <p>See upcoming UK and US meetings and plan tickets, travel and how to watch.</p>
            <p><a class="btn btn-primary" href="{{ route('schedule') }}">View Schedule</a></p>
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
