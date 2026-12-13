<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Guide;
use App\Models\Racecourse;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/**
 * Additional original guide content added during the SEO/AdSense audit.
 * All text is written for RaceDay Journal: no copied material, no betting,
 * tips or odds, and no claim of official status for any event.
 */
class AdditionalGuidesSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now('UTC');

        $guides = [
            ['How to Read a Racecard', 'how-to-read-a-racecard', 'Beginners',
             'Race numbers, colours, weights, form figures and going: how to make sense of a UK or US racecard before the first race.',
             '<p>A racecard is the programme for a day\'s racing. Whether you pick up a printed card at the course or read one online, it answers four questions for every race: when it starts, how far the horses run, who is running, and who rides and trains them. Learning to read it takes ten minutes and makes the whole day easier to follow.</p>'
             .'<h2>The race heading</h2><p>Each race begins with its start time, name, distance and prize money. In the UK, distances are given in miles and furlongs (a furlong is an eighth of a mile); in the US you will see furlongs and miles too, sometimes written as fractions such as 1 1/16 miles. The heading also tells you the type of race — for example a handicap, where horses carry different weights to level the field, or a conditions race where weights are set by age and sex.</p>'
             .'<h2>The runners</h2><p>Every horse has a number, which is how commentators and the photo-finish refer to it. Beside the name you will find the jockey, the trainer, the horse\'s age and the weight it carries. The coloured jacket design is the owner\'s racing colours, shown so you can pick your horse out in a crowded field. In the US the number also matches the saddle cloth colour, a handy visual shortcut.</p>'
             .'<h2>Form figures</h2><p>The short string of numbers near a horse\'s name summarises recent finishing positions, most recent last. A "1" means it won that race; letters cover incidents such as falling or being pulled up in jump racing. Form is a record of the past, not a promise — ground conditions, distance and fitness all change — but it helps you understand each horse\'s story. Our <a href="/guides/horse-racing-terms-for-beginners">beginner\'s glossary</a> explains the other words you will meet.</p>'
             .'<h2>Going, surface and draw</h2><p>UK cards describe the turf going, from firm through good to soft and heavy, because some horses handle one surface far better than another. US cards state whether a race is on dirt or turf. Where stalls are used, the draw number shows which starting stall a horse leaves from. None of this needs memorising: check the heading, find your horse\'s number and colours, and enjoy the parade ring before the race, where you can see the runners up close.</p>'],

            ['Grand National Visitor Guide', 'grand-national-visitor-guide', 'Event Guide',
             'Planning a trip to Aintree for Grand National day: tickets, trains from Liverpool, enclosures and what the day feels like.',
             '<p>The Grand National at Aintree is the most famous steeplechase in the world, run each spring over thirty spruce fences during a three-day meeting near Liverpool. The big race itself lasts around ten minutes, but Grand National day is a full card of racing, and planning the day well makes a real difference.</p>'
             .'<h2>Tickets and enclosures</h2><p>Grand National day sells out, so buy from the racecourse or authorised sellers as early as you can — see our guide to <a href="/guides/how-to-buy-horse-racing-tickets">buying horse racing tickets</a>. General admission areas are lively and good value; seated stands cost more but guarantee a view of the finish. Check what your ticket includes, because some areas have their own dress guidance and bag rules.</p>'
             .'<h2>Getting there</h2><p>Aintree station, on the Merseyrail network from Liverpool city centre, is a short walk from the course and is the route most racegoers use. Trains are frequent but very busy after the last race, so either leave promptly or stay for the final races and let the crowds thin. Driving is possible, but local roads close around the course on the big day and car parks must usually be booked ahead.</p>'
             .'<h2>On the day</h2><p>Arrive early enough to find your bearings, visit the parade ring, and see the famous fences from the public areas if your ticket allows. April weather on Merseyside can do anything, so layers and comfortable shoes matter more than fashion, although plenty of racegoers dress up. If you cannot attend, the race is shown by official broadcasters — our guide to <a href="/guides/how-to-watch-horse-racing-live">watching racing legally</a> explains how to find coverage in your country.</p>'],

            ['Royal Ascot Visitor Guide', 'royal-ascot-visitor-guide', 'Event Guide',
             'Five days of flat racing and famous dress codes: how to plan a Royal Ascot day, from enclosures to trains from London.',
             '<p>Royal Ascot, held each June at Ascot Racecourse in Berkshire, combines five days of top-class flat racing with one of the most recognisable dress codes in sport. The Gold Cup, run over two and a half miles, is the centrepiece of the week, but every day has championship races.</p>'
             .'<h2>Enclosures and dress code</h2><p>Where you watch from decides what you must wear. The Royal Enclosure is the strictest, with formal dress and hats required; other enclosures are smart but more relaxed, and the Village Enclosure has a festival feel. Our <a href="/guides/horse-racing-dress-code">dress code guide</a> explains the differences, but always follow the guidance issued with your own ticket, because rules are checked at the gate.</p>'
             .'<h2>Travel and timing</h2><p>Ascot station is a short walk from the course, with direct trains from London Waterloo; services are busy on race days, so travel earlier than you think you need to. Gates open in the morning, which gives time for lunch, the parade ring and the royal procession before racing. If you are driving, book parking in advance and expect slow traffic leaving after the last race.</p>'
             .'<h2>Making the most of the day</h2><p>Pick two or three races to watch from the rail and spend the rest of the day exploring: the parade ring, the pre-parade ring and the lawns all reward a wander. Flat shoes or wedges cope better with grass than stilettos. Book tickets and any hospitality through authorised channels only, and read our <a href="/guides/how-to-buy-horse-racing-tickets">ticket guide</a> before buying resale.</p>'],

            ['Breeders\' Cup Visitor Guide', 'breeders-cup-visitor-guide', 'Event Guide',
             'The Breeders\' Cup World Championships explained for visitors and viewers: two days, championship races and a rotating host track.',
             '<p>The Breeders\' Cup World Championships is North America\'s end-of-season championship meeting, staged each autumn at a rotating host track. Over two days, the best horses in training compete across divisions — sprinters, milers, turf horses and dirt routers — ending with the Classic, the richest race of the weekend.</p>'
             .'<h2>How the weekend works</h2><p>Friday and Saturday each have a full card, with the championship races building through the afternoon. Because the host track changes, travel planning changes with it: some years suit a city break, others a resort stay. Wherever it is held, hotels near the track fill quickly once the venue and dates are known, so reserve early and check cancellation terms.</p>'
             .'<h2>Tickets and seating</h2><p>Championship weekend tickets are sold as single days and two-day packages, from general admission to reserved seats and hospitality. Reserved seating is worth considering for the Classic, when viewing areas are at their busiest. Buy only through the official ticketing channels linked from the event, and be wary of resale listings that appear before official sales open.</p>'
             .'<h2>Watching from home</h2><p>The Breeders\' Cup is broadcast internationally, but the channel or streaming service depends on your country. Check official listings during championship week and confirm post times in your own time zone — autumn evenings in the US can mean late nights in the UK. Our guide to <a href="/guides/how-to-watch-horse-racing-live">watching racing legally</a> covers how to find legitimate coverage.</p>'],

            ['Triple Crown Guide: Derby, Preakness and Belmont', 'triple-crown-guide', 'Event Guide',
             'How America\'s Triple Crown works, where each race is run, and what visitors and viewers need to know about all three legs.',
             '<p>The American Triple Crown is a series of three races for three-year-old horses run each spring: the Kentucky Derby at Churchill Downs in Louisville, the Preakness Stakes at Pimlico in Baltimore, and the Belmont Stakes in New York. Winning all three is rare enough that each attempt becomes a national story.</p>'
             .'<h2>The three races</h2><p>The Derby, over a mile and a quarter on dirt, is the most famous and the first leg. The Preakness follows over a slightly shorter trip and has a more relaxed, festival atmosphere. The Belmont, the longest of the three at a mile and a half, tests stamina and is known as the "Test of the Champion".</p>'
             .'<h2>2027 dates</h2><p>The 2027 series runs: Kentucky Derby on <strong>Saturday 1 May</strong> at Churchill Downs, Preakness Stakes on <strong>Sunday 23 May</strong> at Pimlico, and Belmont Stakes on <strong>Saturday 5 June</strong> at Belmont Park. Note the change: the Preakness leaves its traditional Saturday slot in 2027 and runs on the fourth Sunday of May, 22 days after the Derby and 13 days before the Belmont, so travel and hotel plans built around the old spacing need re-checking. Post times were still to be confirmed when these dates were verified against official organiser pages in December 2026; always check official listings before booking travel.</p>'
             .'<h2>Visiting</h2><p>Each leg has its own character. Derby week is Louisville\'s biggest event of the year — see our <a href="/guides/kentucky-derby-visitor-guide">Kentucky Derby visitor guide</a> for hotels and transport. Preakness day in Baltimore is more casual, while Belmont day draws a big New York crowd. For all three, tickets and hotels should be booked as early as possible, and reserved seating is worth it for the feature race.</p>'
             .'<h2>Following the series</h2><p>Because the races come close together, the story builds quickly: a Derby winner heading to Baltimore with the Crown alive transforms interest in the next two legs. National broadcasters carry all three races in the US, with international coverage varying by country. RaceDay Journal lists each leg on our <a href="/us/schedule">US schedule</a> with local start times as details are confirmed.</p>'],

            ['First Time at the Races: A Beginner\'s Race Day Guide', 'first-time-at-the-races', 'Beginners',
             'Never been racing? What happens on a race day, when to arrive, what to bring and how to follow the action.',
             '<p>A first trip to the races is easier than it looks. A race day is simply a series of races, usually six or seven, spaced about half an hour apart, with plenty of time between them to eat, explore and watch the horses in the parade ring. You do not need to understand form or betting to enjoy it — many racegoers never place a bet at all.</p>'
             .'<h2>Before you go</h2><p>Choose a meeting that suits you: a quiet weekday card is relaxed and cheap, while a festival day is busy and atmospheric. Buy tickets from the racecourse, check the dress guidance for your enclosure, and look at how you will get home, because racecourse stations and car parks are busiest after the last race. Our <a href="/guides/how-to-buy-horse-racing-tickets">ticket guide</a> and <a href="/guides/horse-racing-dress-code">dress code guide</a> cover the details.</p>'
             .'<h2>During the day</h2><p>Arrive before the first race and buy a racecard — our guide to <a href="/guides/how-to-read-a-racecard">reading a racecard</a> explains every column. Before each race, horses walk around the parade ring (the paddock in the US), which is the best place to see them close up. Then find a spot by the rail for the finish, and watch the big screen for the rest of the course. Between races, most courses have food stalls, bars and viewing lawns.</p>'
             .'<h2>Small things that help</h2><p>Wear comfortable shoes, bring a layer even in summer, and keep your ticket handy for enclosure checks. If you are taking children, many UK courses admit under-18s free with an adult, and family enclosures have extra entertainment — check the course website for the meeting you choose.</p>'],
        ];

        foreach ($guides as $i => [$title, $slug, $category, $excerpt, $body]) {
            Guide::updateOrCreate(
                ['slug' => $slug],
                [
                    'title' => $title, 'category' => $category,
                    'excerpt' => $excerpt, 'body' => $body,
                    'published_at' => $now->copy()->subDays(20 - $i),
                ]
            );
        }

        $moreGuides = [
            ['Flat Racing vs Jump Racing Explained', 'flat-vs-jump-racing', 'Beginners',
             'The two codes of British and Irish racing, how they differ, and why the racing calendar is split between them.',
             '<p>British and Irish racing is divided into two codes. Flat racing is run on level turf (or all-weather surfaces) without obstacles, mostly from spring to autumn. Jump racing, also called National Hunt racing, is run over hurdles or fences, mostly through the winter. The same racecourse often hosts both, at different times of year.</p>'
             .'<h2>Flat racing</h2><p>Flat races range from five-furlong sprints to staying races of two miles and more. Horses start their careers at two or three years old, and the best of them contest championship races such as the Derby at Epsom and the races of Royal Ascot week. Speed, positioning and a clear run matter enormously, and finishes are often decided by a neck or less.</p>'
             .'<h2>Jump racing</h2><p>Hurdles are smaller, brush-topped obstacles; steeplechase fences are bigger and more solid, and the Grand National fences at Aintree are famous in their own right. Jump horses are older and race over longer distances, and a race can change completely at one fence. The Cheltenham Festival in March is the championship meeting of the jump season — see our <a href="/guides/cheltenham-festival-visitor-guide">Cheltenham visitor guide</a>.</p>'
             .'<h2>Which should you watch?</h2><p>Both, ideally. Summer flat racing suits a relaxed afternoon in good weather; winter jump racing has a hardier, festival atmosphere. In the US, racing is overwhelmingly flat racing on dirt and turf, which is why American visitors to Cheltenham find it such a different spectacle. Our <a href="/schedule">schedule</a> labels each meeting so you know which code you are watching.</p>'],

            ['Race Distances, Going and Surfaces Explained', 'race-distances-going-surfaces', 'Beginners',
             'Furlongs, miles, firm and soft ground, dirt and turf: the conditions that shape every race, explained simply.',
             '<p>Three things shape a horse race before it starts: how far the horses run, what surface they run on, and how that surface is riding on the day. Racecards state all three, and understanding them makes schedules and results far easier to follow.</p>'
             .'<h2>Distances</h2><p>Distances are measured in miles and furlongs; a furlong is one eighth of a mile, about 201 metres. Five furlongs is a pure sprint, a mile suits milers, and races beyond two miles are for stayers. Jump races are longer still — the Grand National is run over more than four miles. A horse that excels at one distance may not stay another, which is why distance is printed at the top of every race on the card. See <a href="/guides/how-to-read-a-racecard">how to read a racecard</a> for where to find it.</p>'
             .'<h2>Going and track condition</h2><p>In the UK and Ireland, the turf "going" is described from firm through good to soft and heavy, and clerks of the course update it as weather changes. In the US, dirt tracks are described as fast, good, sloppy or muddy, and turf courses similarly to the UK. Some horses love soft ground and others hate it, so a change in the weather can change a race completely.</p>'
             .'<h2>Surfaces</h2><p>Most British racing is on turf, with all-weather tracks using synthetic surfaces for winter and evening meetings. American racing splits between dirt, the traditional main track surface, and turf courses inside it. When you read a schedule, the surface tells you what kind of race to expect: dirt races often reward early speed, while turf races frequently finish with a late run.</p>'],

            ['Racecourse Hospitality Packages Explained', 'racecourse-hospitality-packages', 'Tickets',
             'What hospitality packages include, when they are worth it, and how to compare them at UK and US race meetings.',
             '<p>Hospitality is the premium end of a race day: a reserved table or box, food and drink included, and a guaranteed view. Packages vary enormously between racecourses, so it pays to understand what you are actually buying before comparing prices.</p>'
             .'<h2>What is usually included</h2><p>A typical package includes admission, a reserved seat or table for the day, a meal, drinks (sometimes a set allowance rather than unlimited), a racecard and access to a private bar and betting facilities. Boxes suit groups and corporate days; shared restaurants suit couples and smaller parties. Always check whether drinks are included or charged on consumption, because that is where headline prices can mislead.</p>'
             .'<h2>When it is worth it</h2><p>Hospitality makes most sense on the busiest days — Cheltenham Festival week, Royal Ascot, Grand National day, Kentucky Derby day — when general areas are crowded and a base for the day is valuable. It also suits celebrations and groups with mixed interest in racing, since everyone has somewhere comfortable to sit between races. On a quiet weekday, a standard ticket and the course restaurants usually give better value.</p>'
             .'<h2>Booking safely</h2><p>Book through the racecourse or its official hospitality partner, and confirm the enclosure dress code for your package, since hospitality areas often enforce one. If a third-party seller offers a famous meeting at a fraction of the official price, treat it with suspicion and read our guide to <a href="/guides/how-to-buy-horse-racing-tickets">buying tickets safely</a> first.</p>'],

            ['Planning Hotels and Travel for Major Race Meetings', 'hotels-travel-major-race-meetings', 'Travel',
             'How far ahead to book, where to stay, and how to handle race-day transport for Cheltenham, Ascot, Louisville and beyond.',
             '<p>Major race meetings move hotel prices more than almost any other sporting event, because thousands of visitors descend on towns that are quiet for the rest of the year. The single best saving is booking early: for Cheltenham Festival week, Royal Ascot and Kentucky Derby week, rooms near the course are reserved months ahead.</p>'
             .'<h2>Where to stay</h2><p>Staying in the host town is convenient but expensive. Staying one or two rail stops away often halves the price and can be just as easy on race day: Gloucester for Cheltenham, Windsor or Reading for Ascot, and Louisville\'s outer suburbs or across the river for the Derby. Check the last train home before you book, and prefer refundable rates until your tickets are confirmed.</p>'
             .'<h2>Getting to the course</h2><p>Trains and shuttle buses beat driving at almost every major meeting. Courses publish race-day transport pages with shuttle times and road closures; read them before you travel. If you do drive, book parking in advance where required and expect a slow exit after the last race. Leaving one race early, or staying for a drink after racing, avoids the worst of the queues.</p>'
             .'<h2>Building the trip</h2><p>Give yourself a buffer day if you are travelling far, and plan one non-racing activity — a museum, a stud visit where offered, or simply a slower morning. Our event guides, such as the <a href="/guides/cheltenham-festival-visitor-guide">Cheltenham Festival guide</a> and <a href="/guides/kentucky-derby-visitor-guide">Kentucky Derby guide</a>, include meeting-specific transport and hotel notes.</p>'],

            ['Saratoga Race Course Visitor Guide', 'saratoga-visitor-guide', 'Event Guide',
             'Summer racing in upstate New York: what makes Saratoga special, when the meet runs and how to plan a visit.',
             '<p>Saratoga Race Course in upstate New York hosts one of America\'s most beloved summer meets. For several weeks each summer, the best horses, trainers and jockeys in the country relocate to a historic track in a spa town, and racing becomes the centre of daily life.</p>'
             .'<h2>The meet</h2><p>Racing runs through much of the summer, with the Travers Stakes as the headline race for three-year-olds. The atmosphere is different from a one-day championship: locals treat the meet as a season, mornings at the Oklahoma training track are a ritual, and the town fills with racing people. Exact dates are announced by the track each year, so check official listings before booking.</p>'
             .'<h2>Visiting</h2><p>Saratoga Springs is walkable, with hotels, restaurants and the famous mineral springs close to the track, but accommodation prices rise sharply during the meet. Book early, or stay in nearby towns and drive in. General admission lets you wander the backyard picnic area under the trees, a Saratoga tradition; reserved seats in the grandstand or clubhouse suit those who want a fixed base.</p>'
             .'<h2>Good to know</h2><p>Summer weather in upstate New York can bring sudden thunderstorms, which may delay racing, so keep an eye on track announcements. Dress is relaxed in most areas, smarter in the clubhouse. If you are new to American racing, our guides to <a href="/guides/how-to-read-a-racecard">reading a racecard</a> and <a href="/guides/horse-racing-terms-for-beginners">racing terms</a> will help you follow the card.</p>'],

            ['Epsom Derby Day Visitor Guide', 'epsom-derby-day-visitor-guide', 'Event Guide',
             'The Derby at Epsom Downs: the unique course, enclosures, travel from London and planning your day.',
             '<p>The Derby at Epsom Downs, run each early summer in Surrey, is Britain\'s most famous flat race and the one that gave its name to Derbys around the world. The course is unlike any other: a sweeping downhill run around Tattenham Corner into a cambered straight that tests balance as much as speed.</p>'
             .'<h2>Tickets and enclosures</h2><p>Derby Day offers everything from the free-to-enter Hill in the centre of the course, with its fairground atmosphere, to grandstand enclosures and hospitality. Decide what kind of day you want before buying: the Hill is a picnic-and-party experience with a distant view, while the enclosures put you near the parade ring and winning post. Buy through the racecourse or authorised sellers, as explained in our <a href="/guides/how-to-buy-horse-racing-tickets">ticket guide</a>.</p>'
             .'<h2>Travel</h2><p>Epsom is well connected by train from London, with stations at Epsom and Epsom Downs and shuttle buses on race day. Roads around the Downs close or become one-way for the meeting, so public transport is strongly recommended. Trains home are busy after the Derby itself; staying for the later races makes the journey calmer.</p>'
             .'<h2>On the day</h2><p>Arrive in time to walk the course and see the hill the horses climb before descending to the straight — it explains why Epsom form is so distinctive. Dress codes apply in the enclosures, while the Hill is casual; check your ticket and our <a href="/guides/horse-racing-dress-code">dress code guide</a>. The Oaks, for fillies, is run on the Friday of the same meeting and is a slightly quieter, excellent day in its own right.</p>'],
        ];

        foreach ($moreGuides as $i => [$title, $slug, $category, $excerpt, $body]) {
            Guide::updateOrCreate(
                ['slug' => $slug],
                [
                    'title' => $title, 'category' => $category,
                    'excerpt' => $excerpt, 'body' => $body,
                    'published_at' => $now->copy()->subDays(12 - $i),
                ]
            );
        }

        $this->deepenExistingContent();
    }

    /**
     * Add an extra original section to the original six guides and to the
     * racecourse visitor guides, so no indexable page is thin.
     */
    private function deepenExistingContent(): void
    {
        $guideExtras = [
            'how-to-buy-horse-racing-tickets' => '<h2>Resale and refunds</h2><p>If a meeting sells out, only use resale channels the racecourse itself endorses, and check whether tickets are transferable and whether the name on the ticket must match the attendee. Keep your confirmation email until after the meeting, and read the abandonment policy: if racing is called off for weather, most courses offer refunds or transfers, but the terms differ. For premium days, compare hospitality with standard tickets using our <a href="/guides/racecourse-hospitality-packages">hospitality guide</a>.</p>',
            'horse-racing-dress-code' => '<h2>Weather beats fashion</h2><p>The best-dressed racegoers plan for the forecast. Spring jump meetings can be bitterly cold, summer flat meetings can mean hours in the sun, and grass enclosures punish thin heels after rain. A smart outfit with a warm layer and shoes you can stand in all day will serve you better than anything chosen purely for photographs. If in doubt, the guidance issued with your ticket is the authority — gate staff do enforce it.</p>',
            'how-to-watch-horse-racing-live' => '<h2>Time zones and replays</h2><p>International racing means awkward hours: a US evening championship card can finish after midnight in the UK, and British afternoon racing is a morning start in America. RaceDay Journal shows every event in its local time and in UTC so you can convert accurately. If the live hour does not work, official broadcasters and racecourses usually publish replays and highlights the same day, which is a safer and better-quality option than unofficial streams.</p>',
            'cheltenham-festival-visitor-guide' => '<h2>Choosing your day</h2><p>Each Festival day has its own championship races, with the Gold Cup closing the week on Friday. Tuesday and Wednesday are marginally less crowded than Thursday and Friday, and often better value for hotels. Whichever day you choose, plan transport before tickets: trains and shuttles fill quickly, and our guide to <a href="/guides/hotels-travel-major-race-meetings">hotels and travel for major meetings</a> explains the stay-out-of-town strategy that many regulars use.</p>',
            'kentucky-derby-visitor-guide' => '<h2>Derby week beyond the race</h2><p>Louisville builds a festival around the Derby, with events through the week and the Kentucky Oaks for fillies on the Friday, itself a major race day. If Derby day tickets stretch the budget, Oaks day offers much of the atmosphere at lower prices. Whatever you choose, book hotels early, plan transport to and from Churchill Downs before the day, and read our <a href="/guides/triple-crown-guide">Triple Crown guide</a> for how the series continues to Baltimore and New York.</p>',
            'horse-racing-terms-for-beginners' => '<h2>Words you will hear on course</h2><p>The "parade ring" is where horses walk before a race; the "winner\'s enclosure" is where the winning horse returns. A "handicap" levels the field with different weights, while a "conditions race" sets weights by age and sex. "Going" describes the turf, "draw" the starting stall, and "post time" the scheduled start. With those few terms and our guide to <a href="/guides/how-to-read-a-racecard">reading a racecard</a>, a first race day becomes easy to follow.</p>',
        ];

        $guideExtras2 = [
            'how-to-buy-horse-racing-tickets' => '<h2>Choosing an enclosure</h2><p>General admission suits a first visit and lets you explore, while a reserved seat guarantees a view of the finish on busy days. Before paying more, check what the upgrade really adds: some enclosures mainly buy a shorter bar queue, others include the parade ring and better facilities. Families should look for family enclosures, which often have entertainment and more space for children.</p>',
            'horse-racing-dress-code' => '<h2>Footwear and bags</h2><p>Racecourses involve grass, gravel and long distances between enclosures, so shoes matter as much as the outfit. Block heels, wedges or smart flat shoes cope far better than stilettos. Many courses also restrict bag sizes for security, so check the guidance before packing a large handbag, and keep your ticket and payment card somewhere easy to reach at the gate.</p>',
            'how-to-watch-horse-racing-live' => '<h2>Radio and official apps</h2><p>If video coverage is unavailable in your country, official radio commentary and racecourse apps often carry live audio, results and replays. These are legal, reliable and usually free. Avoid sites promising free streams of every race: they typically infringe broadcast rights, carry intrusive advertising, and are a common source of malware and unwanted subscriptions.</p>',
            'cheltenham-festival-visitor-guide' => '<h2>Food, drink and facilities</h2><p>Festival catering ranges from food stalls to sit-down restaurants that must be booked well ahead. Queues peak between races, so eat during a race you are less interested in, or book a table and use it as your base. Cashless payment is now standard at most British courses, but carrying a backup card is sensible on the busiest days.</p>',
            'kentucky-derby-visitor-guide' => '<h2>What to wear and bring</h2><p>Hats are the Derby tradition, but comfort matters over a long day: Louisville in spring can be warm, wet or both. Check the track bag policy before you travel, because large bags and outside food and drink are restricted at major US race days. Comfortable shoes are essential — Churchill Downs is a big site and you will walk further than you expect.</p>',
            'horse-racing-terms-for-beginners' => '<h2>Race types in plain English</h2><p>A maiden race is for horses yet to win. A handicap gives each horse a different weight to level the field. Group and Grade races are the championship level, with Group 1 or Grade 1 at the top. A festival is a multi-day meeting built around several big races. Knowing these labels tells you instantly how important a race is when you read a schedule.</p>',
        ];

        foreach ($guideExtras2 as $slug => $extra) {
            $guide = Guide::where('slug', $slug)->first();
            if ($guide && ! str_contains($guide->body, $extra)) {
                $guide->update(['body' => $guide->body.$extra]);
            }
        }

        foreach ($guideExtras as $slug => $extra) {
            $guide = Guide::where('slug', $slug)->first();
            if ($guide && ! str_contains($guide->body, $extra)) {
                $guide->update(['body' => $guide->body.$extra]);
            }
        }

        $courseExtras = [
            'cheltenham' => '<p>Beyond Festival week, Cheltenham stages meetings through the jump season, including autumn and New Year fixtures that are far less crowded and a good introduction to the course. The town itself is a spa town on the edge of the Cotswolds, so a racing trip combines easily with a weekend break. See our <a href="/guides/cheltenham-festival-visitor-guide">Cheltenham Festival visitor guide</a> for the big week.</p>',
            'aintree' => '<p>Aintree races through the jump season, but everything builds towards the three-day Grand National meeting in spring. The course is flat and galloping, quite different from Cheltenham, and the famous fences are only jumped during the National meeting itself. Plan a visit with our <a href="/guides/grand-national-visitor-guide">Grand National visitor guide</a>.</p>',
            'ascot' => '<p>Ascot races all year, from summer flat meetings to winter jump racing, but Royal Ascot in June defines the course. If the Royal meeting feels too formal or too busy, a standard summer Saturday gives you the same grandstand and parade ring in a relaxed atmosphere. For the big week, read our <a href="/guides/royal-ascot-visitor-guide">Royal Ascot visitor guide</a>.</p>',
            'churchill-downs' => '<p>Churchill Downs stages spring and autumn meets around Derby week, and the Kentucky Derby Museum next to the track is open year-round for visitors who want the history without the crowds. Derby week itself needs early planning — see our <a href="/guides/kentucky-derby-visitor-guide">Kentucky Derby visitor guide</a>.</p>',
            'del-mar' => '<p>Del Mar\'s summer meet is a Southern California tradition, with racing through the summer and a shorter autumn meeting. The seaside setting makes it one of the most relaxed major tracks in America, and it has hosted the Breeders\' Cup World Championships. See our <a href="/guides/breeders-cup-visitor-guide">Breeders\' Cup visitor guide</a>.</p>',
        ];

        $courseExtras['epsom-downs'] = '<p>Epsom\'s Derby meeting pairs the Oaks on Friday with the Derby on Saturday. In 2027 those fall on 4 and 5 June, the Derby sharing its day with the Belmont Stakes in New York. See our <a href="/guides/epsom-derby-day-visitor-guide">Epsom Derby Day visitor guide</a>.</p>';
        $courseExtras['pimlico'] = '<p>In 2027 the Preakness moves from its traditional Saturday to <strong>Sunday 23 May</strong>. If you are following the whole Triple Crown, that gives 22 days between Louisville and Baltimore and 13 days on to Belmont Park. See our <a href="/guides/triple-crown-guide">Triple Crown guide</a>.</p>';
        $courseExtras['belmont-park'] = '<p>Belmont Park hosts both the Belmont Stakes on 5 June 2027 and the Breeders\' Cup World Championships on 29-30 October 2027. See our <a href="/guides/triple-crown-guide">Triple Crown guide</a> and <a href="/guides/breeders-cup-visitor-guide">Breeders\' Cup visitor guide</a>.</p>';

        foreach ($courseExtras as $slug => $extra) {
            $course = Racecourse::where('slug', $slug)->first();
            if ($course && $course->visitor_guide && ! str_contains($course->visitor_guide, $extra)) {
                $course->update(['visitor_guide' => $course->visitor_guide.$extra]);
            }
        }

        $eventExtras = [
            'breeders-cup-2027' => '<p>New to the championship weekend? Our <a href="/guides/breeders-cup-visitor-guide">Breeders\' Cup visitor guide</a> explains how the two days work, and <a href="/guides/race-distances-going-surfaces">distances and surfaces explained</a> covers why the Classic\'s mile and a quarter on dirt is such a complete test.</p>',
            'cheltenham-festival-2027' => '<p>Planning to attend during Festival week? Read our <a href="/guides/cheltenham-festival-visitor-guide">Cheltenham Festival visitor guide</a> for trains, hotels and enclosures, and <a href="/guides/flat-vs-jump-racing">flat vs jump racing explained</a> if you are new to the winter game.</p>',
            'kentucky-derby-2027' => '<p>Derby day is one race in a full card at Churchill Downs. Our <a href="/guides/kentucky-derby-visitor-guide">Kentucky Derby visitor guide</a> covers tickets, hotels and transport, and the <a href="/guides/triple-crown-guide">Triple Crown guide</a> explains what happens next in Baltimore and New York.</p>',
            'grand-national-festival-2027' => '<p>Grand National day is the climax of Aintree\'s three-day meeting. Our <a href="/guides/grand-national-visitor-guide">Grand National visitor guide</a> covers tickets and trains from Liverpool, and <a href="/guides/first-time-at-the-races">first time at the races</a> helps if this is your first big meeting.</p>',
            'royal-ascot-2027' => '<p>The Gold Cup is the centrepiece of Royal Ascot week (15-19 June 2027). If you are planning a future visit, our <a href="/guides/royal-ascot-visitor-guide">Royal Ascot visitor guide</a> and <a href="/guides/horse-racing-dress-code">dress code guide</a> explain enclosures, trains and what to wear.</p>',
        ];

        foreach ($eventExtras as $slug => $extra) {
            $event = Event::where('slug', $slug)->first();
            if ($event && $event->guide_body && ! str_contains($event->guide_body, $extra)) {
                $event->update(['guide_body' => $event->guide_body.$extra]);
            }
        }
    }
}
