<?php

namespace Tests\Feature;

use App\Models\Guide;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogAdminTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Test Visitor Guide',
            'category' => 'Visitor Guides',
            'excerpt' => 'A manually written test guide.',
            'body' => "## Getting there\n\nPlan **ahead** and check the [official site](https://example.com).\n\n- Book tickets early\n- Check the dress code",
            'status' => 'published',
        ], $overrides);
    }

    public function test_guest_and_non_admin_cannot_access_blog_posts(): void
    {
        $this->get('/admin/blog-posts')->assertRedirect(route('admin.login'));

        $user = User::factory()->create(['is_admin' => false]);
        $this->actingAs($user)->get('/admin/blog-posts')->assertForbidden();
    }

    public function test_admin_can_create_edit_and_delete_post(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post('/admin/blog-posts', $this->payload())
            ->assertRedirect(route('admin.blog-posts.index'));

        $guide = Guide::where('slug', 'test-visitor-guide')->firstOrFail();
        $this->assertSame('published', $guide->status);
        $this->assertSame('markdown', $guide->body_format);
        $this->assertNotNull($guide->published_at);

        $this->actingAs($admin)
            ->put('/admin/blog-posts/'.$guide->id, $this->payload([
                'title' => 'Test Visitor Guide Updated',
                'slug' => 'test-visitor-guide',
                'seo_title' => 'Test Visitor Guide | RaceDay Journal',
                'focus_keyword' => 'test visitor guide',
                'is_featured' => '1',
            ]))
            ->assertRedirect(route('admin.blog-posts.index'));

        $guide->refresh();
        $this->assertSame('Test Visitor Guide Updated', $guide->title);
        $this->assertTrue($guide->is_featured);

        $this->actingAs($admin)
            ->delete('/admin/blog-posts/'.$guide->id)
            ->assertRedirect(route('admin.blog-posts.index'));

        $this->assertDatabaseMissing('guides', ['id' => $guide->id]);
    }

    public function test_draft_post_is_hidden_and_published_post_is_visible(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/blog-posts', $this->payload([
            'title' => 'Secret Draft Guide',
            'status' => 'draft',
        ]));
        $this->actingAs($admin)->post('/admin/blog-posts', $this->payload([
            'title' => 'Public Guide',
            'status' => 'published',
        ]));

        $this->get('/guides/secret-draft-guide')->assertNotFound();
        $this->get('/guides')->assertOk()
            ->assertSee('Public Guide')
            ->assertDontSee('Secret Draft Guide');
        $this->get('/guides/public-guide')->assertOk()->assertSee('Public Guide');
        $this->get('/sitemap.xml')->assertOk()
            ->assertSee('/guides/public-guide')
            ->assertDontSee('secret-draft-guide');
    }

    public function test_admin_body_is_rendered_without_raw_html(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/blog-posts', $this->payload([
            'title' => 'Safe Rendering Guide',
            'body' => "## Heading\n\n<script>alert(1)</script> and **bold** text.",
        ]));

        $this->get('/guides/safe-rendering-guide')->assertOk()
            ->assertSee('<h2>Heading</h2>', false)
            ->assertSee('<strong>bold</strong>', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_duplicate_slug_is_rejected_and_auto_slug_is_unique(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/blog-posts', $this->payload());
        $this->actingAs($admin)->post('/admin/blog-posts', $this->payload())
            ->assertRedirect(route('admin.blog-posts.index'));

        $this->assertDatabaseHas('guides', ['slug' => 'test-visitor-guide']);
        $this->assertDatabaseHas('guides', ['slug' => 'test-visitor-guide-2']);

        $this->actingAs($admin)->post('/admin/blog-posts', $this->payload([
            'title' => 'Another Guide',
            'slug' => 'test-visitor-guide',
        ]))->assertSessionHasErrors('slug');
    }
}
