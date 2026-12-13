{{-- Manual event form. Expects $event, $racecourses, $timezones, $action, $method. --}}
<form method="POST" action="{{ $action }}" class="admin-form">
    @csrf
    @if (($method ?? 'POST') !== 'POST') @method($method) @endif

    <label>Event name *
        <input type="text" name="name" value="{{ old('name', $event->name) }}" required maxlength="255">
    </label>
    <label>Slug (leave empty to auto-generate)
        <input type="text" name="slug" value="{{ old('slug', $event->slug) }}" maxlength="255" placeholder="e.g. cheltenham-festival-2027">
    </label>
    <label>Country *
        <select name="country_code" required>
            <option value="UK" @selected(old('country_code', $event->country_code) === 'UK')>UK</option>
            <option value="US" @selected(old('country_code', $event->country_code) === 'US')>US</option>
        </select>
    </label>
    <label>Existing racecourse
        <select name="racecourse_id">
            <option value="">— Or add a new one below —</option>
            @foreach ($racecourses as $course)
                <option value="{{ $course->id }}" @selected((int) old('racecourse_id', $event->racecourse_id) === $course->id)>
                    {{ $course->name }} ({{ $course->city }}, {{ $course->country_code }})
                </option>
            @endforeach
        </select>
    </label>
    <label>New racecourse name (if not listed above)
        <input type="text" name="new_racecourse_name" value="{{ old('new_racecourse_name') }}" maxlength="255">
    </label>
    <label>New racecourse city
        <input type="text" name="new_racecourse_city" value="{{ old('new_racecourse_city') }}" maxlength="255">
    </label>
    <label>Timezone (event local time)
        <select name="timezone">
            @foreach ($timezones as $tz)
                <option value="{{ $tz }}" @selected(old('timezone', $event->timezone ?? 'Europe/London') === $tz)>{{ $tz }}</option>
            @endforeach
        </select>
    </label>
    <label>Start date &amp; time (local) *
        <input type="datetime-local" name="starts_at" required
               value="{{ old('starts_at', $event->starts_at ? $event->localStart()->format('Y-m-d\TH:i') : '') }}">
    </label>
    <label>End date &amp; time (local, optional — defaults to start + 4 hours)
        <input type="datetime-local" name="ends_at"
               value="{{ old('ends_at', $event->ends_at ? $event->localEnd()->format('Y-m-d\TH:i') : '') }}">
    </label>
    <label>Short description *
        <textarea name="description" rows="3" required maxlength="2000">{{ old('description', $event->description) }}</textarea>
    </label>
    <label>Guide content (plain text, shown on the event page)
        <textarea name="guide_body" rows="8">{{ old('guide_body', $event->guide_body) }}</textarea>
    </label>
    <label>Official event URL
        <input type="url" name="official_url" value="{{ old('official_url', $event->official_url) }}" placeholder="https://">
    </label>
    <label>Ticket / affiliate link
        <input type="url" name="ticket_url" value="{{ old('ticket_url', $event->ticket_url) }}" placeholder="https://">
    </label>
    <label>Watch Live affiliate link (button appears 24h before start)
        <input type="url" name="affiliate_url" value="{{ old('affiliate_url', $event->affiliate_url) }}" placeholder="https://">
    </label>
    <label>Watch Live button text
        <input type="text" name="affiliate_button_text" value="{{ old('affiliate_button_text', $event->affiliate_button_text) }}" maxlength="60" placeholder="Watch Live">
    </label>
    <label>SEO title
        <input type="text" name="seo_title" value="{{ old('seo_title', $event->seo_title) }}" maxlength="255">
    </label>
    <label>Meta description
        <textarea name="meta_description" rows="2" maxlength="320">{{ old('meta_description', $event->meta_description) }}</textarea>
    </label>
    <label>Focus keyword
        <input type="text" name="focus_keyword" value="{{ old('focus_keyword', $event->focus_keyword) }}" maxlength="255">
    </label>
    <label>Status *
        <select name="status" required>
            <option value="draft" @selected(old('status', $event->status ?? 'draft') === 'draft')>Draft (hidden)</option>
            <option value="published" @selected(old('status', $event->status ?? 'draft') === 'published')>Published (public)</option>
        </select>
    </label>
    <label>
        <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $event->is_featured))>
        Featured event
    </label>
    <p class="affiliate-note">Non-betting site: ticket, travel, hotel and legal how-to-watch links only. Never add betting, tips or odds links.</p>
    <button class="btn btn-primary" type="submit">Save event</button>
    <a class="btn" href="{{ route('admin.manual-events.index') }}">Cancel</a>
</form>
