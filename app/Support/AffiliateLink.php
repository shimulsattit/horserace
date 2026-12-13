<?php
namespace App\Support;
class AffiliateLink {
    /** Real partner URL only; placeholders (example.com) never render publicly. */
    public static function real(?string $url): ?string {
        if (!$url) return null;
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));
        if (!$host || $host === 'example.com' || str_ends_with($host, '.example.com')) return null;
        return $url;
    }
}
