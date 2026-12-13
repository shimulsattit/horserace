<?php

namespace App\Http\Controllers;

use App\Models\ApiMeeting;
use App\Models\Event;
use App\Models\Guide;
use App\Models\Racecourse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        // Public schedule shows only real synced meetings (api_meetings),
        // never seeded demo events. Safin, 2026-12-12: no demo data.
        $meetings = $this->upcomingMeetings();
        $upcoming = $meetings->take(6);
        $uk = $meetings->where('country_code', 'gb')->take(4);
        $us = $meetings->where('country_code', 'us')->take(4);
        $guides = Guide::published()->orderByDesc('is_featured')->orderByDesc('published_at')->take(6)->get();
        $fixtures = Event::published()->with('racecourse')->orderBy('starts_at')->get();
        // Manually uploaded upcoming events (incl. curated major fixtures).
        $manualUpcoming = $fixtures->filter(fn (Event $e) => $e->ends_at >= now())->values();
        // Meetings in the next 7 days are the real "Today & Upcoming" cards.
        // They must win over the major-event fallback, otherwise today's
        // manually added meetings sit under a "no meetings today" note.
        $soonEvents = $manualUpcoming
            ->filter(fn (Event $e) => $e->starts_at <= now()->addDays(7))
            ->values();
        $ukSoon = $soonEvents->where('country_code', 'UK')->take(4)->values();
        $usSoon = $soonEvents->where('country_code', 'US')->take(4)->values();
        // "Today" is judged in each meeting's own timezone, not server time.
        $hasTodayMeetings = $soonEvents->contains(fn (Event $e) => $e->isToday())
            || $meetings->contains(function (ApiMeeting $m) {
                $tz = $m->timezone ?: 'UTC';

                return $m->status() === 'live'
                    || $m->meeting_date->toDateString() === now($tz)->toDateString();
            });
        // Major-event fallback, only when nothing is on in the next 7 days,
        // so the sections are never bare empty text.
        $upcomingEvents = $manualUpcoming->take(6)->values();
        $ukEvents = $manualUpcoming->where('country_code', 'UK')->take(2)->values();
        $usEvents = $manualUpcoming->where('country_code', 'US')->take(2)->values();

        return view('home', compact(
            'upcoming', 'uk', 'us', 'guides', 'fixtures',
            'soonEvents', 'ukSoon', 'usSoon', 'hasTodayMeetings',
            'upcomingEvents', 'ukEvents', 'usEvents'
        ));
    }

    /** Real meetings from today onward, soonest first. Empty until first sync. */
    private function upcomingMeetings(?string $countryLabel = null)
    {
        if (! Schema::hasTable('api_meetings')) {
            return collect();
        }

        return ApiMeeting::query()
            ->whereDate('meeting_date', '>=', now()->toDateString())
            ->when($countryLabel, fn ($q) => $q->where(
                'country_code',
                strtoupper($countryLabel) === 'UK' ? 'gb' : 'us'
            ))
            ->orderBy('meeting_date')
            ->orderBy('venue_name')
            ->get()
            ->reject(fn (ApiMeeting $m) => $m->status() === 'finished')
            ->values();
    }

    public function schedule(?string $country = null): View
    {
        $events = $this->upcomingMeetings($country);

        // Manually uploaded schedule (admin CRUD / CSV import).
        // Drafts never appear publicly.
        $manualEvents = Event::published()->with('racecourse')
            ->where('ends_at', '>=', now())
            ->when($country, fn ($q) => $q->where('country_code', strtoupper($country)))
            ->orderBy('starts_at')
            ->get();

        return view('schedule', [
            'events' => $events,
            'manualEvents' => $manualEvents,
            'country' => $country ? strtoupper($country) : null,
        ]);
    }

    public function events(): View
    {
        $events = $this->upcomingMeetings();
        // Curated major-event posts (internal-link hub for event pages).
        $fixtures = Event::published()->with('racecourse')->orderBy('starts_at')->get();

        return view('events.index', compact('events', 'fixtures'));
    }

    public function event(string $slug): View
    {
        $event = Event::published()->with(['racecourse', 'runners'])->where('slug', $slug)->firstOrFail();

        // Specific internal links from the SEO map (config/seo.php):
        // related major events and the guides that match this event.
        $seo = config('seo.events.'.$slug, []);
        $relatedEvents = Event::published()->with('racecourse')
            ->whereIn('slug', $seo['related_events'] ?? [])
            ->orderBy('starts_at')->get();
        $relatedGuides = Guide::published()->whereIn('slug', $seo['related_guides'] ?? [])->get();
        if ($relatedGuides->isEmpty()) {
            $relatedGuides = Guide::published()->orderByDesc('published_at')->take(3)->get();
        }

        return view('events.show', compact('event', 'relatedGuides', 'relatedEvents'));
    }

    public function racecourse(string $slug): View
    {
        $racecourse = Racecourse::with(['events' => fn ($q) => $q->published(), 'events.racecourse'])->where('slug', $slug)->firstOrFail();

        return view('racecourses.show', compact('racecourse'));
    }

    public function guides(): View
    {
        $guides = Guide::published()->orderByDesc('is_featured')->orderByDesc('published_at')->get();

        return view('guides.index', compact('guides'));
    }

    public function guide(string $slug): View
    {
        $guide = Guide::published()->where('slug', $slug)->firstOrFail();
        $relatedGuides = Guide::published()->where('id', '!=', $guide->id)
            ->orderByRaw('CASE WHEN category = ? THEN 0 ELSE 1 END', [$guide->category])
            ->orderByDesc('published_at')->take(3)->get();

        return view('guides.show', compact('guide', 'relatedGuides'));
    }

    public function trust(string $page): View
    {
        $pages = $this->trustPages();
        abort_unless(isset($pages[$page]), 404);

        return view('trust', ['page' => $pages[$page], 'slug' => $page]);
    }

    public function sitemap(): Response
    {
        // Indexable public pages only — /admin is deliberately excluded.
        $static = [
            '/', '/schedule', '/uk/schedule', '/us/schedule', '/events', '/guides',
            '/about', '/contact', '/privacy-policy', '/terms',
            '/affiliate-disclosure', '/editorial-policy',
        ];
        $urls = collect($static)->map(fn ($path) => ['loc' => url($path), 'lastmod' => null]);

        // Curated fixture pages (real, official-source verified) are
        // indexable; daily meetings come from the FormFav sync.
        foreach (Event::published()->get() as $event) {
            $urls->push([
                'loc' => url('/events/'.$event->slug),
                'lastmod' => $event->updated_at?->toAtomString(),
            ]);
        }
        foreach (Racecourse::all() as $course) {
            $urls->push([
                'loc' => url('/racecourses/'.$course->slug),
                'lastmod' => $course->updated_at?->toAtomString(),
            ]);
        }
        foreach (Guide::published()->get() as $guide) {
            $urls->push([
                'loc' => url('/guides/'.$guide->slug),
                'lastmod' => ($guide->updated_at ?? $guide->published_at)?->toAtomString(),
            ]);
        }

        $xml = view('sitemap', ['urls' => $urls])->render();

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }

    public function robots(): Response
    {
        $body = "User-agent: *\nAllow: /\nDisallow: /admin\n\nSitemap: ".url('/sitemap.xml')."\n";

        return response($body, 200, ['Content-Type' => 'text/plain']);
    }

    private function trustPages(): array
    {
        return [
            'about' => [
                'title' => 'About RaceDay Journal',
                'description' => 'RaceDay Journal is an independent guide to UK and US horse racing schedules, major events, racecourses and visitor information.',
                'body' => '<p>RaceDay Journal is an independent publication covering horse racing in the United Kingdom and the United States. We publish schedules for major race meetings, guides to famous events such as the Cheltenham Festival, Grand National, Royal Ascot, Kentucky Derby and Breeders\' Cup, and practical visitor information about tickets, travel, hotels and dress codes.</p><h2>What we do</h2><p>Our aim is simple: help racegoers and viewers plan a race day without wading through betting sites. That means clear schedules shown in each racecourse\'s local time, honest visitor guides written for first-time and returning racegoers, and straightforward explanations of how to watch racing legally in your country.</p><h2>What we do not do</h2><p>We are not an official body for any racecourse, event or racing authority, and we do not offer betting services, tips or odds. Event names are used only to describe the meetings we cover. Race times can change; always confirm details with the racecourse before travelling.</p><h2>How the site is funded</h2><p>RaceDay Journal is free to read. Some ticket, hotel, travel and streaming links are affiliate links, and we may earn a commission if you book through them, at no extra cost to you. See our <a href="/affiliate-disclosure">Affiliate Disclosure</a> and <a href="/editorial-policy">Editorial Policy</a> for how we keep coverage independent.</p>',
            ],
            'contact' => [
                'title' => 'Contact Us',
                'description' => 'How to contact the RaceDay Journal team about schedules, guides, corrections and partnerships.',
                'body' => (config('adsense.contact_email')
                    ? '<p>For corrections to a schedule or guide, partnership enquiries, or general questions, email us at <a href="mailto:'.e(config('adsense.contact_email')).'">'.e(config('adsense.contact_email')).'</a>.</p>'
                    : '<p>For corrections to a schedule or guide, partnership enquiries, or general questions, please check back shortly — our monitored contact inbox is being set up.</p>') . '<p>Please include the page address you are writing about so we can find and fix any error quickly. If you are reporting an incorrect race time or event detail, tell us the correct information and where you saw it, and we will check it against the racecourse or organiser.</p><p>We read every message, but as a small independent publication we cannot always reply individually to general questions that are already answered in our <a href="/guides">guides</a>.</p>',
            ],
            'privacy-policy' => [
                'title' => 'Privacy Policy',
                'description' => 'How RaceDay Journal handles cookies, analytics and advertising, including Google advertising cookies and opt-out options.',
                'body' => '<p>This page explains, in plain language, what data this website collects and why. Questions about this policy can be sent via our <a href="/contact">contact page</a>.</p><h2>Cookies and advertising</h2><p>Third party vendors, including Google, use cookies to serve ads based on a user\'s prior visits to this website or other websites. Google\'s use of advertising cookies enables it and its partners to serve ads to users based on their visit to this site and/or other sites on the Internet.</p><p>Users may opt out of personalised advertising by visiting <a href="https://adssettings.google.com" rel="noopener">Google Ads Settings</a>. Alternatively, users can opt out of some third-party vendors\' use of cookies for personalised advertising by visiting <a href="https://www.aboutads.info/choices/" rel="noopener">aboutads.info</a>. You can also block or delete cookies in your browser settings; the site will still work, although some preferences may not be remembered.</p><h2>Analytics and contact</h2><p>We may use privacy-respecting analytics to understand which guides are useful. If you email us, we use your address only to reply. We do not sell personal data.</p><h2>Affiliate links</h2><p>When you click an affiliate link (for example to a ticket, hotel or streaming partner), that partner may set its own cookies to record the referral. Their privacy policy applies once you leave this site. See our <a href="/affiliate-disclosure">Affiliate Disclosure</a>.</p><h2>Your choices</h2><p>Visitors in the UK and EEA will be shown a consent banner before advertising cookies are set, once advertising is live. You can withdraw consent at any time through that banner or your browser settings.</p>',
            ],
            'terms' => [
                'title' => 'Terms & Conditions',
                'description' => 'Terms for using RaceDay Journal: independent guide, schedule accuracy, external links and liability.',
                'body' => '<p>RaceDay Journal is an independent guide. We are not affiliated with, or endorsed by, any racecourse, event organiser or racing authority unless explicitly stated.</p><p>Schedules, race times and visitor information are provided in good faith but can change at short notice. Always confirm details with the official racecourse or event organiser before travelling or buying tickets.</p><p>External links, including affiliate links, lead to third-party websites whose terms and privacy policies apply once you leave this site.</p>',
            ],
            'affiliate-disclosure' => [
                'title' => 'Affiliate Disclosure',
                'description' => 'How affiliate links work on RaceDay Journal and how they support our free guides.',
                'body' => '<p>Some buttons and links on RaceDay Journal — for example ticket, hotel, travel and streaming partners — are affiliate links. If you click one and make a purchase or subscription, we may earn a commission at no extra cost to you.</p><p>Affiliate relationships do not decide which events we cover or what we write in our guides. We label affiliate buttons clearly and mark them for search engines with the appropriate link attributes.</p>',
            ],
            'editorial-policy' => [
                'title' => 'Editorial Policy',
                'description' => 'How RaceDay Journal researches, writes, updates and corrects its schedules and guides.',
                'body' => '<p>Our guides are written for racegoers and viewers: when events happen, where they are, how to get there, what to wear, and how to watch legally.</p><h2>Accuracy and updates</h2><p>We check event details against official racecourse and organiser information, show the local time zone for every event, and update pages when dates or details change. Schedule pages are reviewed as meetings approach, and finished events are updated with results rather than deleted, so the same page remains useful before and after race day.</p><h2>Corrections</h2><p>If we make a mistake, we correct it promptly. Readers can report errors through our <a href="/contact">contact page</a>; significant corrections are noted on the page.</p><h2>Independence</h2><p>We do not publish betting tips or odds, and commercial partnerships do not influence our editorial coverage. Affiliate links are labelled, and the existence of a partner link never decides which events we cover or what we recommend.</p><h2>Images and data</h2><p>We use only images and data we have the right to publish. Daily schedules come from licensed or official sources, and major-event dates are checked against organiser pages.</p>',
            ],
        ];
    }
}
