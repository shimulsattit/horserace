<?php
namespace App\Models\Concerns;
use Illuminate\Support\Facades\Storage;
/** Featured/thumbnail image: uploaded file wins, then external URL. */
trait HasThumbnail {
    public function thumbnailUrl(): ?string {
        if (! empty($this->image_path)) return Storage::disk('public')->url($this->image_path);
        return ! empty($this->image_url) ? $this->image_url : null;
    }
    public function hasThumbnail(): bool { return $this->thumbnailUrl() !== null; }
    public function thumbnailAlt(string $fallback = ''): string {
        return trim((string) ($this->image_alt ?? '')) ?: $fallback;
    }
    /** Absolute URL for og:image; falls back to the branded default. */
    public function ogImageUrl(): string {
        $url = $this->thumbnailUrl();
        if (! $url) return asset('images/og-default.png');
        return str_starts_with($url, 'http') ? $url : url($url);
    }
}
