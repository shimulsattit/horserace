<?php

namespace App\Http\Controllers;

use App\Models\ApiMeeting;
use App\Models\Event;
use App\Models\Guide;
use App\Models\Racecourse;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(Request $request): View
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

        // Date filter for the "Today & Upcoming Races" section only;
        // the rest of the homepage is unchanged. Same rules as the
        // schedule pages: each event's own timezone, multi-day
        // festivals on every day they run.
        $selectedDate = $this->parseScheduleDate($request->query('date'));
        if ($selectedDate) {
            $dateEvents = $this->manualEventsOnDate(null, $selectedDate);
            $dateMeetings = $this->meetingsOnDate(null, $selectedDate);
            [$previousDate, $nextDate] = $this->nearestScheduleDates(null, $selectedDate);
        } else {
            $dateEvents = $dateMeetings = collect();
            $previousDate = $nextDate = null;
        }
        $today = now('Europe/London')->startOfDay();
        $dateOptions = collect(range(0, 6))->map(fn (int $i) => $today->copy()->addDays($i));

        return view('home', compact(
            'upcoming', 'uk', 'us', 'guides', 'fixtures',
            'soonEvents', 'ukSoon', 'usSoon', 'hasTodayMeetings',
            'upcomingEvents', 'ukEvents', 'usEvents',
            'selectedDate', 'dateEvents', 'dateMeetings',
            'dateOptions', 'today', 'previousDate', 'nextDate'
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

    public function schedule(?string $country = null, ?Request $request = null): View
    {
        $request ??= request();
        $selectedDate = $this->parseScheduleDate($request->query('date'));

        if ($selectedDate) {
            $events = $this->meetingsOnDate($country, $selectedDate);
            $manualEvents = $this->manualEventsOnDate($country, $selectedDate);
            [$previousDate, $nextDate] = $this->nearestScheduleDates($country, $selectedDate);
        } else {
            $events = $this->upcomingMeetings($country);

            // Manually uploaded schedule (admin CRUD / CSV import).
            // Drafts never appear publicly.
            $manualEvents = Event::published()->with('racecourse')
                ->where('ends_at', '>=', now())
                ->when($country, fn ($q) => $q->where('country_code', strtoupper($country)))
                ->orderBy('starts_at')
                ->get();
            $previousDate = $nextDate = null;
        }

        // Quick-pick buttons: today, tomorrow and the next five days.
        // "Today" follows UK time, the earlier of the two markets.
        $today = now('Europe/London')->startOfDay();
        $dateOptions = collect(range(0, 6))->map(fn (int $i) => $today->copy()->addDays($i));

        return view('schedule', [
            'events' => $events,
            'manualEvents' => $manualEvents,
            'country' => $country ? strtoupper($country) : null,
            'selectedDate' => $selectedDate,
            'dateOptions' => $dateOptions,
            'today' => $today,
            'previousDate' => $previousDate,
            'nextDate' => $nextDate,
        ]);
    }

    /** Strict YYYY-MM-DD only; anything else means "no date filter". */
    private function parseScheduleDate(mixed $value): ?Carbon
    {
        if (! is_string($value) || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return null;
        }

        try {
            $date = Carbon::createFromFormat('!Y-m-d', $value);
        } catch (\Throwable) {
            return null;
        }

        return $date && $date->format('Y-m-d') === $value ? $date : null;
    }

    /** Synced meetings on one calendar date (their local meeting date). */
    private function meetingsOnDate(?string $country, Carbon $date)
    {
        if (! Schema::hasTable('api_meetings')) {
            return collect();
        }

        return ApiMeeting::query()
            ->whereDate('meeting_date', $date->toDateString())
            ->when($country, fn ($q) => $q->where(
                'country_code',
                strtoupper($country) === 'UK' ? 'gb' : 'us'
            ))
            ->orderBy('venue_name')
            ->get();
    }

    /**
     * Manual events covering the chosen date in each event's own timezone,
     * so a US evening meeting is not shifted onto the wrong day and
     * multi-day festivals appear on every day they run.
     */
    private function manualEventsOnDate(?string $country, Carbon $date)
    {
        $day = $date->toDateString();

        return Event::published()->with('racecourse')
            ->when($country, fn ($q) => $q->where('country_code', strtoupper($country)))
            // Wide UTC window first; exact local-date check in PHP below.
            ->where('starts_at', '<', $date->copy()->addDays(2))
            ->where('ends_at', '>=', $date->copy()->subDay())
            ->orderBy('starts_at')
            ->get()
            ->filter(function (Event $event) use ($day) {
                $tz = $event->effectiveTimezone();

                return $event->starts_at->copy()->setTimezone($tz)->toDateString() <= $day
                    && $event->ends_at->copy()->setTimezone($tz)->toDateString() >= $day;
            })
            ->values();
    }

    /**
     * Closest dates before/after the chosen one that actually have a
     * meeting or event, for the empty-state links. Dataset is small
     * (daily meetings + major fixtures), so a plain scan is fine.
     *
     * @return array{0: ?Carbon, 1: ?Carbon}
     */
    private function nearestScheduleDates(?string $country, Carbon $date): array
    {
        $day = $date->toDateString();
        $dates = collect();

        Event::published()->with('racecourse')
            ->when($country, fn ($q) => $q->where('country_code', strtoupper($country)))
            ->get()
            ->each(function (Event $event) use ($dates) {
                $tz = $event->effectiveTimezone();
                $dates->push($event->starts_at->copy()->setTimezone($tz)->toDateString());
                $dates->push($event->ends_at->copy()->setTimezone($tz)->toDateString());
            });

        if (Schema::hasTable('api_meetings')) {
            ApiMeeting::query()
                ->when($country, fn ($q) => $q->where(
                    'country_code',
                    strtoupper($country) === 'UK' ? 'gb' : 'us'
                ))
                ->pluck('meeting_date')
                ->each(fn ($d) => $dates->push(Carbon::parse($d)->toDateString()));
        }

        $dates = $dates->unique()->sort()->values();

        $previous = $dates->filter(fn (string $d) => $d < $day)->last();
        $next = $dates->first(fn (string $d) => $d > $day);

        return [
            $previous ? Carbon::createFromFormat('!Y-m-d', $previous) : null,
            $next ? Carbon::createFromFormat('!Y-m-d', $next) : null,
        ];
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

    /**
     * Honest "how to watch" landing page for one event: hero banner
     * with a play button that reveals the sign-up / watch button
     * (affiliate link when set, otherwise the official page), flanked
     * by two admin-managed banner slots. RaceDay Journal does not
     * stream races, so the page never pretends to be a player.
     * noindex,follow + canonical to the event page (set in the view).
     */
    public function watch(string $slug): View
    {
        $event = Event::published()->with('racecourse')->where('slug', $slug)->firstOrFail();

        return view('events.watch', [
            'event' => $event,
            'banners' => AdminSettingsController::watchBanners(),
        ]);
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
        $email = AdminSettingsController::contactEmail();
        $mail = '<a href="mailto:'.e($email).'">'.e($email).'</a>';
        $updated = '14 December 2026';

        return [
            'about' => [
                'title' => 'About RaceDay Journal',
                'description' => 'RaceDay Journal is an independent guide to UK and US horse racing schedules, major events, racecourses and visitor information.',
                'updated' => $updated,
                'body' => '<p class="lead">RaceDay Journal is an independent publication for people who go racing — and for people who watch from home. We cover horse racing in the United Kingdom and the United States: when meetings happen, where they are, how to get there, what to wear, and how to watch legally.</p>'
                .'<h2>What we publish</h2><ul><li><strong>Race schedules</strong> for UK and US meetings, with start times shown in each racecourse\'s local time zone.</li><li><strong>Major event guides</strong> to meetings such as the Cheltenham Festival, Grand National, Royal Ascot, Epsom Derby, Kentucky Derby, Preakness Stakes, Belmont Stakes and Breeders\' Cup.</li><li><strong>Racecourse visitor guides</strong> covering tickets, enclosures, travel, parking, hotels and dress codes.</li><li><strong>Beginner guides</strong> that explain racing in plain language: reading a racecard, race types, distances, going and surfaces.</li><li><strong>How-to-watch guides</strong> that point readers to official broadcasters and legal streaming options in their country.</li></ul>'
                .'<h2>What we do not publish</h2><p>We do not publish betting tips, odds, or predictions, and we do not operate or promote a bookmaker. RaceDay Journal is written for racegoers and viewers, not for gambling. If you are looking for a betting site, this is not one.</p>'
                .'<h2>Independent status</h2><p>RaceDay Journal is not an official website for any racecourse, event, racing authority or broadcaster, and we are not affiliated with or endorsed by them unless explicitly stated. Event and racecourse names are used only to describe the meetings we cover. Schedules can change at short notice, so always confirm details with the racecourse or organiser before travelling or buying tickets.</p>'
                .'<h2>Our editorial approach</h2><p>We check event dates and details against official racecourse and organiser information, show the local time zone for every event, and update pages when details change. Finished events are updated rather than deleted, so the same page stays useful before and after race day. You can read more in our <a href="/editorial-policy">Editorial Policy</a>, including how we handle corrections.</p>'
                .'<h2>How the site is funded</h2><p>RaceDay Journal is free to read. Some ticket, hotel, travel and streaming links are affiliate links: if you book through them we may earn a commission at no extra cost to you. Advertising may also appear on the site. Commercial relationships never decide which events we cover or what we write — see our <a href="/affiliate-disclosure">Affiliate Disclosure</a>.</p>'
                .'<h2>Get in touch</h2><p>Spotted an error, or have a question about a guide? Email us at '.$mail.' or use our <a href="/contact">contact page</a>. Reader corrections help keep the schedules accurate for everyone.</p>',
            ],
            'contact' => [
                'title' => 'Contact Us',
                'description' => 'How to contact the RaceDay Journal team about schedules, guides, corrections and partnerships.',
                'updated' => $updated,
                'body' => ($email
                    ? '<div class="contact-card"><h2>Email the RaceDay Journal team</h2><p>For corrections to a schedule or guide, partnership enquiries, or general questions, email us at:</p><p><a class="btn btn-primary" href="mailto:'.e($email).'">'.e($email).'</a></p><p class="contact-note">We aim to reply within 2–3 working days. Corrections to race times and event details are prioritised.</p></div>'
                    : '<div class="contact-card"><h2>Contact inbox opening soon</h2><p>Our monitored contact inbox is being set up and will be published here shortly. In the meantime, please use the help links below — most schedule and visitor questions are answered in our guides.</p><p class="contact-note">A monitored contact email is required before advertising and partnership enquiries can be handled, so this page will be updated as soon as the inbox is live.</p></div>')
                .'<h2>Before you write</h2><ul><li><strong>Reporting an error?</strong> Include the page address, what is wrong, the correct information, and where you saw it. We check corrections against the racecourse or organiser.</li><li><strong>Ticket or booking problem?</strong> We do not sell tickets. Please contact the racecourse or the ticket seller named on your confirmation.</li><li><strong>Partnership or advertising enquiry?</strong> Tell us who you are, what you are proposing, and which pages it relates to.</li></ul>'
                .'<h2>Quick help</h2><ul><li><a href="/schedule">Race schedule</a> — upcoming UK and US meetings with local start times.</li><li><a href="/guides/how-to-buy-horse-racing-tickets">How to buy horse racing tickets</a></li><li><a href="/guides/horse-racing-dress-code">Horse racing dress code guide</a></li><li><a href="/guides/how-to-watch-horse-racing-live">How to watch horse racing legally</a></li><li><a href="/about">About RaceDay Journal</a> and our <a href="/editorial-policy">Editorial Policy</a></li></ul>'
                .'<p>We read every message, but as a small independent publication we cannot always reply individually to general questions already answered in our <a href="/guides">guides</a>.</p>',
            ],
            'privacy-policy' => [
                'title' => 'Privacy Policy',
                'description' => 'How RaceDay Journal handles cookies, analytics and advertising, including Google advertising cookies and opt-out options.',
                'updated' => $updated,
                'body' => '<p class="lead">This policy explains, in plain language, what data RaceDay Journal collects, why, and the choices you have. Questions about this policy can be sent to '.$mail.' or via our <a href="/contact">contact page</a>.</p>'
                .'<h2>Who we are</h2><p>RaceDay Journal (racedayjournal.com) is an independent guide to UK and US horse racing schedules, events and race-day visitor information. We are the data controller for the limited personal data described below.</p>'
                .'<h2>Data we collect</h2><ul><li><strong>Usage data:</strong> pages visited, approximate location (country/region), device and browser type, and referring pages, collected through cookies and similar technologies for analytics and, where enabled, advertising.</li><li><strong>Contact data:</strong> if you email us, your email address and the contents of your message, used only to reply and to act on corrections.</li><li><strong>Preferences:</strong> small settings such as your cookie-consent choice, stored in your browser.</li></ul><p>We do not ask for payment details, we do not run user accounts for readers, and we do not sell personal data.</p>'
                .'<h2>Cookies</h2><p>Cookies are small text files stored by your browser. We use essential cookies/preferences so the site works and remembers your choices. With your consent where required, analytics and advertising cookies help us understand which guides are useful and keep the site free to read. You can block or delete cookies in your browser settings; the site will still work, although some preferences may not be remembered.</p>'
                .'<h2>Google advertising (AdSense) and DoubleClick cookies</h2><p>Third-party vendors, including Google, use cookies to serve ads based on a user\'s prior visits to this website or other websites. Google\'s use of advertising cookies — including the DoubleClick cookie — enables it and its partners to serve ads to users based on their visit to this site and/or other sites on the Internet.</p><p>You may opt out of personalised advertising by visiting <a href="https://adssettings.google.com" rel="noopener">Google Ads Settings</a>. You can also opt out of some third-party vendors\' use of cookies for personalised advertising by visiting <a href="https://www.aboutads.info/choices/" rel="noopener">aboutads.info</a> or <a href="https://www.youronlinechoices.eu/" rel="noopener">Your Online Choices</a> (Europe). Visitors in the UK and EEA will be shown a consent banner before advertising cookies are set, once advertising is live, and can withdraw consent at any time through that banner or browser settings.</p>'
                .'<h2>Affiliate links</h2><p>When you click an affiliate link (for example to a ticket, hotel, travel or streaming partner), that partner may set its own cookies to record the referral and any commission. Their privacy policy applies once you leave this site. See our <a href="/affiliate-disclosure">Affiliate Disclosure</a>.</p>'
                .'<h2>Analytics</h2><p>We may use privacy-respecting analytics to understand which guides are useful and how readers find the site. Analytics data is aggregated and is not used to identify individual readers.</p>'
                .'<h2>How long we keep data</h2><p>Contact emails are kept only as long as needed to handle your message and any correction. Cookie lifetimes vary by type and provider; advertising cookies are controlled by the vendor that set them.</p>'
                .'<h2>Your rights (UK GDPR / GDPR)</h2><p>If you are in the UK or EEA, you have rights to access, correct, delete, restrict or object to the processing of your personal data, and to data portability where applicable. To exercise these rights, email '.$mail.' or contact us via the <a href="/contact">contact page</a>. You also have the right to complain to your local data protection authority (in the UK, the Information Commissioner\'s Office).</p>'
                .'<h2>California privacy rights (CCPA/CPRA)</h2><p>California residents may request to know what personal information we collect, request deletion, and opt out of the “sale” or “sharing” of personal information. We do not sell personal information. Advertising cookies may be considered “sharing” for cross-context behavioural advertising; you can opt out using the Google and industry links above or your browser settings.</p>'
                .'<h2>Children</h2><p>RaceDay Journal is written for adults planning a race day. We do not knowingly collect personal data from children. If you believe a child has contacted us, please tell us at '.$mail.' and we will delete the message.</p>'
                .'<h2>Changes to this policy</h2><p>We may update this policy when our practices or legal requirements change. The “last updated” date at the top of this page will change, and significant changes will be noted here.</p>',
            ],
            'terms' => [
                'title' => 'Terms & Conditions',
                'description' => 'Terms for using RaceDay Journal: independent guide, schedule accuracy, external links and liability.',
                'updated' => $updated,
                'body' => '<p class="lead">By using RaceDay Journal you agree to these terms. If you do not agree, please do not use the site.</p>'
                .'<h2>Independent guide</h2><p>RaceDay Journal is an independent guide. We are not affiliated with, or endorsed by, any racecourse, event organiser, racing authority or broadcaster unless explicitly stated. Event and racecourse names and trademarks belong to their owners and are used only to describe the meetings we cover.</p>'
                .'<h2>Accuracy of schedules and guides</h2><p>Schedules, race times, ticket information and visitor details are provided in good faith and checked against official sources, but they can change at short notice — meetings are moved, races are rescheduled, and enclosures sell out. Always confirm details with the official racecourse or event organiser before travelling or buying tickets. Nothing on this site is a guarantee that a meeting will take place as listed.</p>'
                .'<h2>No betting services</h2><p>We do not offer betting, tips, odds or gambling services, and nothing on this site is financial or betting advice.</p>'
                .'<h2>External and affiliate links</h2><p>External links, including affiliate links to ticket, hotel, travel and streaming partners, lead to third-party websites. Their terms, prices and privacy policies apply once you leave this site, and we are not responsible for their content or for any purchase you make with them. See our <a href="/affiliate-disclosure">Affiliate Disclosure</a>.</p>'
                .'<h2>Intellectual property</h2><p>Our guides, schedules presentation, logo and original images are the property of RaceDay Journal. You may share links to our pages and quote short extracts with attribution. You may not copy or republish substantial parts of the site, or scrape it to build a competing service, without written permission.</p>'
                .'<h2>Acceptable use</h2><p>You agree not to misuse the site, attempt to gain unauthorised access, interfere with its operation, or use it for unlawful purposes.</p>'
                .'<h2>Liability</h2><p>To the fullest extent permitted by law, RaceDay Journal is not liable for losses arising from reliance on schedule or visitor information, from cancelled or changed meetings, or from third-party websites and purchases. Nothing in these terms limits liability that cannot be limited by law.</p>'
                .'<h2>Contact</h2><p>Questions about these terms can be sent to '.$mail.'.</p>'
                .'<h2>Changes</h2><p>We may update these terms from time to time. The “last updated” date at the top of this page shows the current version.</p>',
            ],
            'affiliate-disclosure' => [
                'title' => 'Affiliate Disclosure',
                'description' => 'How affiliate links work on RaceDay Journal and how they support our free guides.',
                'updated' => $updated,
                'body' => '<p class="lead">RaceDay Journal is free to read. Affiliate links are one of the ways the site pays for itself — this page explains how they work.</p>'
                .'<h2>What an affiliate link is</h2><p>Some buttons and links on RaceDay Journal — for example ticket, hotel, travel, hospitality and streaming partners — are affiliate links. If you click one and make a purchase or start a subscription, we may earn a commission. It costs you nothing extra: the price you pay is the same as going direct.</p>'
                .'<h2>How we label them</h2><p>Affiliate buttons are labelled honestly (for example “Tickets” or “How to watch”), pages carrying them show a disclosure note, and the links carry the appropriate <code>rel="sponsored nofollow"</code> attributes for search engines. A “Watch Live” button is only used where the destination genuinely provides live viewing or an official how-to-watch page — RaceDay Journal does not stream races itself.</p>'
                .'<h2>Independence</h2><p>Affiliate relationships do not decide which events we cover, what we write in our guides, or what we recommend. We cover the meetings racegoers care about whether or not a partner link exists, and where no affiliate link is available we link to the official racecourse or organiser page instead.</p>'
                .'<h2>Cookies</h2><p>Affiliate partners may set cookies to record that you arrived from RaceDay Journal. See our <a href="/privacy-policy">Privacy Policy</a> for details and opt-out options.</p>'
                .'<h2>Questions</h2><p>If you have a question about a partner link, email '.$mail.' or use our <a href="/contact">contact page</a>.</p>',
            ],
            'editorial-policy' => [
                'title' => 'Editorial Policy',
                'description' => 'How RaceDay Journal researches, writes, updates and corrects its schedules and guides.',
                'updated' => $updated,
                'body' => '<p class="lead">Our guides are written for racegoers and viewers: when events happen, where they are, how to get there, what to wear, and how to watch legally.</p>'
                .'<h2>Accuracy and sources</h2><p>We check event dates and details against official racecourse and organiser information, show the local time zone for every event, and flag provisional or to-be-confirmed times instead of inventing them. Daily schedules are added from official or licensed sources, and major-event dates are verified against organiser pages.</p>'
                .'<h2>Updates</h2><p>Schedule and event pages are reviewed as meetings approach and updated when dates, times or visitor details change. Finished events are updated with results rather than deleted, so the same page remains useful before and after race day.</p>'
                .'<h2>Corrections</h2><p>If we make a mistake, we correct it promptly. Readers can report errors by emailing '.$mail.' or through our <a href="/contact">contact page</a> — please include the page address and the correct information. Significant corrections are noted on the page.</p>'
                .'<h2>Independence</h2><p>We do not publish betting tips or odds, and commercial partnerships do not influence our editorial coverage. Affiliate links are labelled, and the existence of a partner link never decides which events we cover or what we recommend. See our <a href="/affiliate-disclosure">Affiliate Disclosure</a>.</p>'
                .'<h2>Images and data</h2><p>We use only images and data we have the right to publish. Where a photograph is illustrative rather than a picture of the actual event, it is not presented as documentary coverage of that meeting.</p>'
                .'<h2>Who writes RaceDay Journal</h2><p>Content is produced by the RaceDay Journal team and reviewed before publication. Learn more <a href="/about">about us</a>.</p>',
            ],
        ];
    }
}
