<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class DeployRunnerService
{
    /**
     * Secret key for deployment access. Can be defined in .env as DEPLOY_RUNNER_KEY.
     */
    public const DEFAULT_KEY = 'iassw_deploy_2026';

    /**
     * Check if the provided key matches the configured deploy key or is superadmin.
     */
    public function isValidKey(?string $providedKey): bool
    {
        $expectedKey = env('DEPLOY_RUNNER_KEY', self::DEFAULT_KEY);

        if (!empty($providedKey) && hash_equals($expectedKey, (string) $providedKey)) {
            return true;
        }

        // If authenticated as superadmin via web guard
        if (auth()->check() && (auth()->user()->role === 'superadmin' || auth()->user()->role === 'admin')) {
            return true;
        }

        return false;
    }

    /**
     * Gather system diagnostics: PHP, database, storage permissions, and storage symlink.
     */
    public function getDiagnostics(): array
    {
        $phpVersion = PHP_VERSION;
        $requiredExtensions = [
            'pdo'       => extension_loaded('pdo'),
            'pdo_mysql' => extension_loaded('pdo_mysql'),
            'mbstring'  => extension_loaded('mbstring'),
            'openssl'   => extension_loaded('openssl'),
            'tokenizer' => extension_loaded('tokenizer'),
            'xml'       => extension_loaded('xml'),
            'ctype'     => extension_loaded('ctype'),
            'json'      => extension_loaded('json'),
            'fileinfo'  => extension_loaded('fileinfo'),
            'curl'      => extension_loaded('curl'),
        ];

        // Database Connectivity Test
        $dbStatus = [
            'connected'   => false,
            'driver'      => config('database.default'),
            'host'        => config('database.connections.mysql.host', '127.0.0.1'),
            'port'        => config('database.connections.mysql.port', '3306'),
            'database'    => config('database.connections.mysql.database'),
            'username'    => config('database.connections.mysql.username'),
            'tables_count'=> 0,
            'error'       => null,
        ];

        try {
            DB::connection()->getPdo();
            $dbStatus['connected'] = true;
            $tables = DB::select('SHOW TABLES');
            $dbStatus['tables_count'] = count($tables);
        } catch (Exception $e) {
            $dbStatus['error'] = $e->getMessage();
        }

        // Writable Directories Check
        $directoriesToCheck = [
            'storage'                  => storage_path(),
            'storage/app'              => storage_path('app'),
            'storage/app/public'       => storage_path('app/public'),
            'storage/framework'        => storage_path('framework'),
            'storage/framework/cache'  => storage_path('framework/cache'),
            'storage/framework/views'  => storage_path('framework/views'),
            'storage/framework/sessions' => storage_path('framework/sessions'),
            'storage/logs'             => storage_path('logs'),
            'bootstrap/cache'          => base_path('bootstrap/cache'),
        ];

        $directoryStatus = [];
        foreach ($directoriesToCheck as $label => $path) {
            if (!File::exists($path)) {
                try {
                    File::makeDirectory($path, 0775, true);
                } catch (Exception $e) {
                    // directory might fail to create if parent is not writable
                }
            }

            $exists = File::exists($path);
            $writable = $exists && is_writable($path);
            $directoryStatus[$label] = [
                'path'     => $path,
                'exists'   => $exists,
                'writable' => $writable,
            ];
        }

        // Storage Symlink Check
        $publicStoragePath = public_path('storage');
        $targetStoragePath = storage_path('app/public');
        $isLinked = false;
        $linkType = 'missing';

        if (file_exists($publicStoragePath)) {
            if (is_link($publicStoragePath)) {
                $isLinked = true;
                $linkType = 'symlink';
            } elseif (is_dir($publicStoragePath)) {
                $isLinked = true;
                $linkType = 'directory';
            }
        }

        return [
            'app_name'          => config('app.name'),
            'app_env'           => config('app.env'),
            'app_debug'         => config('app.debug'),
            'app_url'           => config('app.url'),
            'php_version'       => $phpVersion,
            'laravel_version'   => app()->version(),
            'extensions'        => $requiredExtensions,
            'database'          => $dbStatus,
            'directories'       => $directoryStatus,
            'storage_link'      => [
                'public_path' => $publicStoragePath,
                'target_path' => $targetStoragePath,
                'linked'      => $isLinked,
                'type'        => $linkType,
            ],
        ];
    }

    /**
     * Run all primary deployment tasks sequentially.
     */
    public function runAll(): array
    {
        $steps = [];
        $startTime = microtime(true);

        // 1. Storage & cache directory preparation
        $step1 = ['name' => '1. Verify & Prepare Directories', 'status' => 'success', 'output' => ''];
        $dirs = [
            storage_path('framework/views'),
            storage_path('framework/cache'),
            storage_path('framework/sessions'),
            storage_path('logs'),
            storage_path('app/public'),
            base_path('bootstrap/cache'),
        ];
        $prepared = [];
        foreach ($dirs as $dir) {
            if (!File::exists($dir)) {
                File::makeDirectory($dir, 0775, true, true);
                $prepared[] = "Created: " . basename($dir);
            }
        }
        $step1['output'] = empty($prepared) ? "All storage and framework directories already exist and are ready." : implode("\n", $prepared);
        $steps[] = $step1;

        // 2. Database Migrations
        $step2 = ['name' => '2. Run Database Migrations (php artisan migrate --force)', 'status' => 'pending', 'output' => ''];
        try {
            $exitCode = Artisan::call('migrate', ['--force' => true]);
            $step2['output'] = trim(Artisan::output()) ?: 'Migrations executed successfully (Nothing to migrate).';
            $step2['status'] = $exitCode === 0 ? 'success' : 'failed';
        } catch (Exception $e) {
            $step2['status'] = 'failed';
            $step2['output'] = 'Migration Error: ' . $e->getMessage();
        }
        $steps[] = $step2;

        // 3. Essential Seeders (Navigation, Settings, Roles, News)
        $step3 = ['name' => '3. Seed Essential Data (Navigation, Settings & Content)', 'status' => 'pending', 'output' => ''];
        $seeders = [
            'Database\\Seeders\\NavigationSeeder',
            'Database\\Seeders\\SettingSeeder',
            'Database\\Seeders\\NewsEventsContentSeeder',
        ];

        $seedOutputs = [];
        $seedSuccess = true;
        foreach ($seeders as $seeder) {
            $shortName = class_basename($seeder);
            if (class_exists($seeder)) {
                try {
                    $exit = Artisan::call('db:seed', ['--class' => $seeder, '--force' => true]);
                    $out = trim(Artisan::output());
                    $seedOutputs[] = "✓ {$shortName}: " . ($out ?: 'Seeded successfully.');
                    if ($exit !== 0) {
                        $seedSuccess = false;
                    }
                } catch (Exception $e) {
                    $seedOutputs[] = "✗ {$shortName} Error: " . $e->getMessage();
                    $seedSuccess = false;
                }
            } else {
                $seedOutputs[] = "ℹ {$shortName}: Not found, skipped.";
            }
        }
        $step3['status'] = $seedSuccess ? 'success' : 'warning';
        $step3['output'] = implode("\n", $seedOutputs);
        $steps[] = $step3;

        // 4. Storage Link
        $step4 = ['name' => '4. Create Storage Symlink (php artisan storage:link)', 'status' => 'pending', 'output' => ''];
        $linkResult = $this->linkStorage();
        $step4['status'] = $linkResult['status'];
        $step4['output'] = $linkResult['output'];
        $steps[] = $step4;

        // 5. Optimize Clear
        $step5 = ['name' => '5. Clear All Application Caches (php artisan optimize:clear)', 'status' => 'pending', 'output' => ''];
        $clearResult = $this->clearCache();
        $step5['status'] = $clearResult['status'];
        $step5['output'] = $clearResult['output'];
        $steps[] = $step5;

        $totalDuration = round(microtime(true) - $startTime, 2);

        $hasFailures = false;
        foreach ($steps as $s) {
            if ($s['status'] === 'failed') {
                $hasFailures = true;
                break;
            }
        }

        return [
            'success'       => !$hasFailures,
            'duration'      => $totalDuration,
            'executed_at'   => date('Y-m-d H:i:s T'),
            'steps'         => $steps,
        ];
    }

    /**
     * Run database migrations.
     */
    public function runMigrations(): array
    {
        try {
            $exitCode = Artisan::call('migrate', ['--force' => true]);
            $output = trim(Artisan::output()) ?: 'No pending migrations found.';
            return [
                'status'   => $exitCode === 0 ? 'success' : 'failed',
                'exitCode' => $exitCode,
                'output'   => $output,
            ];
        } catch (Exception $e) {
            return [
                'status'   => 'failed',
                'exitCode' => 1,
                'output'   => $e->getMessage(),
            ];
        }
    }

    /**
     * Run migration rollback (1 step).
     */
    public function rollbackMigration(): array
    {
        try {
            $exitCode = Artisan::call('migrate:rollback', ['--step' => 1, '--force' => true]);
            $output = trim(Artisan::output()) ?: 'No migrations to roll back.';
            return [
                'status'   => $exitCode === 0 ? 'success' : 'failed',
                'exitCode' => $exitCode,
                'output'   => $output,
            ];
        } catch (Exception $e) {
            return [
                'status'   => 'failed',
                'exitCode' => 1,
                'output'   => $e->getMessage(),
            ];
        }
    }

    /**
     * Run a specific seeder or default set.
     */
    public function runSeeders(?string $specificSeeder = null): array
    {
        $seeders = $specificSeeder 
            ? [$specificSeeder] 
            : [
                'Database\\Seeders\\NavigationSeeder',
                'Database\\Seeders\\SettingSeeder',
                'Database\\Seeders\\NewsEventsContentSeeder',
            ];

        $results = [];
        $allSuccess = true;

        foreach ($seeders as $seeder) {
            $className = str_contains($seeder, '\\') ? $seeder : 'Database\\Seeders\\' . $seeder;
            $shortName = class_basename($className);

            if (!class_exists($className)) {
                $results[] = "✗ Class not found: {$className}";
                $allSuccess = false;
                continue;
            }

            try {
                $exit = Artisan::call('db:seed', ['--class' => $className, '--force' => true]);
                $out = trim(Artisan::output());
                $results[] = "✓ {$shortName}: " . ($out ?: 'Completed.');
                if ($exit !== 0) {
                    $allSuccess = false;
                }
            } catch (Exception $e) {
                $results[] = "✗ {$shortName} Error: " . $e->getMessage();
                $allSuccess = false;
            }
        }

        return [
            'status' => $allSuccess ? 'success' : 'warning',
            'output' => implode("\n", $results),
        ];
    }

    /**
     * Create storage link with automated fallback for shared hosting environments.
     */
    public function linkStorage(): array
    {
        $publicPath = public_path('storage');
        $targetPath = storage_path('app/public');

        if (!File::exists($targetPath)) {
            File::makeDirectory($targetPath, 0775, true, true);
        }

        // If public/storage exists
        if (file_exists($publicPath)) {
            if (is_link($publicPath)) {
                return [
                    'status' => 'success',
                    'output' => "The [public/storage] symlink already exists and points to: " . readlink($publicPath),
                ];
            }

            if (is_dir($publicPath)) {
                return [
                    'status' => 'success',
                    'output' => "The [public/storage] directory already exists as a physical directory.",
                ];
            }
        }

        // Attempt Artisan storage:link
        try {
            $exitCode = Artisan::call('storage:link');
            $output = trim(Artisan::output());
            if ($exitCode === 0 || str_contains(strtolower($output), 'already exists')) {
                return [
                    'status' => 'success',
                    'output' => $output ?: 'The [public/storage] link has been connected to [storage/app/public].',
                ];
            }
        } catch (Exception $e) {
            // Artisan link failed, continue to fallback
        }

        // Fallback: Native PHP symlink
        if (function_exists('symlink')) {
            try {
                $symlinked = @symlink($targetPath, $publicPath);
                if ($symlinked) {
                    return [
                        'status' => 'success',
                        'output' => "Symlink successfully created via PHP symlink() fallback.",
                    ];
                }
            } catch (Exception $e) {
                // symlink failed
            }
        }

        return [
            'status' => 'warning',
            'output' => "Could not automatically create symbolic link. Note: If your hosting disabled symlinks, you can either enable symlinks in cPanel or copy files from storage/app/public to public/storage.",
        ];
    }

    /**
     * Clear all caches: config, route, view, and application cache.
     */
    public function clearCache(): array
    {
        $outputs = [];
        $success = true;

        $commands = [
            'optimize:clear' => 'Optimization caches (views, config, routes, classes)',
            'config:clear'   => 'Configuration cache',
            'route:clear'    => 'Route cache',
            'view:clear'     => 'Compiled Blade views',
            'cache:clear'    => 'Application cache',
        ];

        foreach ($commands as $cmd => $label) {
            try {
                $exit = Artisan::call($cmd);
                $out = trim(Artisan::output());
                $outputs[] = "✓ {$label}: " . ($out ?: 'Cleared.');
                if ($exit !== 0) {
                    $success = false;
                }
            } catch (Exception $e) {
                $outputs[] = "✗ {$cmd} Error: " . $e->getMessage();
                $success = false;
            }
        }

        return [
            'status' => $success ? 'success' : 'warning',
            'output' => implode("\n", $outputs),
        ];
    }

    /**
     * Cache config and routes for production speed.
     */
    public function optimizeForProduction(): array
    {
        $outputs = [];
        $success = true;

        try {
            $exit = Artisan::call('optimize');
            $outputs[] = trim(Artisan::output());
            if ($exit !== 0) {
                $success = false;
            }
        } catch (Exception $e) {
            $outputs[] = "Optimize Error: " . $e->getMessage();
            $success = false;
        }

        return [
            'status' => $success ? 'success' : 'failed',
            'output' => implode("\n", $outputs),
        ];
    }

    /**
     * Execute any custom artisan command and return the raw output.
     */
    public function runCustomCommand(string $commandLine): array
    {
        $commandLine = trim($commandLine);
        if (empty($commandLine)) {
            return [
                'status'   => 'failed',
                'exitCode' => 1,
                'output'   => 'No command provided.',
            ];
        }

        // Prevent destructive database wipe commands unless forced
        $blockedCommands = ['db:wipe', 'migrate:fresh', 'migrate:reset'];
        foreach ($blockedCommands as $blocked) {
            if (str_starts_with($commandLine, $blocked)) {
                return [
                    'status'   => 'failed',
                    'exitCode' => 1,
                    'output'   => "Command '{$commandLine}' is blocked for security reasons to prevent accidental data loss in production. Please use migrate or migrate:rollback instead.",
                ];
            }
        }

        try {
            $exitCode = Artisan::call($commandLine);
            $output = Artisan::output();

            return [
                'status'   => $exitCode === 0 ? 'success' : 'warning',
                'exitCode' => $exitCode,
                'output'   => trim($output) ?: 'Command completed with no output.',
            ];
        } catch (Exception $e) {
            return [
                'status'   => 'failed',
                'exitCode' => 1,
                'output'   => 'Command Execution Error: ' . $e->getMessage(),
            ];
        }
    }
}
