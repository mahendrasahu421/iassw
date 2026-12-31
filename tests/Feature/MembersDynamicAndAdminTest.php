<?php

namespace Tests\Feature;

use App\Models\ArmMember;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class MembersDynamicAndAdminTest extends TestCase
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
     * Test frontend /members page renders correctly with all original sections.
     */
    public function test_frontend_members_page_renders_original_template(): void
    {
        $response = $this->get('/members');

        $response->assertStatus(200);
        $response->assertSee('Why Join IASSW?');
        $response->assertSee('Membership Categories');
        $response->assertSee('School Membership');
        $response->assertSee('Individual Membership');
        $response->assertSee('Individual Life Membership');
        $response->assertSee('Five Simple Steps to Global Membership');
        $response->assertSee('Member Recognition &amp; Achievements', false);
        $response->assertSee('Membership FAQs');
    }

    /**
     * Test admin can view members management index directory.
     */
    public function test_admin_can_view_members_index(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.members.index'));

        $response->assertStatus(200);
        $response->assertSee('Members &amp; Community Directory', false);
        $response->assertSee('Add New Member');
        $response->assertSee('All Subscription Plans');
    }

    /**
     * Test admin can view create member form.
     */
    public function test_admin_can_view_create_form(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.members.create'));

        $response->assertStatus(200);
        $response->assertSee('Add New Member');
        $response->assertSee('Full Name / Institution Name');
        $response->assertSee('Assigned Subscription Plans');
    }

    /**
     * Test admin can create, store, and assign plans to a new member.
     */
    public function test_admin_can_store_new_member(): void
    {
        $payload = [
            'display_name' => 'Dr. Alexander Hamilton Institute',
            'user_login' => 'ahamilton_' . time(),
            'user_email' => 'ahamilton_' . time() . '@columbia.edu',
            'password' => 'secret12345',
            'status' => '1',
            'plans' => [11, 13], // School memberships
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.members.store'), $payload);

        $response->assertRedirect(route('admin.members.index'));
        $response->assertSessionHas('ok');

        $member = ArmMember::where('arm_display_name', 'Dr. Alexander Hamilton Institute')->first();
        $this->assertNotNull($member);
        $this->assertEquals(1, $member->arm_primary_status);
        $this->assertContains(11, $member->plan_ids);
        $this->assertContains(13, $member->plan_ids);
    }

    /**
     * Test admin can edit and update member details.
     */
    public function test_admin_can_edit_and_update_member(): void
    {
        $member = ArmMember::create([
            'arm_user_id' => 99999,
            'arm_user_login' => 'temp_member_' . time(),
            'arm_user_pass' => bcrypt('password'),
            'arm_user_nicename' => 'temp-member',
            'arm_user_email' => 'temp_' . time() . '@example.org',
            'arm_user_url' => '',
            'arm_user_registered' => now(),
            'arm_user_activation_key' => '',
            'arm_user_status' => 0,
            'arm_display_name' => 'Initial Member Name',
            'arm_user_type' => 1,
            'arm_primary_status' => 2,
            'arm_secondary_status' => 0,
            'arm_user_plan_ids' => '',
            'arm_user_suspended_plan_ids' => '',
        ]);

        $editResponse = $this->actingAs($this->admin)->get(route('admin.members.edit', $member->arm_member_id));
        $editResponse->assertStatus(200);
        $editResponse->assertSee('Initial Member Name');

        $updatePayload = [
            'display_name' => 'Updated Member Standing Name',
            'user_email' => 'updated_' . time() . '@example.org',
            'status' => '1',
            'plans' => [7], // Life membership
        ];

        $updateResponse = $this->actingAs($this->admin)->put(route('admin.members.update', $member->arm_member_id), $updatePayload);
        $updateResponse->assertRedirect(route('admin.members.index'));

        $member->refresh();
        $this->assertEquals('Updated Member Standing Name', $member->arm_display_name);
        $this->assertEquals(1, $member->arm_primary_status);
        $this->assertContains(7, $member->plan_ids);
    }

    /**
     * Test admin can delete member.
     */
    public function test_admin_can_delete_member(): void
    {
        $member = ArmMember::create([
            'arm_user_id' => 99998,
            'arm_user_login' => 'delete_member_' . time(),
            'arm_user_pass' => bcrypt('password'),
            'arm_user_nicename' => 'delete-member',
            'arm_user_email' => 'delete_' . time() . '@example.org',
            'arm_user_url' => '',
            'arm_user_registered' => now(),
            'arm_user_activation_key' => '',
            'arm_user_status' => 0,
            'arm_display_name' => 'Member To Delete',
            'arm_user_type' => 1,
            'arm_primary_status' => 1,
            'arm_secondary_status' => 0,
            'arm_user_plan_ids' => '',
            'arm_user_suspended_plan_ids' => '',
        ]);

        $response = $this->actingAs($this->admin)->delete(route('admin.members.destroy', $member->arm_member_id));
        $response->assertRedirect(route('admin.members.index'));

        $this->assertNull(ArmMember::find($member->arm_member_id));
    }
}
