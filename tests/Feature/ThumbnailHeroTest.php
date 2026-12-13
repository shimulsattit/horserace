<?php
namespace Tests\Feature;
use App\Models\Event;
use App\Models\Guide;
use App\Models\Racecourse;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
class ThumbnailHeroTest extends TestCase {
    use RefreshDatabase;
    private function admin(): User { return User::factory()->create(['is_admin' => true]); }
    public function test_guest_cannot_access_settings(): void {
        $this->get('/admin/settings')->assertRedirect(route('admin.login'));
    }
    public function test_admin_can_upload_guide_thumbnail_and_it_shows_publicly(): void {
        Storage::fake('public');
        $this->actingAs($this->admin())->post('/admin/blog-posts', [
            'title' => 'Thumbnail Guide', 'category' => 'Visitor Guides',
            'excerpt' => 'Excerpt.', 'body' => 'Body text.', 'status' => 'published',
            'thumbnail' => UploadedFile::fake()->image('race.jpg', 1200, 675),
            'image_alt' => 'Horses at the racecourse',
        ])->assertRedirect(route('admin.blog-posts.index'));
        $guide = Guide::where('slug', 'thumbnail-guide')->firstOrFail();
        $this->assertNotNull($guide->image_path);
        Storage::disk('public')->assertExists($guide->image_path);
        $this->get('/guides')->assertOk()->assertSee('Horses at the racecourse');
        $this->get('/guides/thumbnail-guide')->assertOk()
            ->assertSee('og:image', false)->assertSee($guide->thumbnailUrl(), false);
    }
    public function test_invalid_thumbnail_type_is_rejected(): void {
        Storage::fake('public');
        $this->actingAs($this->admin())->post('/admin/blog-posts', [
            'title' => 'Bad Image Guide', 'category' => 'Visitor Guides',
            'excerpt' => 'Excerpt.', 'body' => 'Body.', 'status' => 'draft',
            'thumbnail' => UploadedFile::fake()->create('evil.php', 10, 'application/x-php'),
        ])->assertSessionHasErrors('thumbnail');
    }
    public function test_fallback_thumbnail_shows_without_image(): void {
        Guide::create(['title' => 'No Image Guide', 'slug' => 'no-image-guide', 'category' => 'Guides',
            'excerpt' => 'Excerpt.', 'body' => 'Body.', 'author' => 'Team', 'status' => 'published', 'published_at' => now()]);
        $this->get('/guides')->assertOk()->assertSee('thumb-fallback', false)->assertSee('No Image Guide');
    }
    public function test_event_image_url_and_remove(): void {
        $course = Racecourse::create(['name' => 'Test Park', 'slug' => 'test-park', 'city' => 'Test City', 'country_code' => 'UK', 'timezone' => 'Europe/London']);
        $event = Event::create(['name' => 'Test Event', 'slug' => 'test-event', 'country_code' => 'UK',
            'racecourse_id' => $course->id, 'starts_at' => now()->addDays(30), 'ends_at' => now()->addDays(30)->addHours(4),
            'description' => 'Desc.', 'status' => 'published', 'image_url' => 'https://example.com/race.jpg', 'image_alt' => 'Race day']);
        $this->get('/events/test-event')->assertOk()->assertSee('https://example.com/race.jpg', false);
        $this->actingAs($this->admin())->put('/admin/manual-events/'.$event->id, [
            'name' => 'Test Event', 'slug' => 'test-event', 'country_code' => 'UK', 'racecourse_id' => $course->id,
            'timezone' => 'Europe/London', 'starts_at' => now()->addDays(30)->format('Y-m-d\TH:i'),
            'description' => 'Desc.', 'status' => 'published', 'remove_image' => '1',
        ])->assertRedirect(route('admin.manual-events.index'));
        $this->assertNull($event->fresh()->image_url);
    }
    public function test_admin_can_set_hero_image_and_text(): void {
        Storage::fake('public');
        $this->actingAs($this->admin())->put('/admin/settings', [
            'hero_heading' => 'Custom Hero Heading', 'hero_subheading' => 'Custom sub.',
            'hero_image' => UploadedFile::fake()->image('hero.jpg', 1920, 800),
            'hero_image_alt' => 'Racecourse at dawn',
        ])->assertRedirect(route('admin.settings.edit'));
        $this->assertSame('Custom Hero Heading', Setting::get('hero_heading'));
        Storage::disk('public')->assertExists(Setting::get('hero_image_path'));
        $this->get('/')->assertOk()->assertSee('Custom Hero Heading')->assertSee('hero-bg', false);
    }
}
