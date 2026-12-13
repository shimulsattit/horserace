<?php

/*
|--------------------------------------------------------------------------
| RaceDay Journal SEO map (single source of truth)
|--------------------------------------------------------------------------
| Focus keyword, SEO title (~50-60 chars) and meta description
| (~140-160 chars) for every indexable public page, plus the expanded
| event-post content, FAQs and internal-link targets for the eight
| curated 2027 fixtures. Views read titles/metas from here so the
| keyword map document and the rendered pages cannot drift apart.
|
| Note: Google does not use the meta keywords tag for ranking, so the
| focus keyword is worked into the title, H1, opening copy and
| internal links instead. A keywords meta tag is still emitted from
| the focus keyword for completeness; it carries no ranking weight.
|
| Non-betting site: no betting, tips or odds content anywhere here.
| No claim of official affiliation with any event or racecourse.
| Provisional/TBC start times are never invented.
*/

return [
    // Google Search Console HTML-tag verification code. Set in .env as
    // GOOGLE_SITE_VERIFICATION, or in Admin > Site Settings (which wins).
    // Empty = no verification meta tag is rendered.
    'google_site_verification' => env('GOOGLE_SITE_VERIFICATION'),

    'pages' => [
        'home' => [
            'url' => '/',
            'h1' => 'UK & US Horse Racing Schedule, Events and Race Guides',
            'keyword' => 'UK and US horse racing schedule',
            'title' => 'UK & US Horse Racing Schedule & Events | RaceDay Journal',
            'meta' => 'Upcoming UK and US horse racing schedule, major events, racecourse guides, tickets, travel, dress codes and how to watch racing legally. Plan your race day.',
            'intent' => 'Informational / navigational — find upcoming UK & US racing',
            'links' => '/schedule, /events, /uk/schedule, /us/schedule, /guides',
        ],
        'schedule' => [
            'url' => '/schedule',
            'h1' => 'Horse Racing Schedule',
            'keyword' => 'horse racing schedule',
            'title' => 'Horse Racing Schedule — UK & US Races | RaceDay Journal',
            'meta' => 'Horse racing schedule for upcoming UK and US meetings, with racecourses, local start times, major event guides, tickets and legal viewing information.',
            'intent' => 'Informational — upcoming races and start times',
            'links' => '/uk/schedule, /us/schedule, /events, /guides',
        ],
        'schedule-uk' => [
            'url' => '/uk/schedule',
            'h1' => 'UK Horse Racing Schedule',
            'keyword' => 'UK horse racing schedule',
            'title' => 'UK Horse Racing Schedule & Upcoming Races | RaceDay Journal',
            'meta' => 'UK horse racing schedule with upcoming British meetings, local start times, Cheltenham, Grand National and Royal Ascot guides, tickets and travel tips.',
            'intent' => 'Informational — upcoming UK races',
            'links' => '/schedule, /events/cheltenham-festival-2027, /events/grand-national-festival-2027, /events/royal-ascot-2027, /guides',
        ],
        'schedule-us' => [
            'url' => '/us/schedule',
            'h1' => 'US Horse Racing Schedule',
            'keyword' => 'US horse racing schedule',
            'title' => 'US Horse Racing Schedule & Upcoming Races | RaceDay Journal',
            'meta' => 'US horse racing schedule with upcoming American meetings, local post times, Kentucky Derby, Preakness, Belmont and Breeders\' Cup guides and travel tips.',
            'intent' => 'Informational — upcoming US races and post times',
            'links' => '/schedule, /events/kentucky-derby-2027, /events/preakness-stakes-2027, /events/belmont-stakes-2027, /events/breeders-cup-2027',
        ],
        'events' => [
            'url' => '/events',
            'h1' => 'Major Horse Racing Events',
            'keyword' => 'major horse racing events 2027',
            'title' => 'Major Horse Racing Events & Dates 2027 | RaceDay Journal',
            'meta' => 'Major horse racing events in 2027: Cheltenham, Grand National, Royal Ascot, Kentucky Derby, Preakness, Belmont and Breeders\' Cup dates and guides.',
            'intent' => 'Informational — big-race dates and planning',
            'links' => 'All 8 event pages, /schedule, /guides',
        ],
        'guides' => [
            'url' => '/guides',
            'h1' => 'Horse Racing Guides',
            'keyword' => 'horse racing guides',
            'title' => 'Horse Racing Guides & Visitor Tips | RaceDay Journal',
            'meta' => 'Horse racing guides for racegoers: buying tickets, dress codes, racecourse travel, hotels, reading a racecard and watching UK and US racing legally.',
            'intent' => 'Informational — visitor help and beginners',
            'links' => 'All 18 guide pages, /schedule, /events',
        ],
        'about' => [
            'url' => '/about',
            'h1' => 'About RaceDay Journal',
            'keyword' => 'about RaceDay Journal',
            'title' => 'About RaceDay Journal — Independent UK & US Racing Guide',
            'meta' => 'RaceDay Journal is an independent guide to UK and US horse racing schedules, major events, racecourses, tickets, travel and visitor information.',
            'intent' => 'Navigational / trust',
            'links' => '/contact, /editorial-policy, /affiliate-disclosure, /guides',
        ],
        'contact' => [
            'url' => '/contact',
            'h1' => 'Contact Us',
            'keyword' => 'contact RaceDay Journal',
            'title' => 'Contact RaceDay Journal — Corrections & Enquiries Team',
            'meta' => 'Contact the RaceDay Journal team about race schedules, event guides, corrections, partnerships and general questions about UK and US horse racing.',
            'intent' => 'Navigational / trust',
            'links' => '/about, /guides, /editorial-policy',
        ],
        'privacy-policy' => [
            'url' => '/privacy-policy',
            'h1' => 'Privacy Policy',
            'keyword' => 'RaceDay Journal privacy policy',
            'title' => 'Privacy Policy — Cookies & Advertising | RaceDay Journal',
            'meta' => 'How RaceDay Journal handles cookies, analytics and advertising, including Google advertising cookies, personalised ads and your opt-out choices.',
            'intent' => 'Trust / legal',
            'links' => '/affiliate-disclosure, /terms, /contact',
        ],
        'terms' => [
            'url' => '/terms',
            'h1' => 'Terms & Conditions',
            'keyword' => 'RaceDay Journal terms and conditions',
            'title' => 'Terms & Conditions of Use — RaceDay Journal Site Guide',
            'meta' => 'Terms for using RaceDay Journal: our independent status, schedule accuracy, external and affiliate links, and limits of liability for race information.',
            'intent' => 'Trust / legal',
            'links' => '/privacy-policy, /affiliate-disclosure, /about',
        ],
        'affiliate-disclosure' => [
            'url' => '/affiliate-disclosure',
            'h1' => 'Affiliate Disclosure',
            'keyword' => 'affiliate disclosure',
            'title' => 'Affiliate Disclosure — How We Earn | RaceDay Journal',
            'meta' => 'How affiliate links work on RaceDay Journal, which ticket, hotel and travel partners we may earn commission from, and how coverage stays independent.',
            'intent' => 'Trust / legal',
            'links' => '/editorial-policy, /privacy-policy, /about',
        ],
        'editorial-policy' => [
            'url' => '/editorial-policy',
            'h1' => 'Editorial Policy',
            'keyword' => 'RaceDay Journal editorial policy',
            'title' => 'Editorial Policy & Corrections Process | RaceDay Journal',
            'meta' => 'How RaceDay Journal researches, writes, updates and corrects its horse racing schedules and guides, and how we keep coverage independent of partners.',
            'intent' => 'Trust / legal',
            'links' => '/about, /contact, /affiliate-disclosure',
        ],
    ],
    'events' => [
        'cheltenham-festival-2027' => [
            'keyword' => 'Cheltenham Festival 2027 dates',
            'title' => 'Cheltenham Festival 2027 Dates & Guide | RaceDay Journal',
            'meta' => 'Cheltenham Festival 2027 runs 16–19 March at Prestbury Park. Dates, Gold Cup day, tickets, trains, hotels, dress code and how to watch, explained.',
            'h1' => 'Cheltenham Festival 2027',
            'intent' => 'Informational / transactional — dates, tickets, trip planning',
            'related_events' => [
                'grand-national-festival-2027',
                'royal-ascot-2027',
                'epsom-derby-festival-2027',
            ],
            'related_guides' => [
                'cheltenham-festival-visitor-guide',
                'how-to-buy-horse-racing-tickets',
                'hotels-travel-major-race-meetings',
            ],
            'faqs' => [
                [
                    'When is the Cheltenham Festival in 2027?',
                    'The Cheltenham Festival 2027 takes place from Tuesday 16 March to Friday 19 March 2027 at Cheltenham Racecourse (Prestbury Park). Daily race times are confirmed by the organiser closer to the meeting.',
                ],
                [
                    'Which day is Gold Cup day?',
                    'Gold Cup day is the Friday of Festival week — Friday 19 March 2027 — when the Cheltenham Gold Cup closes the championship jump-racing meeting.',
                ],
                [
                    'How do I get to Cheltenham Racecourse?',
                    'Cheltenham Spa station is about two miles from the course, with shuttle buses on race days. Many visitors also stay in Gloucester or other towns on the rail line when Cheltenham hotels fill up.',
                ],
                [
                    'Is there a dress code at the Cheltenham Festival?',
                    'There is no strict formal dress code for most enclosures, but smart, weatherproof clothing is the norm. Check the guidance for your enclosure and dress for changeable March weather.',
                ],
            ],
            'body' => '<h2>What is the Cheltenham Festival?</h2>
<p>The Cheltenham Festival is the championship meeting of British jump racing: four days of top-class steeplechases and hurdle races at Prestbury Park, beneath the Cotswold hills, closing with the Cheltenham Gold Cup. In 2027 it runs from <strong>Tuesday 16 March to Friday 19 March</strong>. Each day has its own feature race and its own character, from the roar that greets the first race on Tuesday to Gold Cup day on Friday, so choosing which day to attend matters almost as much as the tickets themselves.</p>
<h2>Tickets and enclosures</h2>
<p>Festival days regularly sell out, especially Gold Cup day. Buy from the racecourse or authorised sellers as soon as tickets are released, and check which enclosure your ticket covers before you travel — views, facilities and dress guidance differ. Our guide to <a href="/guides/how-to-buy-horse-racing-tickets">buying horse racing tickets</a> explains how to avoid resale pitfalls, and the <a href="/guides/cheltenham-festival-visitor-guide">Cheltenham Festival visitor guide</a> goes deeper on enclosures and race-day planning.</p>
<h2>Travel and hotels</h2>
<p>Cheltenham Spa station is about two miles from the course, with shuttle buses on race days. Cheltenham hotels fill months ahead and prices rise sharply, so many visitors stay in Gloucester or other towns on the rail line and travel in. Book accommodation before tickets if you can, arrive well before the first race, and read our <a href="/guides/hotels-travel-major-race-meetings">hotels and travel guide for major meetings</a> for booking timing. More about the venue is on our <a href="/racecourses/cheltenham">Cheltenham Racecourse page</a>.</p>
<h2>Dress code and weather</h2>
<p>There is no strict formal dress code for most enclosures, but Festival crowds dress smartly — and, more importantly, warmly. March weather in the Cotswolds is changeable, so layers and waterproof shoes are sensible. See our <a href="/guides/horse-racing-dress-code">dress code guide</a> for enclosure-by-enclosure advice.</p>
<h2>How to watch</h2>
<p>If you cannot attend, check official broadcaster and streaming listings in your country during Festival week; daily race times are confirmed by the organiser closer to the meeting. Our <a href="/guides/how-to-watch-horse-racing-live">guide to watching racing legally</a> explains how broadcast rights work. RaceDay Journal is an independent guide, not an official Festival website, and does not stream races itself.</p>
<p>Planning more of the spring? The next landmark is the <a href="/events/grand-national-festival-2027">Grand National Festival at Aintree</a> in April.</p>',
        ],
        'grand-national-festival-2027' => [
            'keyword' => 'Grand National 2027 date',
            'title' => 'Grand National 2027 Dates & Festival Guide | RaceDay Journal',
            'meta' => 'Grand National Festival 2027 is 8–10 April at Aintree, with the Grand National on Saturday 10 April. Dates, tickets, trains, hotels and viewing guide.',
            'h1' => 'Grand National Festival 2027',
            'intent' => 'Informational / transactional — date, tickets, Liverpool trip',
            'related_events' => [
                'cheltenham-festival-2027',
                'epsom-derby-festival-2027',
                'royal-ascot-2027',
            ],
            'related_guides' => [
                'grand-national-visitor-guide',
                'how-to-buy-horse-racing-tickets',
                'hotels-travel-major-race-meetings',
            ],
            'faqs' => [
                [
                    'When is the Grand National in 2027?',
                    'The Grand National itself is on Saturday 10 April 2027, the final day of the three-day Grand National Festival at Aintree (8–10 April 2027). The off time is provisional until the organiser confirms it.',
                ],
                [
                    'Where is the Grand National held?',
                    'At Aintree Racecourse in Liverpool, England. Aintree station on the Merseyrail network is a short walk from the course.',
                ],
                [
                    'Do Grand National tickets sell out?',
                    'Yes, Grand National day regularly sells out. Buy from the racecourse or authorised sellers as early as possible and book Liverpool hotels and trains well in advance.',
                ],
                [
                    'How can I watch the Grand National if I cannot attend?',
                    'Check official broadcaster and streaming listings in your country during festival week. RaceDay Journal is an independent guide and does not stream the race itself.',
                ],
            ],
            'body' => '<h2>What is the Grand National Festival?</h2>
<p>The Grand National Festival is Aintree\'s three-day spring meeting in Liverpool, climaxing with the Grand National itself — the famous steeplechase over distinctive spruce fences. In 2027 the festival runs from <strong>Thursday 8 April to Saturday 10 April</strong>, with the Grand National on <strong>Saturday 10 April 2027</strong>. The big race lasts around ten minutes, but Grand National day is a full card of racing, so plan for a whole day rather than a single race.</p>
<h2>Tickets and enclosures</h2>
<p>Grand National day sells out. Buy from the racecourse or authorised sellers as early as possible, and decide between lively general admission areas and seated stands with a guaranteed view of the finish. Check what your ticket includes, because areas differ in dress guidance and bag rules. Start with our <a href="/guides/how-to-buy-horse-racing-tickets">ticket-buying guide</a> and the <a href="/guides/grand-national-visitor-guide">Grand National visitor guide</a>.</p>
<h2>Travel and hotels</h2>
<p>Aintree station on the Merseyrail network is a short walk from the course, with frequent trains from Liverpool city centre that get very busy after racing. Liverpool hotels fill for festival weekend, so book early or stay along the rail line. The 2027 off time is provisional, so do not book tight travel connections around it until the organiser confirms race times. Venue details are on our <a href="/racecourses/aintree">Aintree Racecourse page</a>.</p>
<h2>Dress code</h2>
<p>Grand National crowds dress up more than at most jump meetings, especially on the Saturday, but comfort matters on a long day outdoors. Check the guidance for your enclosure in our <a href="/guides/horse-racing-dress-code">dress code guide</a>.</p>
<h2>How to watch</h2>
<p>Watching from home? Check official broadcaster and streaming listings in your country during festival week, and confirm the final off time before race day. Our <a href="/guides/how-to-watch-horse-racing-live">legal viewing guide</a> explains the options. RaceDay Journal is independent and does not stream the race.</p>
<p>Earlier in the spring comes the <a href="/events/cheltenham-festival-2027">Cheltenham Festival</a>; later, flat racing takes over with the <a href="/events/epsom-derby-festival-2027">Epsom Derby Festival</a> and <a href="/events/royal-ascot-2027">Royal Ascot</a>.</p>',
        ],
        'kentucky-derby-2027' => [
            'keyword' => 'Kentucky Derby 2027 date',
            'title' => 'Kentucky Derby 2027: Date, Tickets & Guide | RaceDay Journal',
            'meta' => 'The 153rd Kentucky Derby is Saturday 1 May 2027 at Churchill Downs, Louisville. Date, post time status, tickets, hotels, hats and how to watch.',
            'h1' => 'Kentucky Derby 2027 (153rd)',
            'intent' => 'Informational / transactional — date, post time, tickets, Louisville trip',
            'related_events' => [
                'preakness-stakes-2027',
                'belmont-stakes-2027',
                'breeders-cup-2027',
            ],
            'related_guides' => [
                'kentucky-derby-visitor-guide',
                'triple-crown-guide',
                'hotels-travel-major-race-meetings',
            ],
            'faqs' => [
                [
                    'When is the Kentucky Derby in 2027?',
                    'The 153rd Kentucky Derby is on Saturday 1 May 2027 at Churchill Downs in Louisville, Kentucky. It is the first leg of the 2027 Triple Crown.',
                ],
                [
                    'What time does the Kentucky Derby 2027 start?',
                    'The 2027 post time is still to be confirmed. We will update this page when Churchill Downs announces it; until then, check official listings during Derby week.',
                ],
                [
                    'How early should I book Kentucky Derby tickets and hotels?',
                    'As early as possible. Derby week is Louisville\'s busiest of the year, reserved seating and hospitality sell early, and hotel prices rise sharply.',
                ],
                [
                    'What should I wear to the Kentucky Derby?',
                    'Hats and bright colours are traditional in premium areas, while general admission is more relaxed. Comfortable shoes matter: expect a long day of walking and standing.',
                ],
            ],
            'body' => '<h2>What is the Kentucky Derby?</h2>
<p>The Kentucky Derby is America\'s most famous horse race, run each May at Churchill Downs in Louisville, Kentucky, beneath the track\'s twin spires. The <strong>153rd Kentucky Derby takes place on Saturday 1 May 2027</strong> and is the first leg of the 2027 Triple Crown, ahead of the <a href="/events/preakness-stakes-2027">Preakness Stakes</a> and <a href="/events/belmont-stakes-2027">Belmont Stakes</a>. The Derby is one race in a full day of racing, so arrive early and treat it as a festival day, not a single post time.</p>
<h2>Post time</h2>
<p>The 2027 post time is <strong>still to be confirmed</strong>. We deliberately do not publish a guessed start time: this page will be updated when Churchill Downs announces it, and until then official Derby week listings are the source to trust. If you are watching from another country, convert the confirmed post time to your own time zone during Derby week.</p>
<h2>Tickets and hotels</h2>
<p>Reserved seating and hospitality packages sell early, and Derby week is Louisville\'s busiest of the year. Reserve hotels months ahead, expect road closures near the track, and consider staying further out with event transport if central prices are steep. Our <a href="/guides/kentucky-derby-visitor-guide">Kentucky Derby visitor guide</a> and <a href="/guides/hotels-travel-major-race-meetings">hotels and travel guide</a> cover booking timing; venue background is on our <a href="/racecourses/churchill-downs">Churchill Downs page</a>.</p>
<h2>What to wear</h2>
<p>Hats and bright colours are the Derby tradition in premium areas, while general admission is relaxed. Whatever your ticket, comfortable shoes are essential for a long day of walking and standing. See our <a href="/guides/horse-racing-dress-code">dress code guide</a> for details.</p>
<h2>How to watch</h2>
<p>The Triple Crown is carried by national networks and their streaming apps in the US; elsewhere, check official listings in your country. Our <a href="/guides/triple-crown-guide">Triple Crown guide</a> explains how the three races fit together in 2027, including the Preakness moving to a Sunday. RaceDay Journal is an independent guide and does not stream the Derby.</p>',
        ],
        'preakness-stakes-2027' => [
            'keyword' => 'Preakness Stakes 2027 date',
            'title' => 'Preakness Stakes 2027: Sunday Date & Guide | RaceDay Journal',
            'meta' => 'Preakness Stakes 2027 moves to Sunday 23 May at Pimlico, Baltimore. New date explained, plus tickets, travel, hotels and how to watch the second leg.',
            'h1' => 'Preakness Stakes 2027 (152nd)',
            'intent' => 'Informational — new Sunday date, tickets, Baltimore trip',
            'related_events' => [
                'kentucky-derby-2027',
                'belmont-stakes-2027',
                'breeders-cup-2027',
            ],
            'related_guides' => [
                'triple-crown-guide',
                'how-to-buy-horse-racing-tickets',
                'hotels-travel-major-race-meetings',
            ],
            'faqs' => [
                [
                    'When is the Preakness Stakes in 2027?',
                    'The 152nd Preakness Stakes is on Sunday 23 May 2027 at Pimlico Race Course in Baltimore — a move from its traditional Saturday slot.',
                ],
                [
                    'Why is the Preakness on a Sunday in 2027?',
                    'The Maryland Jockey Club announced a changed 2027 Preakness week schedule. The new date is 22 days after the Kentucky Derby (1 May) and 13 days before the Belmont Stakes (5 June).',
                ],
                [
                    'What time does the Preakness 2027 start?',
                    'The post time is to be confirmed. Check official Preakness listings when it is announced and convert it to your own time zone.',
                ],
                [
                    'Planning the full Triple Crown trip in 2027?',
                    'Re-check Baltimore hotels and travel against the Sunday date, and note the longer gap after the Derby when planning Louisville, Baltimore and New York legs.',
                ],
            ],
            'body' => '<h2>The 2027 date change, explained</h2>
<p>The Preakness Stakes is the second leg of the American Triple Crown, run at Pimlico Race Course in Baltimore, Maryland. In 2027 it leaves its traditional Saturday slot: the <strong>152nd Preakness Stakes takes place on Sunday 23 May 2027</strong>. That is 22 days after the <a href="/events/kentucky-derby-2027">Kentucky Derby</a> on 1 May and 13 days before the <a href="/events/belmont-stakes-2027">Belmont Stakes</a> on 5 June — a different rhythm from the usual two-week gap, and the single most important thing to know when planning a 2027 Triple Crown trip.</p>
<h2>Post time</h2>
<p>The 2027 post time is <strong>to be confirmed</strong>. We do not publish guessed start times; check official Preakness listings when the time is announced and convert it to your own time zone if you are watching from outside the US.</p>
<h2>Tickets, travel and hotels</h2>
<p>Preakness day draws a large, relaxed crowd. Book Baltimore hotels early — and re-check any bookings made assuming the old Saturday date — check the track bag policy before travelling, and plan transport to and from the course in advance. Our <a href="/guides/how-to-buy-horse-racing-tickets">ticket guide</a> and <a href="/guides/hotels-travel-major-race-meetings">hotels and travel guide</a> help with timing; venue details are on our <a href="/racecourses/pimlico">Pimlico Race Course page</a>.</p>
<h2>What to wear</h2>
<p>The Preakness is more relaxed than the Derby: smart casual suits most areas, with premium hospitality dressing up. Comfortable shoes and sun protection are sensible for a long outdoor day. See our <a href="/guides/horse-racing-dress-code">dress code guide</a>.</p>
<h2>How to watch</h2>
<p>In the US the Triple Crown is carried by national networks and their streaming apps; elsewhere check official listings in your country. Our <a href="/guides/triple-crown-guide">Triple Crown guide</a> sets out all three 2027 dates together. RaceDay Journal is independent and does not stream the race.</p>',
        ],
        'epsom-derby-festival-2027' => [
            'keyword' => 'Epsom Derby 2027 date',
            'title' => 'Epsom Derby Festival 2027: Dates & Guide | RaceDay Journal',
            'meta' => 'Epsom Derby Festival 2027: Oaks on Friday 4 June and the Derby on Saturday 5 June at Epsom Downs. Dates, tickets, travel from London and dress code.',
            'h1' => 'Epsom Derby Festival 2027',
            'intent' => 'Informational / transactional — Derby date, tickets, London travel',
            'related_events' => [
                'royal-ascot-2027',
                'belmont-stakes-2027',
                'grand-national-festival-2027',
            ],
            'related_guides' => [
                'epsom-derby-day-visitor-guide',
                'horse-racing-dress-code',
                'how-to-buy-horse-racing-tickets',
            ],
            'faqs' => [
                [
                    'When is the Epsom Derby in 2027?',
                    'The Epsom Derby is on Saturday 5 June 2027 at Epsom Downs Racecourse in Surrey, with the Oaks on Friday 4 June. Race times are provisional until confirmed.',
                ],
                [
                    'How do I get to Epsom Downs from London?',
                    'Epsom and Epsom Downs stations connect to London, with shuttle buses on Derby day. Roads around the Downs are restricted, so public transport is strongly recommended.',
                ],
                [
                    'Is the Epsom Derby on the same day as the Belmont Stakes in 2027?',
                    'Yes. In 2027 the Epsom Derby and the Belmont Stakes in New York both fall on Saturday 5 June, making it a landmark day for flat racing on both sides of the Atlantic.',
                ],
                [
                    'What is the dress code for Derby Day?',
                    'It depends on your enclosure: hospitality and grandstand areas are smarter, while the Hill in the centre of the course is relaxed. Check the guidance printed with your ticket.',
                ],
            ],
            'body' => '<h2>What is the Epsom Derby Festival?</h2>
<p>The Epsom Derby Festival is two days of classic flat racing at Epsom Downs in Surrey: the Oaks on <strong>Friday 4 June 2027</strong> and the Derby itself on <strong>Saturday 5 June 2027</strong>. The Derby is Britain\'s most famous flat race, run over Epsom\'s unique undulating course with its sweeping downhill turn into the straight. In 2027 it shares its day with the <a href="/events/belmont-stakes-2027">Belmont Stakes</a> in New York, making 5 June a landmark date for racing fans on both sides of the Atlantic.</p>
<h2>Tickets and enclosures</h2>
<p>Derby Day offers everything from the Hill in the centre of the course — relaxed, picnic-friendly and good value — to grandstand enclosures and hospitality with reserved views. Decide which experience you want before buying, and use the racecourse or authorised sellers. Our <a href="/guides/how-to-buy-horse-racing-tickets">ticket guide</a> and <a href="/guides/epsom-derby-day-visitor-guide">Epsom Derby Day visitor guide</a> explain the options.</p>
<h2>Travel from London</h2>
<p>Epsom and Epsom Downs stations connect to London, with shuttle buses on Derby day. Roads around the Downs are restricted during the meeting, so public transport is strongly recommended and trains home are busy — allow extra time. Race times for 2027 are provisional, so confirm them on the official Epsom Derby pages before fixing travel. Venue background is on our <a href="/racecourses/epsom-downs">Epsom Downs Racecourse page</a>.</p>
<h2>Dress code</h2>
<p>It depends on your enclosure: hospitality and grandstand areas are smarter, the Hill is relaxed. Check the guidance printed with your ticket and see our <a href="/guides/horse-racing-dress-code">dress code guide</a>.</p>
<h2>How to watch</h2>
<p>Check official broadcaster and streaming listings in your country during Derby week, and confirm the final race times before the day. Our <a href="/guides/how-to-watch-horse-racing-live">legal viewing guide</a> explains how rights work. RaceDay Journal is independent and does not stream the Derby. Ten days later, <a href="/events/royal-ascot-2027">Royal Ascot</a> begins.</p>',
        ],
        'belmont-stakes-2027' => [
            'keyword' => 'Belmont Stakes 2027 date',
            'title' => 'Belmont Stakes 2027: Date, Tickets & Guide | RaceDay Journal',
            'meta' => 'The 159th Belmont Stakes is Saturday 5 June 2027 at Belmont Park, New York. Date, post time status, tickets, trains, hotels and how to watch.',
            'h1' => 'Belmont Stakes 2027 (159th)',
            'intent' => 'Informational / transactional — date, tickets, New York trip',
            'related_events' => [
                'kentucky-derby-2027',
                'preakness-stakes-2027',
                'breeders-cup-2027',
            ],
            'related_guides' => [
                'triple-crown-guide',
                'how-to-buy-horse-racing-tickets',
                'hotels-travel-major-race-meetings',
            ],
            'faqs' => [
                [
                    'When is the Belmont Stakes in 2027?',
                    'The 159th Belmont Stakes is on Saturday 5 June 2027 at Belmont Park in Elmont, New York, during a Belmont festival running 3–5 June. It is the final leg of the Triple Crown.',
                ],
                [
                    'What time does the Belmont Stakes 2027 start?',
                    'The post time is to be confirmed. We will update this page when NYRA announces it; check official listings during Belmont week.',
                ],
                [
                    'How do I get to Belmont Park?',
                    'Belmont Park is reached by train from New York City on major race days. Reserved seating is worth it for Belmont Stakes day, and hotels should be booked early.',
                ],
                [
                    'Is the Belmont Stakes the same day as the Epsom Derby in 2027?',
                    'Yes, both races fall on Saturday 5 June 2027 — the Epsom Derby in England and the Belmont Stakes in New York.',
                ],
            ],
            'body' => '<h2>What is the Belmont Stakes?</h2>
<p>The Belmont Stakes is the final leg of the American Triple Crown, run at Belmont Park in Elmont, New York. The <strong>159th Belmont Stakes takes place on Saturday 5 June 2027</strong>, during a Belmont festival running 3–5 June, following the <a href="/events/kentucky-derby-2027">Kentucky Derby</a> on 1 May and the <a href="/events/preakness-stakes-2027">Preakness Stakes</a> on Sunday 23 May. In 2027 it shares its day with the <a href="/events/epsom-derby-festival-2027">Epsom Derby</a> in England.</p>
<h2>Post time</h2>
<p>The 2027 post time is <strong>to be confirmed</strong>. We do not publish guessed start times; this page will be updated when NYRA announces it, and official Belmont week listings are the source to trust until then.</p>
<h2>Tickets, travel and hotels</h2>
<p>Belmont Park is reached by train from New York City on major race days, which is usually easier than driving. Reserved seating is worth it for Belmont Stakes day, and New York hotels should be booked as soon as your dates are fixed — the same venue also hosts the <a href="/events/breeders-cup-2027">Breeders\' Cup</a> in October 2027. See our <a href="/guides/hotels-travel-major-race-meetings">hotels and travel guide</a> and <a href="/racecourses/belmont-park">Belmont Park page</a>.</p>
<h2>What to wear</h2>
<p>Smart casual suits most areas, with premium hospitality dressing up. June in New York can be warm and humid, so breathable fabrics and comfortable shoes are wise. See our <a href="/guides/horse-racing-dress-code">dress code guide</a>.</p>
<h2>How to watch</h2>
<p>In the US the Triple Crown is carried by national networks and their streaming apps; elsewhere check official listings in your country. Our <a href="/guides/triple-crown-guide">Triple Crown guide</a> sets out all three 2027 dates, including the Preakness Sunday move. RaceDay Journal is independent and does not stream the race.</p>',
        ],
        'royal-ascot-2027' => [
            'keyword' => 'Royal Ascot 2027 dates',
            'title' => 'Royal Ascot 2027 Dates, Dress Code & Guide | RaceDay Journal',
            'meta' => 'Royal Ascot 2027 runs 15–19 June at Ascot Racecourse. Dates, Gold Cup day, enclosures, strict dress code, tickets, trains and how to watch live.',
            'h1' => 'Royal Ascot 2027',
            'intent' => 'Informational / transactional — dates, dress code, tickets',
            'related_events' => [
                'epsom-derby-festival-2027',
                'cheltenham-festival-2027',
                'grand-national-festival-2027',
            ],
            'related_guides' => [
                'royal-ascot-visitor-guide',
                'horse-racing-dress-code',
                'hotels-travel-major-race-meetings',
            ],
            'faqs' => [
                [
                    'When is Royal Ascot in 2027?',
                    'Royal Ascot 2027 runs from Tuesday 15 June to Saturday 19 June 2027 at Ascot Racecourse in Berkshire. Daily race times are confirmed closer to the meeting.',
                ],
                [
                    'Which day is Gold Cup day at Royal Ascot?',
                    'The Gold Cup is traditionally run on the Thursday of Royal Ascot week — Thursday 17 June 2027 — and is the meeting\'s championship staying race.',
                ],
                [
                    'What is the Royal Ascot dress code?',
                    'The Royal Enclosure has the strictest dress code in British racing, including morning dress for men and hats for women. Other enclosures are smart but less formal; always check your enclosure\'s rules.',
                ],
                [
                    'How do I get to Ascot Racecourse?',
                    'Ascot station is a short walk from the course with direct trains from London Waterloo. Trains are very busy during Royal Ascot week, so travel early.',
                ],
            ],
            'body' => '<h2>What is Royal Ascot?</h2>
<p>Royal Ascot is five days of top-class flat racing at Ascot Racecourse in Berkshire, combining championship races with the most famous dress code in British sport. In 2027 it runs from <strong>Tuesday 15 June to Saturday 19 June</strong>, with the Gold Cup — the meeting\'s championship staying race — traditionally on the Thursday, <strong>17 June 2027</strong>. Each day has a different feel, from the opening day\'s feature races to the more relaxed Saturday.</p>
<h2>Tickets and enclosures</h2>
<p>Enclosures define the Royal Ascot experience: the Royal Enclosure is the most formal and sought-after, while other enclosures offer a smart but more accessible day. Buy from the racecourse or authorised sellers, and understand exactly which areas your ticket covers before booking travel. Our <a href="/guides/royal-ascot-visitor-guide">Royal Ascot visitor guide</a> and <a href="/guides/how-to-buy-horse-racing-tickets">ticket guide</a> explain the choices.</p>
<h2>Dress code</h2>
<p>The Royal Enclosure dress code is strict — morning dress for men, formal daywear and hats for women — and it is enforced. Other enclosures are smart but less formal. Read the guidance for your enclosure carefully in our <a href="/guides/horse-racing-dress-code">dress code guide</a>, and plan outfits well ahead: June weather can still turn, so a layer is wise.</p>
<h2>Travel and hotels</h2>
<p>Ascot station is a short walk from the course with direct trains from London Waterloo; trains are very busy during Royal Ascot week, so travel early and expect queues after racing. Hotels near Ascot fill quickly, while London and towns along the rail line offer more choice. See our <a href="/guides/hotels-travel-major-race-meetings">hotels and travel guide</a> and <a href="/racecourses/ascot">Ascot Racecourse page</a>.</p>
<h2>How to watch</h2>
<p>Check official broadcaster and streaming listings in your country during Royal Ascot week; daily race times are confirmed closer to the meeting. Our <a href="/guides/how-to-watch-horse-racing-live">legal viewing guide</a> explains the options. RaceDay Journal is independent and does not stream racing. Earlier in June comes the <a href="/events/epsom-derby-festival-2027">Epsom Derby Festival</a>.</p>',
        ],
        'breeders-cup-2027' => [
            'keyword' => 'Breeders\' Cup 2027 dates',
            'title' => 'Breeders\' Cup 2027: Dates, Tickets & Guide | RaceDay Journal',
            'meta' => 'Breeders\' Cup 2027 is 29–30 October at Belmont Park, New York. Championship dates, Classic day, tickets, travel, hotels and how to watch explained.',
            'h1' => 'Breeders\' Cup World Championships 2027 (44th)',
            'intent' => 'Informational / transactional — dates, tickets, New York trip',
            'related_events' => [
                'belmont-stakes-2027',
                'kentucky-derby-2027',
                'preakness-stakes-2027',
            ],
            'related_guides' => [
                'breeders-cup-visitor-guide',
                'how-to-watch-horse-racing-live',
                'hotels-travel-major-race-meetings',
            ],
            'faqs' => [
                [
                    'When and where is the Breeders\' Cup in 2027?',
                    'The 44th Breeders\' Cup World Championships take place on Friday 29 and Saturday 30 October 2027 at Belmont Park in Elmont, New York.',
                ],
                [
                    'Which race closes the Breeders\' Cup?',
                    'The Breeders\' Cup Classic is traditionally the final and richest race of the championships on the Saturday, closing two days of championship racing.',
                ],
                [
                    'How early should I book Breeders\' Cup tickets and hotels?',
                    'Book as soon as dates and ticket releases are confirmed. Belmont Park also hosts the Belmont Stakes in June 2027, so New York racing hotels will be in demand twice that year.',
                ],
                [
                    'How can I watch the Breeders\' Cup from home?',
                    'Check your local broadcaster or streaming provider listings for coverage in your country, and confirm start times in your own time zone before race day.',
                ],
            ],
            'body' => '<h2>What is the Breeders\' Cup?</h2>
<p>The Breeders\' Cup World Championships is North America\'s end-of-season championship meeting: two days of championship races across divisions, from sprinters to stayers, closing with the Breeders\' Cup Classic. The <strong>44th Breeders\' Cup takes place on Friday 29 and Saturday 30 October 2027 at Belmont Park</strong> in Elmont, New York — the same venue that hosts the <a href="/events/belmont-stakes-2027">Belmont Stakes</a> in June 2027, giving New York two landmark racing weekends in one year. Past host tracks include <a href="/racecourses/del-mar">Del Mar Racetrack</a> in California.</p>
<h2>Tickets and planning</h2>
<p>Book as soon as ticket releases are confirmed: championship Saturday, with the Classic as the traditional finale, is the highest-demand day. Reserved seating is worth considering for a two-day meeting in late-October weather. Arrive early for security checks, keep ticket and ID handy, and plan your journey home before the last race. Our <a href="/guides/breeders-cup-visitor-guide">Breeders\' Cup visitor guide</a> and <a href="/guides/how-to-buy-horse-racing-tickets">ticket guide</a> go deeper.</p>
<h2>Travel and hotels</h2>
<p>Belmont Park is reached by train from New York City on major race days. New York hotels should be booked early for Breeders\' Cup weekend, and late-October evenings can be cold, so pack warm layers. See our <a href="/guides/hotels-travel-major-race-meetings">hotels and travel guide</a> and <a href="/racecourses/belmont-park">Belmont Park page</a>.</p>
<h2>What to wear</h2>
<p>Smart casual suits most areas, with premium hospitality dressing up; warmth and comfortable shoes matter more than formality in late October. See our <a href="/guides/horse-racing-dress-code">dress code guide</a>.</p>
<h2>How to watch</h2>
<p>Check your local broadcaster or streaming provider listings for coverage in your country, and confirm start times in your own time zone before race day — championship races run into the New York evening, which is late night in the UK. Our <a href="/guides/how-to-watch-horse-racing-live">legal viewing guide</a> explains how rights work. RaceDay Journal is independent and does not stream the championships.</p>',
        ],
    ],
    'guides' => [
        'how-to-buy-horse-racing-tickets' => [
            'keyword' => 'how to buy horse racing tickets',
            'title' => 'How to Buy Horse Racing Tickets Safely | RaceDay Journal',
            'meta' => 'How to buy horse racing tickets safely in the UK and US: racecourse box offices, enclosures, reserved seats, sell-out festival days and resale pitfalls.',
            'intent' => 'Transactional / informational — ticket buying help',
        ],
        'horse-racing-dress-code' => [
            'keyword' => 'horse racing dress code',
            'title' => 'Horse Racing Dress Code Explained | RaceDay Journal',
            'meta' => 'Horse racing dress code explained: what to wear at Royal Ascot, Cheltenham, Epsom and the Kentucky Derby, enclosure by enclosure, without guesswork.',
            'intent' => 'Informational — what to wear',
        ],
        'how-to-watch-horse-racing-live' => [
            'keyword' => 'how to watch horse racing live',
            'title' => 'How to Watch Horse Racing Live Legally | RaceDay Journal',
            'meta' => 'How to watch horse racing live legally: finding official TV and streaming coverage of UK and US racing, major festivals and Triple Crown races at home.',
            'intent' => 'Informational — legal viewing options',
        ],
        'cheltenham-festival-visitor-guide' => [
            'keyword' => 'Cheltenham Festival visitor guide',
            'title' => 'Cheltenham Festival Visitor Guide | RaceDay Journal',
            'meta' => 'Cheltenham Festival visitor guide: trains to Prestbury Park, hotels, enclosures, Gold Cup day planning and practical race-day tips for first-time visitors.',
            'intent' => 'Informational — trip planning',
        ],
        'kentucky-derby-visitor-guide' => [
            'keyword' => 'Kentucky Derby visitor guide',
            'title' => 'Kentucky Derby Visitor Guide & Tips | RaceDay Journal',
            'meta' => 'Kentucky Derby visitor guide: planning a Derby week trip to Louisville with tickets, hotels, transport, Churchill Downs tips and what to wear on the day.',
            'intent' => 'Informational — trip planning',
        ],
        'horse-racing-terms-for-beginners' => [
            'keyword' => 'horse racing terms for beginners',
            'title' => 'Horse Racing Terms for Beginners | RaceDay Journal',
            'meta' => 'Horse racing terms for beginners explained simply: furlongs, going, paddock, post time, racecards and the words you will hear at UK and US racecourses.',
            'intent' => 'Informational — beginners',
        ],
        'how-to-read-a-racecard' => [
            'keyword' => 'how to read a racecard',
            'title' => 'How to Read a Racecard, Step by Step | RaceDay Journal',
            'meta' => 'How to read a racecard before the first race: race numbers, colours, weights, form figures, going, surface and draw, explained for UK and US racing.',
            'intent' => 'Informational — beginners',
        ],
        'grand-national-visitor-guide' => [
            'keyword' => 'Grand National visitor guide',
            'title' => 'Grand National Visitor Guide & Tips | RaceDay Journal',
            'meta' => 'Grand National visitor guide: planning a trip to Aintree with tickets, trains from Liverpool, enclosures, hotels and what Grand National day feels like.',
            'intent' => 'Informational — trip planning',
        ],
        'royal-ascot-visitor-guide' => [
            'keyword' => 'Royal Ascot visitor guide',
            'title' => 'Royal Ascot Visitor Guide & Dress Code | RaceDay Journal',
            'meta' => 'Royal Ascot visitor guide: five days of flat racing, enclosures and famous dress codes, plus trains from London, tickets and planning your Ascot day.',
            'intent' => 'Informational — trip planning',
        ],
        'breeders-cup-visitor-guide' => [
            'keyword' => 'Breeders\' Cup visitor guide',
            'title' => 'Breeders\' Cup Visitor Guide & Tips | RaceDay Journal',
            'meta' => 'Breeders\' Cup visitor guide: the World Championships explained for visitors and viewers, with two championship days, host tracks, tickets and travel tips.',
            'intent' => 'Informational — trip planning',
        ],
        'triple-crown-guide' => [
            'keyword' => 'Triple Crown guide',
            'title' => 'Triple Crown Guide: Derby to Belmont | RaceDay Journal',
            'meta' => 'Triple Crown guide: how the Kentucky Derby, Preakness Stakes and Belmont Stakes work, where each race is run, and the changed 2027 dates to plan around.',
            'intent' => 'Informational — series explainer',
        ],
        'first-time-at-the-races' => [
            'keyword' => 'first time at the races',
            'title' => 'First Time at the Races: Beginner Guide | RaceDay Journal',
            'meta' => 'First time at the races? A beginner\'s race day guide covering when to arrive, what to bring, how a race day runs and how to follow the action with ease.',
            'intent' => 'Informational — beginners',
        ],
        'flat-vs-jump-racing' => [
            'keyword' => 'flat racing vs jump racing',
            'title' => 'Flat Racing vs Jump Racing Explained | RaceDay Journal',
            'meta' => 'Flat racing vs jump racing explained: the two codes of British and Irish racing, how they differ, and why the racing calendar is split between them.',
            'intent' => 'Informational — explainer',
        ],
        'race-distances-going-surfaces' => [
            'keyword' => 'race distances going and surfaces',
            'title' => 'Race Distances, Going & Surfaces | RaceDay Journal',
            'meta' => 'Race distances, going and surfaces explained: furlongs, miles, firm and soft ground, dirt and turf — the conditions that shape every horse race, simply.',
            'intent' => 'Informational — explainer',
        ],
        'racecourse-hospitality-packages' => [
            'keyword' => 'racecourse hospitality packages',
            'title' => 'Racecourse Hospitality Packages Guide | RaceDay Journal',
            'meta' => 'Racecourse hospitality packages explained: what they include, when they are worth it, and how to compare boxes and restaurants at UK and US meetings.',
            'intent' => 'Transactional / informational — hospitality comparison',
        ],
        'hotels-travel-major-race-meetings' => [
            'keyword' => 'hotels and travel for race meetings',
            'title' => 'Hotels & Travel for Major Race Meetings | RaceDay Journal',
            'meta' => 'Hotels and travel for major race meetings: how far ahead to book, where to stay, and race-day transport for Cheltenham, Ascot, Louisville and beyond.',
            'intent' => 'Transactional / informational — trip planning',
        ],
        'saratoga-visitor-guide' => [
            'keyword' => 'Saratoga Race Course visitor guide',
            'title' => 'Saratoga Race Course Visitor Guide | RaceDay Journal',
            'meta' => 'Saratoga Race Course visitor guide: summer racing in upstate New York, what makes the meet special, when it runs and how to plan a Saratoga visit well.',
            'intent' => 'Informational — trip planning',
        ],
        'epsom-derby-day-visitor-guide' => [
            'keyword' => 'Epsom Derby Day visitor guide',
            'title' => 'Epsom Derby Day Visitor Guide & Tips | RaceDay Journal',
            'meta' => 'Epsom Derby Day visitor guide: the Derby at Epsom Downs, its unique course, enclosures, travel from London, dress code and planning your Derby day.',
            'intent' => 'Informational — trip planning',
        ],
        'churchill-downs-visitor-guide' => [
            'keyword' => 'Churchill Downs visitor guide',
            'title' => 'Churchill Downs Visitor Guide & Tips | RaceDay Journal',
            'meta' => 'Churchill Downs visitor guide: Derby week in Louisville, the twin spires, tickets, hotels, transport and visiting the Kentucky Derby Museum on quieter days.',
            'intent' => 'Informational — event guide',
        ],
        'belmont-park-visitor-guide' => [
            'keyword' => 'Belmont Park visitor guide',
            'title' => 'Belmont Park Visitor Guide & Travel Tips | RaceDay Journal',
            'meta' => 'Belmont Park visitor guide: trains from New York City, Belmont Stakes day, the 2027 Breeders\' Cup, reserved seating, hotels and planning your visit.',
            'intent' => 'Informational — event guide',
        ],
        'preakness-visitor-guide' => [
            'keyword' => 'Preakness Stakes visitor guide',
            'title' => 'Preakness Stakes Visitor Guide & Tips | RaceDay Journal',
            'meta' => 'Preakness Stakes visitor guide: the changed Sunday date in 2027, Pimlico in Baltimore, tickets, hotels, transport, dress code and planning your trip.',
            'intent' => 'Informational — event guide',
        ],
        'del-mar-visitor-guide' => [
            'keyword' => 'Del Mar Racetrack visitor guide',
            'title' => 'Del Mar Racetrack Visitor Guide & Tips | RaceDay Journal',
            'meta' => 'Del Mar Racetrack visitor guide: summer racing where the turf meets the surf, COASTER trains, tickets, hotels, dress code and planning a coastal race day.',
            'intent' => 'Informational — event guide',
        ],
        'race-day-checklist' => [
            'keyword' => 'race day checklist',
            'title' => 'Race Day Checklist: What to Bring | RaceDay Journal',
            'meta' => 'Race day checklist: tickets, ID, dress code, weather layers, transport, phone battery, cash and the small things first-time racegoers forget to bring.',
            'intent' => 'Informational — visitor guide',
        ],
        'family-day-at-the-races' => [
            'keyword' => 'family day at the races',
            'title' => 'Family Day at the Races with Children | RaceDay Journal',
            'meta' => 'Family day at the races: choosing child-friendly meetings, tickets for children, what to bring, keeping kids entertained between races and planning the day.',
            'intent' => 'Informational — visitor guide',
        ],
        'first-time-racegoer-mistakes' => [
            'keyword' => 'first time racegoer mistakes',
            'title' => 'First-Time Racegoer Mistakes to Avoid | RaceDay Journal',
            'meta' => 'First-time racegoer mistakes to avoid: arriving late, wrong dress code, uncomfortable shoes, ignoring the parade ring, and having no plan for getting home.',
            'intent' => 'Informational — beginners',
        ],
        'uk-vs-us-horse-racing' => [
            'keyword' => 'UK vs US horse racing differences',
            'title' => 'UK vs US Horse Racing Differences | RaceDay Journal',
            'meta' => 'UK vs US horse racing differences explained: jump and flat racing, dirt and turf, racecards, enclosures, dress codes, seasons and the big meetings.',
            'intent' => 'Informational — beginners',
        ],
        'planning-a-racecourse-trip' => [
            'keyword' => 'planning a racecourse trip',
            'title' => 'Planning a Racecourse Trip Step by Step | RaceDay Journal',
            'meta' => 'Planning a racecourse trip step by step: choosing the meeting, tickets, hotels, transport, dress code, budget and a race-day plan that actually works.',
            'intent' => 'Informational — travel',
        ],
        'horse-racing-seasons-explained' => [
            'keyword' => 'horse racing seasons explained',
            'title' => 'Horse Racing Seasons Explained Month by Month | RaceDay',
            'meta' => 'Horse racing seasons explained: British jump and flat seasons, the US Triple Crown spring, summer meets and the Breeders\' Cup autumn, month by month.',
            'intent' => 'Informational — beginners',
        ],
        'what-is-a-handicap-race' => [
            'keyword' => 'what is a handicap race',
            'title' => 'What Is a Handicap Race? Explained | RaceDay Journal',
            'meta' => 'What is a handicap race in horse racing? How weights are assigned to level the field, what the handicapper does, and how to spot one on a racecard.',
            'intent' => 'Informational — beginners',
        ],
        'understanding-race-types' => [
            'keyword' => 'understanding horse race types',
            'title' => 'Horse Race Types Explained for Beginners | RaceDay Journal',
            'meta' => 'Horse race types explained: maiden, allowance, claiming, handicap, stakes, Group and Grade races, and what each label on a racecard actually means.',
            'intent' => 'Informational — beginners',
        ],
    ],
    'racecourses' => [
        'cheltenham' => [
            'keyword' => 'Cheltenham Racecourse visitor guide',
            'title' => 'Cheltenham Racecourse Visitor Guide | RaceDay Journal',
            'meta' => 'Cheltenham Racecourse visitor guide: Prestbury Park, the Cheltenham Festival, trains from Cheltenham Spa, hotels, enclosures and upcoming events.',
            'h1' => 'Cheltenham Racecourse',
            'intent' => 'Informational — venue and trip planning',
        ],
        'aintree' => [
            'keyword' => 'Aintree Racecourse visitor guide',
            'title' => 'Aintree Racecourse Visitor Guide | RaceDay Journal',
            'meta' => 'Aintree Racecourse visitor guide: home of the Grand National in Liverpool, with trains, tickets, enclosures, hotels and upcoming Aintree events listed.',
            'h1' => 'Aintree Racecourse',
            'intent' => 'Informational — venue and trip planning',
        ],
        'ascot' => [
            'keyword' => 'Ascot Racecourse visitor guide',
            'title' => 'Ascot Racecourse Visitor Guide & Events | RaceDay Journal',
            'meta' => 'Ascot Racecourse visitor guide: Royal Ascot, enclosures and dress codes, trains from London Waterloo, tickets, hotels and upcoming Ascot events.',
            'h1' => 'Ascot Racecourse',
            'intent' => 'Informational — venue and trip planning',
        ],
        'churchill-downs' => [
            'keyword' => 'Churchill Downs events and race days',
            'title' => 'Churchill Downs Racecourse & Events Guide | RaceDay Journal',
            'meta' => 'Churchill Downs visitor guide: home of the Kentucky Derby in Louisville, with Derby week tickets, hotels, transport, the twin spires and event dates.',
            'h1' => 'Churchill Downs',
            'intent' => 'Informational — venue and trip planning',
        ],
        'del-mar' => [
            'keyword' => 'Del Mar Racetrack events and race days',
            'title' => 'Del Mar Racetrack Events & Visitor Info | RaceDay Journal',
            'meta' => 'Del Mar Racetrack visitor guide: summer racing where the turf meets the surf, COASTER trains, tickets, hotels and major events at Del Mar, California.',
            'h1' => 'Del Mar Racetrack',
            'intent' => 'Informational — venue and trip planning',
        ],
        'epsom-downs' => [
            'keyword' => 'Epsom Downs Racecourse visitor guide',
            'title' => 'Epsom Downs Racecourse Visitor Guide | RaceDay Journal',
            'meta' => 'Epsom Downs Racecourse guide: home of the Derby and Oaks in Surrey, with travel from London, enclosures, dress code and upcoming Epsom events listed.',
            'h1' => 'Epsom Downs Racecourse',
            'intent' => 'Informational — venue and trip planning',
        ],
        'pimlico' => [
            'keyword' => 'Pimlico Race Course visitor guide',
            'title' => 'Pimlico Race Course Visitor Guide | RaceDay Journal',
            'meta' => 'Pimlico Race Course visitor guide: home of the Preakness Stakes in Baltimore, with the changed Sunday 2027 date, tickets, travel and hotels explained.',
            'h1' => 'Pimlico Race Course',
            'intent' => 'Informational — venue and trip planning',
        ],
        'belmont-park' => [
            'keyword' => 'Belmont Park events and race days',
            'title' => 'Belmont Park Visitor Guide & Events | RaceDay Journal',
            'meta' => 'Belmont Park visitor guide: home of the Belmont Stakes and 2027 Breeders\' Cup in New York, with trains, tickets, hotels and upcoming events listed.',
            'h1' => 'Belmont Park',
            'intent' => 'Informational — venue and trip planning',
        ],
    ],
];
