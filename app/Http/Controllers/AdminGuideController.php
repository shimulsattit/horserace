<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesThumbnailUpload;
use App\Models\Guide;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Blog/guide post management from the admin panel.
 *
 * Protected by the `auth` + `admin` middleware in routes/web.php.
 * Non-betting site: visitor guides, tickets, travel and legal
 * how-to-watch content only — never betting, tips or odds.
 */
class AdminGuideController extends Controller
{
    use HandlesThumbnailUpload;

    public function index(Request $request): View
    {
        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'status' => (string) $request->query('status', ''),
            'category' => trim((string) $request->query('category', '')),
        ];

        $guides = Guide::query()
            ->when($filters['q'] !== '', fn ($query) => $query->where(
                fn ($sub) => $sub->where('title', 'like', '%'.$filters['q'].'%')
                    ->orWhere('slug', 'like', '%'.$filters['q'].'%')
            ))
            ->when(in_array($filters['status'], ['draft', 'published'], true),
                fn ($query) => $query->where('status', $filters['status']))
            ->when($filters['category'] !== '',
                fn ($query) => $query->where('category', $filters['category']))
            ->orderByDesc('is_featured')
            ->orderByDesc('published_at')
            ->orderByDesc('updated_at')
            ->get();

        return view('admin.guides.index', [
            'guides' => $guides,
            'filters' => $filters,
            'totalGuides' => Guide::count(),
            'categories' => $this->categories(),
        ]);
    }

    public function create(): View
    {
        return view('admin.guides.create', [
            'guide' => new Guide([
                'status' => 'draft',
                'author' => 'RaceDay Journal Team',
                'body_format' => 'markdown',
            ]),
            'categories' => $this->categories(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $guide = Guide::create($this->validatedGuideData($request));
        $this->applyThumbnail($request, $guide, 'thumbnails/guides');

        return redirect()->route('admin.blog-posts.index')
            ->with('status', "Blog post \"{$guide->title}\" created ({$guide->status}).");
    }

    public function edit(Guide $guide): View
    {
        return view('admin.guides.edit', [
            'guide' => $guide,
            'categories' => $this->categories(),
        ]);
    }

    public function update(Request $request, Guide $guide): RedirectResponse
    {
        $guide->update($this->validatedGuideData($request, $guide));
        $this->applyThumbnail($request, $guide, 'thumbnails/guides');

        return redirect()->route('admin.blog-posts.index')
            ->with('status', "Blog post \"{$guide->title}\" updated ({$guide->status}).");
    }

    public function destroy(Guide $guide): RedirectResponse
    {
        $title = $guide->title;
        $this->deleteUploadedThumbnail($guide);
        $guide->delete();

        return redirect()->route('admin.blog-posts.index')
            ->with('status', "Blog post \"{$title}\" deleted.");
    }

    /** @return string[] */
    private function categories(): array
    {
        return Guide::query()->distinct()->orderBy('category')
            ->pluck('category')->filter()->values()->all();
    }

    private function validatedGuideData(Request $request, ?Guide $guide = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable', 'string', 'max:255',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('guides', 'slug')->ignore($guide?->id),
            ],
            'category' => ['required', 'string', 'max:100'],
            'tags' => ['nullable', 'string', 'max:255'],
            'excerpt' => ['required', 'string', 'max:500'],
            'body' => ['required', 'string'],
            'author' => ['nullable', 'string', 'max:255'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'focus_keyword' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'is_featured' => ['nullable', 'boolean'],
        ] + $this->thumbnailRules());

        unset($data['thumbnail'], $data['image_url'], $data['image_alt'], $data['remove_image']);
        $data['slug'] = ($data['slug'] ?? null) ?: $this->uniqueSlug($data['title'], $guide);
        $data['author'] = ($data['author'] ?? null) ?: 'RaceDay Journal Team';
        $data['is_featured'] = $request->boolean('is_featured');
        // Admin-written posts always use the safe markdown subset;
        // seeded HTML guides keep their format when edited unchanged
        // only if the editor leaves the format field as-is.
        $data['body_format'] = $guide && $guide->body_format === 'html'
            && $request->input('body_format') === 'html'
            ? 'html'
            : 'markdown';

        if ($data['status'] === 'published' && ! $guide?->published_at) {
            $data['published_at'] = now();
        }

        return $data;
    }

    private function uniqueSlug(string $title, ?Guide $guide = null): string
    {
        $base = Str::slug($title) ?: 'blog-post';
        $slug = $base;
        $suffix = 2;

        while (Guide::where('slug', $slug)
            ->when($guide, fn ($q) => $q->where('id', '!=', $guide->id))
            ->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
