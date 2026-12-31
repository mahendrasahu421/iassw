<?php

namespace Tests\Feature;

use App\Models\NavigationItem;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class NavigationAndRoleTest extends TestCase
{
    use DatabaseTransactions;

    protected User $superAdmin;
    protected User $memberUser;
    protected User $normalUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->superAdmin = User::firstOrCreate(
            ['email' => 'admin@iassw.org'],
            ['name' => 'Administrator', 'password' => bcrypt('admin12345'), 'role' => 'superadmin']
        );

        $this->memberUser = User::firstOrCreate(
            ['email' => 'member@iassw.org'],
            ['name' => 'Prof. David Chen', 'password' => bcrypt('member12345'), 'role' => 'member']
        );

        $this->normalUser = User::firstOrCreate(
            ['email' => 'user@iassw.org'],
            ['name' => 'Sarah Jenkins', 'password' => bcrypt('user12345'), 'role' => 'user']
        );
    }

    /**
     * Test public standalone subpages return 200 for guest visitors.
     */
    public function test_public_pages_are_accessible_to_guests(): void
    {
        $response = $this->get('/about/history');
        $response->assertStatus(200);
        $response->assertSee('Our History');

        $response2 = $this->get('/sigs/climate-justice');
        $response2->assertStatus(200);
        $response2->assertSee('Climate Justice');
    }

    /**
     * Test guest is redirected to login when accessing member-restricted page.
     */
    public function test_guest_is_redirected_on_restricted_page(): void
    {
        $response = $this->get('/members/portal');
        $response->assertStatus(302);
        $response->assertRedirect('/admin/login');
    }

    /**
     * Test normal user gets 403 access restricted view on member-restricted page.
     */
    public function test_normal_user_is_forbidden_on_member_restricted_page(): void
    {
        $response = $this->actingAs($this->normalUser)->get('/members/portal');
        $response->assertStatus(403);
        $response->assertSee('Access Restricted');
        $response->assertSee('Sarah Jenkins');
    }

    /**
     * Test accredited member has full access to member-restricted page.
     */
    public function test_member_has_access_to_member_page(): void
    {
        $response = $this->actingAs($this->memberUser)->get('/members/portal');
        $response->assertStatus(200);
        $response->assertSee('Member-Only Resources');
    }

    /**
     * Test superadmin has access to everything.
     */
    public function test_superadmin_has_access_to_all_pages(): void
    {
        $response = $this->actingAs($this->superAdmin)->get('/members/portal');
        $response->assertStatus(200);
    }

    /**
     * Test admin menu manager listing and creation.
     */
    public function test_admin_can_access_menu_manager(): void
    {
        $response = $this->actingAs($this->superAdmin)->get('/admin/menus');
        $response->assertStatus(200);
        $response->assertSee('Navigation &amp; Page Manager', false);
    }

    /**
     * Test admin can create a new dynamic navigation page.
     */
    public function test_admin_can_create_navigation_item(): void
    {
        $response = $this->actingAs($this->superAdmin)->post('/admin/menus', [
            'title'         => 'Test Global Symposium',
            'url'           => '/news-events/global-symposium',
            'location'      => 'main',
            'sort_order'    => 99,
            'roles'         => ['public'],
            'page_title'    => 'Annual Global Social Work Symposium',
            'page_subtitle' => 'Live keynote speeches from leading educators.',
            'hero_badge'    => 'Special Event',
            'is_active'     => '1',
        ]);

        $response->assertRedirect('/admin/menus');
        $this->assertDatabaseHas('navigation_items', [
            'url'   => '/news-events/global-symposium',
            'title' => 'Test Global Symposium',
        ]);

        // Verify it can be visited publicly
        $pageResponse = $this->get('/news-events/global-symposium');
        $pageResponse->assertStatus(200);
        $pageResponse->assertSee('Annual Global Social Work Symposium');
    }

    /**
     * Test admin user management and role assignment.
     */
    public function test_admin_can_manage_users_and_update_role(): void
    {
        $response = $this->actingAs($this->superAdmin)->get('/admin/users');
        $response->assertStatus(200);
        $response->assertSee('Users &amp; Role Management', false);

        // Update normalUser to member
        $patchResponse = $this->actingAs($this->superAdmin)->patch("/admin/users/{$this->normalUser->id}/role", [
            'role' => 'member',
        ]);

        $patchResponse->assertStatus(302);
        $this->assertEquals('member', $this->normalUser->fresh()->role);

        // Verify normalUser (now member) can access member portal
        $accessResponse = $this->actingAs($this->normalUser->fresh())->get('/members/portal');
        $accessResponse->assertStatus(200);
    }
}
