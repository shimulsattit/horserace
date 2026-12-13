<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

/**
 * Write the embedded brand assets (logo + favicons) as physical files
 * into public/, so static-file servers (nginx/aaPanel) can serve them
 * directly with a 200 status.
 *
 *   php artisan raceday:brand-assets
 */
class BrandAssets extends Command
{
    protected $signature = 'raceday:brand-assets';

    protected $description = 'Write embedded logo/favicon files into public/ for static serving';

    public function handle(): int
    {
        $map = [
            'logo-mark.b64.txt' => public_path('images/logo-mark.png'),
            'favicon-ico.b64.txt' => public_path('favicon.ico'),
            'favicon-32.b64.txt' => public_path('favicon-32.png'),
            'favicon-192.b64.txt' => public_path('apple-touch-icon.png'),
        ];

        foreach ($map as $source => $target) {
            $encoded = File::get(resource_path('brand/'.$source));
            File::ensureDirectoryExists(dirname($target));
            File::put($target, base64_decode($encoded));
            $this->line('Wrote '.$target);
        }

        return self::SUCCESS;
    }
}
