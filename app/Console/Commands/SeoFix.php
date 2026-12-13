<?php

namespace App\Console\Commands;

use App\Models\Event;
use App\Models\Guide;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

/**
 * Bring stored SEO fields up to the RaceDay Journal standard:
 * title 50-60 chars, meta description 140-160 chars, unique focus
 * keyword with the keyword near the front of the title.
 *
 * Curated pages take their values from config/seo.php (single source
 * of truth). Manually added meetings (daily cards) get a pattern
 * built from their own name, racecourse, date and local start time.
 * Content, slugs and every other field are never touched.
 *
 *   php artisan raceday:seo-fix           apply
 *   php artisan raceday:seo-fix --dry-run report only
 */
class SeoFix extends Command
{
    protected $signature = 'raceday:seo-fix {--dry-run : Report what would change without saving}';

    protected $description = 'Update event/guide SEO title, meta description and focus keyword to the 95/100 standard';

    public function handle(): int
    {
        $dry = (bool) $this->option('dry-run');
        $changed = 0;
        $checked = 0;

        foreach (Event::with('racecourse')->get() as $event) {
            $checked++;
            $seo = config('seo.events.'.$event->slug);
            $target = $seo
                ? [$seo['title'], $seo['meta'], $seo['keyword']]
                : $this->meetingSeo($event);
            $changed += $this->apply($event, $target, 'event', $dry);
        }

        foreach (Guide::all() as $guide) {
            $checked++;
            $seo = config('seo.guides.'.$guide->slug);
            $target = $seo
                ? [$seo['title'], $seo['meta'], $seo['keyword']]
                : $this->guideSeo($guide);
            $changed += $this->apply($guide, $target, 'guide', $dry);
        }

        $this->info(($dry ? '[dry-run] ' : '')."Checked {$checked} records, ".($dry ? 'would update' : 'updated')." {$changed}.");

        return self::SUCCESS;
    }

    /** @param array{0:string,1:string,2:string} $target */
    private function apply(Event|Guide $model, array $target, string $kind, bool $dry): int
    {
        [$title, $meta, $keyword] = $target;
        if ($model->seo_title === $title
            && $model->meta_description === $meta
            && $model->focus_keyword === $keyword) {
            return 0;
        }

        $this->line("{$kind} {$model->slug}: title ".Str::length($title).' chars, meta '.Str::length($meta)." chars, keyword \"{$keyword}\"");

        if (! $dry) {
            $model->forceFill([
                'seo_title' => $title,
                'meta_description' => $meta,
                'focus_keyword' => $keyword,
            ])->save();
        }

        return 1;
    }

    /**
     * Pattern SEO for a manually added daily meeting, e.g.
     * "Plumpton Races 14 December 2026: Times & Guide | RaceDay Journal"
     * (padded/trimmed into the 50-60 / 140-160 windows).
     *
     * @return array{0:string,1:string,2:string}
     */
    private function meetingSeo(Event $event): array
    {
        $tz = $event->timezone ?: 'UTC';
        $date = $event->starts_at->copy()->setTimezone($tz)->format('j F Y');
        $time = $event->starts_at->copy()->setTimezone($tz)->format('H:i');
        $course = $event->racecourse?->name ?? $event->name;
        $short = Str::before($course, ' Racecourse');
        $short = Str::before($short, ' Race Course');

        $keyword = Str::lower($short).' races '.$date;
        $title = $this->fitTitle("{$short} Races {$date}: Times & Guide");
        $meta = $this->fitMeta(
            "{$short} race times for {$date}: first race {$time} local time at {$course}. "
            .'See the full meeting schedule, official ticket links, travel tips and how to watch racing legally.'
        );

        return [$title, $meta, $keyword];
    }

    /**
     * Pattern SEO for a guide that is not in config/seo.php yet.
     *
     * @return array{0:string,1:string,2:string}
     */
    private function guideSeo(Guide $guide): array
    {
        $keyword = Str::lower(Str::before($guide->title, ':'));
        $title = $this->fitTitle($guide->title);
        $meta = $this->fitMeta(
            ($guide->excerpt ?: $guide->title)
            .' Practical UK and US horse racing advice from RaceDay Journal: tickets, travel, dress codes and viewing.'
        );

        return [$title, $meta, $keyword];
    }

    /** Pad/trim a headline into a 50-60 character title with brand. */
    private function fitTitle(string $headline): string
    {
        $suffix = ' | RaceDay Journal';
        $title = $headline.$suffix;
        if (Str::length($title) > 60) {
            $title = Str::limit($headline, 60 - Str::length($suffix), '').$suffix;
        }
        if (Str::length($title) < 50) {
            $title = $headline.' & Visitor Tips'.$suffix;
        }
        if (Str::length($title) > 60) {
            $title = Str::limit($headline, 60 - Str::length($suffix), '').$suffix;
        }

        return $title;
    }

    /** Pad/trim a description into the 140-160 character window. */
    private function fitMeta(string $meta): string
    {
        $meta = trim(preg_replace('/\s+/', ' ', $meta));
        if (Str::length($meta) > 160) {
            $meta = rtrim(Str::limit($meta, 157, ''), " ,;:.").'.';
        }
        while (Str::length($meta) < 140) {
            $meta .= ' Plan your race day with RaceDay Journal.';
            if (Str::length($meta) > 160) {
                $meta = rtrim(Str::limit($meta, 157, ''), " ,;:.").'.';
                break;
            }
        }

        return $meta;
    }
}
