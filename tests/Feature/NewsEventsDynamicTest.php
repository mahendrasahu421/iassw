<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\WpPost;
use Tests\TestCase;

class NewsEventsDynamicTest extends TestCase
{
    public function test_news_events_page_renders_dynamic_data_and_pagination(): void
    {
        $response = $this->get('/news-events');

        $response->assertStatus(200);
        $response->assertSee('News & Announcements');
        $response->assertSee('Upcoming Events');
        $response->assertSee('IASSW in the News');
        $response->assertSee('President\'s Update', false);
        $response->assertSee('Conferences & Global Gatherings');
        $response->assertSee('World Social Work Day');

        // Check original database posts & View All button presence
        $response->assertSee('VIEW ALL NEWS &amp; ANNOUNCEMENTS', false);

        // Test category filtering on main page
        $responseCategory = $this->get('/news-events?category=announcements');
        $responseCategory->assertStatus(200);

        // Test dedicated View All page with pagination
        $responseAll = $this->get('/news-events/all?category=all');
        $responseAll->assertStatus(200);
        $responseAll->assertSee('News &amp; Announcements', false);
        $responseAll->assertSee('Global Intelligence');
    }

    public function test_single_news_page_renders(): void
    {
        $post = WpPost::published()->posts()->find(18521) ?: WpPost::published()->posts()->first();
        $this->assertNotNull($post);

        $response = $this->get('/news/' . $post->ID);
        $response->assertStatus(200);
        $response->assertSee($post->clean_title);
        $response->assertSee('Related News &amp; Announcements', false);
        $response->assertSee('Related Intelligence');
        $response->assertSee('article-share-bar', false);
        $response->assertSee('Discussion &amp; Comments', false);

        // Test category-wise related posts for President's update
        $presPost = WpPost::published()->posts()->find(18495);
        if ($presPost) {
            $presResponse = $this->get('/news/' . $presPost->ID);
            $presResponse->assertStatus(200);
            $presResponse->assertSee('Message from IASSW President');
        }
    }

    public function test_user_can_submit_comment_on_news_post(): void
    {
        $post = WpPost::published()->posts()->find(18568) ?: WpPost::published()->posts()->first();
        $this->assertNotNull($post);

        // Submit comment
        $commentData = [
            'comment_author' => 'Dr. Test Reviewer',
            'comment_author_email' => 'reviewer@example.com',
            'comment_content' => 'This is a test comment discussing the article initiatives.',
        ];

        $response = $this->post('/news/' . $post->ID . '/comment', $commentData);
        $response->assertStatus(302);
        $response->assertRedirect('/news/' . $post->ID . '#comments');
        $response->assertSessionHas('comment_success');

        // Verify comment exists in database
        $this->assertDatabaseHas('iassw_comments', [
            'comment_post_ID' => $post->ID,
            'comment_author' => 'Dr. Test Reviewer',
            'comment_author_email' => 'reviewer@example.com',
        ]);
    }

    public function test_news_events_subpaths_render_category_wise_posts(): void
    {
        // President's Update category page
        $resPres = $this->get('/news-events/presidents-update');
        $resPres->assertStatus(200);
        $resPres->assertSee('President\'s Update', false);
        $resPres->assertSee('September 2026');

        // Conferences category page
        $resConf = $this->get('/news-events/conferences');
        $resConf->assertStatus(200);
        $resConf->assertSee('World Conferences', false);
        $resConf->assertSee('Conference');

        // Events Calendar category page
        $resEvents = $this->get('/news-events/events-calendar');
        $resEvents->assertStatus(200);
        $resEvents->assertSee('Events Calendar', false);

        // World Social Work Day category page
        $resWswd = $this->get('/news-events/world-social-work-day');
        $resWswd->assertStatus(200);
        $resWswd->assertSee('World Social Work Day', false);

        // Announcements category page
        $resAnn = $this->get('/news-events/announcements');
        $resAnn->assertStatus(200);
        $resAnn->assertSee('Announcements', false);
    }

    public function test_admin_can_access_news_events_cms_modules(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin_test@iassw.org'],
            ['name' => 'Admin Test', 'password' => bcrypt('secret123'), 'role' => 'admin']
        );

        $modules = ['news', 'press', 'event', 'president_update', 'conference', 'wswd'];

        foreach ($modules as $mod) {
            $response = $this->actingAs($admin)->get("/admin/content/{$mod}");
            $response->assertStatus(200);
        }
    }

    public function test_resources_page_renders_with_figma_design_and_search(): void
    {
        $response = $this->get('/resources');
        $response->assertStatus(200);

        // 1. Heading requested: "Resources & Knowledge"
        $response->assertSee('Resources &amp;', false);
        $response->assertSee('Knowledge');

        // 2. Floating Search Box (Screenshot 1)
        $response->assertSee('Search reports, publications, webinars and educational resources...');
        $response->assertSee('SEARCH');
        $response->assertSee('Popular Searches:');
        $response->assertSee('Global Standards');
        $response->assertSee('Social Work Research');
        $response->assertSee('Ethics');

        // 3. Curated Collection & Category & Repository sections on /resources
        $response->assertSee('Curated Collection');
        $response->assertSee('Explore Our Special Interest Groups');
        $response->assertSee('res-curated-filter-bar');
        $response->assertSee('data-filter="all"', false);
        $response->assertSee('data-filter="sigs"', false);
        $response->assertSee('data-filter="standards"', false);
        $response->assertSee('Indigenous Knowledge Systems and Decolonial Social Work');
        $response->assertSee('Digital Transformation in Social Work');
        $response->assertSee('Browse Resources by Category');
        $response->assertSee('Thematic Hubs');
        $response->assertSee('Recently Added Resources');
        $response->assertSee('Featured Strategic Doc');
        $response->assertSee('Contribute Knowledge');

        // 4. Test search functionality
        $searchResponse = $this->get('/resources?q=Global+Standards');
        $searchResponse->assertStatus(200);
        $searchResponse->assertSee('Global Standards');

        // 5. Test sub-page redirect
        $redirectResponse = $this->get('/iassw-power-us-jointr-webinars-2023');
        $redirectResponse->assertRedirect(route('resources.category', 'joint-webinars'));

        // 6. Test pagination on /resources
        $response->assertSee('res-pagination-wrap');
        $response->assertSee('Next &rsaquo;', false);

        $responsePage2 = $this->get('/resources?page=2');
        $responsePage2->assertStatus(200);
        $responsePage2->assertSee('&lsaquo; Previous', false);
        $responsePage2->assertSee('pg-link on');

        // 7. Test Submenu Page: Search Resources Library (/resources/search)
        $searchLibResponse = $this->get('/resources/search');
        $searchLibResponse->assertStatus(200);
        $searchLibResponse->assertSee('Search Resources');
        $searchLibResponse->assertSee('Digital Scholarly Catalog');
        $searchLibResponse->assertSee('res-pagination-wrap');

        // 8. Test Submenu Page: Browse Curated Collections (/resources/browse)
        $curatedResponse = $this->get('/resources/browse');
        $curatedResponse->assertStatus(200);
        $curatedResponse->assertSee('Browse Curated');
        $curatedResponse->assertSee('Explore Our Special Interest Groups');
        $curatedResponse->assertSee('Global Standards for Social Work Education and Training');

        // 9. Test Header dropdown items
        $response->assertSee('Search Resources Library');
        $response->assertSee('Browse Curated Collections');

        // 10. Test Dedicated Category Page
        $categoryResponse = $this->get('/resources/category/joint-webinars');
        $categoryResponse->assertStatus(200);
        $categoryResponse->assertSee('IASSW &amp; Power Us Joint Webinars', false);
        $categoryResponse->assertSee('res-thematic-grid');

        // 11. Test Single Resource Detail View with embedded video & media
        $singleResourceResponse = $this->get('/resources/15667');
        $singleResourceResponse->assertStatus(200);
        $singleResourceResponse->assertSee('The Ubuntu partnership');
        $singleResourceResponse->assertSee('res-single-video-wrap');
        $singleResourceResponse->assertSee('youtube-nocookie.com/embed/iHeUp9Yxpb0', false);

        // 12. Test Single Resource 69 (Upgraded UI with News-style layout)
        $singleCmsResponse = $this->get('/resources/69');
        $singleCmsResponse->assertStatus(200);
        $singleCmsResponse->assertSee('Social Work Education and Climate Justice');
        $singleCmsResponse->assertSee('Research &amp; Scholarship', false);
        $singleCmsResponse->assertSee('Journal Article');
        $singleCmsResponse->assertSee('Open Access');
        $singleCmsResponse->assertSee('Resource Specifications');
        $singleCmsResponse->assertSee('Related Resources &amp; Publications', false);

        // 13. Test Multi-language documents & download modal
        $singleCmsResponse->assertSee('Available in 7 Languages');
        $singleCmsResponse->assertSee('languageDownloadModal');
        $singleCmsResponse->assertSee('English');
        $singleCmsResponse->assertSee('Español');
        $singleCmsResponse->assertSee('Français');

        // 14. Test Resource PDF Download endpoints
        $downloadEn = $this->get('/resources/69/download?lang=en');
        $downloadEn->assertStatus(200);
        $downloadEn->assertHeader('Content-Type', 'application/pdf');
        $downloadEn->assertHeader('Content-Disposition', 'attachment; filename="IASSW-social-work-education-and-climate-justice-EN.pdf"');

        $downloadEs = $this->get('/resources/69/download?lang=es');
        $downloadEs->assertStatus(200);
        $downloadEs->assertHeader('Content-Type', 'application/pdf');
        $downloadEs->assertHeader('Content-Disposition', 'attachment; filename="IASSW-social-work-education-and-climate-justice-ES.pdf"');

        // 15. Test Figma 6 Category Cards and Global Documents Category
        $response->assertSee('IASSW Global Documents');
        $response->assertSee('14 Verified Items');
        $response->assertSee('Social Work Education &amp; Training', false);
        $response->assertSee('22 Verified Items');

        $globalDocsResponse = $this->get('/resources/category/global-documents');
        $globalDocsResponse->assertStatus(200);
        $globalDocsResponse->assertSee('IASSW Global Documents');
        $globalDocsResponse->assertSee('Global Definition of Social Work');
        $globalDocsResponse->assertSee('Ethics in Social Work, Statement of Principles');
        $globalDocsResponse->assertSee('Global Standards For Social Work Education And Training');

        // 16. Test Single Global Document Detail & Download
        $ethicsSingleResponse = $this->get('/resources/217');
        $ethicsSingleResponse->assertStatus(200);
        $ethicsSingleResponse->assertSee('Ethics in Social Work, Statement of Principles');

        $ethicsDownload = $this->get('/resources/217/download?lang=en');
        $ethicsDownload->assertStatus(200);
        $ethicsDownload->assertHeader('Content-Type', 'application/pdf');

        // 17. Test Resource 211 (Global Definition of Social Work - 16 dynamic translations)
        $defSingleResponse = $this->get('/resources/211');
        $defSingleResponse->assertStatus(200);
        $defSingleResponse->assertSee('Global Definition of Social Work');
        $defSingleResponse->assertSee('Available in 16 Languages');
        $defSingleResponse->assertSee('Hindi');
        $defSingleResponse->assertSee('Portuguese');
        $defSingleResponse->assertSee('languageDownloadModal');
        $defSingleResponse->assertSee('res-download-box');

        // 18. Test Resource with NO documents (Download button and modal must NOT be shown)
        $noDocResponse = $this->get('/resources/12265');
        $noDocResponse->assertStatus(200);
        $noDocResponse->assertDontSee('id="languageDownloadModal"', false);
        $noDocResponse->assertDontSee('class="res-download-box"', false);
        $noDocResponse->assertDontSee('Official Document Download');
        $noDocResponse->assertDontSee('Official Documentation &amp; Language Editions', false);

        $noDocDownload = $this->get('/resources/12265/download');
        $noDocDownload->assertStatus(404);
    }
}
