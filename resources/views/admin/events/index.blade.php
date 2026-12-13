@extends('layouts.app')

@section('title', 'Manual Events | RaceDay Journal Admin')
@section('meta_description', 'Manual event schedule management.')
@section('robots', 'noindex, nofollow')

@section('content')
<div class="container section">
    <h1>Admin — Manual Event Schedule</h1>
    <p><a href="{{ route('admin') }}">← Affiliate links admin</a></p>
    <p>Events are uploaded manually here (no API). Published events appear on the
       homepage, schedule and events pages. Drafts stay hidden.
       Non-betting site: ticket, travel and legal how-to-watch links only.</p>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-error">
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    @if (!empty($importReport))
        <section class="admin-panel">
            <h2>Last CSV import result</h2>
            <ul>
                <li>Created: <strong>{{ $importReport['created'] }}</strong></li>
                <li>Updated: <strong>{{ $importReport['updated'] }}</strong></li>
                <li>Failed: <strong>{{ $importReport['failed'] }}</strong></li>
            </ul>
            @if (!empty($importReport['errors']))
                <div class="alert alert-error">
                    <ul>@foreach ($importReport['errors'] as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
        </section>
    @endif

    <section class="admin-panel">
        <h2>Events ({{ $events->count() }})</h2>
        <p><a class="btn btn-primary" href="{{ route('admin.manual-events.create') }}">+ Add event manually</a></p>
        <div class="table-wrap">
            <table class="runners-table">
                <thead>
                    <tr><th>Name</th><th>Country</th><th>Racecourse</th><th>Starts (local)</th><th>Status</th><th>Featured</th><th>Actions</th></tr>
                </thead>
                <tbody>
                @forelse ($events as $event)
                    <tr>
                        <td>
                            <strong>{{ $event->name }}</strong><br>
                            <small>/events/{{ $event->slug }}</small>
                        </td>
                        <td>{{ $event->country_code }}</td>
                        <td>{{ $event->racecourse?->name }}</td>
                        <td>{{ $event->localStart()->format('M j, Y g:i A') }}<br><small>{{ $event->effectiveTimezone() }}</small></td>
                        <td>{{ $event->status ?? 'published' }}</td>
                        <td>{{ $event->is_featured ? 'Yes' : '—' }}</td>
                        <td>
                            <a class="btn btn-secondary" href="{{ route('admin.manual-events.edit', $event) }}">Edit</a>
                            <form method="POST" action="{{ route('admin.manual-events.destroy', $event) }}"
                                  onsubmit="return confirm('Delete this event permanently?')" style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7">No events yet. Add one manually or import a CSV below.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="admin-panel">
        <h2>CSV import</h2>
        <p>Upload many events at once. A row whose <code>slug</code> already exists
           <strong>updates</strong> that event; a new slug creates a new event.
           Dates use <code>YYYY-MM-DD HH:MM</code> in the row's timezone.
           Status <code>draft</code> keeps an event hidden; <code>published</code> makes it public.</p>
        <p>Columns: <code>{{ implode(', ', $csvColumns) }}</code></p>
        <p>Required: <code>name, country_code, racecourse, starts_at</code>.
           Example row:</p>
        <pre>Example Race Day 2027,example-race-day-2027,UK,Example Racecourse,Example City,Europe/London,2027-06-15 14:00,2027-06-15 18:00,Short description,,,,,,,,draft,0</pre>
        <p><a class="btn btn-secondary" href="{{ route('admin.manual-events.template') }}">Download CSV template</a></p>
        <form method="POST" action="{{ route('admin.manual-events.import') }}" enctype="multipart/form-data" class="admin-form">
            @csrf
            <label>CSV file (max 2 MB)
                <input type="file" name="csv_file" accept=".csv,text/csv" required>
            </label>
            <button class="btn btn-primary" type="submit">Import CSV</button>
        </form>
    </section>
</div>
@endsection
