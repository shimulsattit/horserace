<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'RaceDay Journal — UK & US Horse Racing Schedule, Events and Race Guides')</title>
    <meta name="description" content="@yield('meta_description', 'RaceDay Journal is an independent guide to UK and US horse racing schedules, major events, racecourses, tickets, travel and how to watch legally.')">
    @hasSection('meta_keywords')<meta name="keywords" content="@yield('meta_keywords')">@endif
    <link rel="canonical" href="@yield('canonical', url()->current())">
    <meta name="robots" content="@yield('robots', 'index, follow')">
    @php
        // Never let the optional verification tag break public pages
        // (e.g. a partial deploy where layout and controller differ).
        try {
            $googleVerification = \App\Http\Controllers\AdminSettingsController::googleSiteVerification();
        } catch (\Throwable) {
            $googleVerification = null;
        }
    @endphp
    @if ($googleVerification)<meta name="google-site-verification" content="{{ $googleVerification }}">@endif
    <meta name="theme-color" content="#0b3d20">
    <link rel="icon" href="{{ url('/favicon-v2?v=2') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ url('/favicon-32-v2?v=2') }}">
    <link rel="apple-touch-icon" sizes="192x192" href="{{ url('/apple-touch-icon-v2?v=2') }}">
    <meta property="og:site_name" content="RaceDay Journal">
    <meta property="og:locale" content="en_GB">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="@yield('title', 'RaceDay Journal')">
    <meta property="og:description" content="@yield('meta_description', 'UK & US horse racing schedule, events and race guides.')">
    <meta property="og:url" content="@yield('canonical', url()->current())">
    <meta property="og:image" content="@yield('og_image', asset('images/og-default.png'))">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="RaceDay Journal — UK and US horse racing schedule, events and race guides">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', 'RaceDay Journal')">
    <meta name="twitter:description" content="@yield('meta_description', 'UK & US horse racing schedule, events and race guides.')">
    <meta name="twitter:image" content="@yield('og_image', asset('images/og-default.png'))">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ @filemtime(public_path('css/app.css')) }}">
    @if (config('adsense.enabled') && config('adsense.publisher_id'))
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client={{ config('adsense.publisher_id') }}" crossorigin="anonymous"></script>
    @endif
    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'WebSite',
                'name' => 'RaceDay Journal',
                'url' => url('/'),
                'description' => 'Independent guide to UK and US horse racing schedules, major events, racecourses and visitor information.',
                'publisher' => ['@id' => url('/').'#organization'],
            ],
            [
                '@type' => 'Organization',
                '@id' => url('/').'#organization',
                'name' => 'RaceDay Journal',
                'url' => url('/'),
                'logo' => url('/images/logo-v2?v=2'),
            ],
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
    </script>
    @stack('head')
</head>
<body>
<a class="skip-link" href="#main-content">Skip to main content</a>
@php
    $racingSource = config('services.racing.data_source', 'sample');
    $formfavConfigured = filled(config('services.formfav.key'));
@endphp
{{-- Public pages show real synced meetings only; no sample/demo banner. --}}
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="{{ route('home') }}">
            <img class="brand-logo" src="{{ url('/images/logo-v2?v=2') }}" alt="RaceDay Journal logo" width="48" height="48">
            <span>RaceDay <strong>Journal</strong></span>
        </a>
        <nav class="main-nav" aria-label="Main navigation">
            <a href="{{ route('schedule') }}">Schedule</a>
            <a href="{{ route('schedule.uk') }}">UK Racing</a>
            <a href="{{ route('schedule.us') }}">US Racing</a>
            <a href="{{ route('events') }}">Events</a>
            <a href="{{ route('guides') }}">Guides</a>
        </nav>
    </div>
</header>

<main id="main-content">
    @yield('content')
</main>

<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-about">
            <a class="footer-brand" href="{{ route('home') }}">
                <img class="footer-logo" src="{{ url('/images/logo-v2?v=2') }}" alt="RaceDay Journal logo" width="44" height="44" loading="lazy">
                <span>RaceDay <strong>Journal</strong></span>
            </a>
            <p>Independent guide to UK &amp; US horse racing schedules, major events, racecourses and race-day visitor information — tickets, travel, dress codes and how to watch legally. No betting, no tips, no odds.</p>
        </div>
        <nav aria-label="Explore">
            <h3>Explore</h3>
            <a href="{{ route('schedule') }}">Race Schedule</a>
            <a href="{{ route('schedule.uk') }}">UK Racing Schedule</a>
            <a href="{{ route('schedule.us') }}">US Racing Schedule</a>
            <a href="{{ route('events') }}">Major Events</a>
            <a href="{{ route('guides') }}">Guides</a>
        </nav>
        <nav aria-label="About and policies">
            <h3>About &amp; Policies</h3>
            <a href="{{ url('/about') }}">About Us</a>
            <a href="{{ url('/contact') }}">Contact</a>
            <a href="{{ url('/privacy-policy') }}">Privacy Policy</a>
            <a href="{{ url('/terms') }}">Terms &amp; Conditions</a>
            <a href="{{ url('/affiliate-disclosure') }}">Affiliate Disclosure</a>
            <a href="{{ url('/editorial-policy') }}">Editorial Policy</a>
        </nav>
        <div class="footer-contact">
            <h3>Get in Touch</h3>
            @if (config('adsense.contact_email'))
                <p>Corrections, questions and partnership enquiries:</p>
                <p><a class="footer-email" href="mailto:{{ config('adsense.contact_email') }}">{{ config('adsense.contact_email') }}</a></p>
            @else
                <p>Corrections, questions and partnership enquiries:</p>
                <p><a class="footer-email" href="{{ url('/contact') }}">Contact the team →</a></p>
            @endif
            <p class="footer-contact-note">Race times can change — always confirm with the racecourse before travelling.</p>
        </div>
    </div>
    <div class="footer-bar">
        <div class="container footer-bar-inner">
            <p class="footer-copyright">© {{ date('Y') }} RaceDay Journal. All rights reserved.</p>
        </div>
    </div>
</footer>

<div class="cookie-notice" id="cookie-notice" role="region" aria-label="Cookie notice">
    <p>We use cookies to remember your preferences and, where advertising is enabled, to serve and measure ads. See our <a href="{{ url('/privacy-policy') }}">Privacy Policy</a>.</p>
    <button type="button" id="cookie-accept">Accept</button>
</div>

<script>
    // Countdown timers for events starting within 24 hours.
    document.querySelectorAll('[data-countdown-to]').forEach(function (el) {
        var target = new Date(el.getAttribute('data-countdown-to')).getTime();
        function tick() {
            var diff = target - Date.now();
            if (diff <= 0) { el.textContent = 'Starting now'; return; }
            var h = Math.floor(diff / 3600000);
            var m = Math.floor((diff % 3600000) / 60000);
            var s = Math.floor((diff % 60000) / 1000);
            el.textContent = 'Starts in ' + h + 'h ' + String(m).padStart(2, '0') + 'm ' + String(s).padStart(2, '0') + 's';
        }
        tick(); setInterval(tick, 1000);
    });
    // Cookie notice placeholder dismissal.
    var notice = document.getElementById('cookie-notice');
    if (localStorage.getItem('rdj-cookie-ok')) { notice.style.display = 'none'; }
    document.getElementById('cookie-accept').addEventListener('click', function () {
        localStorage.setItem('rdj-cookie-ok', '1');
        notice.style.display = 'none';
    });
</script>
</body>
</html>
