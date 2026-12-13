{{-- Manual event form. Expects $event, $racecourses, $timezones, $action, $method. --}}
<form method="POST" action="{{ $action }}" enctype="multipart/form-data">
    @csrf
    @if (($method ?? 'POST') !== 'POST') @method($method) @endif

    <section class="card form-section">
        <div class="form-section-head"><span class="step">1</span><h2>Event details</h2></div>
        <p class="card-sub">Name, country and racecourse shown across the site.</p>
        <div class="form-grid">
            <div class="field span-2">
                <label for="name">Event name *</label>
                <input id="name" type="text" name="name" value="{{ old('name', $event->name) }}" required maxlength="255"
                       placeholder="e.g. Cheltenham Festival 2027" class="{{ $errors->has('name') ? 'is-invalid' : '' }}">
                @error('name')<span class="error-text">{{ $message }}</span>@enderror
            </div>
            <div class="field">
                <label for="slug">Slug</label>
                <input id="slug" type="text" name="slug" value="{{ old('slug', $event->slug) }}" maxlength="255"
                       placeholder="e.g. cheltenham-festival-2027" class="{{ $errors->has('slug') ? 'is-invalid' : '' }}">
                <p class="help">Leave empty to auto-generate from the name. Used in the URL: /events/your-slug</p>
                @error('slug')<span class="error-text">{{ $message }}</span>@enderror
            </div>
            <div class="field">
                <label for="country_code">Country *</label>
                <select id="country_code" name="country_code" required>
                    <option value="UK" @selected(old('country_code', $event->country_code) === 'UK')>UK — United Kingdom</option>
                    <option value="US" @selected(old('country_code', $event->country_code) === 'US')>US — United States</option>
                </select>
                @error('country_code')<span class="error-text">{{ $message }}</span>@enderror
            </div>
            <div class="field">
                <label for="racecourse_id">Existing racecourse</label>
                <select id="racecourse_id" name="racecourse_id">
                    <option value="">— Or add a new one below —</option>
                    @foreach ($racecourses as $course)
                        <option value="{{ $course->id }}" @selected((int) old('racecourse_id', $event->racecourse_id) === $course->id)>
                            {{ $course->name }} ({{ $course->city }}, {{ $course->country_code }})
                        </option>
                    @endforeach
                </select>
                @error('racecourse_id')<span class="error-text">{{ $message }}</span>@enderror
            </div>
            <div class="field">
                <label for="new_racecourse_name">New racecourse name</label>
                <input id="new_racecourse_name" type="text" name="new_racecourse_name"
                       value="{{ old('new_racecourse_name') }}" maxlength="255" placeholder="Only if not listed above">
                @error('new_racecourse_name')<span class="error-text">{{ $message }}</span>@enderror
            </div>
            <div class="field">
                <label for="new_racecourse_city">New racecourse city</label>
                <input id="new_racecourse_city" type="text" name="new_racecourse_city"
                       value="{{ old('new_racecourse_city') }}" maxlength="255">
                @error('new_racecourse_city')<span class="error-text">{{ $message }}</span>@enderror
            </div>
            <div class="field span-2">
                <label for="description">Short description *</label>
                <textarea id="description" name="description" rows="3" required maxlength="2000"
                          placeholder="One or two sentences shown on cards and in search results."
                          class="{{ $errors->has('description') ? 'is-invalid' : '' }}">{{ old('description', $event->description) }}</textarea>
                @error('description')<span class="error-text">{{ $message }}</span>@enderror
            </div>
            <div class="field span-2">
                <label for="guide_body">Guide content</label>
                <textarea id="guide_body" name="guide_body" rows="8"
                          placeholder="Visitor guide text shown on the event page: tickets, travel, dress code, how to watch. Plain text only.">{{ old('guide_body', $event->guide_body) }}</textarea>
                <p class="help">Plain text only — blank lines separate paragraphs.</p>
                @error('guide_body')<span class="error-text">{{ $message }}</span>@enderror
            </div>
        </div>
    </section>

    <section class="card form-section">
        <div class="form-section-head"><span class="step">2</span><h2>Schedule</h2></div>
        <p class="card-sub">Times are entered in the event's local timezone and stored in UTC.</p>
        <div class="form-grid">
            <div class="field">
                <label for="timezone">Timezone (event local time)</label>
                <select id="timezone" name="timezone">
                    @foreach ($timezones as $tz)
                        <option value="{{ $tz }}" @selected(old('timezone', $event->timezone ?? 'Europe/London') === $tz)>{{ $tz }}</option>
                    @endforeach
                </select>
                @error('timezone')<span class="error-text">{{ $message }}</span>@enderror
            </div>
            <div class="field">
                <label for="starts_at">Start date &amp; time (local) *</label>
                <input id="starts_at" type="datetime-local" name="starts_at" required
                       value="{{ old('starts_at', $event->starts_at ? $event->localStart()->format('Y-m-d\TH:i') : '') }}"
                       class="{{ $errors->has('starts_at') ? 'is-invalid' : '' }}">
                @error('starts_at')<span class="error-text">{{ $message }}</span>@enderror
            </div>
            <div class="field">
                <label for="ends_at">End date &amp; time (local)</label>
                <input id="ends_at" type="datetime-local" name="ends_at"
                       value="{{ old('ends_at', $event->ends_at ? $event->localEnd()->format('Y-m-d\TH:i') : '') }}"
                       class="{{ $errors->has('ends_at') ? 'is-invalid' : '' }}">
                <p class="help">Optional — defaults to start + 4 hours.</p>
                @error('ends_at')<span class="error-text">{{ $message }}</span>@enderror
            </div>
        </div>
    </section>

    <section class="card form-section">
        <div class="form-section-head"><span class="step">3</span><h2>Links</h2></div>
        <p class="card-sub">Your own affiliate links. The Watch Live button appears from 24 hours before the event starts.</p>
        <div class="alert alert-warning">
            Non-betting site: ticket, travel, hotel and legal how-to-watch links only.
            Never add betting, tips or odds links.
        </div>
        <div class="form-grid">
            <div class="field">
                <label for="official_url">Official event URL</label>
                <input id="official_url" type="url" name="official_url" value="{{ old('official_url', $event->official_url) }}" placeholder="https://">
                @error('official_url')<span class="error-text">{{ $message }}</span>@enderror
            </div>
            <div class="field">
                <label for="ticket_url">Ticket / affiliate link</label>
                <input id="ticket_url" type="url" name="ticket_url" value="{{ old('ticket_url', $event->ticket_url) }}" placeholder="https://">
                @error('ticket_url')<span class="error-text">{{ $message }}</span>@enderror
            </div>
            <div class="field">
                <label for="affiliate_url">Watch Live affiliate link</label>
                <input id="affiliate_url" type="url" name="affiliate_url" value="{{ old('affiliate_url', $event->affiliate_url) }}" placeholder="https://">
                <p class="help">Leave empty to use the default affiliate link.</p>
                @error('affiliate_url')<span class="error-text">{{ $message }}</span>@enderror
            </div>
            <div class="field">
                <label for="affiliate_button_text">Watch Live button text</label>
                <input id="affiliate_button_text" type="text" name="affiliate_button_text"
                       value="{{ old('affiliate_button_text', $event->affiliate_button_text) }}" maxlength="60" placeholder="Watch Live">
                @error('affiliate_button_text')<span class="error-text">{{ $message }}</span>@enderror
            </div>
        </div>
    </section>

    <section class="card form-section">
        <div class="form-section-head"><span class="step">4</span><h2>Featured image</h2></div>
        <p class="card-sub">Thumbnail shown on schedule/event cards, the event hero and social shares (og:image).</p>
        @include('admin.partials.thumbnail-field', ['model' => $event])
    </section>

    <section class="card form-section">
        <div class="form-section-head"><span class="step">5</span><h2>SEO</h2></div>
        <p class="card-sub">How this event appears on Google. Leave empty to use automatic defaults.</p>
        <div class="form-grid">
            <div class="field span-2">
                <label for="seo_title">SEO title</label>
                <input id="seo_title" type="text" name="seo_title" value="{{ old('seo_title', $event->seo_title) }}" maxlength="255"
                       placeholder="e.g. Cheltenham Festival 2027: Dates, Tickets &amp; Guide | RaceDay Journal">
                <p class="help">Aim for about 50–60 characters.</p>
                @error('seo_title')<span class="error-text">{{ $message }}</span>@enderror
            </div>
            <div class="field span-2">
                <label for="meta_description">Meta description</label>
                <textarea id="meta_description" name="meta_description" rows="2" maxlength="320"
                          placeholder="One or two sentences for search results.">{{ old('meta_description', $event->meta_description) }}</textarea>
                <p class="help">Aim for about 140–160 characters.</p>
                @error('meta_description')<span class="error-text">{{ $message }}</span>@enderror
            </div>
            <div class="field">
                <label for="focus_keyword">Focus keyword</label>
                <input id="focus_keyword" type="text" name="focus_keyword" value="{{ old('focus_keyword', $event->focus_keyword) }}"
                       maxlength="255" placeholder="e.g. cheltenham festival 2027">
                @error('focus_keyword')<span class="error-text">{{ $message }}</span>@enderror
            </div>
        </div>
    </section>

    <section class="card form-section">
        <div class="form-section-head"><span class="step">6</span><h2>Publishing</h2></div>
        <p class="card-sub">Drafts stay hidden from visitors and search engines.</p>
        <div class="form-grid">
            <div class="field">
                <label for="status">Status *</label>
                <select id="status" name="status" required>
                    <option value="draft" @selected(old('status', $event->status ?? 'draft') === 'draft')>Draft (hidden)</option>
                    <option value="published" @selected(old('status', $event->status ?? 'draft') === 'published')>Published (public)</option>
                </select>
                @error('status')<span class="error-text">{{ $message }}</span>@enderror
            </div>
        </div>
        <div class="check-row">
            <input type="checkbox" id="is_featured" name="is_featured" value="1" @checked(old('is_featured', $event->is_featured))>
            <label for="is_featured"><strong>Featured event</strong>
                <span class="help">Highlighted with a ★ badge and given priority on the homepage.</span>
            </label>
        </div>
    </section>

    <div class="sticky-actions">
        <button class="btn btn-primary" type="submit">Save event</button>
        <a class="btn btn-ghost" href="{{ route('admin.manual-events.index') }}">Cancel</a>
    </div>
</form>
