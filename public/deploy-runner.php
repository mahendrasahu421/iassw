<?php
/**
 * Standalone IASSW Deployment & Artisan Command Runner
 * 
 * Access URL: https://uat.iassw-aiets.org/deploy-runner.php?key=iassw_deploy_2026
 * 
 * Allows running live server migrations, seeders, storage linking,
 * and composer/vendor auto-install without terminal/SSH access.
 */

// Error reporting for diagnostic visibility
error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('max_execution_time', '600');
ini_set('memory_limit', '512M');

session_start();

$defaultKey = 'iassw_deploy_2026';
$providedKey = $_GET['key'] ?? $_POST['key'] ?? $_SESSION['deploy_runner_key'] ?? '';

// Self-Delete functionality if requested
if (isset($_POST['action']) && $_POST['action'] === 'self_delete') {
    if ($providedKey === $defaultKey || (isset($_SESSION['deploy_runner_key']) && $_SESSION['deploy_runner_key'] === $defaultKey)) {
        @unlink(__FILE__);
        echo "<!DOCTYPE html><html><body style='font-family:sans-serif;text-align:center;padding:50px;'>";
        echo "<h2>✅ deploy-runner.php has been deleted successfully!</h2>";
        echo "<p>Your site is safe. <a href='/'>Go to Home</a> | <a href='/admin'>Go to Admin</a></p>";
        echo "</body></html>";
        exit;
    }
}

// Authentication Check
if ($providedKey !== $defaultKey && (!isset($_SESSION['deploy_runner_key']) || $_SESSION['deploy_runner_key'] !== $defaultKey)) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login_key'])) {
        if ($_POST['login_key'] === $defaultKey) {
            $_SESSION['deploy_runner_key'] = $defaultKey;
            header("Location: deploy-runner.php?key=" . urlencode($defaultKey));
            exit;
        } else {
            $authError = "Invalid Secret Key. Please try again.";
        }
    }
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
      <meta charset="UTF-8">
      <title>IASSW - Standalone Deploy Runner</title>
      <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; background: #f8fafc; display: flex; align-items: center; justify-content: center; height: 100vh; margin: 0; }
        .box { background: #fff; padding: 36px; border-radius: 12px; box-shadow: 0 4px 14px rgba(0,0,0,0.08); width: 100%; max-width: 400px; text-align: center; border: 1px solid #e2e8f0; }
        input { width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; margin: 16px 0; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #0284c7; color: #fff; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; }
      </style>
    </head>
    <body>
      <div class="box">
        <h2 style="margin:0 0 8px 0; color:#0f172a;">🚀 Live Deploy Runner</h2>
        <p style="color:#64748b; font-size:14px; margin:0 0 16px 0;">Enter deployment secret key to run live updates without terminal.</p>
        <?php if (!empty($authError)): ?>
          <div style="background:#fef2f2; color:#991b1b; padding:10px; border-radius:6px; font-size:13px; margin-bottom:12px;">⚠️ <?= htmlspecialchars($authError) ?></div>
        <?php endif; ?>
        <form method="POST">
          <input type="password" name="login_key" placeholder="Enter Deploy Secret Key" required autofocus>
          <button type="submit">Unlock Runner</button>
        </form>
        <div style="margin-top:16px; font-size:12px; color:#94a3b8;">Default key: <code>iassw_deploy_2026</code></div>
      </div>
    </body>
    </html>
    <?php
    exit;
}

$_SESSION['deploy_runner_key'] = $defaultKey;

// Smart Base Path Detection
$candidateRoots = [
    dirname(__DIR__),
    __DIR__,
    dirname(__DIR__, 2),
    $_SERVER['DOCUMENT_ROOT'] ?? '',
    ($_SERVER['DOCUMENT_ROOT'] ?? '') . '/..',
];

$laravelRoot = null;
foreach ($candidateRoots as $cand) {
    if (!empty($cand) && (file_exists($cand . '/bootstrap/app.php') || file_exists($cand . '/artisan'))) {
        $laravelRoot = realpath($cand) ?: $cand;
        break;
    }
}
if (!$laravelRoot) {
    $laravelRoot = dirname(__DIR__);
}

$vendorPath = $laravelRoot . '/vendor/autoload.php';
$bootstrapPath = $laravelRoot . '/bootstrap/app.php';
$bootstrapCacheDir = $laravelRoot . '/bootstrap/cache';

$installerNotice = null;
$installerOutput = null;

// Handle Pre-Bootstrap Actions: Fix Bootstrap, Extract Vendor, Run Composer
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['setup_action'])) {
    $setupAct = $_POST['setup_action'];

    // 1. RECREATE / FIX BOOTSTRAP
    if ($setupAct === 'fix_bootstrap') {
        if (!is_dir($laravelRoot . '/bootstrap')) {
            @mkdir($laravelRoot . '/bootstrap', 0775, true);
        }
        if (!is_dir($bootstrapCacheDir)) {
            @mkdir($bootstrapCacheDir, 0775, true);
        }

        $appPhpContent = <<<'PHP'
<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->redirectGuestsTo('/admin/login');
        $middleware->redirectUsersTo('/admin');
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
PHP;

        file_put_contents($bootstrapPath, $appPhpContent);
        @chmod($bootstrapPath, 0644);
        $installerNotice = "✓ bootstrap/app.php has been restored and bootstrap/cache permissions set!";
    }

    // 2. EXTRACT VENDOR.ZIP
    if ($setupAct === 'extract_vendor_zip') {
        $zipCandidates = [
            $laravelRoot . '/vendor.zip',
            __DIR__ . '/vendor.zip',
            $laravelRoot . '/public/vendor.zip',
        ];

        $foundZip = null;
        foreach ($zipCandidates as $zc) {
            if (file_exists($zc)) {
                $foundZip = $zc;
                break;
            }
        }

        if (!$foundZip && isset($_FILES['vendor_upload']) && $_FILES['vendor_upload']['error'] === UPLOAD_ERR_OK) {
            $foundZip = $laravelRoot . '/vendor.zip';
            move_uploaded_file($_FILES['vendor_upload']['tmp_name'], $foundZip);
        }

        if ($foundZip && file_exists($foundZip)) {
            if (class_exists('ZipArchive')) {
                $zip = new ZipArchive();
                if ($zip->open($foundZip) === TRUE) {
                    $zip->extractTo($laravelRoot);
                    $zip->close();
                    $installerNotice = "✓ Successfully extracted vendor.zip! vendor/ folder is now installed.";
                } else {
                    $installerNotice = "✗ Failed to open {$foundZip}. Archive may be incomplete.";
                }
            } else {
                $installerNotice = "✗ PHP ZipArchive extension is not enabled on this server.";
            }
        } else {
            $installerNotice = "✗ No vendor.zip file found in {$laravelRoot}. Please upload vendor.zip first.";
        }
    }

    // 3. RUN COMPOSER INSTALL VIA WEB
    if ($setupAct === 'run_composer_install') {
        $composerPhar = $laravelRoot . '/composer.phar';
        $log = [];

        // Check command execution
        $disabledFns = explode(',', ini_get('disable_functions'));
        $disabledFns = array_map('trim', $disabledFns);

        if (in_array('exec', $disabledFns) && in_array('shell_exec', $disabledFns) && in_array('proc_open', $disabledFns)) {
            $installerNotice = "✗ Command execution (exec, shell_exec) is disabled by your hosting provider in php.ini. Please use Option 2: Upload & Extract vendor.zip.";
        } else {
            // Download composer.phar if not exists
            if (!file_exists($composerPhar)) {
                $log[] = "Downloading composer.phar from getcomposer.org...";
                $pharUrl = 'https://getcomposer.org/download/latest-stable/composer.phar';
                $pharContent = @file_get_contents($pharUrl);
                if ($pharContent) {
                    file_put_contents($composerPhar, $pharContent);
                    @chmod($composerPhar, 0755);
                    $log[] = "composer.phar downloaded successfully.";
                } else {
                    $log[] = "Could not download composer.phar automatically via file_get_contents.";
                }
            }

            if (file_exists($composerPhar)) {
                $phpBin = defined('PHP_BINARY') && PHP_BINARY ? PHP_BINARY : 'php';
                $cmd = "cd " . escapeshellarg($laravelRoot) . " && {$phpBin} composer.phar install --no-dev --optimize-autoloader --no-interaction 2>&1";
                $log[] = "Executing: {$cmd}";

                $out = [];
                $returnCode = 0;
                if (!in_array('exec', $disabledFns)) {
                    exec($cmd, $out, $returnCode);
                } elseif (!in_array('shell_exec', $disabledFns)) {
                    $out[] = shell_exec($cmd);
                }

                $log = array_merge($log, $out);
                if (file_exists($vendorPath)) {
                    $installerNotice = "✓ Composer install finished successfully! vendor/ folder is ready.";
                } else {
                    $installerNotice = "⚠️ Composer install command ran, but vendor/autoload.php was not created. See output below.";
                }
            } else {
                $installerNotice = "✗ composer.phar not found and could not be downloaded.";
            }

            $installerOutput = implode("\n", $log);
        }
    }
}

$vendorExists = file_exists($vendorPath);
$bootstrapExists = file_exists($bootstrapPath);

// Check if vendor.zip exists anywhere in candidate roots
$existingZipFound = false;
$existingZipPath = '';
foreach ([$laravelRoot . '/vendor.zip', __DIR__ . '/vendor.zip', $laravelRoot . '/public/vendor.zip'] as $zp) {
    if (file_exists($zp)) {
        $existingZipFound = true;
        $existingZipPath = $zp;
        break;
    }
}

// IF VENDOR OR BOOTSTRAP STILL MISSING, SHOW INTERACTIVE SETUP PANEL
if (!$bootstrapExists || !$vendorExists) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
      <meta charset="UTF-8">
      <title>IASSW - 1-Click Vendor &amp; Framework Installer</title>
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; background: #0f172a; color: #f8fafc; margin: 0; padding: 24px 16px; }
        .box { max-width: 860px; margin: 0 auto; background: #1e293b; padding: 32px; border-radius: 14px; border: 1px solid #334155; }
        h1 { color: #38bdf8; font-size: 24px; margin-top: 0; display: flex; align-items: center; gap: 10px; }
        .alert-success { background: #064e3b; color: #a7f3d0; border-left: 4px solid #10b981; padding: 14px; border-radius: 6px; margin-bottom: 20px; font-weight: bold; }
        .alert-error   { background: #7f1d1d; color: #fecaca; border-left: 4px solid #ef4444; padding: 14px; border-radius: 6px; margin-bottom: 20px; }
        .status-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 24px; }
        .status-card { background: #0f172a; padding: 16px; border-radius: 10px; border: 1px solid #334155; }
        .badge-ok  { background: #10b981; color: #042f2e; padding: 4px 8px; border-radius: 4px; font-weight: bold; font-size: 12px; }
        .badge-err { background: #ef4444; color: #ffffff; padding: 4px 8px; border-radius: 4px; font-weight: bold; font-size: 12px; }
        
        .action-card { background: #0f172a; border-radius: 12px; padding: 20px; margin-bottom: 18px; border: 1px solid #334155; }
        .action-title { font-size: 16px; font-weight: bold; color: #f8fafc; margin-top: 0; margin-bottom: 6px; display: flex; align-items: center; gap: 8px; }
        .action-desc { font-size: 13px; color: #94a3b8; line-height: 1.5; margin-bottom: 16px; }
        .btn-action { background: #0284c7; color: #fff; padding: 10px 18px; border: none; border-radius: 6px; font-size: 14px; font-weight: bold; cursor: pointer; transition: 0.2s; }
        .btn-action:hover { background: #0369a1; }
        .btn-green { background: #059669; }
        .btn-green:hover { background: #047857; }
        .btn-purple { background: #7c3aed; }
        .btn-purple:hover { background: #6d28d9; }
        
        .term-out { background: #000; color: #4ade80; font-family: monospace; font-size: 12px; padding: 14px; border-radius: 6px; max-height: 250px; overflow-y: auto; white-space: pre-wrap; margin-top: 14px; }
        code { background: #334155; color: #38bdf8; padding: 2px 6px; border-radius: 4px; font-family: monospace; }
      </style>
    </head>
    <body>

    <div class="box">
      <h1>
        <span>🚀</span>
        <span>IASSW - 1-Click Vendor &amp; Framework Installer</span>
      </h1>
      <p style="color:#94a3b8; font-size:14px; margin-bottom:20px;">
        Aapke server par command prompt nahi hone ke kaaran, aap yahan se direct <strong>1 click me vendor aur bootstrap</strong> install kar sakte hain.
      </p>

      <?php if (!empty($installerNotice)): ?>
        <?php if (str_starts_with($installerNotice, '✓')): ?>
          <div class="alert-success"><?= htmlspecialchars($installerNotice) ?></div>
        <?php else: ?>
          <div class="alert-error"><?= htmlspecialchars($installerNotice) ?></div>
        <?php endif; ?>
      <?php endif; ?>

      <!-- Status Cards -->
      <div class="status-row">
        <div class="status-card">
          <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px;">
            <strong>1. Bootstrap (<code>bootstrap/app.php</code>)</strong>
            <?php if ($bootstrapExists): ?>
              <span class="badge-ok">✓ READY</span>
            <?php else: ?>
              <span class="badge-err">✗ MISSING</span>
            <?php endif; ?>
          </div>
          <div style="font-size:12px; color:#94a3b8; word-break:break-all;">
            Location: <?= htmlspecialchars($bootstrapPath) ?>
          </div>
        </div>

        <div class="status-card">
          <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px;">
            <strong>2. Vendor (<code>vendor/autoload.php</code>)</strong>
            <?php if ($vendorExists): ?>
              <span class="badge-ok">✓ READY</span>
            <?php else: ?>
              <span class="badge-err">✗ MISSING</span>
            <?php endif; ?>
          </div>
          <div style="font-size:12px; color:#94a3b8; word-break:break-all;">
            Location: <?= htmlspecialchars($vendorPath) ?>
          </div>
        </div>
      </div>

      <!-- OPTION 1: 1-CLICK EXTRACT VENDOR.ZIP -->
      <div class="action-card">
        <div class="action-title">
          <span>📦</span>
          <span>Option 1: 1-Click Extract vendor.zip (Sabse Fast &amp; 100% Reliable)</span>
        </div>
        <p class="action-desc">
          Maine aapke local project me <code>vendor.zip</code> already create kar diya hai! Agar aapne server par <code>vendor.zip</code> upload kar diya hai ya abhi upload karna chahte hain, to yahan se 1 click me extract karein:
        </p>

        <?php if ($existingZipFound): ?>
          <div style="background:#0c4a6e; padding:12px; border-radius:6px; margin-bottom:14px; font-size:13px; color:#e0f2fe;">
            🎉 <strong>vendor.zip Server Par Mil Gaya!</strong> (<?= round(filesize($existingZipPath)/(1024*1024), 1) ?> MB)
          </div>
          <form method="POST">
            <input type="hidden" name="setup_action" value="extract_vendor_zip">
            <button type="submit" class="btn-action btn-green" onclick="this.innerHTML='⏳ Extracting, please wait...';">
              ⚡ Extract vendor.zip Now (1-Click)
            </button>
          </form>
        <?php else: ?>
          <form method="POST" enctype="multipart/form-data" style="display:flex; flex-wrap:wrap; gap:10px; align-items:center;">
            <input type="hidden" name="setup_action" value="extract_vendor_zip">
            <input type="file" name="vendor_upload" accept=".zip" style="background:#1e293b; padding:8px; border:1px solid #334155; border-radius:6px; color:#fff;">
            <button type="submit" class="btn-action btn-green" onclick="this.innerHTML='⏳ Uploading &amp; Extracting...';">
              📤 Upload &amp; Auto-Extract vendor.zip
            </button>
          </form>
          <div style="font-size:12px; color:#94a3b8; margin-top:8px;">
            Tip: Aap cPanel File Manager se bhi <code>vendor.zip</code> upload kar sakte hain, fir yahan aakar refresh karenge to "Extract Now" button aa jayega!
          </div>
        <?php endif; ?>
      </div>

      <!-- OPTION 2: RUN COMPOSER INSTALL VIA WEB -->
      <div class="action-card">
        <div class="action-title">
          <span>⚡</span>
          <span>Option 2: Run Composer Install Direct from Web</span>
        </div>
        <p class="action-desc">
          Yeh script server par official <code>composer.phar</code> download karegi aur background me <code>composer install --no-dev --optimize-autoloader</code> command chalayegi.
        </p>
        <form method="POST">
          <input type="hidden" name="setup_action" value="run_composer_install">
          <button type="submit" class="btn-action btn-purple" onclick="this.innerHTML='⏳ Running composer install (takes 1-2 min)...';">
            Run "composer install" on Server
          </button>
        </form>

        <?php if (!empty($installerOutput)): ?>
          <div class="term-out"><?= htmlspecialchars($installerOutput) ?></div>
        <?php endif; ?>
      </div>

      <!-- OPTION 3: FIX BOOTSTRAP -->
      <?php if (!$bootstrapExists): ?>
        <div class="action-card">
          <div class="action-title">
            <span>🔧</span>
            <span>Option 3: Restore / Create bootstrap/app.php</span>
          </div>
          <p class="action-desc">
            Agar <code>bootstrap/app.php</code> file missing hai, to yeh button use automatically create kar dega.
          </p>
          <form method="POST">
            <input type="hidden" name="setup_action" value="fix_bootstrap">
            <button type="submit" class="btn-action">Restore bootstrap/app.php</button>
          </form>
        </div>
      <?php endif; ?>

      <div style="text-align:center; margin-top:20px;">
        <a href="?key=iassw_deploy_2026" style="color:#38bdf8; text-decoration:none; font-weight:bold;">🔄 Refresh Page to Verify</a>
      </div>
    </div>

    </body>
    </html>
    <?php
    exit;
}

require $vendorPath;
$app = require_once $bootstrapPath;
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Services\DeployRunnerService;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

$runner = new DeployRunnerService();
$diagnostics = $runner->getDiagnostics();

$actionResult = null;

// Process Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $act = $_POST['action'];
    if ($act === 'all') {
        $actionResult = $runner->runAll();
    } elseif ($act === 'migrate') {
        $res = $runner->runMigrations();
        $actionResult = [
            'success' => $res['status'] === 'success',
            'duration' => 0,
            'steps' => [['name' => 'php artisan migrate --force', 'status' => $res['status'], 'output' => $res['output']]]
        ];
    } elseif ($act === 'seed') {
        $res = $runner->runSeeders();
        $actionResult = [
            'success' => $res['status'] === 'success',
            'duration' => 0,
            'steps' => [['name' => 'php artisan db:seed (Safe Seeders)', 'status' => $res['status'], 'output' => $res['output']]]
        ];
    } elseif ($act === 'storage') {
        $res = $runner->linkStorage();
        $actionResult = [
            'success' => $res['status'] === 'success',
            'duration' => 0,
            'steps' => [['name' => 'php artisan storage:link', 'status' => $res['status'], 'output' => $res['output']]]
        ];
    } elseif ($act === 'clear_cache') {
        $res = $runner->clearCache();
        $actionResult = [
            'success' => $res['status'] === 'success',
            'duration' => 0,
            'steps' => [['name' => 'php artisan optimize:clear', 'status' => $res['status'], 'output' => $res['output']]]
        ];
    } elseif ($act === 'optimize') {
        $res = $runner->optimizeForProduction();
        $actionResult = [
            'success' => $res['status'] === 'success',
            'duration' => 0,
            'steps' => [['name' => 'php artisan optimize', 'status' => $res['status'], 'output' => $res['output']]]
        ];
    } elseif ($act === 'custom' && !empty($_POST['custom_command'])) {
        $res = $runner->runCustomCommand($_POST['custom_command']);
        $actionResult = [
            'success' => $res['status'] === 'success',
            'duration' => 0,
            'steps' => [['name' => 'php artisan ' . htmlspecialchars($_POST['custom_command']), 'status' => $res['status'], 'output' => $res['output']]]
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>IASSW Live Deployment Runner</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; background: #f8fafc; color: #1e293b; margin: 0; padding: 24px 16px; }
    .wrap { max-width: 1050px; margin: 0 auto; }
    .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0; padding-bottom: 16px; margin-bottom: 24px; flex-wrap: wrap; gap: 12px; }
    .diag-bar { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 12px; margin-bottom: 20px; }
    .diag-item { background: #fff; padding: 12px 16px; border-radius: 8px; border: 1px solid #e2e8f0; }
    .diag-lbl { font-size: 11px; text-transform: uppercase; color: #64748b; font-weight: bold; }
    .diag-val { font-size: 14px; font-weight: bold; color: #0f172a; margin-top: 4px; }
    .badge-ok { background: #dcfce7; color: #166534; padding: 3px 8px; border-radius: 4px; font-size: 12px; }
    .badge-err { background: #fee2e2; color: #991b1b; padding: 3px 8px; border-radius: 4px; font-size: 12px; }
    
    .hero-btn-card { background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); color: #fff; padding: 24px; border-radius: 12px; margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; }
    .btn-green { background: #059669; color: #fff; font-size: 16px; font-weight: bold; padding: 14px 24px; border: none; border-radius: 8px; cursor: pointer; transition: 0.2s; box-shadow: 0 4px 12px rgba(5, 150, 105, 0.3); }
    .btn-green:hover { background: #047857; }
    
    .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 14px; margin-bottom: 24px; }
    .card { background: #fff; padding: 16px; border-radius: 10px; border: 1px solid #e2e8f0; display: flex; flex-direction: column; justify-content: space-between; gap: 12px; }
    .btn-blue { background: #0284c7; color: #fff; font-weight: 600; padding: 10px 14px; border: none; border-radius: 6px; cursor: pointer; width: 100%; }
    .btn-blue:hover { background: #0369a1; }
    .btn-gray { background: #f1f5f9; color: #334155; font-weight: 600; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 6px; cursor: pointer; width: 100%; }
    .btn-danger { background: #ef4444; color: #fff; font-weight: 600; padding: 8px 14px; border: none; border-radius: 6px; cursor: pointer; }
    
    .term { background: #090d16; color: #38bdf8; font-family: Consolas, monospace; font-size: 13px; line-height: 1.6; padding: 18px; border-radius: 10px; min-height: 200px; max-height: 480px; overflow-y: auto; white-space: pre-wrap; margin-bottom: 24px; border: 1px solid #1e293b; }
    code { background: #f1f5f9; padding: 2px 5px; border-radius: 4px; font-family: monospace; color: #0284c7; }
  </style>
  <script src="js/sweetalert2/sweetalert2.all.min.js" defer></script>
  <script src="js/dialogs.js" defer></script>
</head>
<body>

<div class="wrap">
  <div class="header">
    <div>
      <h2 style="margin:0 0 4px 0; color:#0f172a;">🚀 IASSW Standalone Deployment Runner</h2>
      <div style="font-size:13px; color:#64748b;">Direct browser-based command runner for UAT live deployment.</div>
    </div>
    <div style="display:flex; gap:10px;">
      <a href="/" target="_blank" style="padding:8px 14px; background:#fff; border:1px solid #cbd5e1; border-radius:6px; color:#0f172a; text-decoration:none; font-size:13px; font-weight:bold;">🌐 View Site</a>
      <a href="/admin" target="_blank" style="padding:8px 14px; background:#fff; border:1px solid #cbd5e1; border-radius:6px; color:#0f172a; text-decoration:none; font-size:13px; font-weight:bold;">📊 Admin Panel</a>
      <form method="POST" data-confirm="Delete this deploy-runner.php file from the server now?" style="margin:0;">
        <input type="hidden" name="action" value="self_delete">
        <button type="submit" class="btn-danger" title="Permanently delete deploy-runner.php from server">🗑️ Delete Runner</button>
      </form>
    </div>
  </div>

  <!-- Diagnostics -->
  <div class="diag-bar">
    <div class="diag-item">
      <div class="diag-lbl">Server Host</div>
      <div class="diag-val"><?= htmlspecialchars($_SERVER['HTTP_HOST'] ?? 'localhost') ?></div>
    </div>
    <div class="diag-item">
      <div class="diag-lbl">PHP / Laravel</div>
      <div class="diag-val">PHP <?= PHP_VERSION ?> / L<?= app()->version() ?></div>
    </div>
    <div class="diag-item">
      <div class="diag-lbl">MySQL Database</div>
      <div class="diag-val">
        <?php if ($diagnostics['database']['connected']): ?>
          <span class="badge-ok">✓ Connected (<?= $diagnostics['database']['tables_count'] ?> Tables)</span>
        <?php else: ?>
          <span class="badge-err">✗ Error: <?= htmlspecialchars($diagnostics['database']['error'] ?? '') ?></span>
        <?php endif; ?>
      </div>
    </div>
    <div class="diag-item">
      <div class="diag-lbl">Storage Symlink</div>
      <div class="diag-val">
        <?php if ($diagnostics['storage_link']['linked']): ?>
          <span class="badge-ok">✓ <?= ucfirst($diagnostics['storage_link']['type']) ?> Connected</span>
        <?php else: ?>
          <span class="badge-err">⚠ Not Linked</span>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Big One-Click Run All -->
  <div class="hero-btn-card">
    <div style="max-width:620px;">
      <h3 style="margin:0 0 6px 0; font-size:18px;">⚡ Run All Deployment Commands (One-Click)</h3>
      <p style="margin:0; font-size:13px; color:#94a3b8; line-height:1.5;">
        Executes all live update commands in one go: 
        <strong>1. Check Folders &bull; 2. migrate --force &bull; 3. db:seed (Nav, Settings, News) &bull; 4. storage:link &bull; 5. optimize:clear</strong>
      </p>
    </div>
    <form method="POST" style="margin:0;">
      <input type="hidden" name="action" value="all">
      <button type="submit" class="btn-green" onclick="this.innerHTML='⏳ Running, please wait...';">🚀 Run All Commands Now</button>
    </form>
  </div>

  <!-- Individual Actions -->
  <h3 style="margin:0 0 12px 0; font-size:16px;">🛠️ Individual Commands</h3>
  <div class="grid">
    <div class="card">
      <div>
        <h4 style="margin:0 0 4px 0;">1. Database Migrations</h4>
        <div style="font-size:12px; color:#64748b;"><code>php artisan migrate --force</code></div>
        <p style="font-size:13px; color:#64748b; margin:6px 0 0 0;">Creates or updates tables for contents, navigation, settings, news, etc.</p>
      </div>
      <form method="POST" style="margin:0;">
        <input type="hidden" name="action" value="migrate">
        <button type="submit" class="btn-blue">Run Migrations</button>
      </form>
    </div>

    <div class="card">
      <div>
        <h4 style="margin:0 0 4px 0;">2. Seed Essential Data</h4>
        <div style="font-size:12px; color:#64748b;"><code>php artisan db:seed (Safe)</code></div>
        <p style="font-size:13px; color:#64748b; margin:6px 0 0 0;">Seeds menu items, system settings, member roles, and sample news.</p>
      </div>
      <form method="POST" style="margin:0;">
        <input type="hidden" name="action" value="seed">
        <button type="submit" class="btn-blue">Run Safe Seeders</button>
      </form>
    </div>

    <div class="card">
      <div>
        <h4 style="margin:0 0 4px 0;">3. Connect Storage Link</h4>
        <div style="font-size:12px; color:#64748b;"><code>php artisan storage:link</code></div>
        <p style="font-size:13px; color:#64748b; margin:6px 0 0 0;">Creates <code>public/storage</code> symlink to view uploaded images and documents.</p>
      </div>
      <form method="POST" style="margin:0;">
        <input type="hidden" name="action" value="storage">
        <button type="submit" class="btn-blue">Link Storage</button>
      </form>
    </div>

    <div class="card">
      <div>
        <h4 style="margin:0 0 4px 0;">4. Clear All Caches</h4>
        <div style="font-size:12px; color:#64748b;"><code>php artisan optimize:clear</code></div>
        <p style="font-size:13px; color:#64748b; margin:6px 0 0 0;">Purges view templates, routes cache, configs, and application cache.</p>
      </div>
      <form method="POST" style="margin:0;">
        <input type="hidden" name="action" value="clear_cache">
        <button type="submit" class="btn-blue">Clear All Caches</button>
      </form>
    </div>

    <div class="card">
      <div>
        <h4 style="margin:0 0 4px 0;">5. Cache for Production</h4>
        <div style="font-size:12px; color:#64748b;"><code>php artisan optimize</code></div>
        <p style="font-size:13px; color:#64748b; margin:6px 0 0 0;">Pre-caches configuration and routes for highest loading speeds.</p>
      </div>
      <form method="POST" style="margin:0;">
        <input type="hidden" name="action" value="optimize">
        <button type="submit" class="btn-gray">Cache Config &amp; Routes</button>
      </form>
    </div>

    <div class="card">
      <div>
        <h4 style="margin:0 0 4px 0;">6. Custom Command</h4>
        <div style="font-size:12px; color:#64748b;"><code>php artisan &lt;command&gt;</code></div>
        <p style="font-size:13px; color:#64748b; margin:6px 0 0 0;">Type any custom artisan command to run.</p>
      </div>
      <form method="POST" style="margin:0; display:flex; gap:6px;">
        <input type="hidden" name="action" value="custom">
        <input type="text" name="custom_command" placeholder="e.g. migrate:status" required style="flex:1; padding:8px; border:1px solid #cbd5e1; border-radius:6px; font-family:monospace; font-size:12px;">
        <button type="submit" class="btn-blue" style="width:auto; padding:8px 12px;">Run</button>
      </form>
    </div>
  </div>

  <!-- Terminal Output -->
  <h3 style="margin:0 0 8px 0; font-size:16px;">💻 Command Output Console</h3>
  <div class="term">
<?php
if ($actionResult) {
    echo "=== Execution Finished (" . date('Y-m-d H:i:s') . ") ===\n";
    if (isset($actionResult['steps'])) {
        foreach ($actionResult['steps'] as $step) {
            $statusMark = $step['status'] === 'success' ? '✓' : ($step['status'] === 'warning' ? '⚠' : '✗');
            echo "\n=== {$statusMark} [" . strtoupper($step['status']) . "] " . $step['name'] . " ===\n";
            echo $step['output'] . "\n";
        }
    }
    if (isset($actionResult['duration'])) {
        echo "\n>>> Execution duration: " . $actionResult['duration'] . "s. Status: " . ($actionResult['success'] ? 'SUCCESS' : 'COMPLETED WITH WARNINGS') . "\n";
    }
} else {
    echo "[READY] IASSW Standalone Deployment Runner is initialized.\n";
    echo "Click 'Run All Commands Now' above to update the live server in one single click.\n";
}
?>
  </div>

</div>

</body>
</html>
