@extends('admin.layout')

@section('title', 'Dashboard | RaceDay Journal Admin')
@section('heading', 'Dashboard')
@section('subheading', 'Manual schedule, affiliate links and site status at a glance.')

@section('topbar-actions')
    <a class="btn btn-primary" href="{{ route('admin.manual-events.create') }}">＋ Add Event</a>
@endsection

@section('content')
<div class="stat-grid">
    <div class="stat-card"><div class="stat-num">{{ $stats['total'] }}</div><div class="stat-label">Total Events</div></div>
    <div class="stat-card"><div class="stat-num">{{ $stats['published'] }}</div><div class="stat-label">Published</div></div>
    <div class="stat-card gold"><div class="stat-num">{{ $stats['draft'] }}</div><div class="stat-label">Drafts</div></div>
    <div class="stat-card gold"><div class="stat-num">{{ $stats['featured'] }}</div><div class="stat-label">Featured</div></div>
    <div class="stat-card"><div class="stat-num">{{ $stats['upcoming'] }}</div><div class="stat-label">Upcoming</div></div>
    <div class="stat-card"><div class="stat-num">{{ $stats['guides'] }}</div><div class="stat-label">Guide Posts</div></div>
</div>

<section class="card">
    <div class="card-head">
        <div>
            <h2>Quick actions</h2>
            <p class="card-sub">The schedule is managed manually — no API needed.</p>
        </div>
    </div>
    <div class="quick-actions">
        <a class="btn btn-primary" href="{{ route('admin.manual-events.create') }}">＋ Add event manually</a>
        <a class="btn btn-green" href="{{ route('admin.manual-events.index') }}">Manage events</a>
        <a class="btn btn-secondary" href="{{ route('admin.manual-events.index') }}#csv-import">⇪ Import CSV</a>
        <a class="btn btn-ghost" href="#affiliate-links">Affiliate links</a>
        <a class="btn btn-secondary" href="{{ route('admin.blog-posts.create') }}">✎ Add blog post</a>
        <a class="btn btn-ghost" href="{{ route('admin.blog-posts.index') }}">Manage blog posts</a>
    </div>
</section>

<div class="two-col">
    <section class="card">
        <div class="card-head">
            <div>
                <h2>Upcoming events</h2>
                <p class="card-sub">Next events on the schedule, soonest first.</p>
            </div>
            <a class="btn btn-secondary btn-sm" href="{{ route('admin.manual-events.index') }}">View all</a>
        </div>
        @if ($upcomingEvents->isEmpty())
            <div class="empty-state">
                <span class="empty-icon">🏇</span>
                <strong>No upcoming events</strong>
                Add an event manually or import a CSV to fill the schedule.
            </div>
        @else
            <div class="table-wrap">
                <table class="admin-table">
                    <thead><tr><th>Event</th><th>Starts (local)</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                    @foreach ($upcomingEvents as $event)
                        <tr>
                            <td>
                                <strong>{{ $event->name }}</strong>
                                @if ($event->is_featured) <span class="badge badge-featured">★ Featured</span> @endif
                                <div class="cell-sub">{{ $event->racecourse?->name }} · {{ $event->country_code }}</div>
                            </td>
                            <td>{{ $event->localStart()->format('M j, Y') }}<div class="cell-sub">{{ $event->localStart()->format('g:i A') }} {{ $event->effectiveTimezone() }}</div></td>
                            <td><span class="badge badge-{{ $event->isPublished() ? 'published' : 'draft' }}">{{ $event->isPublished() ? 'Published' : 'Draft' }}</span></td>
                            <td><a class="btn btn-secondary btn-sm" href="{{ route('admin.manual-events.edit', $event) }}">Edit</a></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <section class="card">
        <h2>Data source</h2>
        <p class="card-sub">How the public schedule gets its events.</p>
        <ul class="kv">
            <li><span class="k">Active source</span><span class="v">{{ $dataSource === 'formfav' && $formfavConfigured ? 'FormFav free API (demo/testing)' : 'Manual / curated fixtures' }}</span></li>
            <li><span class="k">FormFav API key</span><span class="v">{{ $formfavConfigured ? 'Configured (hidden)' : 'Not configured' }}</span></li>
            <li><span class="k">Last sync</span><span class="v">{{ $lastSyncAt ?? 'Never' }}{{ $lastSyncStatus ? ' — '.$lastSyncStatus : '' }}</span></li>
            <li><span class="k">Synced API meetings</span><span class="v">{{ $apiMeetingsCount }}</span></li>
        </ul>
        <div class="alert alert-warning" style="margin:16px 0 0">
            <strong>Licence warning:</strong> the FormFav free tier is personal, non-commercial
            demo/testing only. Keep the public site on manually curated schedule data
            unless you hold a commercial licence.
        </div>
    </section>
</div>

<section class="card" id="affiliate-links">
    <div class="card-head">
        <div>
            <h2>Affiliate links</h2>
            <p class="card-sub">Watch Live and ticket buttons. The Watch Live button appears from 24 hours before an event starts.</p>
        </div>
    </div>
    <div class="alert alert-warning">
        Links below are placeholders (example.com) — replace them with real affiliate
        links after joining partner programmes. Non-betting site: ticket, travel and
        legal how-to-watch links only.
    </div>

    <h3 style="margin:20px 0 4px">Default affiliate link</h3>
    <p class="card-sub">Used for the Watch Live button when an event has no link of its own.</p>
    <form method="POST" action="{{ route('admin.default.update') }}">
        @csrf
        <div class="form-grid">
            <div class="field">
                <label for="default_affiliate_url">Default URL</label>
                <input id="default_affiliate_url" type="url" name="default_affiliate_url"
                       value="{{ old('default_affiliate_url', $defaultUrl) }}" required
                       class="{{ $errors->has('default_affiliate_url') ? 'is-invalid' : '' }}">
                @error('default_affiliate_url')<span class="error-text">{{ $message }}</span>@enderror
            </div>
            <div class="field">
                <label for="default_button_text">Button text</label>
                <input id="default_button_text" type="text" name="default_button_text"
                       value="{{ old('default_button_text', $defaultText) }}" required maxlength="60">
                @error('default_button_text')<span class="error-text">{{ $message }}</span>@enderror
            </div>
        </div>
        <button class="btn btn-primary" type="submit">Save default</button>
    </form>

    <h3 style="margin:28px 0 12px">Per-event affiliate links</h3>
    @forelse ($events as $event)
        <form method="POST" action="{{ route('admin.events.update', $event) }}" class="affiliate-row">
            @csrf
            <div class="affiliate-row-head">
                <strong>{{ $event->name }}</strong>
                <span class="badge badge-country">{{ $event->country_code }}</span>
                <span class="badge badge-{{ $event->status() === 'live' ? 'live' : ($event->status() === 'finished' ? 'finished' : 'upcoming') }}">{{ str_replace('_', ' ', $event->status()) }}</span>
                <span class="cell-sub" style="color:var(--muted);font-size:.85rem">{{ $event->localStart()->format('M j, Y g:i A') }} local</span>
            </div>
            <div class="affiliate-grid">
                <div class="field">
                    <label>Watch Live affiliate URL</label>
                    <input type="url" name="affiliate_url" value="{{ old('affiliate_url', $event->affiliate_url) }}" placeholder="Leave empty to use default">
                </div>
                <div class="field">
                    <label>Button text</label>
                    <input type="text" name="affiliate_button_text" value="{{ old('affiliate_button_text', $event->affiliate_button_text) }}" placeholder="Watch Live" maxlength="60">
                </div>
                <div class="field">
                    <label>Ticket affiliate URL</label>
                    <input type="url" name="ticket_url" value="{{ old('ticket_url', $event->ticket_url) }}" placeholder="https://">
                </div>
                <div class="field">
                    <button class="btn btn-green" type="submit">Save</button>
                </div>
            </div>
        </form>
    @empty
        <div class="empty-state">
            <span class="empty-icon">🔗</span>
            <strong>No events yet</strong>
            Add an event first, then set its affiliate links here.
        </div>
    @endforelse
</section>
@endsection
