@php
  $dbOk = !empty($diagnostics['database']['connected']);
  $storageOk = !empty($diagnostics['storage_link']['linked']);
@endphp

<!-- AdminLTE Content Header -->
<div class="content-header px-0 pt-1 pb-3">
  <div class="row align-items-center g-2">
    <div class="col-md-7">
      <h1 class="m-0 fw-bold">
        <i class="fas fa-terminal text-primary me-2"></i>Deploy &amp; Artisan Runner
      </h1>
      <p class="text-muted small mb-0 mt-1">
        Execute live server migrations, seeders, storage links, cache refreshes, and custom Artisan commands safely from the Admin Panel.
      </p>
    </div>
    <div class="col-md-5 d-flex flex-wrap justify-content-md-end align-items-center gap-2">
      <a href="{{ url('/admin') }}" class="btn btn-sm btn-outline-secondary fw-semibold">
        <i class="fas fa-tachometer-alt me-1"></i> Dashboard
      </a>
      <a href="{{ url('/') }}" target="_blank" class="btn btn-sm btn-outline-primary fw-semibold">
        <i class="fas fa-external-link-alt me-1"></i> View Site
      </a>
      <form method="POST" action="{{ route('deploy.runner.lock') }}" class="d-inline m-0">
        @csrf
        <button type="submit" class="btn btn-sm btn-outline-danger fw-semibold" title="Lock access to this runner">
          <i class="fas fa-lock me-1"></i> Lock Session
        </button>
      </form>
    </div>
  </div>
</div>

@if(session('success'))
  <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm">
    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
@endif
@if(session('error'))
  <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm">
    <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
@endif

<!-- Row 1: 4 AdminLTE System Diagnostic Info-Boxes -->
<div class="row g-3 mb-4">
  <div class="col-12 col-sm-6 col-xl-3">
    <div class="info-box mb-0 shadow-sm h-100">
      <span class="info-box-icon bg-info elevation-1"><i class="fas fa-globe"></i></span>
      <div class="info-box-content min-w-0">
        <span class="info-box-text text-uppercase" style="font-size: 11px;">Application Host</span>
        <span class="info-box-number text-truncate" style="font-size: 0.95rem;" title="{{ $diagnostics['app_url'] ?? request()->getSchemeAndHttpHost() }}">
          {{ $diagnostics['app_url'] ?? request()->getSchemeAndHttpHost() }}
        </span>
      </div>
    </div>
  </div>

  <div class="col-12 col-sm-6 col-xl-3">
    <div class="info-box mb-0 shadow-sm h-100">
      <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-code"></i></span>
      <div class="info-box-content">
        <span class="info-box-text text-uppercase" style="font-size: 11px;">PHP &amp; Laravel</span>
        <span class="info-box-number" style="font-size: 1rem;">
          PHP {{ $diagnostics['php_version'] ?? PHP_VERSION }} / L{{ $diagnostics['laravel_version'] ?? app()->version() }}
        </span>
      </div>
    </div>
  </div>

  <div class="col-12 col-sm-6 col-xl-3">
    <div class="info-box mb-0 shadow-sm h-100">
      <span class="info-box-icon {{ $dbOk ? 'bg-success' : 'bg-danger' }} elevation-1"><i class="fas fa-database"></i></span>
      <div class="info-box-content">
        <span class="info-box-text text-uppercase" style="font-size: 11px;">Database Status</span>
        <span class="info-box-number" style="font-size: 0.98rem;">
          @if($dbOk)
            <span class="text-success">Connected</span>
            <small class="text-muted fw-normal">({{ $diagnostics['database']['tables_count'] ?? 0 }} tables)</small>
          @else
            <span class="text-danger">Error</span>
          @endif
        </span>
      </div>
    </div>
  </div>

  <div class="col-12 col-sm-6 col-xl-3">
    <div class="info-box mb-0 shadow-sm h-100">
      <span class="info-box-icon {{ $storageOk ? 'bg-teal' : 'bg-warning' }} elevation-1"><i class="fas fa-link"></i></span>
      <div class="info-box-content">
        <span class="info-box-text text-uppercase" style="font-size: 11px;">Storage Symlink</span>
        <span class="info-box-number" style="font-size: 0.98rem;">
          @if($storageOk)
            <span class="text-success">{{ ucfirst($diagnostics['storage_link']['type'] ?? 'Symlink') }} Active</span>
          @else
            <span class="text-warning-emphasis">Not Linked</span>
          @endif
        </span>
      </div>
    </div>
  </div>
</div>

<!-- Row 2: One-Click Full Deployment Pipeline Banner Card -->
<div class="card border-0 shadow-sm mb-4 overflow-hidden" style="background: linear-gradient(135deg, #0c4c81 0%, #0f172a 100%); color: #ffffff;">
  <div class="card-body p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div style="max-width: 720px;">
      <div class="d-flex align-items-center gap-2 mb-2">
        <span class="badge bg-warning text-dark fw-bold px-2 py-1"><i class="fas fa-bolt me-1"></i>ONE-CLICK PIPELINE</span>
        <span class="small" style="opacity: 0.8;">Sequential Safe Deployment</span>
      </div>
      <h4 class="fw-bold mb-2 text-white">Run All Deployment Commands</h4>
      <p class="small mb-3" style="color: #cbd5e1; line-height: 1.55;">
        Executes all essential live server steps sequentially: prepares writable directories, runs pending database migrations, runs safe seeders, links public storage, and clears all stale caches.
      </p>
      <div class="d-flex flex-wrap gap-2">
        <span class="badge fw-normal px-2 py-1" style="background: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.2);">1. Prepare Directories</span>
        <span class="badge fw-normal px-2 py-1" style="background: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.2);">2. migrate --force</span>
        <span class="badge fw-normal px-2 py-1" style="background: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.2);">3. db:seed</span>
        <span class="badge fw-normal px-2 py-1" style="background: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.2);">4. storage:link</span>
        <span class="badge fw-normal px-2 py-1" style="background: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.2);">5. optimize:clear</span>
      </div>
    </div>

    <div>
      <button type="button" class="btn btn-success btn-lg fw-bold shadow px-4 js-deploy-btn" id="btnRunAll" onclick="triggerAction('all')">
        <span id="btnRunAllText"><i class="fas fa-rocket me-2"></i>Run All Commands Now</span>
      </button>
    </div>
  </div>
</div>

<!-- Row 3: Individual Operations & Maintenance Cards -->
<div class="d-flex align-items-center justify-content-between mb-3">
  <h5 class="fw-bold mb-0 text-dark">
    <i class="fas fa-tools text-primary me-2"></i>Individual Operations &amp; Maintenance
  </h5>
  <span class="small text-muted">Click any operation to execute and stream output below</span>
</div>

<div class="row g-3 mb-4">
  <!-- 1. Run Migrations -->
  <div class="col-md-6 col-xl-4">
    <div class="card card-primary card-outline shadow-sm h-100 mb-0">
      <div class="card-body d-flex flex-column justify-content-between">
        <div>
          <div class="d-flex align-items-center justify-content-between mb-2">
            <h6 class="fw-bold text-dark mb-0"><i class="fas fa-database text-primary me-2"></i>Run Migrations</h6>
            <span class="badge bg-primary-subtle text-primary border border-primary-subtle font-monospace">migrate --force</span>
          </div>
          <p class="small text-muted mb-3">Applies any pending database tables, schema alterations, and performance indexes safely.</p>
        </div>
        <div class="d-flex gap-2">
          <button type="button" class="btn btn-sm btn-primary fw-semibold flex-grow-1 js-deploy-btn" onclick="triggerAction('migrate')">
            <i class="fas fa-play me-1"></i> Run Migrations
          </button>
          <button type="button" class="btn btn-sm btn-outline-danger fw-semibold js-deploy-btn" title="Rollback last migration batch" onclick="triggerAction('rollback')">
            <i class="fas fa-undo me-1"></i> Rollback
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- 2. Seed Essential Data -->
  <div class="col-md-6 col-xl-4">
    <div class="card card-success card-outline shadow-sm h-100 mb-0">
      <div class="card-body d-flex flex-column justify-content-between">
        <div>
          <div class="d-flex align-items-center justify-content-between mb-2">
            <h6 class="fw-bold text-dark mb-0"><i class="fas fa-seedling text-success me-2"></i>Seed Essential Data</h6>
            <span class="badge bg-success-subtle text-success border border-success-subtle font-monospace">db:seed</span>
          </div>
          <p class="small text-muted mb-3">Ensures navigation menus, system settings, member roles, and email templates exist safely.</p>
        </div>
        <div class="d-flex gap-2">
          <button type="button" class="btn btn-sm btn-success fw-semibold flex-grow-1 js-deploy-btn" onclick="triggerAction('seed')">
            <i class="fas fa-play me-1"></i> Run All Seeders
          </button>
          <button type="button" class="btn btn-sm btn-outline-secondary fw-semibold js-deploy-btn" onclick="triggerAction('seed', {seeder: 'NavigationSeeder'})">
            Nav Only
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- 3. Connect Storage Link -->
  <div class="col-md-6 col-xl-4">
    <div class="card card-info card-outline shadow-sm h-100 mb-0">
      <div class="card-body d-flex flex-column justify-content-between">
        <div>
          <div class="d-flex align-items-center justify-content-between mb-2">
            <h6 class="fw-bold text-dark mb-0"><i class="fas fa-link text-info me-2"></i>Connect Storage Link</h6>
            <span class="badge bg-info-subtle text-info border border-info-subtle font-monospace">storage:link</span>
          </div>
          <p class="small text-muted mb-3">Fixes broken uploaded media by symlinking <code>public/storage</code> to <code>storage/app/public</code>.</p>
        </div>
        <button type="button" class="btn btn-sm btn-info text-white fw-semibold w-100 js-deploy-btn" onclick="triggerAction('storage-link')">
          <i class="fas fa-link me-1"></i> Create Storage Link
        </button>
      </div>
    </div>
  </div>

  <!-- 4. Clear All Application Caches -->
  <div class="col-md-6 col-xl-4">
    <div class="card card-warning card-outline shadow-sm h-100 mb-0">
      <div class="card-body d-flex flex-column justify-content-between">
        <div>
          <div class="d-flex align-items-center justify-content-between mb-2">
            <h6 class="fw-bold text-dark mb-0"><i class="fas fa-broom text-warning me-2"></i>Clear All Caches</h6>
            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle font-monospace">optimize:clear</span>
          </div>
          <p class="small text-muted mb-3">Purges compiled Blade views, configuration cache, route cache, and application cache.</p>
        </div>
        <button type="button" class="btn btn-sm btn-warning fw-semibold w-100 js-deploy-btn" onclick="triggerAction('clear-cache')">
          <i class="fas fa-trash-restore me-1"></i> Clear All Caches
        </button>
      </div>
    </div>
  </div>

  <!-- 5. Cache for Production -->
  <div class="col-md-6 col-xl-4">
    <div class="card card-purple card-outline shadow-sm h-100 mb-0">
      <div class="card-body d-flex flex-column justify-content-between">
        <div>
          <div class="d-flex align-items-center justify-content-between mb-2">
            <h6 class="fw-bold text-dark mb-0"><i class="fas fa-tachometer-alt text-purple me-2"></i>Cache for Production</h6>
            <span class="badge bg-light text-dark border font-monospace">optimize</span>
          </div>
          <p class="small text-muted mb-3">Pre-caches routes, configuration, events, and Blade views for maximum response speed.</p>
        </div>
        <button type="button" class="btn btn-sm btn-outline-primary fw-semibold w-100 js-deploy-btn" onclick="triggerAction('optimize')">
          <i class="fas fa-bolt me-1"></i> Cache Routes &amp; Config
        </button>
      </div>
    </div>
  </div>

  <!-- 6. System Status Overview -->
  <div class="col-md-6 col-xl-4">
    <div class="card card-secondary card-outline shadow-sm h-100 mb-0">
      <div class="card-body d-flex flex-column justify-content-between">
        <div>
          <div class="d-flex align-items-center justify-content-between mb-2">
            <h6 class="fw-bold text-dark mb-0"><i class="fas fa-info-circle text-secondary me-2"></i>System Status Overview</h6>
            <span class="badge bg-light text-secondary border font-monospace">about</span>
          </div>
          <p class="small text-muted mb-3">Inspects environment mode, cache/session/queue drivers, PHP version, and maintenance state.</p>
        </div>
        <button type="button" class="btn btn-sm btn-outline-secondary fw-semibold w-100 js-deploy-btn" onclick="triggerCustom('about')">
          <i class="fas fa-search me-1"></i> Show App Status
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Row 4: Custom Artisan Command Runner -->
<div class="card card-primary card-outline shadow-sm mb-4">
  <div class="card-header bg-white py-3">
    <h5 class="card-title fw-bold mb-0 text-dark">
      <i class="fas fa-keyboard text-primary me-2"></i>Custom Artisan Command Runner
    </h5>
  </div>
  <div class="card-body">
    <form id="customForm" onsubmit="event.preventDefault(); triggerCustom(document.getElementById('customCmdInput').value);">
      <div class="input-group">
        <span class="input-group-text bg-dark text-info font-monospace fw-bold">php artisan</span>
        <input type="text" id="customCmdInput" class="form-control font-monospace" placeholder="e.g. migrate:status, route:list, view:clear, cache:clear" autocomplete="off">
        <button type="submit" class="btn btn-primary fw-semibold px-4 js-deploy-btn" id="btnCustomRun">
          <i class="fas fa-play me-1"></i> Run Command
        </button>
      </div>
    </form>

    <div class="d-flex flex-wrap align-items-center gap-2 mt-3">
      <span class="small text-muted fw-semibold">Quick presets:</span>
      @foreach(['migrate:status', 'route:list', 'view:clear', 'config:clear', 'cache:clear', 'about'] as $preset)
        <button type="button" class="btn btn-xs btn-light border font-monospace py-1 px-2 js-deploy-btn" style="font-size: 12px;" onclick="fillAndRun('{{ $preset }}')">
          {{ $preset }}
        </button>
      @endforeach
    </div>
  </div>
</div>

<!-- Row 5: Live Terminal Console Output -->
<div class="card border-0 shadow-sm overflow-hidden mb-3" style="background: #090d16;">
  <div class="card-header py-2 px-3 d-flex justify-content-between align-items-center" style="background: #1e293b; border-bottom: 1px solid #334155;">
    <div class="d-flex align-items-center gap-2">
      <span class="rounded-circle d-inline-block" style="width: 10px; height: 10px; background: #ef4444;"></span>
      <span class="rounded-circle d-inline-block" style="width: 10px; height: 10px; background: #f59e0b;"></span>
      <span class="rounded-circle d-inline-block" style="width: 10px; height: 10px; background: #10b981;"></span>
      <span class="text-light small fw-semibold ms-2 font-monospace">Deployment Console Output</span>
    </div>
    <div class="d-flex gap-2">
      <button type="button" class="btn btn-sm btn-outline-light py-0 px-2" style="font-size: 12px;" onclick="copyTerminalOutput()">
        <i class="fas fa-copy me-1"></i> Copy
      </button>
      <button type="button" class="btn btn-sm btn-outline-light py-0 px-2" style="font-size: 12px;" onclick="clearTerminal()">
        <i class="fas fa-eraser me-1"></i> Clear
      </button>
    </div>
  </div>
  <div class="card-body p-3 font-monospace" id="terminalOutput" style="color: #38bdf8; font-size: 13px; line-height: 1.6; min-height: 220px; max-height: 460px; overflow-y: auto; white-space: pre-wrap; word-break: break-word;">@if(!empty($lastResult))
=== Last Execution Result ({{ $lastResult['executed_at'] ?? 'Just now' }}) ===
@if(isset($lastResult['steps']))
@foreach($lastResult['steps'] as $s)
[{{ strtoupper($s['status']) }}] {{ $s['name'] }}
{{ $s['output'] }}

@endforeach
@endif
@else
[READY] IASSW Deployment Runner is ready.
Click "Run All Commands Now" or select any operation above to execute on the server.
@endif</div>
</div>

<script>
const deployCsrfToken = '{{ csrf_token() }}';
const deployTerminal = document.getElementById('terminalOutput');

function logTerminal(message) {
  const timestamp = new Date().toLocaleTimeString();
  deployTerminal.innerText += `\n[${timestamp}] ${message}\n`;
  deployTerminal.scrollTop = deployTerminal.scrollHeight;
}

function clearTerminal() {
  deployTerminal.innerText = '[CONSOLE CLEARED]\n';
}

function copyTerminalOutput() {
  navigator.clipboard.writeText(deployTerminal.innerText).then(() => {
    logTerminal('Console output copied to clipboard.');
  });
}

function fillAndRun(cmd) {
  document.getElementById('customCmdInput').value = cmd;
  triggerCustom(cmd);
}

function setDeployButtonsLoading(isLoading) {
  document.querySelectorAll('.js-deploy-btn').forEach(btn => {
    btn.disabled = isLoading;
  });

  const runAllText = document.getElementById('btnRunAllText');
  if (runAllText) {
    runAllText.innerHTML = isLoading
      ? '<span class="spinner-border spinner-border-sm me-2" role="status"></span>Running Pipeline, please wait...'
      : '<i class="fas fa-rocket me-2"></i>Run All Commands Now';
  }
}

async function triggerAction(actionName, extraParams = {}) {
  if (actionName === 'rollback' && !await IasswDialogs.confirm('Rollback the last migration step?')) return;
  setDeployButtonsLoading(true);
  logTerminal(`>>> Starting action: [${actionName}]...`);

  try {
    const response = await fetch("{{ route('deploy.runner.execute') }}", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        "Accept": "application/json",
        "X-CSRF-TOKEN": deployCsrfToken
      },
      body: JSON.stringify({ action: actionName, ...extraParams })
    });

    const data = await response.json();

    if (data.steps && Array.isArray(data.steps)) {
      data.steps.forEach(step => {
        const mark = step.status === 'success' ? '✓' : (step.status === 'warning' ? '⚠' : '✗');
        deployTerminal.innerText += `\n=== ${mark} [${step.status.toUpperCase()}] ${step.name} ===\n${step.output}\n`;
      });
    } else if (data.output) {
      deployTerminal.innerText += `\n${data.output}\n`;
    } else if (data.error) {
      deployTerminal.innerText += `\n[ERROR] ${data.error}\n`;
    }

    if (data.duration) {
      deployTerminal.innerText += `\n>>> Total execution time: ${data.duration}s. Status: ${data.success ? 'SUCCESS' : 'COMPLETED WITH WARNINGS'}\n`;
    }

    deployTerminal.scrollTop = deployTerminal.scrollHeight;
  } catch (err) {
    deployTerminal.innerText += `\n[ERROR] Request failed: ${err.message}\n`;
  } finally {
    setDeployButtonsLoading(false);
  }
}

async function triggerCustom(command) {
  if (!command || !command.trim()) return;
  await triggerAction('custom', { command: command.trim() });
}
</script>
