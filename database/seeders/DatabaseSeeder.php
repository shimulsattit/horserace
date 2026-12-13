<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Guide;
use App\Models\Racecourse;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Curated real fixtures only — no sample/demo events and no fictional
     * runners (Safin, 2026-12-12: "no demo data").
     *
     * The eight 2027 fixtures below were verified against official
     * organiser pages on 2026-12-12; see
     * raceday-journal-2027-fixtures.json in the goal files for sources.
     * Where a start time is provisional or TBC, only the date is shown.
     * Daily UK/US meetings come from the FormFav sync (api_meetings).
     */
    public function run(): void
    {
        Setting::set('default_affiliate_url', 'https://example.com/watch-live');
        Setting::set('default_button_text', 'Watch Live');

        $cheltenham = Racecourse::updateOrCreate(['slug' => 'cheltenham'], [
            'name' => 'Cheltenham Racecourse', 'slug' => 'cheltenham',
            'city' => 'Cheltenham', 'country_code' => 'UK', 'timezone' => 'Europe/London',
            'description' => 'Home of the Cheltenham Festival, the best-known jump racing meeting in Britain, staged each March at Prestbury Park beneath the Cotswold hills.',
            'visitor_guide' => '<p>Cheltenham Spa station is about two miles from the course, with shuttle buses on race days. Book hotels early for Festival week, arrive well before the first race, and check the dress guidance for your enclosure before you travel.</p>',
        ]);
        $aintree = Racecourse::updateOrCreate(['slug' => 'aintree'], [
            'name' => 'Aintree Racecourse', 'slug' => 'aintree',
            'city' => 'Liverpool', 'country_code' => 'UK', 'timezone' => 'Europe/London',
            'description' => 'Aintree hosts the Grand National, the famous steeplechase run over distinctive spruce fences each spring.',
            'visitor_guide' => '<p>Aintree station on the Merseyrail network is a short walk from the course. Grand National day sells out, so buy tickets and plan trains well in advance.</p>',
        ]);
        $ascot = Racecourse::updateOrCreate(['slug' => 'ascot'], [
            'name' => 'Ascot Racecourse', 'slug' => 'ascot',
            'city' => 'Ascot', 'country_code' => 'UK', 'timezone' => 'Europe/London',
            'description' => 'Ascot is best known for Royal Ascot in June, five days of top-class flat racing with a famously smart dress code.',
            'visitor_guide' => '<p>Ascot station is a short walk from the course with direct trains from London Waterloo. Royal Ascot enclosures have strict dress codes, so read the guidance for your ticket type before the day.</p>',
        ]);
        $churchill = Racecourse::updateOrCreate(['slug' => 'churchill-downs'], [
            'name' => 'Churchill Downs', 'slug' => 'churchill-downs',
            'city' => 'Louisville, Kentucky', 'country_code' => 'US', 'timezone' => 'America/Kentucky/Louisville',
            'description' => 'Churchill Downs in Louisville is home to the Kentucky Derby, run each May beneath the track\'s twin spires.',
            'visitor_guide' => '<p>Derby week is Louisville\'s busiest of the year. Reserve hotels months ahead, expect road closures near the track, and consider the Kentucky Derby Museum on a quieter day.</p>',
        ]);
        $delMar = Racecourse::updateOrCreate(['slug' => 'del-mar'], [
            'name' => 'Del Mar Racetrack', 'slug' => 'del-mar',
            'city' => 'Del Mar, California', 'country_code' => 'US', 'timezone' => 'America/Los_Angeles',
            'description' => 'Del Mar, where the turf meets the surf, hosts summer racing and has staged the Breeders\' Cup World Championships.',
            'visitor_guide' => '<p>The Solana Beach COASTER station connects to the track by shuttle on race days. Coastal weather can cool quickly in the evening, so bring a layer.</p>',
        ]);

        $epsom = Racecourse::updateOrCreate(['slug' => 'epsom-downs'], [
            'name' => 'Epsom Downs Racecourse', 'slug' => 'epsom-downs',
            'city' => 'Epsom', 'country_code' => 'UK', 'timezone' => 'Europe/London',
            'description' => 'Epsom Downs hosts the Derby and the Oaks each early summer on its unique undulating course in Surrey.',
            'visitor_guide' => '<p>Epsom and Epsom Downs stations connect to London, with shuttle buses on Derby day. Roads around the Downs are restricted during the meeting, so public transport is strongly recommended.</p>',
        ]);
        $pimlico = Racecourse::updateOrCreate(['slug' => 'pimlico'], [
            'name' => 'Pimlico Race Course', 'slug' => 'pimlico',
            'city' => 'Baltimore, Maryland', 'country_code' => 'US', 'timezone' => 'America/New_York',
            'description' => 'Pimlico in Baltimore is home to the Preakness Stakes, the second leg of the American Triple Crown.',
            'visitor_guide' => '<p>Preakness day draws a large, relaxed crowd. Book Baltimore hotels early, check the track bag policy before travelling, and plan transport to and from the course in advance.</p>',
        ]);
        $belmont = Racecourse::updateOrCreate(['slug' => 'belmont-park'], [
            'name' => 'Belmont Park', 'slug' => 'belmont-park',
            'city' => 'Elmont, New York', 'country_code' => 'US', 'timezone' => 'America/New_York',
            'description' => 'Belmont Park in Elmont, New York hosts the Belmont Stakes, the final leg of the Triple Crown, and the 2027 Breeders\' Cup World Championships.',
            'visitor_guide' => '<p>Belmont Park is reached by train from New York City on major race days. Reserved seating is worth it for the Belmont Stakes and Breeders\' Cup weekend, and hotels should be booked as soon as dates are confirmed.</p>',
        ]);

        $now = Carbon::now('UTC');

        // Remove the old fictional sample events if an older database is
        // re-seeded; runners cascade-delete with their events.
        Event::whereIn('slug', [
            'breeders-cup-classic', 'cheltenham-festival-day-one',
            'kentucky-derby', 'grand-national', 'royal-ascot-gold-cup-day',
        ])->delete();

        // Eight curated 2027 fixtures, verified 2026-12-12 against the
        // official organiser pages in official_url. Starts/ends are the
        // local calendar dates; time_status controls whether a specific
        // start time may be published (none of these may, yet).
        $fixtures = [
            [$cheltenham, 'Cheltenham Festival 2027', 'cheltenham-festival-2027', 'UK',
             '2027-03-16', '2027-03-19', 'date_confirmed',
             'https://ppe.thejockeyclub.co.uk/cheltenham-festival/',
             'Four days of championship jump racing at Prestbury Park, closing with the Cheltenham Gold Cup.',
             '<p>The Festival is four days of championship jump racing. Gates open in the morning and the first race is usually early afternoon local time; confirm the 2027 race times on the official Cheltenham Festival pages before travelling. If you cannot attend, check official broadcaster and streaming listings in your country.</p><p>Staying nearby? Cheltenham hotels fill months ahead; nearby towns on the rail line can be better value.</p>'],
            [$aintree, 'Grand National Festival 2027', 'grand-national-festival-2027', 'UK',
             '2027-04-08', '2027-04-10', 'provisional',
             'https://www.thejockeyclub.co.uk/the-grand-national/about-the-event/',
             'Aintree\'s three-day spring meeting, climaxing with the Grand National on Saturday 10 April 2027.',
             '<p>Grand National day is the climax of Aintree\'s three-day meeting. Trains from Liverpool city centre are frequent but busy; allow plenty of time. The 2027 off time is provisional, so check the official Grand National pages before booking travel around it.</p>'],
            [$churchill, 'Kentucky Derby 2027 (153rd)', 'kentucky-derby-2027', 'US',
             '2027-05-01', '2027-05-01', 'tbd',
             'https://www.kentuckyderby.com/visit/derby-week-events/kentucky-derby/',
             'The 153rd Kentucky Derby at Churchill Downs, first leg of the 2027 Triple Crown. Post time to be confirmed.',
             '<p>The Derby is the centrepiece of a full day of racing at Churchill Downs. Tickets, hospitality and Louisville hotels should be booked as early as possible.</p><p>Watching from home? The 2027 post time is still to be confirmed; check official listings during Derby week and convert to your own time zone.</p>'],
            [$pimlico, 'Preakness Stakes 2027 (152nd)', 'preakness-stakes-2027', 'US',
             '2027-05-23', '2027-05-23', 'date_changed',
             'https://www.preakness.com/news/the-maryland-jockey-club-announces-changes-to-2027-preakness-week',
             'The 152nd Preakness Stakes at Pimlico moves to Sunday 23 May 2027, 22 days after the Kentucky Derby and 13 days before the Belmont Stakes.',
             '<p>Note the date change: in 2027 the Preakness leaves its traditional Saturday slot and runs on Sunday 23 May. Anyone planning the full Triple Crown trip should re-check hotels and travel for Baltimore against the new date, and confirm the post time on the official Preakness pages when it is announced.</p>'],
            [$epsom, 'Epsom Derby Festival 2027', 'epsom-derby-festival-2027', 'UK',
             '2027-06-04', '2027-06-05', 'provisional',
             'https://www.thejockeyclub.co.uk/epsom-derby/',
             'The Oaks on Friday 4 June and the Epsom Derby on Saturday 5 June 2027, the same day as the Belmont Stakes.',
             '<p>Derby Day at Epsom offers everything from the Hill in the centre of the course to grandstand enclosures and hospitality. Race times for 2027 are provisional; confirm them on the official Epsom Derby pages before travelling.</p>'],
            [$belmont, 'Belmont Stakes 2027 (159th)', 'belmont-stakes-2027', 'US',
             '2027-06-05', '2027-06-05', 'tbd',
             'https://www.nyra.com/belmont/news/hampton-water-named-official-rose-of-belmont-park-and-saratoga-race-course/',
             'The 159th Belmont Stakes at Belmont Park, final leg of the 2027 Triple Crown, on the same day as the Epsom Derby. Post time to be confirmed.',
             '<p>The Belmont festival runs 3-5 June 2027, with the Belmont Stakes itself on Saturday 5 June. Reserved seating and New York hotels should be booked early; confirm the post time through official NYRA listings when announced.</p>'],
            [$ascot, 'Royal Ascot 2027', 'royal-ascot-2027', 'UK',
             '2027-06-15', '2027-06-19', 'date_confirmed',
             'https://www.royalascot.org.uk/an-early-look-at-royal-ascot-2027/',
             'Five days of top-class flat racing at Ascot, 15-19 June 2027, including the Gold Cup.',
             '<p>Royal Ascot combines top-class flat racing with a strict dress code in the Royal Enclosure. Check the guidance for your enclosure and confirm 2027 race times on the official Royal Ascot pages before the day.</p>'],
            [$belmont, "Breeders' Cup World Championships 2027 (44th)", 'breeders-cup-2027', 'US',
             '2027-10-29', '2027-10-30', 'date_confirmed',
             'https://www.breederscup.com/news/2026/breeders-cup-unveils-logo-for-2027-world-championships',
             'The 44th Breeders\' Cup World Championships at Belmont Park, two days of championship racing ending with the Classic.',
             '<p>The Classic is the final and richest race of the Breeders\' Cup World Championships. If you are watching from home, check your local broadcaster or streaming provider listings for coverage in your country, and confirm start times in your own time zone before race day.</p><p>Visiting in person? Arrive early for security checks, keep your ticket and ID handy, and plan your journey home before the last race.</p>'],
        ];

        foreach ($fixtures as [$course, $name, $slug, $country, $startDate, $endDate, $timeStatus, $officialUrl, $description, $guideBody]) {
            Event::updateOrCreate(['slug' => $slug], [
                'racecourse_id' => $course->id, 'name' => $name,
                'country_code' => $country,
                'starts_at' => Carbon::parse($startDate, $course->timezone)->startOfDay()->utc(),
                'ends_at' => Carbon::parse($endDate, $course->timezone)->endOfDay()->utc(),
                'description' => $description,
                // Expanded SEO event post from config/seo.php (single
                // source of truth); falls back to the short guide above.
                'guide_body' => config('seo.events.'.$slug.'.body', $guideBody),
                'official_url' => $officialUrl, 'time_status' => $timeStatus,
                // No affiliate/ticket links yet: buttons fall back to the
                // official organiser page until Safin adds real links.
                'affiliate_url' => null, 'ticket_url' => null,
                'affiliate_button_text' => 'Watch Live',
                'is_featured' => true,
            ]);
        }

        $guides = [
            ['How to Buy Horse Racing Tickets', 'how-to-buy-horse-racing-tickets', 'Tickets',
             'Where to buy tickets for UK and US race meetings, what the enclosures mean, and how to avoid resale pitfalls.',
             '<p>For most UK meetings, the cheapest and safest route is the racecourse\'s own box office. Big festival days — Cheltenham, Royal Ascot, Grand National day — sell out, so join mailing lists and buy when tickets are released.</p><p>In the US, major race days such as the Kentucky Derby use reserved seating and hospitality packages that also sell early. Whatever you buy, check whether your ticket is general admission or a reserved seat, what the dress code is, and whether bags are restricted.</p><p>Only use authorised sellers. If a resale price looks far below face value, it is usually too good to be true.</p>'],
            ['Horse Racing Dress Code Explained', 'horse-racing-dress-code', 'Visitor Guide',
             'What to wear at Royal Ascot, Cheltenham and the Kentucky Derby, enclosure by enclosure.',
             '<p>Dress codes vary more by enclosure than by racecourse. Royal Ascot\'s Royal Enclosure is the strictest in British racing, while many UK courses simply ask for smart casual and ban sportswear in hospitality areas.</p><p>In the US, the Kentucky Derby is famous for hats and bright colours, but general admission is relaxed. Wherever you go, comfortable shoes matter: racecourses involve a lot of walking and standing on grass.</p><p>Always check the guidance printed with your ticket, because rules are enforced at the gate.</p>'],
            ['How to Watch Horse Racing Live, Legally', 'how-to-watch-horse-racing-live', 'Streaming',
             'Finding legitimate TV and streaming coverage of UK and US racing in your country.',
             '<p>Broadcast rights differ by country and by meeting. In the UK, major festivals are shown by terrestrial and dedicated racing channels; in the US, the Triple Crown and Breeders\' Cup are carried by national networks and their streaming apps.</p><p>Start with the racecourse or event website, which lists official broadcasters, then check your local TV guide. Avoid unofficial streaming sites: they are unreliable, often carry intrusive advertising, and may not be legal to use.</p><p>On RaceDay Journal, Watch Live buttons appear from 24 hours before an event and link to partner services where available.</p>'],
            ['Cheltenham Festival Visitor Guide', 'cheltenham-festival-visitor-guide', 'Event Guide',
             'Trains, hotels, enclosures and race-day tips for the Cheltenham Festival.',
             '<p>The Cheltenham Festival runs for four days each March. Cheltenham Spa station is around two miles from Prestbury Park, with shuttle buses on race days; many visitors also stay in Gloucester or along the rail line for better hotel prices.</p><p>Gates open in the morning and the parade ring is worth visiting before the first race to see the horses up close. March weather in the Cotswolds is changeable, so layers and waterproof shoes are sensible.</p>'],
            ['Kentucky Derby Visitor Guide', 'kentucky-derby-visitor-guide', 'Event Guide',
             'Planning a Derby week trip to Louisville: tickets, hotels, transport and what to wear.',
             '<p>Derby week is Louisville\'s biggest event of the year. Hotels near Churchill Downs book out months ahead, and prices rise sharply, so reserve early or stay further out and use event transport.</p><p>The Derby itself is one race in a full card, so arrive early to enjoy the day, see the twin spires, and find your seat. Hats are traditional but optional outside premium areas.</p>'],
            ['Horse Racing Terms for Beginners', 'horse-racing-terms-for-beginners', 'Beginners',
             'Furlongs, going, paddock, post time: the words you will hear at UK and US racecourses, explained simply.',
             '<p>A furlong is one eighth of a mile. The "going" describes how firm or soft the turf is. The paddock (parade ring in the UK) is where horses are shown before a race.</p><p>"Post time" in the US is the scheduled start time of a race. A "meet" or "meeting" is a series of races at one track, and the "racecard" lists every race and runner for the day.</p><p>Knowing these few terms makes schedules and racecards much easier to follow.</p>'],
        ];

        foreach ($guides as $i => [$title, $slug, $category, $excerpt, $body]) {
            Guide::updateOrCreate(['slug' => $slug], [
                'title' => $title, 'category' => $category,
                'excerpt' => $excerpt, 'body' => $body,
                'published_at' => $now->copy()->subDays(6 - $i),
            ]);
        }

        // Twelve further original guides + deepened guide/racecourse/event
        // content (SEO/AdSense audit). Total guides after seeding: 18.
        $this->call(AdditionalGuidesSeeder::class);

        // Twelve further guides (30 total) + expansion of the original
        // 18 to 400+ words each (SEO/AdSense content, 2026-12-13).
        $this->call(SeoGuidesSeeder::class);
    }
}
