{{-- Thumbnail with branded SVG/CSS fallback. Expects $item, $title, $label; optional $href, $hero. --}}
@php $thumbUrl = method_exists($item, 'thumbnailUrl') ? $item->thumbnailUrl() : null; @endphp
@if ($thumbUrl)
    @if (!empty($href))<a class="thumb-link" href="{{ $href }}">@endif
    <img class="thumb {{ !empty($hero) ? 'thumb-hero' : '' }}" src="{{ $thumbUrl }}"
         alt="{{ $item->thumbnailAlt($title) }}"
         loading="{{ !empty($hero) ? 'eager' : 'lazy' }}" decoding="async"
         width="1200" height="675">
    @if (!empty($href))</a>@endif
@else
    @if (!empty($href))<a class="thumb-link" href="{{ $href }}" aria-hidden="true" tabindex="-1">@endif
    <div class="thumb thumb-fallback {{ !empty($hero) ? 'thumb-hero' : '' }}" role="img" aria-label="{{ $title }}">
        <svg class="thumb-pattern" viewBox="0 0 1200 675" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
            <defs>
                <linearGradient id="tg-{{ md5($title) }}" x1="0" y1="0" x2="1" y2="1">
                    <stop offset="0" stop-color="#0b3d24"/><stop offset=".6" stop-color="#14532d"/><stop offset="1" stop-color="#1d6a3c"/>
                </linearGradient>
            </defs>
            <rect width="1200" height="675" fill="url(#tg-{{ md5($title) }})"/>
            <g fill="none" stroke="#c9a227" stroke-opacity=".45" stroke-width="3">
                <ellipse cx="1020" cy="620" rx="520" ry="300"/>
                <ellipse cx="1020" cy="620" rx="400" ry="220"/>
                <ellipse cx="1020" cy="620" rx="280" ry="145"/>
            </g>
            <circle cx="150" cy="120" r="46" fill="none" stroke="#c9a227" stroke-width="6"/>
            <path d="M118 150 a46 46 0 1 1 64 0" fill="none" stroke="#f5eeda" stroke-width="6" stroke-linecap="round"/>
        </svg>
        <div class="thumb-fallback-text">
            <span class="thumb-fallback-brand">RaceDay Journal</span>
            <span class="thumb-fallback-label">{{ $label }}</span>
            <span class="thumb-fallback-title">{{ $title }}</span>
        </div>
    </div>
    @if (!empty($href))</a>@endif
@endif
