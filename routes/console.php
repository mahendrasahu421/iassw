<?php

use App\Services\DeployRunnerService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

// Automated 30-day & 15-day membership renewal reminders (stops automatically upon renewal)
Schedule::command('membership:send-renewal-reminders')->dailyAt('09:00');

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('deploy:uat', function (DeployRunnerService $runner) {
    $this->info('🚀 Starting IASSW Deployment Pipeline...');
    $res = $runner->runAll();
    foreach ($res['steps'] as $s) {
        $this->comment("\n=== " . $s['name'] . " ===");
        $this->line($s['output']);
    }
    $statusText = $res['success'] ? 'SUCCESS' : 'COMPLETED WITH WARNINGS';
    $this->info("\nDeployment finished in {$res['duration']}s. Status: {$statusText}");
})->purpose('Run full one-click deployment (migrate, seed, storage:link, clear cache)');

Artisan::command('deploy:run', function (DeployRunnerService $runner) {
    Artisan::call('deploy:uat');
    $this->line(Artisan::output());
})->purpose('Alias for deploy:uat');
