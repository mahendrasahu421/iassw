<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\DeployRunnerService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class DeployRunnerTest extends TestCase
{
    use DatabaseTransactions;

    protected User $superAdmin;
    protected User $normalUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->superAdmin = User::firstOrCreate(
            ['email' => 'admin@iassw.org'],
            ['name' => 'Administrator', 'password' => bcrypt('admin12345'), 'role' => 'superadmin']
        );

        $this->normalUser = User::firstOrCreate(
            ['email' => 'user@iassw.org'],
            ['name' => 'Sarah Jenkins', 'password' => bcrypt('user12345'), 'role' => 'user']
        );
    }

    /**
     * Guest without key is redirected to authentication screen.
     */
    public function test_guest_without_key_sees_auth_screen(): void
    {
        $response = $this->get('/deploy-runner');
        $response->assertStatus(200);
        $response->assertSee('Deploy & Command Runner');
        $response->assertSee('Enter Deploy Secret Key');
    }

    /**
     * Guest with correct key parameter can view runner dashboard.
     */
    public function test_guest_with_valid_key_can_view_runner(): void
    {
        $response = $this->get('/deploy-runner?key=' . DeployRunnerService::DEFAULT_KEY);
        $response->assertStatus(200);
        $response->assertSee('IASSW Deployment & Artisan Command Runner');
        $response->assertSee('Run All Deployment Commands');
    }

    /**
     * Logged in superadmin can access admin deploy runner route.
     */
    public function test_superadmin_can_access_admin_deploy_runner(): void
    {
        $response = $this->actingAs($this->superAdmin)->get('/admin/deploy-runner');
        $response->assertStatus(200);
        $response->assertSee('Run All Deployment Commands');
    }

    /**
     * Execute action 'all' runs sequentially and returns json result.
     */
    public function test_execute_all_pipeline_returns_json(): void
    {
        $response = $this->withSession(['deploy_runner_authenticated' => DeployRunnerService::DEFAULT_KEY])
            ->postJson('/deploy-runner/execute', [
                'action' => 'all',
            ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'duration',
            'executed_at',
            'steps' => [
                '*' => ['name', 'status', 'output']
            ]
        ]);
    }

    /**
     * Execute clear cache action succeeds.
     */
    public function test_execute_clear_cache_action(): void
    {
        $response = $this->withSession(['deploy_runner_authenticated' => DeployRunnerService::DEFAULT_KEY])
            ->postJson('/deploy-runner/execute', [
                'action' => 'clear-cache',
            ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'action'  => 'Clear All Caches'
        ]);
    }

    /**
     * Dangerous commands like db:wipe are blocked.
     */
    public function test_dangerous_commands_are_safely_blocked(): void
    {
        $response = $this->withSession(['deploy_runner_authenticated' => DeployRunnerService::DEFAULT_KEY])
            ->postJson('/deploy-runner/execute', [
                'action'  => 'custom',
                'command' => 'db:wipe',
            ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => false,
        ]);
        $response->assertSee('blocked for security reasons');
    }
}
