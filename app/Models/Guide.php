<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use App\Models\Concerns\HasThumbnail;
use Illuminate\Database\Eloquent\Model;

class Guide extends Model
{
    use HasThumbnail;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'is_featured' => 'boolean',
        ];
    }

    /** Only published posts are visible on the public site. */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    /**
     * Render the body safely.
     *
     * Seeded guides (body_format = html) contain trusted editor HTML.
     * Posts written in the admin panel use a small markdown subset:
     * everything is escaped first, so raw HTML/scripts can never run.
     * Supported: ## / ### headings, **bold**, *italic*, - lists,
     * [text](https://…) links and blank-line paragraphs.
     */
    public function renderedBody(): string
    {
        if (($this->body_format ?? 'html') === 'html') {
            return (string) $this->body;
        }

        $lines = preg_split("/\r\n|\r|\n/", trim((string) $this->body)) ?: [];
        $html = '';
        $inList = false;

        foreach ($lines as $line) {
            $line = trim($line);

            if (str_starts_with($line, '- ')) {
                if (! $inList) {
                    $html .= '<ul>';
                    $inList = true;
                }
                $html .= '<li>'.$this->inlineMarkdown(substr($line, 2)).'</li>';
                continue;
            }

            if ($inList) {
                $html .= '</ul>';
                $inList = false;
            }

            if ($line === '') {
                continue;
            }

            if (str_starts_with($line, '### ')) {
                $html .= '<h3>'.$this->inlineMarkdown(substr($line, 4)).'</h3>';
            } elseif (str_starts_with($line, '## ')) {
                $html .= '<h2>'.$this->inlineMarkdown(substr($line, 3)).'</h2>';
            } else {
                $html .= '<p>'.$this->inlineMarkdown($line).'</p>';
            }
        }

        if ($inList) {
            $html .= '</ul>';
        }

        return $html;
    }

    private function inlineMarkdown(string $text): string
    {
        $escaped = e($text);

        // Links first (http/https only), then emphasis.
        $escaped = preg_replace(
            '/\[([^\]]+)\]\((https?:\/\/[^\s)]+)\)/',
            '<a href="$2" rel="noopener">$1</a>',
            $escaped
        ) ?? $escaped;
        $escaped = preg_replace('/\*\*([^*]+)\*\*/', '<strong>$1</strong>', $escaped) ?? $escaped;
        $escaped = preg_replace('/\*([^*]+)\*/', '<em>$1</em>', $escaped) ?? $escaped;

        return $escaped;
    }
}
