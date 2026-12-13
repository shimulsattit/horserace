{{-- Featured image field. Expects $model (Guide|Event) with thumbnailUrl(). --}}
<div class="form-grid">
    <div class="field span-2">
        <span class="field-label">Current thumbnail</span>
        @if ($model->thumbnailUrl())
            <img class="thumb-preview" src="{{ $model->thumbnailUrl() }}" alt="{{ $model->thumbnailAlt('Current thumbnail') }}">
        @else
            <div class="thumb-preview thumb-preview-empty">No image yet — a branded fallback thumbnail is shown on the site.</div>
        @endif
    </div>
    <div class="field">
        <label for="thumbnail">Upload image (JPG, PNG or WebP, max 3 MB)</label>
        <input id="thumbnail" type="file" name="thumbnail" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
               class="{{ $errors->has('thumbnail') ? 'is-invalid' : '' }}">
        <p class="help">Recommended 1200 × 675 px (16:9). Only use images you have the right to publish.</p>
        @error('thumbnail')<span class="error-text">{{ $message }}</span>@enderror
    </div>
    <div class="field">
        <label for="image_url">…or image URL</label>
        <input id="image_url" type="url" name="image_url" value="{{ old('image_url', $model->image_url) }}"
               placeholder="https://…" class="{{ $errors->has('image_url') ? 'is-invalid' : '' }}">
        <p class="help">Uploading a file replaces the URL and vice versa.</p>
        @error('image_url')<span class="error-text">{{ $message }}</span>@enderror
    </div>
    <div class="field span-2">
        <label for="image_alt">Image alt text</label>
        <input id="image_alt" type="text" name="image_alt" value="{{ old('image_alt', $model->image_alt) }}" maxlength="255"
               placeholder="Describe the image for accessibility and SEO">
        @error('image_alt')<span class="error-text">{{ $message }}</span>@enderror
    </div>
    @if ($model->thumbnailUrl())
        <div class="field span-2">
            <label class="check-row">
                <input type="checkbox" name="remove_image" value="1" @checked(old('remove_image'))>
                Remove current image (branded fallback will be shown)
            </label>
        </div>
    @endif
</div>
