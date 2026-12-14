@extends('admin.layout')
@section('title', 'Site Settings')
@section('heading', 'Site Settings')
@section('subheading', 'Homepage hero, Search Console verification, contact email, watch-page banners')
@section('content')
<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    <section class="card form-section">
        <div class="form-section-head"><span class="step">1</span><h2>Homepage hero background image</h2></div>
        <p class="card-sub">Shown behind the homepage heading with a dark green overlay. Without an image, the branded green pattern is used. Recommended 1920 × 800 px. Only use images you have the right to publish.</p>
        <div class="form-grid">
            <div class="field span-2">
                <span class="field-label">Current hero image</span>
                @if ($heroImage)
                    <img class="thumb-preview" src="{{ $heroImage }}" alt="{{ $settings['hero_image_alt'] ?? 'Homepage hero background' }}">
                @else
                    <div class="thumb-preview thumb-preview-empty">No hero image yet — branded green pattern is shown on the homepage.</div>
                @endif
            </div>
            <div class="field">
                <label for="hero_image">Upload image (JPG, PNG or WebP, max 5 MB)</label>
                <input id="hero_image" type="file" name="hero_image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="{{ $errors->has('hero_image') ? 'is-invalid' : '' }}">
                @error('hero_image')<span class="error-text">{{ $message }}</span>@enderror
            </div>
            <div class="field">
                <label for="hero_image_url">…or image URL</label>
                <input id="hero_image_url" type="url" name="hero_image_url" value="{{ old('hero_image_url', $settings['hero_image_url']) }}" placeholder="https://…" class="{{ $errors->has('hero_image_url') ? 'is-invalid' : '' }}">
                @error('hero_image_url')<span class="error-text">{{ $message }}</span>@enderror
            </div>
            <div class="field span-2">
                <label for="hero_image_alt">Hero image alt text</label>
                <input id="hero_image_alt" type="text" name="hero_image_alt" value="{{ old('hero_image_alt', $settings['hero_image_alt']) }}" maxlength="255" placeholder="e.g. Horses racing at a UK racecourse">
                @error('hero_image_alt')<span class="error-text">{{ $message }}</span>@enderror
            </div>
            @if ($heroImage)
                <div class="field span-2"><label class="check-row"><input type="checkbox" name="remove_hero_image" value="1" @checked(old('remove_hero_image'))> Remove hero image (branded pattern will be shown)</label></div>
            @endif
        </div>
    </section>
    <section class="card form-section">
        <div class="form-section-head"><span class="step">2</span><h2>Hero text</h2></div>
        <div class="form-grid">
            <div class="field span-2"><label for="hero_eyebrow">Eyebrow (small label)</label>
                <input id="hero_eyebrow" type="text" name="hero_eyebrow" value="{{ old('hero_eyebrow', $settings['hero_eyebrow']) }}" maxlength="120">
                @error('hero_eyebrow')<span class="error-text">{{ $message }}</span>@enderror</div>
            <div class="field span-2"><label for="hero_heading">Heading *</label>
                <input id="hero_heading" type="text" name="hero_heading" value="{{ old('hero_heading', $settings['hero_heading']) }}" required maxlength="200">
                @error('hero_heading')<span class="error-text">{{ $message }}</span>@enderror</div>
            <div class="field span-2"><label for="hero_subheading">Subheading</label>
                <textarea id="hero_subheading" name="hero_subheading" rows="3" maxlength="500">{{ old('hero_subheading', $settings['hero_subheading']) }}</textarea>
                @error('hero_subheading')<span class="error-text">{{ $message }}</span>@enderror</div>
            <div class="field"><label for="hero_button_primary_text">Primary button text</label>
                <input id="hero_button_primary_text" type="text" name="hero_button_primary_text" value="{{ old('hero_button_primary_text', $settings['hero_button_primary_text']) }}" maxlength="60"></div>
            <div class="field"><label for="hero_button_secondary_text">Secondary button text</label>
                <input id="hero_button_secondary_text" type="text" name="hero_button_secondary_text" value="{{ old('hero_button_secondary_text', $settings['hero_button_secondary_text']) }}" maxlength="60"></div>
        </div>
    </section>
    <section class="card form-section">
        <div class="form-section-head"><span class="step">3</span><h2>Google Search Console verification</h2></div>
        <p class="card-sub">In Google Search Console, add a URL-prefix property for <strong>{{ url('/') }}</strong>, choose the <strong>HTML tag</strong> method, and paste the code (or the whole meta tag) here. Save, then click Verify in Search Console. After verifying, submit the sitemap: <strong>{{ url('/sitemap.xml') }}</strong></p>
        <div class="form-grid">
            <div class="field span-2">
                <label for="google_site_verification">Verification code</label>
                <input id="google_site_verification" type="text" name="google_site_verification" value="{{ old('google_site_verification', $settings['google_site_verification']) }}" maxlength="500" placeholder="e.g. abcDEF123_-xyz  (or paste the full &lt;meta name=&quot;google-site-verification&quot; …&gt; tag)" class="{{ $errors->has('google_site_verification') ? 'is-invalid' : '' }}">
                @error('google_site_verification')<span class="error-text">{{ $message }}</span>@enderror
                @if (! empty($settings['google_site_verification']))
                    <span class="field-help">A verification code is saved and the meta tag is live in the site &lt;head&gt;. Leave it in place — removing it can un-verify the property.</span>
                @else
                    <span class="field-help">No code saved yet, so no verification meta tag is shown. You can also set GOOGLE_SITE_VERIFICATION in the server .env instead; this box takes priority.</span>
                @endif
            </div>
        </div>
    </section>
    <section class="card form-section">
        <div class="form-section-head"><span class="step">4</span><h2>Contact email</h2></div>
        <p class="card-sub">Shown on the Contact page, in the footer, and on the About, Privacy, Terms, Affiliate Disclosure and Editorial Policy pages, with a mailto link. Use a monitored inbox you check regularly.</p>
        <div class="form-grid">
            <div class="field span-2">
                <label for="contact_email">Contact email</label>
                <input id="contact_email" type="email" name="contact_email" value="{{ old('contact_email', $settings['contact_email']) }}" maxlength="255" placeholder="hello@racedayjournal.com" class="{{ $errors->has('contact_email') ? 'is-invalid' : '' }}">
                @error('contact_email')<span class="error-text">{{ $message }}</span>@enderror
                <span class="field-help">Default is hello@racedayjournal.com. Clearing this box falls back to CONTACT_EMAIL in the server .env, then to the default.</span>
            </div>
        </div>
    </section>
    <section class="card form-section">
        <div class="form-section-head"><span class="step">5</span><h2>Watch-page side banners</h2></div>
        <p class="card-sub">Shown on both sides of the player banner on every event “How to watch” page (<strong>/events/…/watch</strong>). Recommended portrait size 300 × 600 px. Only use banner images and links you have the right to publish. Leave a side empty to show the branded Tickets/Hotels placeholder instead. Banner links open in a new tab with <code>rel="sponsored nofollow"</code>.</p>
        @foreach (['left' => 'Left banner', 'right' => 'Right banner'] as $side => $label)
        <h3>{{ $label }}</h3>
        <div class="form-grid">
            <div class="field span-2">
                <span class="field-label">Current {{ strtolower($label) }}</span>
                @if (! empty($watchBanners[$side]['image']))
                    <img class="thumb-preview" src="{{ $watchBanners[$side]['image'] }}" alt="{{ $watchBanners[$side]['alt'] ?? $label }}">
                @else
                    <div class="thumb-preview thumb-preview-empty">No banner yet — branded placeholder is shown on watch pages.</div>
                @endif
            </div>
            <div class="field">
                <label for="watch_banner_{{ $side }}_image">Upload image (JPG, PNG or WebP, max 5 MB)</label>
                <input id="watch_banner_{{ $side }}_image" type="file" name="watch_banner_{{ $side }}_image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="{{ $errors->has('watch_banner_'.$side.'_image') ? 'is-invalid' : '' }}">
                @error('watch_banner_'.$side.'_image')<span class="error-text">{{ $message }}</span>@enderror
            </div>
            <div class="field">
                <label for="watch_banner_{{ $side }}_image_url">…or image URL</label>
                <input id="watch_banner_{{ $side }}_image_url" type="url" name="watch_banner_{{ $side }}_image_url" value="{{ old('watch_banner_'.$side.'_image_url', $settings['watch_banner_'.$side.'_image_url']) }}" placeholder="https://…" class="{{ $errors->has('watch_banner_'.$side.'_image_url') ? 'is-invalid' : '' }}">
                @error('watch_banner_'.$side.'_image_url')<span class="error-text">{{ $message }}</span>@enderror
            </div>
            <div class="field">
                <label for="watch_banner_{{ $side }}_link">Banner link (affiliate or partner URL)</label>
                <input id="watch_banner_{{ $side }}_link" type="url" name="watch_banner_{{ $side }}_link" value="{{ old('watch_banner_'.$side.'_link', $settings['watch_banner_'.$side.'_link']) }}" placeholder="https://…" class="{{ $errors->has('watch_banner_'.$side.'_link') ? 'is-invalid' : '' }}">
                @error('watch_banner_'.$side.'_link')<span class="error-text">{{ $message }}</span>@enderror
            </div>
            <div class="field">
                <label for="watch_banner_{{ $side }}_alt">Banner alt text</label>
                <input id="watch_banner_{{ $side }}_alt" type="text" name="watch_banner_{{ $side }}_alt" value="{{ old('watch_banner_'.$side.'_alt', $settings['watch_banner_'.$side.'_alt']) }}" maxlength="255" placeholder="e.g. Book race-day hotels">
                @error('watch_banner_'.$side.'_alt')<span class="error-text">{{ $message }}</span>@enderror
            </div>
            @if (! empty($watchBanners[$side]['image']))
                <div class="field span-2"><label class="check-row"><input type="checkbox" name="remove_watch_banner_{{ $side }}" value="1" @checked(old('remove_watch_banner_'.$side))> Remove {{ strtolower($label) }} (placeholder will be shown)</label></div>
            @endif
        </div>
        @endforeach
    </section>
    <div class="sticky-actions">
        <button class="btn btn-primary" type="submit">Save settings</button>
        <a class="btn btn-ghost" href="{{ url('/') }}" target="_blank" rel="noopener">View homepage</a>
    </div>
</form>
@endsection
