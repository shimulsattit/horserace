<?php

namespace App\Providers;

use App\Http\Controllers\AdminSettingsController;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Search Console verification code for the public layout head.
        // Computed here, not inline in Blade, and never allowed to break
        // public pages (e.g. a partial deploy or missing settings table).
        View::composer('layouts.app', function ($view) {
            try {
                $code = AdminSettingsController::googleSiteVerification();
                $contactEmail = AdminSettingsController::contactEmail();
            } catch (\Throwable) {
                $code = null;
                $contactEmail = AdminSettingsController::DEFAULT_CONTACT_EMAIL;
            }
            $view->with('googleVerification', $code);
            $view->with('contactEmail', $contactEmail);
        });
    }
}
