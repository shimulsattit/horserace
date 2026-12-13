<?php

namespace App\Http\Controllers;

use App\Models\ApiMeeting;
use App\Models\Event;
use App\Models\Guide;
use App\Models\Setting;
use App\Services\FormFavClient;
use Illuminate\Support\Facades\Schema;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Admin for affiliate links. Protected by the `auth` + `admin`
 * middleware in routes/web.php — only users with is_admin = true
 * can reach these actions.
 */
class AdminController extends Controller
{
    public function index(FormFavClient $formFav): View
    {
        $events = Event::with('racecourse')->orderBy('starts_at')->get();

        return view('admin.index', [
            'events' => $events,
            'stats' => [
                'total' => $events->count(),
                'published' => $events->filter->isPublished()->count(),
                'draft' => $events->reject->isPublished()->count(),
                'featured' => $events->where('is_featured', true)->count(),
                'upcoming' => $events->filter(fn (Event $event) => $event->isPublished() && $event->ends_at->gte(now()))->count(),
                'guides' => Schema::hasTable('guides') ? Guide::count() : 0,
            ],
            'upcomingEvents' => $events
                ->filter(fn (Event $event) => $event->ends_at->gte(now()))
                ->take(6)
                ->values(),
            'defaultUrl' => Setting::get('default_affiliate_url', 'https://example.com/watch-live'),
            'defaultText' => Setting::get('default_button_text', 'Watch Live'),
            // Data-source status only — the API key itself is never displayed.
            'dataSource' => $formFav->dataSource(),
            'formfavConfigured' => $formFav->configured(),
            'lastSyncAt' => Setting::get('formfav_last_sync_at'),
            'lastSyncStatus' => Setting::get('formfav_last_sync_status'),
            'apiMeetingsCount' => Schema::hasTable('api_meetings') ? ApiMeeting::count() : 0,
        ]);
    }

    public function updateEvent(Request $request, Event $event): RedirectResponse
    {
        $data = $request->validate([
            'affiliate_url' => ['nullable', 'url', 'max:2048'],
            'affiliate_button_text' => ['nullable', 'string', 'max:60'],
            'ticket_url' => ['nullable', 'url', 'max:2048'],
        ]);

        $event->update($data);

        return back()->with('status', "Updated affiliate link for {$event->name}.");
    }

    public function updateDefault(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'default_affiliate_url' => ['required', 'url', 'max:2048'],
            'default_button_text' => ['required', 'string', 'max:60'],
        ]);

        Setting::set('default_affiliate_url', $data['default_affiliate_url']);
        Setting::set('default_button_text', $data['default_button_text']);

        return back()->with('status', 'Default affiliate link updated.');
    }
}
