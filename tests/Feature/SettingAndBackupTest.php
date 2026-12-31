<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use App\Services\BackupService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class SettingAndBackupTest extends TestCase
{
    use DatabaseTransactions;

    protected User $superAdmin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->superAdmin = User::firstOrCreate(
            ['email' => 'admin@iassw.org'],
            ['name' => 'Administrator', 'password' => bcrypt('admin12345'), 'role' => 'superadmin']
        );
    }

    /**
     * Test admin can access Setting Master page.
     */
    public function test_admin_can_access_setting_master(): void
    {
        $response = $this->actingAs($this->superAdmin)->get('/admin/settings');
        $response->assertStatus(200);
        $response->assertSee('Setting Master &amp; Backup Control', false);
        $response->assertSee('Organization &amp; Brand', false);
        $response->assertSee('Database Backup', false);
    }

    /**
     * Test admin can update settings.
     */
    public function test_admin_can_update_settings(): void
    {
        $response = $this->actingAs($this->superAdmin)->post('/admin/settings', [
            'active_tab'         => 'company',
            'company_name'       => 'IASSW AIETS Global Test',
            'founded_year'       => '1928',
            'secretariat_address'=> 'Rue Belliard 40, Brussels',
            'registration_enabled'=> '1',
        ]);

        $response->assertRedirect('/admin/settings?tab=company');
        $response->assertSessionHas('success');

        $this->assertEquals('IASSW AIETS Global Test', Setting::get('company_name'));
    }

    /**
     * Test admin can create a database backup file and list it.
     */
    public function test_admin_can_create_and_download_backup(): void
    {
        $backupService = app(BackupService::class);

        // 1. Trigger backup creation via controller
        $response = $this->actingAs($this->superAdmin)->post('/admin/settings/backup');
        $response->assertRedirect('/admin/settings?tab=backup');
        $response->assertSessionHas('success');

        // 2. Check that at least one backup exists
        $backups = $backupService->listBackups();
        $this->assertNotEmpty($backups);

        $latestBackup = $backups[0];
        $this->assertFileExists($latestBackup['path']);
        $this->assertGreaterThan(0, $latestBackup['size_bytes']);

        // Check SQL content contains critical markers
        $content = File::get($latestBackup['path']);
        $this->assertStringContainsString('FOREIGN_KEY_CHECKS', $content);
        $this->assertStringContainsString('CREATE TABLE', $content);

        // 3. Test downloading the backup
        $downloadResponse = $this->actingAs($this->superAdmin)
            ->get("/admin/settings/backup/{$latestBackup['filename']}/download");
        $downloadResponse->assertStatus(200);
        $downloadResponse->assertHeader('content-type', 'application/sql');

        // 4. Test deleting the backup
        $deleteResponse = $this->actingAs($this->superAdmin)
            ->delete("/admin/settings/backup/{$latestBackup['filename']}");
        $deleteResponse->assertRedirect('/admin/settings?tab=backup');
        $deleteResponse->assertSessionHas('success');

        $this->assertFileDoesNotExist($latestBackup['path']);
    }
}
