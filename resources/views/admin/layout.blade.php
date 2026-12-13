<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Admin | RaceDay Journal')</title>
    <meta name="theme-color" content="#0b3d20">
    <link rel="icon" href="{{ url('/favicon-v2?v=2') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ url('/favicon-32-v2?v=2') }}">
    <link rel="apple-touch-icon" sizes="192x192" href="{{ url('/apple-touch-icon-v2?v=2') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
<div class="admin-shell">
    <aside class="admin-sidebar" id="admin-sidebar">
        <a class="admin-brand" href="{{ route('admin') }}">
            <img class="admin-brand-logo" src="{{ url('/images/logo-v2?v=2') }}" alt="RaceDay Journal logo" width="42" height="42">
            <span>RaceDay <strong>Journal</strong><small>Admin Panel</small></span>
        </a>
        <nav class="admin-nav" aria-label="Admin">
            <span class="admin-nav-label">Overview</span>
            <a href="{{ route('admin') }}" class="{{ request()->routeIs('admin') ? 'active' : '' }}">
                <span class="admin-nav-icon">▦</span> Dashboard
            </a>
            <span class="admin-nav-label">Schedule</span>
            <a href="{{ route('admin.manual-events.index') }}" class="{{ request()->routeIs('admin.manual-events.index') || request()->routeIs('admin.manual-events.edit') ? 'active' : '' }}">
                <span class="admin-nav-icon">▤</span> Manual Events
            </a>
            <a href="{{ route('admin.manual-events.create') }}" class="{{ request()->routeIs('admin.manual-events.create') ? 'active' : '' }}">
                <span class="admin-nav-icon">＋</span> Add Event
            </a>
            <a href="{{ route('admin.manual-events.index') }}#csv-import">
                <span class="admin-nav-icon">⇪</span> CSV Import
            </a>
            <span class="admin-nav-label">Content</span>
            <a href="{{ route('admin.blog-posts.index') }}" class="{{ request()->routeIs('admin.blog-posts.index') || request()->routeIs('admin.blog-posts.edit') ? 'active' : '' }}">
                <span class="admin-nav-icon">✎</span> Blog Posts
            </a>
            <a href="{{ route('admin.blog-posts.create') }}" class="{{ request()->routeIs('admin.blog-posts.create') ? 'active' : '' }}">
                <span class="admin-nav-icon">＋</span> Add Blog Post
            </a>
            <span class="admin-nav-label">Monetisation</span>
            <a href="{{ route('admin') }}#affiliate-links">
                <span class="admin-nav-icon">🔗</span> Affiliate Links
            </a>
            <span class="admin-nav-label">Site</span>
            <a class="admin-nav-link {{ request()->routeIs('admin.settings.*') ? 'is-active' : '' }}" href="{{ route('admin.settings.edit') }}">
                <span class="admin-nav-icon">⚙</span> Site Settings
            </a>
            <a href="{{ route('home') }}" target="_blank" rel="noopener">
                <span class="admin-nav-icon">↗</span> View Site
            </a>
        </nav>
        <div class="admin-sidebar-foot">
            <div class="admin-user">
                <span class="admin-avatar">{{ strtoupper(substr(auth()->user()->name ?? auth()->user()->email, 0, 1)) }}</span>
                <span class="admin-user-meta">
                    <strong>{{ auth()->user()->name ?? 'Admin' }}</strong>
                    <small>{{ auth()->user()->email }}</small>
                </span>
            </div>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="admin-logout">Log out</button>
            </form>
        </div>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <button type="button" class="admin-menu-btn" aria-label="Toggle menu"
                    onclick="document.getElementById('admin-sidebar').classList.toggle('open')">☰</button>
            <div class="admin-topbar-title">
                <h1>@yield('heading', 'Dashboard')</h1>
                @hasSection('subheading')<p>@yield('subheading')</p>@endif
            </div>
            <div class="admin-topbar-actions">
                @yield('topbar-actions')
                <a class="btn btn-ghost" href="{{ route('home') }}" target="_blank" rel="noopener">View Site ↗</a>
            </div>
        </header>

        <main class="admin-content">
            @if (session('status'))
                <div class="alert alert-success" role="status">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-error" role="alert">
                    <strong>Please fix the following:</strong>
                    <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="admin-footer">
            RaceDay Journal admin · Non-betting site — ticket, travel and legal how-to-watch links only.
        </footer>
    </div>
</div>
</body>
</html>
