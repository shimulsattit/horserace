{{-- Watch-page side banner. Expects $banner (image/link/alt) and $side.
     Empty slot falls back to a branded Tickets/Hotels placeholder. --}}
@php
    $isLeft = ($side ?? 'left') === 'left';
    $placeholder = $isLeft
        ? ['title' => 'Race-Day Tickets', 'text' => 'How to buy horse racing tickets safely, enclosures explained.', 'href' => url('/guides/how-to-buy-horse-racing-tickets'), 'cta' => 'Read the ticket guide']
        : ['title' => 'Hotels & Travel', 'text' => 'Where to stay and how to travel for major race meetings.', 'href' => url('/guides/hotels-travel-major-race-meetings'), 'cta' => 'Read the travel guide'];
@endphp
<aside class="watch-banner watch-banner-{{ $side ?? 'left' }}" aria-label="{{ $isLeft ? 'Left' : 'Right' }} banner">
    @if (! empty($banner['image']))
        @if (! empty($banner['link']))
            <a class="watch-banner-link" href="{{ $banner['link'] }}" target="_blank" rel="sponsored nofollow noopener">
                <img src="{{ $banner['image'] }}" alt="{{ $banner['alt'] ?? 'Partner banner' }}" loading="lazy" decoding="async">
            </a>
        @else
            <img src="{{ $banner['image'] }}" alt="{{ $banner['alt'] ?? 'Partner banner' }}" loading="lazy" decoding="async">
        @endif
        <span class="watch-banner-tag">Partner</span>
    @else
        <a class="watch-banner-placeholder" href="{{ $placeholder['href'] }}">
            <span class="watch-banner-brand">RaceDay Journal</span>
            <span class="watch-banner-title">{{ $placeholder['title'] }}</span>
            <span class="watch-banner-text">{{ $placeholder['text'] }}</span>
            <span class="watch-banner-cta">{{ $placeholder['cta'] }} →</span>
        </a>
    @endif
</aside>
