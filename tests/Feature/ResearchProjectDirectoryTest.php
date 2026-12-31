<?php

namespace Tests\Feature;

use App\Models\Content;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ResearchProjectDirectoryTest extends TestCase
{
    use DatabaseTransactions;

    public function test_project_editor_updates_directories_and_stable_detail_links(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'superadmin']));
        $admin = '/admin/content/research_project';
        $public = '/research-projects';
        $this->get($admin)->assertOk()->assertSee('Research Projects');
        $this->get("$admin/create")->assertOk()->assertSee('Detail page overview');
        $fields = [
            'title' => 'Directory test project', 'category' => 'Funded', 'status' => 'Active',
            'scope' => 'India', 'summary' => 'Card summary', 'overview' => 'Detailed account',
            'published' => 1, 'sort' => 0,
        ];
        $this->post($admin, $fields)->assertRedirect($admin)->assertSessionHasNoErrors();
        $record = Content::where('type', 'research_project')->latest('id')->firstOrFail();
        $slug = 'project-'.$record->id;
        $this->get("$admin/{$record->id}/edit")->assertOk()->assertSee($fields['title']);
        $this->get("$public/funded-projects")->assertSee($fields['title']);
        $this->get("$public/current-projects/$slug")->assertOk()->assertSee('Detailed account');
        $this->get($public)->assertSee($fields['title']);

        $fields['category'] = 'Other';
        $fields['status'] = 'Completed';
        $fields['title'] = 'Revised directory title';
        $this->put("$admin/{$record->id}", $fields)->assertRedirect($admin);
        $this->get("$public/other-projects/$slug")->assertOk()->assertSee($fields['title']);
        $this->get("$public/funded-projects/$slug")->assertNotFound();
        $this->get("$public/current-projects/$slug")->assertNotFound();
        $fields['published'] = 0;
        $this->put("$admin/{$record->id}", $fields)->assertRedirect($admin);
        $this->get("$public/other-projects")->assertDontSee($fields['title']);
        $this->get("$public/other-projects/$slug")->assertNotFound();
        $this->delete("$admin/{$record->id}")->assertRedirect();
        $this->assertDatabaseMissing('contents', ['id' => $record->id]);
    }

    public function test_directory_requires_valid_category_status_and_cover_colors(): void
    {
        $this->get('/admin/content/research_project')->assertRedirect();
        $this->actingAs(User::factory()->create(['role' => 'superadmin']));
        $this->post('/admin/content/research_project', [
            'title' => 'Invalid entry', 'category' => 'Other category',
            'status' => 'Custom', 'color_start' => 'invalid',
        ])->assertSessionHasErrors(['category', 'status', 'color_start', 'summary', 'scope']);
    }
}
