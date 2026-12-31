<?php

namespace App\Http\Controllers;

use App\Services\DeployRunnerService;
use Illuminate\Http\Request;

class DeployRunnerController extends Controller
{
    protected DeployRunnerService $runner;

    public function __construct(DeployRunnerService $runner)
    {
        $this->runner = $runner;
    }

    /**
     * Display the web-based Deployment and Command Runner Dashboard.
     */
    public function index(Request $request)
    {
        $key = $request->query('key') ?? $request->input('key') ?? session('deploy_runner_authenticated');

        // Check key or authenticated superadmin
        if (!$this->runner->isValidKey($key)) {
            return view('backend.deploy-auth');
        }

        // Store in session once verified so user doesn't need to re-enter key on every button click
        session(['deploy_runner_authenticated' => $key ?: env('DEPLOY_RUNNER_KEY', DeployRunnerService::DEFAULT_KEY)]);

        $diagnostics = $this->runner->getDiagnostics();
        $lastResult = session('deploy_last_result');

        $viewName = (auth()->check() && auth()->user()->canAccessAdminPanel())
            ? 'backend.deploy-runner'
            : 'backend.deploy-runner-standalone';

        return view($viewName, compact('diagnostics', 'lastResult'));
    }

    /**
     * Handle authentication form submission.
     */
    public function authenticate(Request $request)
    {
        $key = $request->input('key');
        if ($this->runner->isValidKey($key)) {
            session(['deploy_runner_authenticated' => $key]);
            return redirect()->route('deploy.runner')->with('success', 'Authentication successful.');
        }

        return redirect()->route('deploy.runner')->with('error', 'Invalid deploy secret key.');
    }

    /**
     * Execute an action (All, Migrate, Seed, Link, Clear Cache, Custom).
     */
    public function execute(Request $request)
    {
        $key = $request->query('key') ?? $request->input('key') ?? session('deploy_runner_authenticated');
        if (!$this->runner->isValidKey($key)) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'error' => 'Unauthorized. Invalid deploy key.'], 403);
            }
            return redirect()->route('deploy.runner')->with('error', 'Unauthorized.');
        }

        $action = $request->input('action', 'all');
        $result = [];

        switch ($action) {
            case 'all':
                $result = $this->runner->runAll();
                break;

            case 'migrate':
                $mig = $this->runner->runMigrations();
                $result = [
                    'success'     => $mig['status'] === 'success',
                    'action'      => 'Database Migrations',
                    'executed_at' => date('Y-m-d H:i:s T'),
                    'steps'       => [
                        ['name' => 'php artisan migrate --force', 'status' => $mig['status'], 'output' => $mig['output']]
                    ]
                ];
                break;

            case 'rollback':
                $rb = $this->runner->rollbackMigration();
                $result = [
                    'success'     => $rb['status'] === 'success',
                    'action'      => 'Migration Rollback',
                    'executed_at' => date('Y-m-d H:i:s T'),
                    'steps'       => [
                        ['name' => 'php artisan migrate:rollback --step=1 --force', 'status' => $rb['status'], 'output' => $rb['output']]
                    ]
                ];
                break;

            case 'seed':
                $seeder = $request->input('seeder');
                $seedRes = $this->runner->runSeeders($seeder);
                $result = [
                    'success'     => $seedRes['status'] === 'success',
                    'action'      => 'Database Seeding',
                    'executed_at' => date('Y-m-d H:i:s T'),
                    'steps'       => [
                        ['name' => 'php artisan db:seed ' . ($seeder ? "--class={$seeder}" : '--force'), 'status' => $seedRes['status'], 'output' => $seedRes['output']]
                    ]
                ];
                break;

            case 'storage-link':
                $linkRes = $this->runner->linkStorage();
                $result = [
                    'success'     => $linkRes['status'] === 'success',
                    'action'      => 'Storage Symlink',
                    'executed_at' => date('Y-m-d H:i:s T'),
                    'steps'       => [
                        ['name' => 'php artisan storage:link', 'status' => $linkRes['status'], 'output' => $linkRes['output']]
                    ]
                ];
                break;

            case 'clear-cache':
                $clearRes = $this->runner->clearCache();
                $result = [
                    'success'     => $clearRes['status'] === 'success',
                    'action'      => 'Clear All Caches',
                    'executed_at' => date('Y-m-d H:i:s T'),
                    'steps'       => [
                        ['name' => 'php artisan optimize:clear', 'status' => $clearRes['status'], 'output' => $clearRes['output']]
                    ]
                ];
                break;

            case 'optimize':
                $optRes = $this->runner->optimizeForProduction();
                $result = [
                    'success'     => $optRes['status'] === 'success',
                    'action'      => 'Production Optimization Cache',
                    'executed_at' => date('Y-m-d H:i:s T'),
                    'steps'       => [
                        ['name' => 'php artisan optimize', 'status' => $optRes['status'], 'output' => $optRes['output']]
                    ]
                ];
                break;

            case 'custom':
                $cmd = $request->input('command', '');
                $customRes = $this->runner->runCustomCommand($cmd);
                $result = [
                    'success'     => $customRes['status'] === 'success',
                    'action'      => 'Custom Artisan Command',
                    'executed_at' => date('Y-m-d H:i:s T'),
                    'steps'       => [
                        ['name' => 'php artisan ' . $cmd, 'status' => $customRes['status'], 'output' => $customRes['output']]
                    ]
                ];
                break;

            default:
                $result = [
                    'success' => false,
                    'action'  => 'Unknown Action',
                    'steps'   => [['name' => 'Invalid action', 'status' => 'failed', 'output' => 'Action unrecognized.']]
                ];
                break;
        }

        if ($request->wantsJson()) {
            return response()->json($result);
        }

        return redirect()->route('deploy.runner')->with('deploy_last_result', $result);
    }

    /**
     * Clear deployment session auth.
     */
    public function lock()
    {
        session()->forget('deploy_runner_authenticated');
        return redirect()->route('deploy.runner')->with('success', 'Deploy runner locked.');
    }
}
