@extends('admin.layout')

@section('title', 'Blog Posts | RaceDay Journal Admin')
@section('heading', 'Blog Posts')
@section('subheading', 'Guides and blog posts. Published posts appear on /guides; drafts stay hidden.')

@section('topbar-actions')
    <a class="btn btn-primary" href="{{ route('admin.blog-posts.create') }}">＋ Add Blog Post</a>
@endsection

@section('content')
<section class="card">
    <div class="card-head">
        <div>
            <h2>Posts</h2>
            <p class="card-sub">Showing {{ $guides->count() }} of {{ $totalGuides }} blog posts.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('admin.blog-posts.create') }}">＋ Add blog post</a>
    </div>

    <form method="GET" action="{{ route('admin.blog-posts.index') }}" class="filter-bar">
        <div class="field search">
            <label for="filter-q">Search</label>
            <input id="filter-q" type="text" name="q" value="{{ $filters['q'] }}" placeholder="Post title or slug…">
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
            <label for="filter-category">Category</label>
            <select id="filter-category" name="category">
                <option value="">All categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category }}" @selected($filters['category'] === $category)>{{ $category }}</option>
                @endforeach
            </select>
        </div>
        <div class="field" style="flex:0">
            <button class="btn btn-green" type="submit">Filter</button>
        </div>
        @if ($filters['q'] !== '' || $filters['status'] !== '' || $filters['category'] !== '')
            <div class="field" style="flex:0">
                <a class="btn btn-ghost" href="{{ route('admin.blog-posts.index') }}">Clear</a>
            </div>
        @endif
    </form>

    @if ($guides->isEmpty())
        <div class="empty-state">
            <span class="empty-icon">✎</span>
            <strong>No blog posts found</strong>
            @if ($totalGuides > 0)
                Try a different search or clear the filters.
            @else
                Add your first blog post to get started.
            @endif
        </div>
    @else
        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr><th>Post</th><th>Category</th><th>Published</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                @foreach ($guides as $guide)
                    <tr>
                        <td>
                            <strong>{{ $guide->title }}</strong>
                            @if ($guide->is_featured) <span class="badge badge-featured">★ Featured</span> @endif
                            <div class="cell-sub">/guides/{{ $guide->slug }}</div>
                        </td>
                        <td><span class="badge badge-country">{{ $guide->category }}</span></td>
                        <td>{{ $guide->published_at?->format('M j, Y') ?? '—' }}</td>
                        <td><span class="badge badge-{{ $guide->status === 'published' ? 'published' : 'draft' }}">{{ $guide->status === 'published' ? 'Published' : 'Draft' }}</span></td>
                        <td>
                            <div class="row-actions">
                                <a class="btn btn-secondary btn-sm" href="{{ route('admin.blog-posts.edit', $guide) }}">Edit</a>
                                @if ($guide->status === 'published')
                                    <a class="btn btn-ghost btn-sm" href="{{ route('guides.show', $guide->slug) }}" target="_blank" rel="noopener">View ↗</a>
                                @endif
                                <form method="POST" action="{{ route('admin.blog-posts.destroy', $guide) }}"
                                      onsubmit="return confirm('Delete this blog post permanently?')">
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
@endsection
