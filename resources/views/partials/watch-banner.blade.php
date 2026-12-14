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
            <span class="watch-banner-icon" aria-hidden="true">
                @if ($isLeft)
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 9V7a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v2a3 3 0 0 0 0 6v2a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-2a3 3 0 0 0 0-6z"/><path d="M13 5v2M13 11v2M13 17v2" stroke-dasharray="1 3"/></svg>
                @else
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 18v-6a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v6"/><path d="M3 18h18M3 21v-3M21 21v-3"/><circle cx="7.5" cy="7.5" r="2.5"/><path d="M12 10h9"/></svg>
                @endif
            </span>
            <span class="watch-banner-brand">RaceDay Journal</span>
            <span class="watch-banner-title">{{ $placeholder['title'] }}</span>
            <span class="watch-banner-rule" aria-hidden="true"></span>
            <span class="watch-banner-text">{{ $placeholder['text'] }}</span>
            <span class="watch-banner-cta">{{ $placeholder['cta'] }} <span aria-hidden="true">→</span></span>
        </a>
    @endif
</aside>
