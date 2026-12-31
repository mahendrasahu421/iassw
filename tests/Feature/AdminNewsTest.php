<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\WpPost;
use App\Models\WpPostMeta;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AdminNewsTest extends TestCase
{
    use DatabaseTransactions;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::firstOrCreate(
            ['email' => 'admin@iassw.org'],
            ['name' => 'Administrator', 'password' => bcrypt('admin12345'), 'role' => 'superadmin']
        );
    }

    /**
     * Test admin can view news management index page.
     */
    public function test_admin_can_view_news_index(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.news.index'));

        $response->assertStatus(200);
        $response->assertSee('News &amp; Articles Manager', false);
        $response->assertSee('Add New Article');
        $response->assertSee('All Categories');
    }

    /**
     * Test admin can view create form.
     */
    public function test_admin_can_view_create_form(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.news.create'));

        $response->assertStatus(200);
        $response->assertSee('Create New News Article');
        $response->assertSee('Article Title');
        $response->assertSee('Upload Image File');
        $response->assertSee('Categories &amp; Channels', false);
        $response->assertSee('ckeditor');
        $response->assertSee('cdn.ckeditor.com');
    }

    /**
     * Test admin can create, store, and publish a new article with categories.
     */
    public function test_admin_can_store_new_article(): void
    {
        $annCat = DB::table('iassw_terms as t')
            ->join('iassw_term_taxonomy as tt', 't.term_id', '=', 'tt.term_id')
            ->where('tt.taxonomy', 'category')
            ->where('t.slug', 'announcements')
            ->value('tt.term_taxonomy_id');

        $payload = [
            'title' => 'Test Global Social Work Summit 2027 Announcement',
            'slug' => 'test-global-social-work-summit-2027',
            'status' => 'publish',
            'post_date' => now()->format('Y-m-d H:i:s'),
            'excerpt' => 'An exciting global conference coming up for social work educators worldwide.',
            'content' => '<p>Welcome to the 2027 Global Social Work Summit organized by IASSW.</p>',
            'categories' => [$annCat],
            'image_url' => 'https://images.unsplash.com/photo-1544717305-2782549b5136',
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.news.store'), $payload);

        $response->assertRedirect(route('admin.news.index'));
        $response->assertSessionHas('ok');

        // Verify post created in DB
        $post = WpPost::where('post_title', 'Test Global Social Work Summit 2027 Announcement')->first();
        $this->assertNotNull($post);
        $this->assertEquals('publish', $post->post_status);
        $this->assertEquals('test-global-social-work-summit-2027', $post->post_name);
        $this->assertStringContainsString('Global Social Work Summit', $post->post_content);
        $this->assertEquals('https://images.unsplash.com/photo-1544717305-2782549b5136', $post->thumbnail_url);

        // Verify category relation in iassw_term_relationships
        $this->assertContains($annCat, $post->categories_taxonomy_ids);

        // Verify the post is immediately accessible on the frontend public URL
        $frontendResponse = $this->get('/news/' . $post->ID);
        $frontendResponse->assertStatus(200);
        $frontendResponse->assertSee('Test Global Social Work Summit 2027 Announcement');
    }

    /**
     * Test admin can create an article with uploaded image file.
     */
    public function test_admin_can_store_article_with_image_upload(): void
    {
        $fakeImage = UploadedFile::fake()->image('summit-banner.jpg', 600, 400);

        $payload = [
            'title' => 'Test Article With Uploaded Image',
            'slug' => 'test-article-image-upload',
            'status' => 'publish',
            'content' => '<p>Article with a real uploaded image banner.</p>',
            'image_file' => $fakeImage,
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.news.store'), $payload);
        $response->assertRedirect(route('admin.news.index'));

        $post = WpPost::where('post_title', 'Test Article With Uploaded Image')->first();
        $this->assertNotNull($post);

        // Verify thumbnail meta is set
        $thumbUrl = $post->getMeta('_thumbnail_url');
        $this->assertNotNull($thumbUrl);
        $this->assertTrue(
            str_contains($thumbUrl, 'news-images/news_' . $post->ID) || str_contains($thumbUrl, 'storage/news-images/')
        );
    }

    /**
     * Test admin can edit and update an article.
     */
    public function test_admin_can_edit_and_update_article(): void
    {
        // 1. Create a post
        $nextId = (int) DB::table('iassw_posts')->max('ID') + 1;
        $post = WpPost::create([
            'ID' => $nextId,
            'post_author' => $this->admin->id,
            'post_date' => now(),
            'post_date_gmt' => now(),
            'post_content' => '<p>Initial Content</p>',
            'post_title' => 'Initial Title To Edit',
            'post_excerpt' => 'Initial excerpt',
            'post_status' => 'draft',
            'comment_status' => 'closed',
            'ping_status' => 'closed',
            'post_password' => '',
            'post_name' => 'initial-title-to-edit',
            'to_ping' => '',
            'pinged' => '',
            'post_modified' => now(),
            'post_modified_gmt' => now(),
            'post_content_filtered' => '',
            'post_parent' => 0,
            'guid' => url('/news/' . $nextId),
            'menu_order' => 0,
            'post_type' => 'post',
            'post_mime_type' => '',
            'comment_count' => 0,
        ]);

        // 2. View edit form
        $editFormResponse = $this->actingAs($this->admin)->get(route('admin.news.edit', $post->ID));
        $editFormResponse->assertStatus(200);
        $editFormResponse->assertSee('Initial Title To Edit');

        // 3. Submit update
        $updatePayload = [
            'title' => 'Updated Article Title Has Changed',
            'slug' => 'updated-article-title-has-changed',
            'status' => 'publish',
            'content' => '<p>Updated content body text.</p>',
            'excerpt' => 'Updated summary text.',
        ];

        $updateResponse = $this->actingAs($this->admin)->put(route('admin.news.update', $post->ID), $updatePayload);
        $updateResponse->assertRedirect(route('admin.news.index'));

        // 4. Verify DB was updated
        $post->refresh();
        $this->assertEquals('Updated Article Title Has Changed', $post->post_title);
        $this->assertEquals('publish', $post->post_status);
        $this->assertEquals('<p>Updated content body text.</p>', $post->post_content);
    }

    /**
     * Test admin can delete an article.
     */
    public function test_admin_can_delete_article(): void
    {
        $nextId = (int) DB::table('iassw_posts')->max('ID') + 1;
        $post = WpPost::create([
            'ID' => $nextId,
            'post_author' => $this->admin->id,
            'post_date' => now(),
            'post_date_gmt' => now(),
            'post_content' => '<p>Article to be deleted</p>',
            'post_title' => 'Article To Be Deleted',
            'post_excerpt' => '',
            'post_status' => 'draft',
            'comment_status' => 'closed',
            'ping_status' => 'closed',
            'post_password' => '',
            'post_name' => 'article-to-delete',
            'to_ping' => '',
            'pinged' => '',
            'post_modified' => now(),
            'post_modified_gmt' => now(),
            'post_content_filtered' => '',
            'post_parent' => 0,
            'guid' => url('/news/' . $nextId),
            'menu_order' => 0,
            'post_type' => 'post',
            'post_mime_type' => '',
            'comment_count' => 0,
        ]);

        $response = $this->actingAs($this->admin)->delete(route('admin.news.destroy', $post->ID));
        $response->assertRedirect(route('admin.news.index'));

        $this->assertNull(WpPost::find($post->ID));
    }
}
