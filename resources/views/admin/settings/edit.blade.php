@extends('admin.layout')
@section('title', 'Site Settings')
@section('heading', 'Site Settings')
@section('subheading', 'Homepage hero image and text')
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
    <div class="sticky-actions">
        <button class="btn btn-primary" type="submit">Save settings</button>
        <a class="btn btn-ghost" href="{{ url('/') }}" target="_blank" rel="noopener">View homepage</a>
    </div>
</form>
@endsection
