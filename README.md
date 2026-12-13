# RaceDay Journal — Laravel Prototype

Independent UK & US horse racing schedule, events and visitor-guide site.
Preferred domain: **RaceDayJournal.com** (not purchased yet).

Built with Laravel 13 + Blade + plain CSS (`public/css/app.css`, no build step) + SQLite.

## How to run

Requirements: PHP 8.2+ (with sqlite3, mbstring, xml, curl, zip extensions) and Composer.

```bash
cd raceday-journal
composer install
cp .env.example .env        # if .env is missing
php artisan key:generate    # if APP_KEY is empty
touch database/database.sqlite
php artisan migrate:fresh --seed
php artisan serve
```

Then open http://127.0.0.1:8000

Re-running `php artisan migrate:fresh --seed` reseeds the curated 2027
fixtures, guides and racecourses. Seeding is idempotent, so
`php artisan db:seed` on a live database refreshes fixtures without touching
synced FormFav meetings.

## What's implemented

- **Pages:** `/`, `/schedule`, `/uk/schedule`, `/us/schedule`, `/events`,
  `/events/{slug}`, `/racecourses/{slug}`, `/guides`, `/guides/{slug}`,
  `/about`, `/contact`, `/privacy-policy`, `/terms`, `/affiliate-disclosure`,
  `/editorial-policy`, `/admin`, `/sitemap.xml`, `/robots.txt`
- **Live button logic** (`app/Models/Event.php`):
  - More than 24h before start: no Watch Live button (Tickets + View Details)
  - From 24h before start: Watch Live button visible with a live countdown;
    it does **not** claim the event is live yet
  - During the event: red ● LIVE badge + Watch Live button
  - After the end: Watch Live hidden, View Results shown instead
- **Curated fixtures, no sample data:** eight major 2027 UK/US fixtures
  (Cheltenham, Grand National, Kentucky Derby, Preakness on Sunday 23 May,
  Epsom Derby, Belmont Stakes, Royal Ascot, Breeders' Cup) verified against
  official organiser pages on 2026-12-12. No fictional runners. Where a
  start time is provisional/TBC only the date is published, and buttons link
  to the official event page until real affiliate links are added in admin.
  Fixture pages are in the sitemap.
- **Admin** at `/admin` (login at `/admin/login`): edit the default affiliate
  URL/button text and per-event Watch Live + ticket affiliate links, persisted
  in SQLite (`settings` and `events` tables). Affiliate buttons render with
  `rel="sponsored nofollow noopener"` and a disclosure note.
  Access requires an account with `is_admin = true`; login attempts are
  rate-limited (5/minute). Create the first admin on the server with
  `php artisan raceday:create-admin` (password is prompted, min. 12 chars).
  There is no public registration. Still enable HTTPS and keep
  `APP_DEBUG=false` before deploying publicly.
- **SEO:** server-rendered Blade pages; `config/seo.php` is the single
  source of truth for every indexable page's focus keyword, SEO title
  (~50–60 chars) and meta description (~140–160 chars) — 58 pages, all
  unique. Canonical URL, Open Graph/Twitter tags, breadcrumbs,
  SportsEvent + FAQPage JSON-LD on event posts, Article JSON-LD on
  guides, Place JSON-LD on racecourses, dynamic `/sitemap.xml` and
  `/robots.txt` (admin disallowed). Note: Google ignores the meta
  keywords tag for ranking, so focus keywords are worked into titles,
  H1s, opening copy and internal links. Keyword map:
  `raceday-journal-seo-keyword-map.md` in the goal files.
- **Content:** 30 original guides (400+ words each) and 8 curated 2027
  event posts with FAQs; seeding is idempotent and never touches
  FormFav `api_meetings` or affiliate links (`SeoGuidesSeeder`,
  `SeoContentSeeder`).
- **AdSense-ready structure:** original guide content, About/Contact/Privacy/
  Terms/Affiliate Disclosure/Editorial Policy pages, clearly marked ad-slot
  placeholders (no real AdSense code), cookie-notice placeholder.
  No betting, tips or odds content; ticket/hotel/travel/streaming framing only.
  The site does not claim official status for any event or racecourse.
- No real affiliate links yet: event buttons link to official organiser
  pages until Safin adds affiliate links in admin, and only then carry
  `rel="sponsored nofollow"`.

## Manual event schedule (no API)

Events are uploaded manually — no API data is used for the public schedule.

- Admin: log in at `/admin/login`, then open **Manual event schedule**
  (`/admin/manual-events`) to add, edit or delete events.
- Fields: name, slug (auto-generated if empty), country (UK/US),
  racecourse (existing or new), timezone, start/end date-time in local
  time (stored in UTC), description, guide content (plain text),
  official URL, ticket/affiliate link, Watch Live affiliate link,
  SEO title, meta description, focus keyword, status
  (`draft` = hidden, `published` = public) and featured flag.
- Published events appear on the homepage, `/schedule`, `/uk/schedule`,
  `/us/schedule`, `/events` and in `sitemap.xml`. Drafts are hidden
  everywhere public, including their own `/events/{slug}` page (404).
- The Watch Live button still appears from 24 hours before the start.
- Non-betting site: ticket, travel, hotel and legal how-to-watch links
  only — never betting, tips or odds links.

### CSV import

In the same admin page, download the CSV template, fill it in and upload
it (max 2 MB). A row whose `slug` already exists **updates** that event;
a new slug creates one. The result report shows created / updated /
failed counts with the reason for each failed row.

Columns (required: `name`, `country_code`, `racecourse`, `starts_at`):

```csv
name,slug,country_code,racecourse,city,timezone,starts_at,ends_at,description,guide_body,official_url,ticket_url,affiliate_url,seo_title,meta_description,focus_keyword,status,is_featured
Example Race Day 2027,example-race-day-2027,UK,Example Racecourse,Example City,Europe/London,2027-06-15 14:00,2027-06-15 18:00,Short description,Longer guide text,https://example.com/official,,,Example Race Day 2027 Guide,Meta description here,example race day 2027,draft,0
```

Dates use `YYYY-MM-DD HH:MM` in the row's timezone. `ends_at` is
optional (defaults to start + 4 hours). Unknown racecourses are created
automatically from the `racecourse` + `city` columns.

Deploying this feature to an existing server needs one migration:

```bash
git pull
php artisan migrate --force
php artisan route:clear
php artisan view:clear
```


## Free API (FormFav) — demo/testing only

Safin does **not** want to buy a paid API now, so the demo runs on seeded
curated fixtures by default and optionally integrates the **FormFav free tier**:

- **Why FormFav:** free forever tier with 1,000 requests/day and no credit
  card; meetings/venues plus runner form (horse, jockey, trainer, weight,
  form string, career stats); country codes include `gb` and `us`, with a
  timezone parameter (e.g. `Europe/London`, `America/New_York`).
  Base URL `https://api.formfav.com/v1`, auth via `X-API-Key` header.
  Endpoints used: `GET /form/meetings`, `GET /form`, `GET /form/venues`.
- **Works without any key.** Without a FormFav key the site shows the
  curated 2027 fixtures and guides; daily meeting lists stay empty until a
  sync runs. Nothing breaks if there is no key or the API is down.
- **Get a free key:** sign up at https://formfav.com (Google/GitHub/email,
  no credit card) and copy your API key.
- **Configure it:** in `.env` set
  `RACING_DATA_SOURCE=formfav` and `FORMFAV_API_KEY=your-key-here`.
  The key lives only in `.env` on the server — never commit it, never share
  it, never put it in browser/JavaScript code. `.env` is excluded from the
  prototype zip; `.env.example` shows the variable names only.
- **Sync meetings:**
  ```bash
  php artisan racing:sync-formfav                  # today, GB + US
  php artisan racing:sync-formfav --date=2026-12-11 --country=gb
  ```
  Results are normalised into the `api_meetings` table (kept separate from
  the curated fixtures), responses are cached server-side
  (`FORMFAV_CACHE_TTL`, default 1 hour) so visitors never trigger raw API
  calls, and failures leave existing data untouched. `/admin` shows the data
  source, whether a key is configured (never the key itself), last sync
  time/status and synced meeting count.
- ⚠️ **Licence warning (important):** FormFav's Free/Pro/Premium plans are
  for **personal, non-commercial use only**. Displaying/republishing their
  data on a public affiliate or AdSense site needs an Enterprise/commercial
  licence (listed as "coming soon"). So this integration is for
  **demo/testing only** and is **not cleared for a public commercial launch**.
  Before launching commercially, either get a commercial licence, switch to
  a commercial/paid API later, or curate schedule data manually.

## Next steps before launch

1. **Domain:** buy RaceDayJournal.com (check final availability/price at a
   registrar; enable WHOIS privacy + auto-renew), then set `APP_URL` to the
   real domain and force HTTPS.
2. **Hosting:** PHP hosting/VPS with the extensions above, a real database
   (MySQL/PostgreSQL) or hardened SQLite, queue + scheduler for API sync,
   Redis/Cloudflare caching, backups and monitoring.
3. **Real data API:** the FormFav free integration above is demo/testing only
   (personal, non-commercial licence). For a public affiliate/AdSense launch,
   confirm a **commercial-use licence** first — via FormFav Enterprise, a
   commercial/paid API later, or manually curated schedule data. No paid API
   is being bought at this stage. Keep any API key server-side, cache
   responses into the database alongside the curated fixtures.
4. **Admin security:** done in code — `/admin` is behind login
   (`/admin/login`, rate-limited, `is_admin` accounts only, no public
   registration; create the first admin with `php artisan raceday:create-admin`).
   On the server still force HTTPS, set `APP_DEBUG=false`, and consider 2FA
   (e.g. Fortify) before a public launch.
5. **Content:** publish 25–40 original guides/event pages, real contact details,
   author pages, and licensed images before applying for AdSense.
6. **AdSense:** the site owner applies with their own account (identity, tax and
   payment details are the owner's), then add the AdSense code, `ads.txt`, and a
   certified consent management platform (CMP) for UK/EEA visitors. Approval is
   Google's decision and cannot be guaranteed.
7. **Affiliate programmes:** join ticket/hotel/travel/streaming programmes and
   replace the example.com placeholder links via `/admin`.

## SEO & AdSense readiness checklist (audit, 2026-12-11)

Safin will buy the domain later; this checklist tracks what is already done in
code/content versus what still depends on domain, hosting and real data.
AdSense approval is Google's decision and cannot be guaranteed.

### Done in the prototype

- [x] Server-rendered Blade pages (no JavaScript-only content), one clear H1
      per page, logical heading order, breadcrumbs (visual + BreadcrumbList
      JSON-LD on guide pages)
- [x] Unique title + meta description per page, canonical URL, robots meta
      (`index, follow` public; `noindex, nofollow` on `/admin` and 404)
- [x] Open Graph + Twitter card tags with a branded 1200×630 share image
      (`public/images/og-default.png`, created for this project — no licence
      issue), favicon, theme colour
- [x] Structured data: WebSite + Organization (site-wide), SportsEvent
      (event pages), Article with author/publisher/dates (guide pages)
- [x] Dynamic `/sitemap.xml` with `lastmod`, public pages only (admin
      excluded); `/robots.txt` disallows `/admin` and points to the sitemap
- [x] Internal linking: nav, footer (incl. UK/US schedules), breadcrumbs,
      related guides on guide/event pages, in-content links between guides
- [x] 30 original guides (400+ words each: beginners, tickets, dress
      code, hospitality, travel/hotels, racecard reading, family days,
      checklists, UK vs US racing, seasons, race types, and visitor
      guides for the major UK/US meetings) plus 8 curated 2027 event
      posts with FAQs, 8 racecourse pages and 12 static/trust pages
      = 58 indexable URLs in the sitemap (SEO pass, 2026-12-13)
- [x] Trust pages: About, Contact, Privacy Policy (Google advertising
      cookies + Ads Settings/aboutads.info opt-out links), Terms, Affiliate
      Disclosure, Editorial Policy
- [x] Affiliate buttons use `rel="sponsored nofollow noopener"` with a
      visible disclosure note; no betting, tips or odds content; no claim
      of official status; no sample/demo data anywhere
- [x] AdSense placeholder slots only — no real ad code until approval
- [x] Cookie-notice placeholder; custom 404 page with helpful links;
      skip-to-content link; responsive layout; single 9.5 KB CSS file, no
      render-blocking frameworks, no heavy images (performance basics)

### Pending before AdSense application

- [ ] Buy RaceDayJournal.com, set `APP_URL` to the real domain, force HTTPS
- [ ] Production hosting/VPS, backups, caching, scheduler/queue
- [x] Replace sample events/runners with curated real fixtures (2026-12-13)
- [ ] Commercially licensed daily data for public launch (FormFav free tier is demo/testing only)
      (FormFav free tier is demo/testing only) or manually curated schedules
- [ ] Real contact email/inbox (currently a placeholder), author/editor
      details, and licensed photography if images are added (use only images
      with confirmed rights; add descriptive alt text)
- [x] Admin authentication/authorization (`/admin/login`, rate-limited,
      `is_admin` only, no public registration; first admin via
      `php artisan raceday:create-admin`) — HTTPS + `APP_DEBUG=false` still
      required on the production server
- [ ] Google Search Console: verify domain, submit sitemap, monitor indexing
      and fix coverage issues; let the site build a track record
- [ ] Real affiliate programme links replacing example.com placeholders
- [ ] Certified CMP (consent banner) for UK/EEA visitors
- [ ] Safin opens AdSense in his own name (identity/tax/payment are his),
      submits the application, then we add the AdSense code + `ads.txt`
- [ ] Pre-application audit: no thin/duplicate API-only pages (noindex small
      duplicate schedule pages if real data creates them), no broken links,
      no copied content, no misleading button labels

## Blog / guide posts (admin)

Blog posts are written manually in the admin panel — no API.

- Admin: log in at `/admin/login`, then open **Blog Posts**
  (`/admin/blog-posts`) to add, edit or delete posts. The dashboard
  also has Add/Manage blog post quick actions.
- Fields: title, slug (auto-generated if empty, unique), category,
  tags, author, excerpt, body, SEO title, meta description, focus
  keyword, status (`draft` = hidden, `published` = public) and
  featured flag (featured posts list first on `/guides`).
- Body formatting is a safe markdown subset: `##`/`###` headings,
  `**bold**`, `*italic*`, `-` lists, `[text](https://…)` links and
  blank-line paragraphs. Raw HTML is escaped, never rendered.
  (Older seeded guides keep their trusted HTML.)
- Only published posts appear on the homepage, `/guides`,
  `/guides/{slug}`, related-guide lists and `sitemap.xml`. Drafts
  return 404 publicly.
- Deploying needs one migration: `php artisan migrate --force`.

## Thumbnail / post images & homepage hero

- Blog posts and manual events have a **Featured image** section in the admin:
  upload JPG/PNG/WebP (max 3 MB, stored on the public disk under
  `storage/app/public/thumbnails/…`) or paste an image URL, with alt text,
  preview and remove. Cards, detail heroes and `og:image` use it; without an
  image a branded green/gold fallback thumbnail is shown automatically.
- **Admin → Site Settings** manages the homepage hero: background image
  upload/URL (max 5 MB) with dark green overlay, plus eyebrow, heading,
  subheading and button texts. No image = branded pattern fallback.
- Deploy: `php artisan migrate --force`, `php artisan storage:link`
  (once), `php artisan route:clear`, `php artisan view:clear`.
  Only publish images you have the right to use.
