@extends('layouts.app')

@section('title', 'Admin | RaceDay Journal')
@section('meta_description', 'Admin for managing affiliate links.')
@section('robots', 'noindex, nofollow')

@section('content')
<div class="container section">
    <h1>Admin — Affiliate Links</h1>
    <p><a class="btn btn-primary" href="{{ route('admin.manual-events.index') }}">Manual event schedule (add / edit / CSV import) →</a></p>
    <p>Signed in as {{ auth()->user()->email }}</p>
    <form method="POST" action="{{ route('admin.logout') }}">
        @csrf
        <button class="btn" type="submit">Log out</button>
    </form>
    <div class="alert alert-warning">
        Links below are placeholders (example.com) — replace them with real
        affiliate links after joining partner programmes.
    </div>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-error">
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <section class="admin-panel">
        <h2>Data source</h2>
        <ul>
            <li>Active source: <strong>{{ $dataSource === 'formfav' && $formfavConfigured ? 'FormFav free API (demo/testing)' : 'Curated fixtures only (no daily sync)' }}</strong>
                (<code>RACING_DATA_SOURCE={{ $dataSource }}</code>)</li>
            <li>FormFav API key: <strong>{{ $formfavConfigured ? 'configured in .env (hidden)' : 'not configured' }}</strong></li>
            <li>Last sync: {{ $lastSyncAt ?? 'never' }}{{ $lastSyncStatus ? ' — '.$lastSyncStatus : '' }}</li>
            <li>Synced API meetings stored: {{ $apiMeetingsCount }}</li>
        </ul>
        <p>Sync command: <code>php artisan racing:sync-formfav</code>
           (options: <code>--date=YYYY-MM-DD</code>, <code>--country=gb,us</code>).
           Without a key it exits gracefully and existing data stays untouched.</p>
        <div class="alert alert-warning">
            <strong>Licence warning:</strong> the FormFav free tier is for personal,
            non-commercial use only. Do not use its data on a public affiliate or
            AdSense site. A commercial launch needs a commercial licence, a
            commercial API, or manually curated schedule data.
        </div>
    </section>

    <section class="admin-panel">
        <h2>Default affiliate link</h2>
        <p>Used for the Watch Live button when an event has no link of its own. The button appears from 24 hours before an event starts.</p>
        <form method="POST" action="{{ route('admin.default.update') }}" class="admin-form">
            @csrf
            <label>Default URL
                <input type="url" name="default_affiliate_url" value="{{ old('default_affiliate_url', $defaultUrl) }}" required>
            </label>
            <label>Button text
                <input type="text" name="default_button_text" value="{{ old('default_button_text', $defaultText) }}" required maxlength="60">
            </label>
            <button class="btn btn-primary" type="submit">Save default</button>
        </form>
    </section>

    <section class="admin-panel">
        <h2>Per-event affiliate links</h2>
        @foreach ($events as $event)
            <form method="POST" action="{{ route('admin.events.update', $event) }}" class="admin-form admin-event">
                @csrf
                <div class="admin-event-head">
                    <strong>{{ $event->name }}</strong>
                    <span class="badge badge-country">{{ $event->country_code }}</span>
                    <span class="badge badge-upcoming">{{ $event->status() }}</span>
                    <span class="event-meta">{{ $event->localStart()->format('M j, Y g:i A') }} local</span>
                </div>
                <label>Watch Live affiliate URL
                    <input type="url" name="affiliate_url" value="{{ old('affiliate_url', $event->affiliate_url) }}" placeholder="Leave empty to use default">
                </label>
                <label>Button text
                    <input type="text" name="affiliate_button_text" value="{{ old('affiliate_button_text', $event->affiliate_button_text) }}" placeholder="Watch Live" maxlength="60">
                </label>
                <label>Ticket affiliate URL
                    <input type="url" name="ticket_url" value="{{ old('ticket_url', $event->ticket_url) }}">
                </label>
                <button class="btn btn-secondary" type="submit">Save</button>
            </form>
        @endforeach
    </section>
</div>
@endsection
