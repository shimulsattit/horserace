<?php
namespace App\Http\Controllers;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
/** Site settings: homepage hero image + text. Admin-only via routes. */
class AdminSettingsController extends Controller {
    public const DEFAULT_CONTACT_EMAIL = 'hello@racedayjournal.com';
    public const DEFAULTS = [
        'hero_eyebrow' => 'Independent racing guide',
        'hero_heading' => 'UK & US Horse Racing Schedule, Events and Race Guides',
        'hero_subheading' => 'Plan your race day: upcoming meetings, major festivals, racecourse visitor guides, tickets, travel and how to watch legally.',
        'hero_button_primary_text' => 'View Race Schedule',
        'hero_button_secondary_text' => 'Major Events',
    ];
    public function edit(): View {
        $settings = [];
        foreach (self::DEFAULTS as $key => $default) $settings[$key] = Setting::get($key, $default);
        $settings['hero_image_url'] = Setting::get('hero_image_url');
        $settings['hero_image_path'] = Setting::get('hero_image_path');
        $settings['hero_image_alt'] = Setting::get('hero_image_alt');
        $settings['google_site_verification'] = Setting::get('google_site_verification');
        $settings['contact_email'] = self::contactEmail();
        foreach (['left', 'right'] as $side) {
            foreach (['image_url', 'link', 'alt'] as $field) {
                $settings["watch_banner_{$side}_{$field}"] = Setting::get("watch_banner_{$side}_{$field}");
            }
        }
        return view('admin.settings.edit', ['settings' => $settings, 'heroImage' => self::heroImageUrl(), 'watchBanners' => self::watchBanners()]);
    }
    public function update(Request $request): RedirectResponse {
        $data = $request->validate([
            'hero_eyebrow' => ['nullable','string','max:120'],
            'hero_heading' => ['required','string','max:200'],
            'hero_subheading' => ['nullable','string','max:500'],
            'hero_button_primary_text' => ['nullable','string','max:60'],
            'hero_button_secondary_text' => ['nullable','string','max:60'],
            'hero_image' => ['nullable','file','image','mimes:jpg,jpeg,png,webp','max:5120'],
            'hero_image_url' => ['nullable','url','max:2048'],
            'hero_image_alt' => ['nullable','string','max:255'],
            'remove_hero_image' => ['nullable','boolean'],
            'google_site_verification' => ['nullable','string','max:500'],
            'contact_email' => ['nullable','email','max:255'],
            'watch_banner_left_image' => ['nullable','file','image','mimes:jpg,jpeg,png,webp','max:5120'],
            'watch_banner_left_image_url' => ['nullable','url','max:2048'],
            'watch_banner_left_link' => ['nullable','url','max:2048'],
            'watch_banner_left_alt' => ['nullable','string','max:255'],
            'remove_watch_banner_left' => ['nullable','boolean'],
            'watch_banner_right_image' => ['nullable','file','image','mimes:jpg,jpeg,png,webp','max:5120'],
            'watch_banner_right_image_url' => ['nullable','url','max:2048'],
            'watch_banner_right_link' => ['nullable','url','max:2048'],
            'watch_banner_right_alt' => ['nullable','string','max:255'],
            'remove_watch_banner_right' => ['nullable','boolean'],
        ]);
        // Accept either the bare code or the whole <meta ...> tag pasted
        // from Search Console; store only the code itself.
        $verification = trim((string) ($data['google_site_verification'] ?? ''));
        if (preg_match('/content=["\']([^"\']+)["\']/i', $verification, $m)) {
            $verification = trim($m[1]);
        }
        if ($verification !== '' && ! preg_match('/^[A-Za-z0-9_-]+$/', $verification)) {
            return back()->withInput()->withErrors([
                'google_site_verification' => 'Paste the verification code only, or the full meta tag from Search Console.',
            ]);
        }
        Setting::set('google_site_verification', $verification ?: null);
        Setting::set('contact_email', trim((string) ($data['contact_email'] ?? '')) ?: null);
        foreach (array_keys(self::DEFAULTS) as $key) {
            Setting::set($key, trim((string) ($data[$key] ?? '')) ?: self::DEFAULTS[$key]);
        }
        Setting::set('hero_image_alt', trim((string) ($data['hero_image_alt'] ?? '')) ?: null);
        $oldPath = Setting::get('hero_image_path');
        if ($request->boolean('remove_hero_image')) {
            if ($oldPath) Storage::disk('public')->delete($oldPath);
            Setting::set('hero_image_path', null); Setting::set('hero_image_url', null);
        } elseif ($request->hasFile('hero_image')) {
            if ($oldPath) Storage::disk('public')->delete($oldPath);
            Setting::set('hero_image_path', $request->file('hero_image')->store('hero', 'public'));
            Setting::set('hero_image_url', null);
        } elseif (! empty($data['hero_image_url'])) {
            if ($oldPath) Storage::disk('public')->delete($oldPath);
            Setting::set('hero_image_path', null);
            Setting::set('hero_image_url', trim($data['hero_image_url']));
        }
        foreach (['left', 'right'] as $side) {
            Setting::set("watch_banner_{$side}_link", trim((string) ($data["watch_banner_{$side}_link"] ?? '')) ?: null);
            Setting::set("watch_banner_{$side}_alt", trim((string) ($data["watch_banner_{$side}_alt"] ?? '')) ?: null);
            $oldBannerPath = Setting::get("watch_banner_{$side}_image_path");
            if ($request->boolean("remove_watch_banner_{$side}")) {
                if ($oldBannerPath) Storage::disk('public')->delete($oldBannerPath);
                Setting::set("watch_banner_{$side}_image_path", null);
                Setting::set("watch_banner_{$side}_image_url", null);
            } elseif ($request->hasFile("watch_banner_{$side}_image")) {
                if ($oldBannerPath) Storage::disk('public')->delete($oldBannerPath);
                Setting::set("watch_banner_{$side}_image_path", $request->file("watch_banner_{$side}_image")->store('watch-banners', 'public'));
                Setting::set("watch_banner_{$side}_image_url", null);
            } elseif (! empty($data["watch_banner_{$side}_image_url"])) {
                if ($oldBannerPath) Storage::disk('public')->delete($oldBannerPath);
                Setting::set("watch_banner_{$side}_image_path", null);
                Setting::set("watch_banner_{$side}_image_url", trim($data["watch_banner_{$side}_image_url"]));
            }
        }
        return redirect()->route('admin.settings.edit')->with('status', 'Site settings saved. Homepage hero updated.');
    }
    public static function heroImageUrl(): ?string {
        $path = Setting::get('hero_image_path');
        if ($path) return Storage::disk('public')->url($path);
        return Setting::get('hero_image_url') ?: null;
    }
    /** Search Console code: admin setting wins over the .env value. */
    public static function googleSiteVerification(): ?string {
        $code = Setting::get('google_site_verification') ?: config('seo.google_site_verification');
        $code = trim((string) $code);
        return $code !== '' ? $code : null;
    }
    /** Contact email: admin setting wins, then .env CONTACT_EMAIL, then default. */
    public static function contactEmail(): string {
        foreach ([Setting::get('contact_email'), config('adsense.contact_email')] as $email) {
            $email = trim((string) $email);
            if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) return $email;
        }
        return self::DEFAULT_CONTACT_EMAIL;
    }
    /** Watch-page side banners: image (upload wins, then URL), link, alt. */
    public static function watchBanners(): array {
        $banners = [];
        foreach (['left', 'right'] as $side) {
            $path = Setting::get("watch_banner_{$side}_image_path");
            $banners[$side] = [
                'image' => $path ? Storage::disk('public')->url($path) : (Setting::get("watch_banner_{$side}_image_url") ?: null),
                'link' => Setting::get("watch_banner_{$side}_link") ?: null,
                'alt' => Setting::get("watch_banner_{$side}_alt") ?: null,
            ];
        }
        return $banners;
    }
    public static function heroText(string $key): string {
        return Setting::get($key, self::DEFAULTS[$key] ?? '') ?? '';
    }
}
