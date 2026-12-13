<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;

/**
 * Applies the expanded SEO event-post content from config/seo.php to
 * the curated fixture events. Only guide_body is touched: affiliate
 * and ticket links, dates and official URLs are left exactly as they
 * are, so this is safe to run on a live database.
 *
 *   php artisan db:seed --class=SeoContentSeeder
 */
class SeoContentSeeder extends Seeder
{
    public function run(): void
    {
        foreach (config('seo.events', []) as $slug => $seo) {
            if (empty($seo['body'])) {
                continue;
            }

            Event::where('slug', $slug)->update(['guide_body' => $seo['body']]);
        }
    }
}
