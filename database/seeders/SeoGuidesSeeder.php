<?php

namespace Database\Seeders;

use App\Models\Guide;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/**
 * SEO/AdSense content expansion (2026-12-13): twelve new original
 * guides (400+ words each) taking the total to 30, plus a unique
 * expansion section appended to each of the original 18 guides so
 * every guide is 400+ words. Non-betting, no copied text, no claim
 * of official affiliation.
 *
 * Idempotent: new guides are updateOrCreate by slug; expansions are
 * appended only when their heading is not already present. FormFav
 * api_meetings and affiliate links are never touched.
 */
class SeoGuidesSeeder extends Seeder
{
    public function run(): void
    {
        $newGuides = [
            [
                'slug' => 'churchill-downs-visitor-guide',
                'title' => 'Churchill Downs Visitor Guide',
                'category' => 'Event Guide',
                'excerpt' => 'Visiting Churchill Downs in Louisville: Derby week planning, the twin spires, tickets, hotels, transport and what to do on a non-Derby race day.',
                'body' => '<p>Churchill Downs in Louisville, Kentucky, is one of the most recognisable racecourses in the world, thanks to the twin spires that rise above its grandstand. Most visitors know it for one Saturday in May — the <a href="/events/kentucky-derby-2027">Kentucky Derby</a> — but the track stages spring and autumn meets, and a visit outside Derby week is a calmer, cheaper way to experience it. This guide covers both.</p>
<h2>Derby week versus a normal race day</h2>
<p>Derby week is Louisville\'s busiest of the year. Reserved seating and hospitality sell early, hotels fill months ahead, and roads near the track close or slow to a crawl. If you are coming for the Derby itself, book tickets and accommodation as early as you can, use event transport where possible, and read our <a href="/guides/kentucky-derby-visitor-guide">Kentucky Derby visitor guide</a> for the full plan. On an ordinary race day, by contrast, general admission is relaxed, crowds are modest, and you can wander, watch horses in the paddock, and learn how American racing works without the festival pressure.</p>
<h2>Getting there and getting around</h2>
<p>Churchill Downs sits a few miles south of downtown Louisville. On major days, expect heavy traffic and event parking arrangements; shuttle and rideshare drop-off points change by event, so check the track\'s visitor information before you travel. Allow generous time to enter on big days, keep your ticket and ID handy, and check the bag policy in advance, because restrictions are enforced at the gate.</p>
<h2>What to see besides the racing</h2>
<p>The Kentucky Derby Museum, at the track, tells the story of the race and is best visited on a quieter day rather than Derby Saturday itself. Inside the course, make time for the paddock before a race: seeing the horses close up, with their jockeys in bright silks, is the part of the day many first-time visitors remember most. Our <a href="/guides/first-time-at-the-races">first-time racegoer guide</a> explains how a race day flows.</p>
<h2>Planning tips</h2>
<p>Book Louisville hotels early for any major date, and consider staying further out with event transport if central prices are steep — our <a href="/guides/hotels-travel-major-race-meetings">hotels and travel guide</a> covers timing. Dress for a long outdoor day: hats and bright colours are the Derby tradition in premium areas, while general admission is relaxed. Venue details and upcoming events are on our <a href="/racecourses/churchill-downs">Churchill Downs page</a>, and the wider series is explained in our <a href="/guides/triple-crown-guide">Triple Crown guide</a>.</p>
<h2>Choosing your day</h2>
<p>If your budget or schedule is tight, consider the days around the Derby rather than Derby Saturday itself: the atmosphere builds through the week, crowds are smaller earlier, and you still see the twin spires, the paddock and high-class racing. Whichever day you choose, arrive early enough to explore before the feature race, eat before the queues peak, and decide your transport home in advance. A little planning turns a famous name into a genuinely enjoyable race day, and our <a href="/guides/race-day-checklist">race day checklist</a> covers what to bring.</p>',
            ],
            [
                'slug' => 'belmont-park-visitor-guide',
                'title' => 'Belmont Park Visitor Guide',
                'category' => 'Event Guide',
                'excerpt' => 'Visiting Belmont Park in New York: trains from the city, Belmont Stakes day, reserved seating, hotels and planning for two landmark 2027 weekends.',
                'body' => '<p>Belmont Park, in Elmont, New York, is one of America\'s great racetracks — and in 2027 it hosts two landmark weekends: the <a href="/events/belmont-stakes-2027">Belmont Stakes</a> on Saturday 5 June and the <a href="/events/breeders-cup-2027">Breeders\' Cup World Championships</a> on 29–30 October. This guide explains how to plan a visit to either, and what a normal race day there feels like.</p>
<h2>Getting to Belmont Park</h2>
<p>The easiest route on major race days is the train from New York City, which serves the track directly and avoids race-day traffic and parking queues. Trains are busy after the feature race, so either leave promptly or stay for the later races and let the crowds thin. If you drive, arrive early and expect event-day parking arrangements and slow roads around Elmont after racing.</p>
<h2>Tickets and seating</h2>
<p>For Belmont Stakes day and Breeders\' Cup weekend, reserved seating is worth it: you get a guaranteed view of the finish and a base for a long day. General admission is better value and more flexible on ordinary days, when crowds are smaller and you can move between the paddock, grandstand and apron. Buy from official or authorised sellers, and check bag policies before travelling. Our <a href="/guides/how-to-buy-horse-racing-tickets">ticket-buying guide</a> explains the options.</p>
<h2>Hotels and timing</h2>
<p>Many visitors stay in New York City and travel out by train, which combines racing with a city break; hotels nearer the track suit those who want a shorter journey. Either way, book early for the two 2027 weekends, because both draw national crowds. Our <a href="/guides/hotels-travel-major-race-meetings">hotels and travel guide</a> covers how far ahead to book.</p>
<h2>On the day</h2>
<p>Arrive well before the feature race to see the paddock, find your seat and enjoy the undercard. June can be warm and humid; late October can be cold, especially for evening championship races, so dress for the season. Venue details are on our <a href="/racecourses/belmont-park">Belmont Park page</a>, and the Triple Crown context is in our <a href="/guides/triple-crown-guide">Triple Crown guide</a>.</p>
<h2>Choosing between the two 2027 weekends</h2>
<p>The Belmont Stakes in June is a single-day climax with a festival around it, warm weather and the Triple Crown storyline; the Breeders\' Cup in October is two days of championship races across every division, running into the evening. First-time visitors often prefer June for the weather and simplicity, while committed racing fans get more championship races per day in October. Either way, book trains, seating and hotels early, and check the <a href="/us/schedule">US schedule</a> for the wider New York season.</p>',
            ],
            [
                'slug' => 'preakness-visitor-guide',
                'title' => 'Preakness Stakes Visitor Guide',
                'category' => 'Event Guide',
                'excerpt' => 'Planning a Preakness trip to Pimlico, Baltimore: the new Sunday date in 2027, tickets, hotels, transport, what to wear and how the day feels.',
                'body' => '<p>The Preakness Stakes, the second leg of the American Triple Crown, is run at Pimlico Race Course in Baltimore, Maryland. It has a reputation as the most relaxed of the three Triple Crown days — a big, friendly crowd and a festival feel. In 2027 there is one crucial change to plan around: the race moves to <strong>Sunday 23 May</strong>, as explained on our <a href="/events/preakness-stakes-2027">Preakness Stakes 2027 page</a>.</p>
<h2>Plan around the Sunday date</h2>
<p>Anyone who booked Baltimore hotels or travel assuming the traditional Saturday should re-check them against Sunday 23 May 2027. The new date sits 22 days after the <a href="/events/kentucky-derby-2027">Kentucky Derby</a> and 13 days before the <a href="/events/belmont-stakes-2027">Belmont Stakes</a>, which changes the rhythm of a full Triple Crown trip. Our <a href="/guides/triple-crown-guide">Triple Crown guide</a> sets out all three 2027 dates together.</p>
<h2>Tickets and areas</h2>
<p>Reserved seating gives you a guaranteed view and a base for the day; general admission and infield areas are livelier and better value. Decide which experience you want before buying, use official or authorised sellers, and check the track bag policy before travelling. Our <a href="/guides/how-to-buy-horse-racing-tickets">ticket-buying guide</a> explains how to avoid resale pitfalls.</p>
<h2>Travel and hotels</h2>
<p>Book Baltimore hotels early for Preakness weekend, and plan transport to and from Pimlico in advance rather than improvising after the feature race, when demand peaks. If you are combining the Preakness with time in Washington DC or New York, build in buffer time on race day itself. See our <a href="/guides/hotels-travel-major-race-meetings">hotels and travel guide</a> for booking timing.</p>
<h2>What to wear and bring</h2>
<p>Smart casual suits most areas, with premium hospitality dressing up. Late May in Baltimore can be warm, so breathable fabrics, comfortable shoes and sun protection are sensible for a long outdoor day. Venue background is on our <a href="/racecourses/pimlico">Pimlico Race Course page</a>, and first-time visitors should read our <a href="/guides/first-time-at-the-races">beginner\'s race day guide</a>.</p>
<h2>Making a weekend of it</h2>
<p>Baltimore rewards a longer stay: the Inner Harbor, historic neighbourhoods and good food make Preakness weekend easy to extend, and staying an extra night avoids the busiest travel hours after the race. If you are following the full Triple Crown, the Sunday date also gives a gentler travel day between Louisville and Baltimore than the old schedule allowed. Keep race day itself simple — early arrival, paddock time, a planned route home — and let the city fill the rest of the weekend. That unhurried approach is exactly what makes Preakness weekend feel different from the other Triple Crown days.</p>',
            ],
            [
                'slug' => 'del-mar-visitor-guide',
                'title' => 'Del Mar Racetrack Visitor Guide',
                'category' => 'Event Guide',
                'excerpt' => 'Visiting Del Mar Racetrack in California: summer racing by the ocean, trains, tickets, hotels, what to wear and combining racing with the coast.',
                'body' => '<p>Del Mar Racetrack, on the coast north of San Diego, sells itself with a line every Californian racing fan knows: where the turf meets the surf. Its summer meet is a Southern California tradition, and the track has also staged the Breeders\' Cup World Championships. If you like your racing with an ocean breeze, this is the place.</p>
<h2>When to go</h2>
<p>The summer meet is the heart of the Del Mar season, drawing holiday crowds, families and some of the best horses in training. Weekend feature days are the busiest; a weekday card is calmer and better for learning how American racing works. Check the <a href="/us/schedule">US racing schedule</a> for upcoming meetings and confirm dates with the track before booking travel.</p>
<h2>Getting there</h2>
<p>The Solana Beach COASTER station connects to the track by shuttle on race days, which is usually easier than driving and parking in peak summer traffic. If you drive, arrive early on feature days. Coastal weather can cool quickly in the evening, so bring a layer even on a warm afternoon.</p>
<h2>Tickets, seating and dress</h2>
<p>General admission suits a relaxed day moving between the paddock and the rail; reserved seats and boxes suit those who want a guaranteed view and shade. Del Mar\'s style is smart but coastal — think summer dresses, collared shirts and comfortable shoes rather than formalwear. Our <a href="/guides/horse-racing-dress-code">dress code guide</a> compares expectations across major meetings.</p>
<h2>Combining racing with a trip</h2>
<p>Del Mar village, nearby beaches and San Diego itself make this an easy racing-plus-holiday trip. Book hotels early for feature weekends, when coastal prices rise, and consider staying along the rail line. Our <a href="/guides/hotels-travel-major-race-meetings">hotels and travel guide</a> covers booking timing, venue details are on our <a href="/racecourses/del-mar">Del Mar Racetrack page</a>, and championship context is in our <a href="/guides/breeders-cup-visitor-guide">Breeders\' Cup visitor guide</a>.</p>
<h2>A perfect Del Mar day</h2>
<p>Start with a morning by the ocean, arrive at the track before the early races, and spend time at the paddock where the horses are saddled under the trees. Watch a race from the rail to feel the speed, then one from higher in the grandstand to see how a race unfolds. Stay for the later races as the light softens and the coastal air cools — that evening atmosphere, with the Pacific nearby, is what regulars mean when they say there is nowhere quite like Del Mar. It is racing as a holiday first and a sporting event second, in the best possible way.</p>',
            ],
            [
                'slug' => 'race-day-checklist',
                'title' => 'Race Day Checklist: What to Bring to the Races',
                'category' => 'Visitor Guide',
                'excerpt' => 'A practical race day checklist: tickets and ID, dress code, weather layers, transport plans, phone battery and the small things people forget.',
                'body' => '<p>A great race day is mostly decided before the first race: the right ticket, the right clothes, and a plan for getting home. This checklist covers what to bring and what to check, whether you are heading to a British festival or an American Triple Crown day.</p>
<h2>Before you leave home</h2>
<p>Check your ticket type and enclosure, and re-read the dress guidance printed with it — rules are enforced at the gate, especially at meetings like <a href="/events/royal-ascot-2027">Royal Ascot</a>. Confirm the first race time and gate opening time, check the weather forecast for the racecourse rather than your home town, and plan both journeys: trains and shuttles home are at their busiest just after the feature race. Screenshot your tickets and travel bookings in case mobile signal is poor in a crowd.</p>
<h2>What to bring</h2>
<p>Bring your ticket (printed or on your phone), photo ID if your ticket or hospitality package requires it, a payment card plus a small amount of cash for independent food stalls, and a portable phone charger — a long day of photos, messages and travel apps drains batteries. Add sunglasses, sun protection and a hat in summer; a warm layer and waterproof shoes in spring and autumn. Comfortable shoes are non-negotiable: racecourses involve far more walking and standing on grass than most people expect.</p>
<h2>Bag rules and what to leave behind</h2>
<p>Many major meetings restrict bag size and contents, and security checks slow entry on feature days. Check the racecourse bag policy before travelling, travel light, and leave anything prohibited at your hotel. Arriving early is the simplest way to beat queues at the gate, the parade ring and the food stands.</p>
<h2>On the day</h2>
<p>Pick up or download a racecard and mark the races you most want to see, including time in the parade ring or paddock beforehand. Agree a meeting point with your group in case phones die, decide in advance whether you will leave straight after the feature race or stay for the last, and keep an eye on the time — race days move quickly. New to racing? Read our <a href="/guides/first-time-at-the-races">first-time racegoer guide</a> and <a href="/guides/how-to-read-a-racecard">how to read a racecard</a> before you go.</p>
<h2>The night-before check</h2>
<p>Lay out clothes that satisfy the dress code and the forecast, charge your phone and portable battery, download tickets and travel bookings for offline use, and confirm gate and first-race times. Check whether your enclosure allows picnics or restricts bags, and agree where your group will meet if you get separated. Ten minutes the night before prevents almost every race-day problem, and lets the morning start with the racing rather than a scramble.</p>',
            ],
            [
                'slug' => 'family-day-at-the-races',
                'title' => 'Family Day at the Races: Taking Children Racing',
                'category' => 'Visitor Guide',
                'excerpt' => 'Taking children to the races: choosing the right meeting, family tickets, what to bring, and keeping everyone entertained between races.',
                'body' => '<p>Horse racing is a surprisingly good family day out: open space, animals close up, a race every half hour or so, and none of the fixed seating of a stadium. The trick is choosing the right meeting and pacing the day around children rather than the feature race.</p>
<h2>Choosing the right meeting</h2>
<p>Look for family days and smaller weekend meetings rather than the biggest festival Saturdays, when crowds, queues and prices all peak. Many UK courses run dedicated family days with children\'s entertainment, and under-18s are often admitted free with an adult — but policies vary, so check the racecourse website for the specific meeting. In the US, a normal race day at a track like <a href="/racecourses/del-mar">Del Mar</a> or <a href="/racecourses/churchill-downs">Churchill Downs</a> outside Derby week is relaxed and welcoming. Browse the <a href="/schedule">race schedule</a> for meetings near you.</p>
<h2>Planning the day around children</h2>
<p>Arrive in time for an early race rather than the feature, and plan to leave before children are exhausted — there is no rule that you must stay for the last race. The parade ring or paddock is usually the highlight for children: horses close up, bright jockey silks, and a chance to pick a favourite by colour or name. Between races, explore the course, eat early before queues build, and build in breaks away from the busiest areas.</p>
<h2>What to bring</h2>
<p>Layers for changing weather, sun hats and protection in summer, comfortable shoes for everyone, snacks and water where policies allow, and a small distraction for travel home. Check bag rules and whether picnics are permitted in your enclosure — some areas, like the Hill at Epsom on <a href="/events/epsom-derby-festival-2027">Derby Day</a>, are famously picnic-friendly, while grandstands usually are not.</p>
<h2>Making it educational and fun</h2>
<p>Teach children a few words from our <a href="/guides/horse-racing-terms-for-beginners">beginner\'s glossary</a>, show them how to find a horse\'s number and colours on the racecard, and let them follow \'their\' horse through the day. Our <a href="/guides/how-to-read-a-racecard">racecard guide</a> makes this easy, and the <a href="/guides/race-day-checklist">race day checklist</a> covers the practical packing.</p>
<h2>Keeping costs sensible</h2>
<p>Family racing need not be expensive. Choose meetings where children are admitted free or cheaply, bring a picnic where the enclosure allows it, and set expectations about food, programmes and souvenirs before you arrive. The free entertainment — horses in the parade ring, the roar as the field turns for home, space to run around between races — is the part children remember, and it costs nothing beyond the adults\' tickets.</p>',
            ],
            [
                'slug' => 'first-time-racegoer-mistakes',
                'title' => 'First-Time Racegoer Mistakes to Avoid',
                'category' => 'Beginners',
                'excerpt' => 'The mistakes first-time racegoers make most: arriving late, wrong clothes and shoes, skipping the parade ring, and no plan for the journey home.',
                'body' => '<p>Almost every regular racegoer made the same mistakes on their first visit. None of them ruin the day, but avoiding them turns a good first trip into a great one. Here are the most common, and how to sidestep each.</p>
<h2>Arriving just before the feature race</h2>
<p>The feature race is the climax, not the whole day. Arriving at the last minute means queues at the gate, no time to find your bearings, and missing the build-up that makes the big race feel big. Arrive before the first or second race, walk the course, watch horses in the parade ring, and settle in. Our <a href="/guides/first-time-at-the-races">first-time racegoer guide</a> explains how a race day is structured.</p>
<h2>Wrong clothes, wrong shoes</h2>
<p>Two errors in one: ignoring the dress code for your enclosure, and wearing shoes that cannot handle grass, gravel and hours of standing. Dress codes are enforced at meetings like <a href="/events/royal-ascot-2027">Royal Ascot</a>, so read the guidance on your ticket. Whatever the code, comfortable shoes and a weather layer matter more than looking perfect — see our <a href="/guides/horse-racing-dress-code">dress code guide</a>.</p>
<h2>Never leaving your seat or spot</h2>
<p>Watching every race from one place misses half the experience. Visit the parade ring or paddock before a race to see the horses close up, watch one race from near the winning post and another from a different vantage point, and explore the course between races. The horses themselves are the point, not just the finish.</p>
<h2>No plan for getting home</h2>
<p>Trains, shuttles and roads are busiest in the half hour after the feature race. Decide in advance: leave promptly, stay for the last race and let crowds thin, or book a later train and eat after racing. The same applies to hotels for major meetings — book early, as our <a href="/guides/hotels-travel-major-race-meetings">hotels and travel guide</a> explains.</p>
<h2>Buying tickets from the wrong place</h2>
<p>For sell-out days, unofficial resale sites are where first-timers get caught out. Buy from the racecourse or authorised sellers, check whether your ticket is general admission or a reserved seat, and read our <a href="/guides/how-to-buy-horse-racing-tickets">ticket-buying guide</a> before a big meeting like the <a href="/events/grand-national-festival-2027">Grand National</a> or <a href="/events/kentucky-derby-2027">Kentucky Derby</a>.</p>
<h2>Trying to do everything at once</h2>
<p>Finally, do not try to master racing in one afternoon. Pick a few races to watch properly, learn a handful of terms, enjoy the parade ring and the atmosphere, and let the rest wash over you. Regulars built their knowledge over seasons. A relaxed first visit, with comfortable shoes and a plan for getting home, is what brings people back for a second — and that is how racegoers are made.</p>',
            ],
            [
                'slug' => 'uk-vs-us-horse-racing',
                'title' => 'UK vs US Horse Racing: Key Differences Explained',
                'category' => 'Beginners',
                'excerpt' => 'How British and American racing differ: jump versus flat, dirt versus turf, enclosures, dress codes, seasons and the meetings that define each year.',
                'body' => '<p>British and American horse racing share roots, vocabulary and many of the same great horses\' bloodlines — but a race day in each country feels quite different. If you follow racing on both sides of the Atlantic, as RaceDay Journal readers do, these are the differences that matter.</p>
<h2>Jump racing versus flat racing</h2>
<p>Britain (and Ireland) has two codes: flat racing on level turf through the warmer months, and jump racing — National Hunt — over hurdles and fences through the winter, headlined by the <a href="/events/cheltenham-festival-2027">Cheltenham Festival</a> and <a href="/events/grand-national-festival-2027">Grand National</a>. The US is overwhelmingly flat racing, on dirt and turf, with its year built around the <a href="/guides/triple-crown-guide">Triple Crown</a> in spring and the <a href="/events/breeders-cup-2027">Breeders\' Cup</a> in autumn. Our <a href="/guides/flat-vs-jump-racing">flat versus jump guide</a> explains the British split.</p>
<h2>Surfaces and conditions</h2>
<p>British racing is mostly on turf, so the \'going\' — how firm or soft the ground is — shapes every racecard. American racing splits between dirt, the traditional US surface, and turf courses inside or outside the dirt oval. Distances in both countries use miles and furlongs, but American cards often show fractions of a mile. Our <a href="/guides/race-distances-going-surfaces">distances, going and surfaces guide</a> covers the details.</p>
<h2>The race day experience</h2>
<p>British courses are organised into enclosures with different prices and dress codes, from relaxed family areas to the formality of <a href="/events/royal-ascot-2027">Royal Ascot</a>. American tracks generally offer general admission plus reserved seating and hospitality, with a more casual dress culture outside premium areas — the Kentucky Derby\'s hats being the famous exception. British meetings usually have six or seven races; American cards often have more, with shorter gaps.</p>
<h2>Seasons and geography</h2>
<p>Britain races all year in a compact country: jump racing in winter, flat racing in summer, and most courses reachable by train. American racing is regional and seasonal — winter in Florida and California, spring in Kentucky and Maryland, summer at <a href="/guides/saratoga-visitor-guide">Saratoga</a> and <a href="/guides/del-mar-visitor-guide">Del Mar</a> — across several time zones, which is why our <a href="/us/schedule">US schedule</a> always shows local post times.</p>
<h2>Following both</h2>
<p>The two calendars complement each other beautifully: British jump racing through the winter, the Triple Crown in spring, Royal Ascot and the summer meets, then the Breeders\' Cup in autumn. Time zones are the main practical challenge — American feature races often run in the British evening — which is why our <a href="/schedule">schedule</a> shows every meeting in its local time and our <a href="/guides/how-to-watch-horse-racing-live">legal viewing guide</a> explains coverage in each country.</p>',
            ],
            [
                'slug' => 'planning-a-racecourse-trip',
                'title' => 'Planning a Racecourse Trip Step by Step',
                'category' => 'Travel',
                'excerpt' => 'A step-by-step plan for a racecourse trip: choosing the meeting, booking tickets and hotels in the right order, transport, dress code and budget.',
                'body' => '<p>A racecourse trip goes wrong in predictable ways: hotels booked before tickets sell out, the wrong enclosure for the experience you wanted, or a journey home nobody planned. This step-by-step order avoids all three, whether you are planning Cheltenham, the Kentucky Derby or a first visit to your local course.</p>
<h2>Step 1: Choose the meeting and the day</h2>
<p>Start with the <a href="/schedule">race schedule</a> and our <a href="/events">major events calendar</a>. For festivals, each day has a different character and price: Gold Cup day at <a href="/events/cheltenham-festival-2027">Cheltenham</a> and Grand National day at <a href="/events/grand-national-festival-2027">Aintree</a> are the peaks, while earlier festival days are calmer and often better value. Confirm dates from official organiser pages, and note where start times are still provisional or to be confirmed.</p>
<h2>Step 2: Book in the right order</h2>
<p>For major meetings, secure refundable accommodation first if prices are rising, then tickets from the racecourse or authorised sellers when they are released, then transport. Our <a href="/guides/hotels-travel-major-race-meetings">hotels and travel guide</a> explains booking windows, and the <a href="/guides/how-to-buy-horse-racing-tickets">ticket guide</a> explains enclosures and reserved seating. Decide what experience you want — lively general admission, a guaranteed seat, or hospitality — before comparing prices.</p>
<h2>Step 3: Plan transport both ways</h2>
<p>Trains and shuttle buses serve most British courses and major American tracks on big days, and they are usually easier than driving. The journey home needs as much thought as the journey there: services peak just after the feature race, so either leave promptly, stay for the last race, or book a later departure and eat after racing.</p>
<h2>Step 4: Dress code, budget and the day itself</h2>
<p>Read the dress guidance for your enclosure, check the weather for the racecourse, and pack using our <a href="/guides/race-day-checklist">race day checklist</a>. Set a budget covering tickets, travel, food and drink before you go, arrive before the first or second race, and make time for the parade ring. First trip? Read <a href="/guides/first-time-at-the-races">first time at the races</a> and <a href="/guides/first-time-racegoer-mistakes">mistakes to avoid</a>.</p>
<h2>Budgeting honestly</h2>
<p>Write the full cost down before booking: tickets, travel, hotel, food and drink, and a contingency for taxis or changes. Major-meeting prices move fast, so the cheapest version of a trip is usually the earliest-booked one, and a slightly less famous day at the same festival often delivers most of the experience for much less. Planning the money in advance keeps race day itself relaxed, which is rather the point of going. A planned trip also leaves room to enjoy the parade ring, the course and the occasion itself.</p>',
            ],
            [
                'slug' => 'horse-racing-seasons-explained',
                'title' => 'Horse Racing Seasons Explained: A Year of Racing',
                'category' => 'Beginners',
                'excerpt' => 'A year of racing explained: British jump and flat seasons, the American Triple Crown spring, summer meets and the autumn championships.',
                'body' => '<p>Horse racing never really stops, but it has a rhythm. Knowing the seasons explains why Cheltenham happens in March, the Kentucky Derby in May, Royal Ascot in June and the Breeders\' Cup in autumn — and helps you plan which meetings to attend or watch through the year.</p>
<h2>Winter and early spring: jump racing\'s championship</h2>
<p>British and Irish jump racing builds through the winter toward its two spring landmarks: the <a href="/events/cheltenham-festival-2027">Cheltenham Festival</a> in March and the <a href="/events/grand-national-festival-2027">Grand National Festival</a> at Aintree in April. Softer winter ground suits jump racing, and the season\'s best horses are aimed at these weeks. Our <a href="/guides/flat-vs-jump-racing">flat versus jump guide</a> explains the two codes.</p>
<h2>Spring: the American Triple Crown</h2>
<p>American racing\'s spring belongs to three-year-olds and the <a href="/guides/triple-crown-guide">Triple Crown</a>: the <a href="/events/kentucky-derby-2027">Kentucky Derby</a> at Churchill Downs in May, the <a href="/events/preakness-stakes-2027">Preakness Stakes</a> at Pimlico — on Sunday 23 May in 2027 — and the <a href="/events/belmont-stakes-2027">Belmont Stakes</a> in New York in June. Winter racing in Florida and California feeds horses into this series.</p>
<h2>Summer: flat racing and famous meets</h2>
<p>British flat racing peaks with the <a href="/events/epsom-derby-festival-2027">Epsom Derby Festival</a> and <a href="/events/royal-ascot-2027">Royal Ascot</a> in June, then rolls through the summer festivals. In the US, summer belongs to beloved meets such as <a href="/guides/saratoga-visitor-guide">Saratoga</a> in upstate New York and <a href="/guides/del-mar-visitor-guide">Del Mar</a> on the California coast, where racing combines with holiday crowds.</p>
<h2>Autumn: championships</h2>
<p>The year closes with championship racing: Britain\'s autumn features and, in the US, the <a href="/events/breeders-cup-2027">Breeders\' Cup World Championships</a>, two days of divisional finals ending with the Classic. Then the cycle turns again, as jump racing resumes in earnest. Follow it all on our <a href="/schedule">UK and US schedule</a>, and see the <a href="/guides/uk-vs-us-horse-racing">UK versus US differences guide</a> for how the two calendars compare.</p>
<h2>Planning your racing year</h2>
<p>Use the seasons to spread your racing: a jump meeting in winter, a classic in spring, a summer festival, and a championship in autumn. Booking major dates early matters most where hotels are scarce, as our <a href="/guides/planning-a-racecourse-trip">racecourse trip planner</a> explains. Between landmarks, local meetings keep the sport close to home all year — check the <a href="/uk/schedule">UK schedule</a> and <a href="/us/schedule">US schedule</a> for what is on near you. The calendar rewards curiosity: every season has a meeting worth travelling for, and a local one worth discovering. Following the seasons also explains horse careers: young horses emerge in summer, champions are crowned in autumn, and jumpers return as the ground softens and the winter festivals approach once more.</p>',
            ],
            [
                'slug' => 'what-is-a-handicap-race',
                'title' => 'What Is a Handicap Race? Weights Explained',
                'category' => 'Beginners',
                'excerpt' => 'Handicap races explained for beginners: how carrying different weights levels the field, what ratings mean, and how to spot a handicap on a racecard.',
                'body' => '<p>Most races you will see on a British racecard, and many in the US, are handicaps. The idea is simple and rather elegant: instead of every horse carrying the same weight, each carries a different weight designed to give them all an equal chance. Understanding handicaps makes racecards much easier to read.</p>
<h2>How handicapping works</h2>
<p>An official handicapper assesses each horse\'s ability from its past performances and assigns it a rating. In a handicap race, higher-rated horses carry more weight and lower-rated horses carry less, so that in theory they would all finish together. The weight each horse carries is printed on the racecard next to its name, along with the jockey, trainer and recent form figures — our <a href="/guides/how-to-read-a-racecard">racecard guide</a> shows where to find each detail.</p>
<h2>Why handicaps exist</h2>
<p>Without handicapping, the best horse would win most ordinary races and fields would shrink, because owners of lesser horses would not enter. Weight adjustments keep races competitive and full, which is better for racegoers: bigger fields, closer finishes and more interesting racing. Famous handicaps include the Grand National itself, run at <a href="/events/grand-national-festival-2027">Aintree</a> each spring.</p>
<h2>Handicaps versus conditions races</h2>
<p>Championship races are usually conditions races, where weights are set by age and sex rather than ability, so the best horse should win. The <a href="/events/cheltenham-festival-2027">Cheltenham Festival</a> mixes both: championship conditions races like the Gold Cup alongside fiercely competitive handicaps. In the US, many major races are conditions or stakes races, while handicaps appear throughout ordinary cards.</p>
<h2>What to look for as a racegoer</h2>
<p>On the racecard, notice the spread of weights from top to bottom of the field, and each horse\'s recent form figures. A horse whose rating has risen quickly has been improving; one dropping in the weights may be returning to a level where it can compete. You do not need to master ratings to enjoy the race — just knowing why the horses carry different weights explains what you are watching. New terms are covered in our <a href="/guides/horse-racing-terms-for-beginners">beginner\'s glossary</a>.</p>
<h2>A quick example</h2>
<p>Imagine two horses: a proven winner rated highly by the handicapper, and a lightly raced improver rated lower. In a handicap, the proven winner might carry several pounds more than the improver. If the handicapper has judged them perfectly, that extra weight exactly cancels the ability gap and they finish together. In practice, horses improve, decline and suit different ground, which is why handicaps produce such competitive, unpredictable racing.</p>',
            ],
            [
                'slug' => 'understanding-race-types',
                'title' => 'Understanding Race Types: Maiden, Stakes and Graded Races',
                'category' => 'Beginners',
                'excerpt' => 'Maiden, allowance, claiming, stakes, Group and Grade races explained: what the race type on a racecard tells you about the horses running.',
                'body' => '<p>Every race on a card has a type, and that label tells you a lot before a horse even appears: how experienced the runners are, how good they might be, and what is at stake. This guide decodes the main race types in Britain and the US.</p>
<h2>Maiden and novice races</h2>
<p>A maiden race is for horses that have never won. Young horses often start in maidens, learning their job against similarly inexperienced rivals, so these races can feature future stars having their first runs. Novice races in British jump racing are similar: for horses in their first season over hurdles or fences. Watching maidens at major meetings is a glimpse of next year\'s championship contenders.</p>
<h2>Handicap and claiming races</h2>
<p>In a <a href="/guides/what-is-a-handicap-race">handicap race</a>, horses carry different weights based on their official ratings to level the field. In a claiming race, common in the US, each horse can be bought — claimed — for a stated price after the race, which keeps fields evenly matched because owners risk losing a horse they enter too cheaply.</p>
<h2>Allowance, conditions and stakes races</h2>
<p>Allowance and conditions races set weights by factors such as age, sex and previous wins rather than a handicapper\'s rating. Stakes races are the top tier: owners pay entry fees that contribute to the prize money, and the best horses compete. The <a href="/guides/triple-crown-guide">Triple Crown</a> races and the <a href="/events/breeders-cup-2027">Breeders\' Cup</a> championships are stakes races.</p>
<h2>Group and Grade races</h2>
<p>The very best stakes races are classified: Group 1, 2 and 3 in Britain and Europe, Grade 1, 2 and 3 in the US. Group or Grade 1 is the championship level — the Gold Cup at <a href="/events/cheltenham-festival-2027">Cheltenham</a>, the Derby at <a href="/events/epsom-derby-festival-2027">Epsom</a> and the <a href="/events/kentucky-derby-2027">Kentucky Derby</a> all sit at the top of the sport. When a racecard shows a Group or Grade label, you are watching elite horses. Combine this with our <a href="/guides/how-to-read-a-racecard">racecard guide</a> and any card becomes readable.</p>
<h2>Using race types to plan your day</h2>
<p>When you open a racecard, scan the race types first: the Group or Grade races and handicaps are usually the highlights, while maidens are where you spot future stars. Arrive in time for the races that interest you most rather than treating every race the same, and spend the gaps in the parade ring. Knowing what each label means turns a list of races into a story you can follow through the afternoon. That is the moment racing stops being confusing and starts being absorbing.</p>',
            ],
        ];

        foreach ($newGuides as $i => $guide) {
            Guide::updateOrCreate(['slug' => $guide['slug']], [
                'title' => $guide['title'],
                'category' => $guide['category'],
                'excerpt' => $guide['excerpt'],
                'body' => $guide['body'],
                'author' => 'RaceDay Journal Team',
                'published_at' => Carbon::parse('2026-12-13')->subDays($i),
            ]);
        }

        $expansions = [
            'how-to-buy-horse-racing-tickets' => '<h2>Booking timeline for major meetings</h2>
<p>For the biggest days — <a href="/events/cheltenham-festival-2027">Cheltenham</a>, <a href="/events/grand-national-festival-2027">Grand National day</a>, <a href="/events/royal-ascot-2027">Royal Ascot</a>, the <a href="/events/kentucky-derby-2027">Kentucky Derby</a> — tickets and hotels should be treated as one booking problem, not two. Join racecourse mailing lists so you hear about release dates, decide your enclosure or seating level before sales open, and have a second-choice day ready if your first choice sells out. If prices on resale sites look dramatically cheaper than face value, treat that as a warning sign rather than a bargain. Finally, re-read the ticket terms after buying: transfer rules, dress guidance and bag policies differ by enclosure, and discovering them at the gate is the most avoidable disappointment in racing. Our <a href="/guides/planning-a-racecourse-trip">racecourse trip planner</a> puts tickets, hotels and transport in the right order.</p>
<h2>After you have bought</h2>
<p>Save tickets and booking confirmations offline, note the enclosure entrance you need, and re-check gate times, dress code and bag policy in the week before racing. If your plans change, use the racecourse\'s official transfer or resale route rather than informal social-media sales, where scams concentrate around sell-out days. On the day, arrive early enough that a ticket problem — a phone battery, a wrong entrance — is an inconvenience rather than a disaster. Good ticket buying is mostly boring administration done early, which is exactly why it works.</p>',
            'horse-racing-dress-code' => '<h2>Dressing well without overdoing it</h2>
<p>The secret to race-day dressing is matching formality to your enclosure, then prioritising comfort within it. A smart jacket, dress or tailored outfit with shoes that survive grass and gravel will look right almost everywhere outside the strictest enclosures. Weather matters more than fashion: British spring meetings can be cold and wet, American summer racing can be hot and humid, and both reward layers. Check the forecast for the racecourse, not your home, and remember that hats are required in some enclosures, traditional in others, and entirely optional elsewhere. If in doubt, dress slightly smarter than the minimum — you will blend in anywhere — and read the guidance printed with your ticket the night before. Our <a href="/guides/race-day-checklist">race day checklist</a> covers the rest of your packing.</p>
<h2>Children, groups and practicalities</h2>
<p>Dress codes usually apply to adults in specific enclosures, while children are expected to be smart but comfortable; always check the racecourse guidance for your exact ticket. Groups should agree the standard in advance so nobody feels over- or under-dressed, and anyone wearing heels should consider the grass: block heels or elegant flats survive a race day far better than stilettos. Finally, keep a layer for the journey home. Race days end in the evening, temperatures drop, and the best-dressed person at the station is the warm one.</p>',
            'how-to-watch-horse-racing-live' => '<h2>Planning your viewing across time zones</h2>
<p>International racing rewards a little diary planning. American feature races often run in the British evening, while British afternoon racing is a morning start in the US, so confirm the local post time and convert it before race day rather than during the build-up. Our <a href="/schedule">schedule</a> shows meetings in each racecourse\'s local time to make this easier. Check whether coverage in your country is on free-to-air television, a dedicated racing channel or a streaming app, and test any login before the feature race rather than at post time. If you are travelling, remember that streaming rights are territorial: a service that works at home may not work abroad. RaceDay Journal links to official and partner viewing information where available, but does not stream races itself.</p>
<h2>Watching with others</h2>
<p>Major races are social television: the Grand National, Royal Ascot week, the Kentucky Derby and the Breeders\' Cup all reward watching with friends who can explain, argue and celebrate together. If you are introducing newcomers, have a racecard or our <a href="/guides/horse-racing-terms-for-beginners">glossary</a> open, pick a horse to follow by colours or name, and watch the parade ring coverage rather than only the race itself. The build-up is where the stories live, and it is what turns a two-minute race into an afternoon.</p>',
            'cheltenham-festival-visitor-guide' => '<h2>Choosing your Festival day</h2>
<p>Each Cheltenham day has a different character. Tuesday brings the famous roar for the first race and a sense of occasion; Wednesday and Thursday build through championship races, with Thursday traditionally a popular social day; Friday is Gold Cup day, the peak of the week and the hardest ticket to get. First-time visitors often enjoy an earlier day more: slightly smaller crowds, easier movement around the course, and the same parade ring, atmosphere and quality of racing. Whichever day you choose for <a href="/events/cheltenham-festival-2027">Cheltenham Festival 2027</a>, book trains and hotels early, arrive before the first race, and dress for changeable March weather. Our <a href="/racecourses/cheltenham">Cheltenham Racecourse page</a> has venue details.</p>
<h2>Race-day rhythm at Prestbury Park</h2>
<p>Gates open in the morning, and the hours before the first race are the best time to explore: the parade ring, the views across to Cleeve Hill, and the atmosphere building around the enclosures. Eat early, decide where you will watch the feature race, and keep an eye on shuttle and train times for the journey back to Cheltenham Spa. March weather can deliver sunshine and sleet in the same afternoon, so layers and waterproof shoes are not optional extras. Done this way, a Festival day feels like a festival rather than a queue with racing attached.</p>',
            'kentucky-derby-visitor-guide' => '<h2>Making Derby week work</h2>
<p>The happiest Derby trips treat the race as the centrepiece of a Louisville week rather than a single afternoon. Arrive a day or two early to see the city before it peaks, visit the Kentucky Derby Museum on a quieter day, and keep Derby day itself simple: early arrival, a plan for food and meeting points, and transport home decided in advance. The <a href="/events/kentucky-derby-2027">153rd Kentucky Derby</a> runs on Saturday 1 May 2027, with the post time still to be confirmed, so avoid booking tight connections around an assumed start time. Hats and bright colours are the tradition in premium areas, but comfortable shoes matter everywhere. Our <a href="/guides/churchill-downs-visitor-guide">Churchill Downs visitor guide</a> covers visiting outside Derby week too.</p>
<h2>Derby day pacing</h2>
<p>The Derby is one race in a full card, and the day is long. Arrive early, explore Churchill Downs while it is still manageable, see the paddock and the twin spires, and eat before the peak queues. Agree meeting points with your group, keep phones charged, and decide your exit plan before the Derby itself, because transport demand peaks immediately afterwards. Visitors who pace the day remember the atmosphere; those who arrive late and rush remember the queues. Louisville rewards the planners.</p>',
            'horse-racing-terms-for-beginners' => '<h2>Words you will hear on the day</h2>
<p>A few more terms unlock most commentary. The <em>field</em> is all the runners in a race; the <em>straight</em> is the final run to the winning post; horses <em>turn for home</em> as they enter it. A <em>photo-finish</em> means the judge needs a photograph to separate horses at the line. <em>Going</em> describes the ground, <em>draw</em> the starting stall, and <em>silks</em> the jockey\'s coloured jacket. In the US, the <em>post parade</em> is the walk past the stands before loading, and the <em>stretch</em> is the home straight. Learn these and a racecard, explained in our <a href="/guides/how-to-read-a-racecard">racecard guide</a>, becomes a story rather than a spreadsheet. Race types are decoded in <a href="/guides/understanding-race-types">understanding race types</a>.</p>
<h2>Listening to commentary</h2>
<p>Commentators describe position and momentum: a horse \'travels well\' when it moves easily, is \'under pressure\' when the jockey starts working, and \'stays on\' when it keeps galloping to the line. \'Held up\' horses race at the back early; \'front-runners\' lead. In jump racing, a horse that \'jumps well\' gains ground at its fences. None of this vocabulary is essential, but recognising a few phrases makes the final furlong far more exciting, because you understand what the commentator is seeing before the result is obvious.</p>',
            'how-to-read-a-racecard' => '<h2>Using the racecard on the day</h2>
<p>Do not try to study every race in equal depth. Scan the card when you arrive, mark the feature races and any horses you want to see in the parade ring, and note the gaps you will use for food and exploring. Before each race you care about, find your horse\'s number and colours so you can follow it in a crowded field, and check the going or surface if conditions have changed during the day. Between races, the card\'s race times keep your afternoon structured. Combined with our <a href="/guides/horse-racing-terms-for-beginners">beginner\'s glossary</a> and <a href="/guides/understanding-race-types">race types guide</a>, ten minutes with a racecard transforms a first visit.</p>',
            'grand-national-visitor-guide' => '<h2>Grand National day, hour by hour</h2>
<p>Arrive in good time for the early races rather than aiming for the National itself: gates, trains and food queues all peak later. Use the undercard to explore Aintree, watch horses in the parade ring, and find your viewing spot for the big race well before the field goes to post. After the National, decide in advance whether to leave immediately with the crowds or stay for the remaining races and a calmer journey home. The <a href="/events/grand-national-festival-2027">2027 festival runs 8–10 April</a>, with the Grand National on Saturday 10 April and the off time provisional until confirmed. Venue details are on our <a href="/racecourses/aintree">Aintree Racecourse page</a>.</p>
<h2>The fences and the build-up</h2>
<p>Part of Grand National day\'s drama is the course itself: thirty spruce fences, including famous obstacles such as Becher\'s Brook and The Chair, jumped over two circuits. Arrive early enough to see the fences close up if areas are open, watch the runners in the parade ring, and absorb the build-up as the field is introduced. The race itself lasts around ten minutes and the roar as they turn for home is unlike anything else in British sport. Plan your viewing spot and your journey home before that moment, not during it.</p>',
            'royal-ascot-visitor-guide' => '<h2>Choosing your Royal Ascot day</h2>
<p>Tuesday opens the meeting with championship races and a sense of occasion; Thursday, Gold Cup day, is traditionally the social peak; Saturday is the most relaxed. First-time visitors who want the full spectacle without the tightest crowds often prefer Tuesday or Wednesday, while those set on the Gold Cup should book Thursday early. <a href="/events/royal-ascot-2027">Royal Ascot 2027 runs 15–19 June</a>. Whichever day you choose, match your outfit to your enclosure\'s dress code, travel early from London Waterloo, and plan the journey home before racing starts. Our <a href="/racecourses/ascot">Ascot Racecourse page</a> has venue details, and the <a href="/guides/horse-racing-dress-code">dress code guide</a> explains each enclosure.</p>
<h2>The Royal Ascot atmosphere</h2>
<p>Beyond the racing, Royal Ascot is theatre: morning dress, extraordinary hats, the Royal Procession before racing, and singing around the bandstand after the last race on many days. First-time visitors should build time for all of it rather than treating the meeting as six races with fancy clothes. Arrive early, watch the procession, visit the parade ring, and stay a little after racing instead of joining the first rush for the station. That unhurried version of the day is the one people describe for years.</p>',
            'breeders-cup-visitor-guide' => '<h2>The 2027 championships at Belmont Park</h2>
<p>The <a href="/events/breeders-cup-2027">44th Breeders\' Cup takes place on 29–30 October 2027 at Belmont Park</a> in New York, the same venue as the Belmont Stakes that June. Two championship days reward planning: reserved seating for Saturday\'s Classic, warm layers for evening racing in late October, and trains from New York City rather than driving. If you can only attend one day, Saturday traditionally carries the Classic as its finale; Friday offers championship racing with slightly smaller crowds. Book hotels early, because a Breeders\' Cup weekend fills a host city. Our <a href="/guides/belmont-park-visitor-guide">Belmont Park visitor guide</a> covers trains, seating and hotels.</p>
<h2>Friday or Saturday?</h2>
<p>If you can attend only one championship day, choose by what you value. Friday traditionally features the younger horses and slightly smaller crowds, making it easier to move around, see the paddock and learn the venue. Saturday carries the Classic and the biggest atmosphere, but also the highest prices and busiest trains home. Committed fans do both days and pace themselves: early arrival, planned food breaks, warm layers for the evening, and no attempt to watch every race from the same spot. Either day, confirm race times in your own time zone before travelling, because championship races run into the New York evening.</p>',
            'triple-crown-guide' => '<h2>Following the 2027 Triple Crown</h2>
<p>The 2027 series runs <a href="/events/kentucky-derby-2027">Kentucky Derby, Saturday 1 May</a>, then the <a href="/events/preakness-stakes-2027">Preakness Stakes on Sunday 23 May</a> — moved from its traditional Saturday — and finally the <a href="/events/belmont-stakes-2027">Belmont Stakes on Saturday 5 June</a>. That is 22 days from Derby to Preakness and 13 days from Preakness to Belmont, a different rhythm for horses and travelling fans alike. Anyone planning the full trip should re-check Baltimore bookings against the Sunday date and note that Belmont day is shared with the Epsom Derby in England. Post times are confirmed closer to each race; we update the event pages when organisers announce them rather than publishing guesses.</p>',
            'first-time-at-the-races' => '<h2>Your first day, step by step</h2>
<p>Arrive before the first or second race, pick up a racecard, and walk the course to find the parade ring, winning post and food areas. Watch the horses for one race in the parade ring, then follow that race from near the finish. Eat between races rather than in the peak queues, and keep an eye on race times so the afternoon does not rush past. Decide before the feature race whether you will leave straight afterwards or stay for the last, and check your train or shuttle times. Our <a href="/guides/first-time-racegoer-mistakes">mistakes to avoid</a> and <a href="/guides/race-day-checklist">race day checklist</a> cover the practical details, and the <a href="/schedule">schedule</a> shows upcoming meetings near you.</p>
<h2>What regulars wish they had known</h2>
<p>Three things, usually. First, the parade ring is where racing becomes personal: you see the horses, their colours and their jockeys close up, and suddenly you care about the result. Second, nobody watches every race intently; regulars pick their moments, eat and talk between races, and treat the day as social. Third, comfort beats style — shoes for grass, a layer for changing weather, and a plan for getting home. Bring those three attitudes to your first meeting and you will understand why people return for decades.</p>',
            'flat-vs-jump-racing' => '<h2>Which code should you watch first?</h2>
<p>New racegoers often find flat racing easier to follow first: shorter races, no obstacles, and summer weather at meetings like <a href="/events/royal-ascot-2027">Royal Ascot</a>. Jump racing rewards patience — longer races, tactics over fences, and horses whose careers you can follow for years, building to <a href="/events/cheltenham-festival-2027">Cheltenham</a> and the <a href="/events/grand-national-festival-2027">Grand National</a> each spring. Many fans love both, and the calendar is designed that way: jump racing through winter, flat racing through summer. Our <a href="/guides/horse-racing-seasons-explained">seasons guide</a> maps the year, and <a href="/guides/uk-vs-us-horse-racing">UK versus US racing</a> explains why America is almost entirely flat racing.</p>
<h2>The horses themselves</h2>
<p>Flat horses typically race from age two, with careers that can be short at the top level, because speed peaks early. Jump horses usually start later, race for many seasons, and become familiar names that crowds follow year after year — one reason Cheltenham heroes are loved like old friends. Jump races are longer and tactical, with jumping efficiency mattering as much as speed; flat races are shorter and often decided by a turn of foot in the final furlong. Neither is better: they are different sports sharing a name, and most fans end up following both through the year.</p>',
            'race-distances-going-surfaces' => '<h2>Reading conditions on the day</h2>
<p>Conditions can change during a meeting: rain softens turf, sun and wind dry it, and a dirt track\'s character shifts with watering and weather. Racecourses publish updated going reports, and commentators mention changes before each race, so listen for them if you are following a particular horse. As a racegoer, the practical point is simple: a horse that loves soft ground may struggle on firm, and vice versa, which is why form figures alone never tell the whole story. Our <a href="/guides/how-to-read-a-racecard">racecard guide</a> shows where distance, going and surface appear on the card, and <a href="/guides/what-is-a-handicap-race">handicap races explained</a> covers weights.</p>
<h2>Why sprinters and stayers differ</h2>
<p>Distance shapes the athlete. Sprinters are powerful, fast-twitch horses who race over five or six furlongs; milers balance speed and stamina; stayers gallop for miles and need to settle and breathe. Breeding, training and even body shape differ between these types, which is why championship racing has divisions for each. When you see a race distance on a card, you immediately know what kind of contest to expect: a blink-and-miss-it dash, or a tactical staying test that builds over several minutes.</p>',
            'racecourse-hospitality-packages' => '<h2>Comparing packages fairly</h2>
<p>Hospitality prices only make sense against what is included: admission, a reserved table or box, food, drinks, a racecard, parking and sometimes a tipster or host. Two packages at similar prices can differ enormously, so list the inclusions side by side and check the view from the facility — a restaurant without a direct view of the track is a different product from a box overlooking the winning post. For major days such as <a href="/events/royal-ascot-2027">Royal Ascot</a> or the <a href="/events/kentucky-derby-2027">Kentucky Derby</a>, hospitality also guarantees entry when general tickets sell out, which is part of its value. Book through the racecourse or authorised sellers, and confirm dress code and arrival times in writing.</p>
<h2>Hospitality for groups and celebrations</h2>
<p>Hospitality suits groups celebrating an occasion — birthdays, reunions, client entertaining — because it guarantees a base, food and a view without anyone queuing or getting lost. It suits purists less: if your priority is the parade ring and moving around the course, general admission or a reserved seat may serve you better for far less money. Be honest about which day you want before comparing packages, and confirm numbers, dietary needs and arrival times with the venue in advance.</p>',
            'hotels-travel-major-race-meetings' => '<h2>A booking calendar that works</h2>
<p>Work backwards from the meeting. As soon as dates are confirmed — for example the <a href="/events">2027 major events</a> — reserve refundable accommodation near the course or on its rail line. When tickets are released, buy the enclosure or seating you actually want, then book trains or flights while advance fares exist. In the final week, confirm gate times, dress code, bag policy and your route home. This order matters because hotels near small racing towns sell out first and rise fastest, while transport usually has more options. Our <a href="/guides/planning-a-racecourse-trip">step-by-step trip planner</a> puts the whole sequence together.</p>
<h2>Staying further out, smartly</h2>
<p>When hotels near the course sell out or price themselves out of reach, look along the rail line rather than simply further away. A town twenty minutes by direct train often beats a nearer hotel that requires taxis on race-day roads. Check the last train home after racing, not just the journey there, and favour refundable rates until your tickets are confirmed. For American meetings, the same logic applies with city bases: staying in New York for Belmont Park or Louisville\'s outskirts for the Derby can save significant money without harming the trip.</p>',
            'saratoga-visitor-guide' => '<h2>Planning a Saratoga trip</h2>
<p>Saratoga rewards staying in town rather than day-tripping: the spa town\'s restaurants, historic streets and summer atmosphere are half the experience, and accommodation fills for the meet. Book early, especially for feature weekends, and build non-racing time into the trip rather than treating the track as the only destination. At the course, arrive early for the paddock, where the summer\'s best horses are saddled under the trees, and pace a long card with breaks in the shade. Check the <a href="/us/schedule">US schedule</a> for the season\'s shape, and compare America\'s other great summer meet in our <a href="/guides/del-mar-visitor-guide">Del Mar visitor guide</a>.</p>
<h2>A Saratoga morning</h2>
<p>Regulars will tell you the secret of Saratoga is the morning: watching horses train at dawn, breakfast near the track, and the town waking up before racing. If your trip allows, build one early start into it, then pace the afternoon card with shade, food and breaks. Saratoga in summer can be hot and humid, with sudden storms, so layers and flexibility help. It is a meeting to savour rather than rush, which is precisely its charm.</p>',
            'epsom-derby-day-visitor-guide' => '<h2>Derby Day in 2027</h2>
<p>The <a href="/events/epsom-derby-festival-2027">2027 festival runs Friday 4 and Saturday 5 June</a>, with the Oaks on Friday and the Derby on Saturday — the same day as the Belmont Stakes in New York. Race times are provisional until the organiser confirms them, so plan travel around the date rather than an assumed off time. Choose your experience deliberately: the Hill for a relaxed picnic atmosphere, grandstand enclosures for reserved views, hospitality for a hosted day. Public transport from London is strongly recommended because roads around the Downs are restricted. Venue details are on our <a href="/racecourses/epsom-downs">Epsom Downs page</a>.</p>
<h2>Watching the Derby itself</h2>
<p>Epsom\'s course rewards choosing your vantage point. From the grandstands you see the field sweep downhill around Tattenham Corner and climb the straight to the post; from the Hill you get the picnic atmosphere and a view across the Downs. Wherever you stand, watch the parade ring beforehand to see the Derby field close up, and be in place well before the race — the minutes before the Derby, with the crowd building, are part of the occasion. Afterwards, either leave promptly for the trains or stay for the remaining races and let the crowds thin.</p>',
        ];

        foreach ($expansions as $slug => $section) {
            $guide = Guide::where('slug', $slug)->first();
            if (! $guide) {
                continue;
            }
            // Append once only: check for the section heading.
            preg_match('/<h2>(.*?)<\/h2>/', $section, $m);
            if (! empty($m[1]) && str_contains($guide->body, $m[1])) {
                continue;
            }
            $guide->update(['body' => $guide->body."\n".$section]);
        }
    }
}
