<article class="guide-card">
    @include('partials.thumbnail', ['item' => $guide, 'title' => $guide->title, 'label' => $guide->category, 'href' => route('guides.show', $guide->slug)])
    <span class="badge badge-country">{{ $guide->category }}</span>
    <h3><a href="{{ route('guides.show', $guide->slug) }}">{{ $guide->title }}</a></h3>
    <p>{{ $guide->excerpt }}</p>
    <p class="event-meta">By {{ $guide->author }} · {{ $guide->published_at?->format('M j, Y') }}</p>
</article>
