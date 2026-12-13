{{-- Blog post form. Expects $guide, $categories, $action, $method. --}}
<form method="POST" action="{{ $action }}" enctype="multipart/form-data">
    @csrf
    @if (($method ?? 'POST') !== 'POST') @method($method) @endif
    <input type="hidden" name="body_format" value="{{ old('body_format', $guide->body_format ?? 'markdown') }}">

    <section class="card form-section">
        <div class="form-section-head"><span class="step">1</span><h2>Post details</h2></div>
        <p class="card-sub">Title, category and summary shown on the guides page and in search results.</p>
        <div class="form-grid">
            <div class="field span-2">
                <label for="title">Title *</label>
                <input id="title" type="text" name="title" value="{{ old('title', $guide->title) }}" required maxlength="255"
                       placeholder="e.g. Cheltenham Festival Visitor Guide" class="{{ $errors->has('title') ? 'is-invalid' : '' }}">
                @error('title')<span class="error-text">{{ $message }}</span>@enderror
            </div>
            <div class="field">
                <label for="slug">Slug</label>
                <input id="slug" type="text" name="slug" value="{{ old('slug', $guide->slug) }}" maxlength="255"
                       placeholder="e.g. cheltenham-festival-visitor-guide" class="{{ $errors->has('slug') ? 'is-invalid' : '' }}">
                <p class="help">Leave empty to auto-generate from the title. Used in the URL: /guides/your-slug</p>
                @error('slug')<span class="error-text">{{ $message }}</span>@enderror
            </div>
            <div class="field">
                <label for="category">Category *</label>
                <input id="category" type="text" name="category" value="{{ old('category', $guide->category) }}" required maxlength="100"
                       list="guide-categories" placeholder="e.g. Visitor Guides" class="{{ $errors->has('category') ? 'is-invalid' : '' }}">
                <datalist id="guide-categories">
                    @foreach ($categories as $category)<option value="{{ $category }}"></option>@endforeach
                </datalist>
                @error('category')<span class="error-text">{{ $message }}</span>@enderror
            </div>
            <div class="field">
                <label for="tags">Tags</label>
                <input id="tags" type="text" name="tags" value="{{ old('tags', $guide->tags) }}" maxlength="255"
                       placeholder="cheltenham, tickets, travel">
                <p class="help">Comma-separated, optional.</p>
                @error('tags')<span class="error-text">{{ $message }}</span>@enderror
            </div>
            <div class="field">
                <label for="author">Author</label>
                <input id="author" type="text" name="author" value="{{ old('author', $guide->author) }}" maxlength="255">
                @error('author')<span class="error-text">{{ $message }}</span>@enderror
            </div>
            <div class="field span-2">
                <label for="excerpt">Excerpt *</label>
                <textarea id="excerpt" name="excerpt" rows="3" required maxlength="500"
                          placeholder="One or two sentences shown on cards and in search results."
                          class="{{ $errors->has('excerpt') ? 'is-invalid' : '' }}">{{ old('excerpt', $guide->excerpt) }}</textarea>
                @error('excerpt')<span class="error-text">{{ $message }}</span>@enderror
            </div>
        </div>
    </section>

    <section class="card form-section">
        <div class="form-section-head"><span class="step">2</span><h2>Content</h2></div>
        <p class="card-sub">Plain text with simple formatting. Non-betting site: visitor guides, tickets, travel and legal how-to-watch only — never betting, tips or odds.</p>
        <div class="field">
            <label for="body">Body *</label>
            <textarea id="body" name="body" rows="16" required
                      placeholder="Write the post here. Blank line = new paragraph."
                      class="{{ $errors->has('body') ? 'is-invalid' : '' }}">{{ old('body', $guide->body) }}</textarea>
            <p class="help">
                Formatting: <code>## Heading</code>, <code>### Sub-heading</code>, <code>**bold**</code>,
                <code>*italic*</code>, <code>- list item</code>, <code>[link text](https://example.com)</code>.
                Raw HTML is not allowed and will be shown as text.
                @if (($guide->body_format ?? 'markdown') === 'html')
                    This is an older seeded guide containing HTML; keep the HTML tags as they are.
                @endif
            </p>
            @error('body')<span class="error-text">{{ $message }}</span>@enderror
        </div>
    </section>

    <section class="card form-section">
        <div class="form-section-head"><span class="step">3</span><h2>Featured image</h2></div>
        <p class="card-sub">Thumbnail shown on cards, the post hero and social shares (og:image).</p>
        @include('admin.partials.thumbnail-field', ['model' => $guide])
    </section>

    <section class="card form-section">
        <div class="form-section-head"><span class="step">4</span><h2>SEO</h2></div>
        <p class="card-sub">Leave empty to use the title and excerpt automatically.</p>
        <div class="form-grid">
            <div class="field span-2">
                <label for="seo_title">SEO title</label>
                <input id="seo_title" type="text" name="seo_title" value="{{ old('seo_title', $guide->seo_title) }}" maxlength="255"
                       placeholder="Aim for 50–60 characters">
                @error('seo_title')<span class="error-text">{{ $message }}</span>@enderror
            </div>
            <div class="field span-2">
                <label for="meta_description">Meta description</label>
                <textarea id="meta_description" name="meta_description" rows="2" maxlength="320"
                          placeholder="Aim for 140–160 characters">{{ old('meta_description', $guide->meta_description) }}</textarea>
                @error('meta_description')<span class="error-text">{{ $message }}</span>@enderror
            </div>
            <div class="field">
                <label for="focus_keyword">Focus keyword</label>
                <input id="focus_keyword" type="text" name="focus_keyword" value="{{ old('focus_keyword', $guide->focus_keyword) }}" maxlength="255"
                       placeholder="e.g. cheltenham festival guide">
                @error('focus_keyword')<span class="error-text">{{ $message }}</span>@enderror
            </div>
        </div>
    </section>

    <section class="card form-section">
        <div class="form-section-head"><span class="step">5</span><h2>Publishing</h2></div>
        <div class="form-grid">
            <div class="field">
                <label for="status">Status *</label>
                <select id="status" name="status" required>
                    <option value="draft" @selected(old('status', $guide->status) === 'draft')>Draft — hidden from the site</option>
                    <option value="published" @selected(old('status', $guide->status) === 'published')>Published — visible on /guides</option>
                </select>
                @error('status')<span class="error-text">{{ $message }}</span>@enderror
            </div>
            <div class="field">
                <label class="check-row">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $guide->is_featured))>
                    ★ Featured post (shown first on /guides)
                </label>
            </div>
        </div>
    </section>

    <div class="sticky-actions">
        <button class="btn btn-primary" type="submit">Save blog post</button>
        <a class="btn btn-ghost" href="{{ route('admin.blog-posts.index') }}">Cancel</a>
    </div>
</form>
