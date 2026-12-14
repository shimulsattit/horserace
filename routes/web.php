<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminSettingsController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminEventController;
use App\Http\Controllers\AdminGuideController;
use App\Http\Controllers\SiteController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/schedule', [SiteController::class, 'schedule'])->name('schedule');
Route::get('/uk/schedule', fn (Request $request) => app(SiteController::class)->schedule('uk', $request))->name('schedule.uk');
Route::get('/us/schedule', fn (Request $request) => app(SiteController::class)->schedule('us', $request))->name('schedule.us');
Route::get('/events', [SiteController::class, 'events'])->name('events');
Route::get('/events/{slug}', [SiteController::class, 'event'])->name('events.show');
Route::get('/events/{slug}/watch', [SiteController::class, 'watch'])->name('events.watch');
Route::get('/racecourses/{slug}', [SiteController::class, 'racecourse'])->name('racecourses.show');
Route::get('/guides', [SiteController::class, 'guides'])->name('guides');
Route::get('/guides/{slug}', [SiteController::class, 'guide'])->name('guides.show');

foreach (['about', 'contact', 'privacy-policy', 'terms', 'affiliate-disclosure', 'editorial-policy'] as $page) {
    Route::get('/'.$page, fn () => app(SiteController::class)->trust($page))->name('trust.'.$page);
}

Route::get('/sitemap.xml', [SiteController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SiteController::class, 'robots'])->name('robots');

// Admin: login required, and the account must have is_admin = true.
// Create the first admin on the server with: php artisan raceday:create-admin
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->middleware('throttle:5,1')->name('admin.login.store');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin');
    Route::post('/admin/events/{event}', [AdminController::class, 'updateEvent'])->name('admin.events.update');
    Route::post('/admin/default', [AdminController::class, 'updateDefault'])->name('admin.default.update');

    // Manual event schedule (no API): CRUD + CSV import.
    Route::get('/admin/manual-events', [AdminEventController::class, 'index'])->name('admin.manual-events.index');
    Route::get('/admin/manual-events/create', [AdminEventController::class, 'create'])->name('admin.manual-events.create');
    Route::post('/admin/manual-events', [AdminEventController::class, 'store'])->name('admin.manual-events.store');
    Route::get('/admin/manual-events/template', [AdminEventController::class, 'template'])->name('admin.manual-events.template');
    Route::post('/admin/manual-events/import', [AdminEventController::class, 'import'])->name('admin.manual-events.import');
    Route::get('/admin/manual-events/{event}/edit', [AdminEventController::class, 'edit'])->name('admin.manual-events.edit');
    Route::put('/admin/manual-events/{event}', [AdminEventController::class, 'update'])->name('admin.manual-events.update');
    Route::delete('/admin/manual-events/{event}', [AdminEventController::class, 'destroy'])->name('admin.manual-events.destroy');

    // Blog/guide posts: CRUD with draft/published.
    Route::get('/admin/blog-posts', [AdminGuideController::class, 'index'])->name('admin.blog-posts.index');
    Route::get('/admin/blog-posts/create', [AdminGuideController::class, 'create'])->name('admin.blog-posts.create');
    Route::post('/admin/blog-posts', [AdminGuideController::class, 'store'])->name('admin.blog-posts.store');
    Route::get('/admin/blog-posts/{guide}/edit', [AdminGuideController::class, 'edit'])->name('admin.blog-posts.edit');
    Route::put('/admin/blog-posts/{guide}', [AdminGuideController::class, 'update'])->name('admin.blog-posts.update');
    Route::delete('/admin/blog-posts/{guide}', [AdminGuideController::class, 'destroy'])->name('admin.blog-posts.destroy');
    Route::get('/admin/settings', [AdminSettingsController::class, 'edit'])->name('admin.settings.edit');
    Route::put('/admin/settings', [AdminSettingsController::class, 'update'])->name('admin.settings.update');
});

// Social share image, served from an embedded copy so deployments that
// cannot upload binary files still have a working og:image.
Route::get('/images/og-default.png', function () {
    $encoded = file_get_contents(resource_path('og-default.b64.txt'));
    return response(base64_decode($encoded), 200, [
        'Content-Type' => 'image/png',
        'Cache-Control' => 'public, max-age=2592000',
    ]);
})->name('og-image');

// Brand assets (logo + favicons), embedded as base64 text for the same
// reason: binary files cannot travel through the git snapshot deploy, so
// a plain `git pull` on the server is enough to publish the logo.
$brandAsset = function (string $file, string $type) {
    $encoded = file_get_contents(resource_path('brand/'.$file));
    return response(base64_decode($encoded), 200, [
        'Content-Type' => $type,
        'Cache-Control' => 'public, max-age=2592000, immutable',
    ]);
};
Route::get('/images/logo-mark.png', fn () => $brandAsset('logo-mark.b64.txt', 'image/png'))->name('brand.logo');
Route::get('/favicon.ico', fn () => $brandAsset('favicon-ico.b64.txt', 'image/x-icon'))->name('brand.favicon');
Route::get('/favicon-32.png', fn () => $brandAsset('favicon-32.b64.txt', 'image/png'))->name('brand.favicon32');
Route::get('/apple-touch-icon.png', fn () => $brandAsset('favicon-192.b64.txt', 'image/png'))->name('brand.apple-touch-icon');
// Versioned, extensionless URLs are what the templates reference.
// On the aaPanel/nginx host, requests ending in .png/.ico are handled
// by the static-file location: the PHP route body was served but with
// a 404 status, so browsers discarded the logo/favicon. Extensionless
// paths always reach Laravel and return 200 with the image body.
// `php artisan raceday:brand-assets` also writes physical files into
// public/ for hosts that prefer static serving.
Route::get('/images/logo-v2', fn () => $brandAsset('logo-mark.b64.txt', 'image/png'))->name('brand.logo-v2');
Route::get('/favicon-v2', fn () => $brandAsset('favicon-ico.b64.txt', 'image/x-icon'))->name('brand.favicon-v2');
Route::get('/favicon-32-v2', fn () => $brandAsset('favicon-32.b64.txt', 'image/png'))->name('brand.favicon32-v2');
Route::get('/apple-touch-icon-v2', fn () => $brandAsset('favicon-192.b64.txt', 'image/png'))->name('brand.apple-touch-icon-v2');

// ads.txt: only published once a real AdSense publisher ID is configured.
Route::get('/ads.txt', function () {
    $publisher = config('adsense.publisher_id');
    abort_unless($publisher, 404);
    $id = str_starts_with($publisher, 'ca-') ? substr($publisher, 3) : $publisher;
    return response("google.com, {$id}, DIRECT, f08c47fec0942fa0\n", 200, ['Content-Type' => 'text/plain']);
})->name('ads-txt');
