@extends('admin.layout')

@section('title', 'Manual Events | RaceDay Journal Admin')
@section('heading', 'Manual Events')
@section('subheading', 'Events are uploaded manually (no API). Published events appear on the homepage, schedule and events pages; drafts stay hidden.')

@section('topbar-actions')
    <a class="btn btn-primary" href="{{ route('admin.manual-events.create') }}">＋ Add Event</a>
@endsection

@section('content')
@if (!empty($importReport))
    <section class="card">
        <h2>Last CSV import result</h2>
        <p class="card-sub">Summary of the most recent import.</p>
        <div class="report-stats">
            <div class="report-stat created"><span class="num">{{ $importReport['created'] }}</span>Created</div>
            <div class="report-stat updated"><span class="num">{{ $importReport['updated'] }}</span>Updated</div>
            <div class="report-stat failed"><span class="num">{{ $importReport['failed'] }}</span>Failed</div>
        </div>
        @if (!empty($importReport['errors']))
            <div class="alert alert-error" style="margin:0">
                <strong>Rows that failed:</strong>
                <ul>@foreach ($importReport['errors'] as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif
    </section>
@endif

<section class="card">
    <div class="card-head">
        <div>
            <h2>Events</h2>
            <p class="card-sub">Showing {{ $events->count() }} of {{ $totalEvents }} events.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('admin.manual-events.create') }}">＋ Add event manually</a>
    </div>

    <form method="GET" action="{{ route('admin.manual-events.index') }}" class="filter-bar">
        <div class="field search">
            <label for="filter-q">Search</label>
            <input id="filter-q" type="text" name="q" value="{{ $filters['q'] }}" placeholder="Event name or slug…">
        </div>
        <div class="field">
            <label for="filter-status">Status</label>
            <select id="filter-status" name="status">
                <option value="">All statuses</option>
                <option value="published" @selected($filters['status'] === 'published')>Published</option>
                <option value="draft" @selected($filters['status'] === 'draft')>Draft</option>
            </select>
        </div>
        <div class="field">
            <label for="filter-country">Country</label>
            <select id="filter-country" name="country">
                <option value="">UK &amp; US</option>
                <option value="UK" @selected($filters['country'] === 'UK')>UK</option>
                <option value="US" @selected($filters['country'] === 'US')>US</option>
            </select>
        </div>
        <div class="field" style="flex:0">
            <button class="btn btn-green" type="submit">Filter</button>
        </div>
        @if ($filters['q'] !== '' || $filters['status'] !== '' || $filters['country'] !== '')
            <div class="field" style="flex:0">
                <a class="btn btn-ghost" href="{{ route('admin.manual-events.index') }}">Clear</a>
            </div>
        @endif
    </form>

    @if ($events->isEmpty())
        <div class="empty-state">
            <span class="empty-icon">🏇</span>
            <strong>No events found</strong>
            @if ($totalEvents > 0)
                Try a different search or clear the filters.
            @else
                Add one manually or import a CSV below to start the schedule.
            @endif
        </div>
    @else
        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr><th>Event</th><th>Country</th><th>Racecourse</th><th>Starts (local)</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                @foreach ($events as $event)
                    <tr>
                        <td>
                            <strong>{{ $event->name }}</strong>
                            @if ($event->is_featured) <span class="badge badge-featured">★ Featured</span> @endif
                            <div class="cell-sub">/events/{{ $event->slug }}</div>
                        </td>
                        <td><span class="badge badge-country">{{ $event->country_code }}</span></td>
                        <td>{{ $event->racecourse?->name }}<div class="cell-sub">{{ $event->racecourse?->city }}</div></td>
                        <td>{{ $event->localStart()->format('M j, Y g:i A') }}<div class="cell-sub">{{ $event->effectiveTimezone() }}</div></td>
                        <td><span class="badge badge-{{ $event->isPublished() ? 'published' : 'draft' }}">{{ $event->isPublished() ? 'Published' : 'Draft' }}</span></td>
                        <td>
                            <div class="row-actions">
                                <a class="btn btn-secondary btn-sm" href="{{ route('admin.manual-events.edit', $event) }}">Edit</a>
                                @if ($event->isPublished())
                                    <a class="btn btn-ghost btn-sm" href="{{ route('events.show', $event->slug) }}" target="_blank" rel="noopener">View ↗</a>
                                @endif
                                <form method="POST" action="{{ route('admin.manual-events.destroy', $event) }}"
                                      onsubmit="return confirm('Delete this event permanently?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" type="submit">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>

<section class="card" id="csv-import">
    <div class="card-head">
        <div>
            <h2>CSV import</h2>
            <p class="card-sub">Upload many events at once. A row whose <code>slug</code> already exists
               <strong>updates</strong> that event; a new slug creates a new event.</p>
        </div>
        <a class="btn btn-secondary" href="{{ route('admin.manual-events.template') }}">⇩ Download CSV template</a>
    </div>
    <ul class="kv" style="margin-bottom:14px">
        <li><span class="k">Required columns</span><span class="v"><code>name, country_code, racecourse, starts_at</code></span></li>
        <li><span class="k">Date format</span><span class="v"><code>YYYY-MM-DD HH:MM</code> in the row's timezone</span></li>
        <li><span class="k">Status</span><span class="v"><code>draft</code> hidden · <code>published</code> public</span></li>
        <li><span class="k">Max file size</span><span class="v">2 MB</span></li>
    </ul>
    <p style="margin:0 0 6px"><strong>All columns:</strong> <code>{{ implode(', ', $csvColumns) }}</code></p>
    <p style="margin:0 0 6px"><strong>Example row:</strong></p>
    <pre>Example Race Day 2027,example-race-day-2027,UK,Example Racecourse,Example City,Europe/London,2027-06-15 14:00,2027-06-15 18:00,Short description,,,,,,,,draft,0</pre>
    <div class="alert alert-warning">
        Non-betting site: ticket, travel, hotel and legal how-to-watch links only.
        Never import betting, tips or odds links.
    </div>
    <form method="POST" action="{{ route('admin.manual-events.import') }}" enctype="multipart/form-data">
        @csrf
        <div class="form-grid">
            <div class="field">
                <label for="csv_file">CSV file</label>
                <input id="csv_file" type="file" name="csv_file" accept=".csv,text/csv" required
                       class="{{ $errors->has('csv_file') ? 'is-invalid' : '' }}">
                @error('csv_file')<span class="error-text">{{ $message }}</span>@enderror
            </div>
            <div class="field" style="justify-content:flex-end">
                <button class="btn btn-primary" type="submit" style="align-self:flex-start">⇪ Import CSV</button>
            </div>
        </div>
    </form>
</section>
@endsection
