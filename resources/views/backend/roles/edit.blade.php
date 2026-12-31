@extends('backend.layouts.master')
@section('title', 'Manage Permissions - ' . $user->name)

@section('content')
<!-- Page Breadcrumb & Header -->
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
  <div>
    <nav aria-label="breadcrumb" class="mb-1">
      <ol class="breadcrumb mb-0 small">
        <li class="breadcrumb-item"><a href="{{ url('/admin') }}" class="text-decoration-none text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.roles.index') }}" class="text-decoration-none text-muted">Roles &amp; Permissions</a></li>
        <li class="breadcrumb-item active text-primary fw-semibold" aria-current="page">{{ $user->name }}</li>
      </ol>
    </nav>
    <h3 class="mb-0 fw-bold d-flex align-items-center gap-2">
      <span class="badge bg-warning text-dark p-2 rounded-3 shadow-sm"><i class="fas fa-user-shield"></i></span>
      <span>Manage Permissions &amp; Menu Access</span>
    </h3>
    <p class="text-muted small mb-0 mt-1">
      Configure exact Menu visibility, Submenu access, and Granular Action capabilities for <strong>{{ $user->name }}</strong>.
    </p>
  </div>

  <div class="d-flex align-items-center gap-2">
    <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2 shadow-sm">
      <i class="fas fa-arrow-left"></i>
      <span>Back to Staff List</span>
    </a>
  </div>
</div>

<!-- User Profile Card -->
<div class="card border-0 shadow-sm mb-4" style="border-radius: 12px; background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); color: #f8fafc;">
  <div class="card-body p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div class="d-flex align-items-center gap-3">
      <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold shadow-sm" style="width: 54px; height: 54px; background: #3b82f6; font-size: 22px;">
        {{ strtoupper(substr($user->name, 0, 1)) }}
      </div>
      <div>
        <h4 class="mb-1 fw-bold text-white">{{ $user->name }}</h4>
        <div class="d-flex flex-wrap align-items-center gap-2 small" style="color: #cbd5e1;">
          <span><i class="fas fa-envelope me-1 text-info"></i> {{ $user->email }}</span>
          <span>&bull;</span>
          <span><i class="fas fa-id-badge me-1 text-warning"></i> User #{{ $user->id }}</span>
          <span>&bull;</span>
          <span><i class="fas fa-calendar-alt me-1 text-success"></i> Registered: {{ $user->created_at ? $user->created_at->format('d/m/y') : 'N/A' }}</span>
        </div>
      </div>
    </div>

    <div class="d-flex align-items-center gap-2">
      @if($user->role === 'superadmin')
        <span class="badge bg-warning text-dark px-3 py-2 fw-bold fs-6 shadow-sm"><i class="fas fa-crown me-1"></i> Super Admin</span>
      @elseif($user->role === 'admin')
        <span class="badge bg-primary px-3 py-2 fw-semibold fs-6 shadow-sm"><i class="fas fa-shield-alt me-1"></i> Admin</span>
      @elseif($user->role === 'editor')
        <span class="badge bg-info text-dark px-3 py-2 fw-semibold fs-6 shadow-sm"><i class="fas fa-pen-nib me-1"></i> Editor</span>
      @elseif($user->role === 'client')
        <span class="badge bg-secondary px-3 py-2 fw-semibold fs-6 shadow-sm"><i class="fas fa-eye me-1"></i> Client</span>
      @else
        <span class="badge bg-light text-dark px-3 py-2 fw-semibold fs-6 shadow-sm">{{ $user->role_label }}</span>
      @endif

      @if($isCustom)
        <span class="badge bg-danger px-3 py-2 shadow-sm"><i class="fas fa-sliders-h me-1"></i> Custom Permissions Active</span>
      @else
        <span class="badge bg-success px-3 py-2 shadow-sm"><i class="fas fa-check-circle me-1"></i> Using Role Defaults</span>
      @endif
    </div>
  </div>
</div>

<!-- Form -->
<form action="{{ route('admin.roles.update', $user) }}" method="POST">
  @csrf
  @method('PATCH')

  <!-- Role Selection & Quick Tools Card -->
  <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
    <div class="card-header bg-white py-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
      <div class="fw-bold text-dark fs-5">
        <i class="fas fa-id-card text-primary me-2"></i> Account Role &amp; Preset
      </div>
      <div class="d-flex gap-2">
        <button type="button" class="btn btn-sm btn-outline-primary" id="btnSelectAllMenus">
          <i class="fas fa-check-double me-1"></i> Select All Menus &amp; Submenus
        </button>
        <button type="button" class="btn btn-sm btn-outline-secondary" id="btnDeselectAllMenus">
          <i class="fas fa-times me-1"></i> Deselect All
        </button>
      </div>
    </div>
    <div class="card-body p-4">
      <div class="row align-items-center">
        <div class="col-md-5 mb-3 mb-md-0">
          <label class="form-label fw-bold text-secondary small">System Role</label>
          <select name="role" class="form-select form-select-lg" {{ $user->role === 'superadmin' ? 'disabled' : '' }}>
            @foreach($roles as $slug => $label)
              <option value="{{ $slug }}" {{ $user->role === $slug ? 'selected' : '' }}>{{ $label }} ({{ $slug }})</option>
            @endforeach
          </select>
          @if($user->role === 'superadmin')
            <input type="hidden" name="role" value="superadmin">
            <span class="text-muted small mt-1 d-block"><i class="fas fa-info-circle me-1"></i> Superadmin role cannot be changed here for safety.</span>
          @else
            <span class="text-muted small mt-1 d-block">Selecting a role sets default baseline permissions.</span>
          @endif
        </div>

        <div class="col-md-7">
          <div class="p-3 rounded bg-light border">
            <div class="fw-bold text-dark small mb-1"><i class="fas fa-lightbulb text-warning me-1"></i> Permission Override Rule:</div>
            <p class="small text-muted mb-0">
              Jo bhi <strong>Menus</strong> aur <strong>Submenus</strong> aap yahan check karenge, sidebar mein iss user ko <strong>sirf wahi menus</strong> dikhenge. Baaki saare menus aur submenus completely hide ho jayenge.
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- 1. Granular 5-Action Capabilities -->
  <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px; border-left: 5px solid #3b82f6 !important;">
    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
      <div>
        <h5 class="mb-0 fw-bold text-dark d-flex align-items-center gap-2">
          <i class="fas fa-bolt text-primary"></i>
          <span>1. Granular Action Capabilities (5 Core Rights)</span>
        </h5>
        <span class="text-muted small">Control what operational actions this user can perform across permitted modules.</span>
      </div>
      <div>
        <button type="button" class="btn btn-sm btn-outline-primary" id="btnToggleAllActions">
          <i class="fas fa-check-square me-1"></i> Toggle All Actions
        </button>
      </div>
    </div>
    <div class="card-body p-4">
      <div class="row g-3">
        @php
          $actionIcons = [
            'can_view'   => ['icon' => 'fa-eye', 'badge' => 'bg-secondary', 'title' => 'View & Read Records', 'sub' => 'Open lists, details, and reports'],
            'can_create' => ['icon' => 'fa-plus-circle', 'badge' => 'bg-success', 'title' => 'Create & Add New (+)', 'sub' => 'Add new posts, members, pages, leaders'],
            'can_edit'   => ['icon' => 'fa-pen-to-square', 'badge' => 'bg-primary', 'title' => 'Edit & Modify Records', 'sub' => 'Update content, details & statuses'],
            'can_delete' => ['icon' => 'fa-trash-can', 'badge' => 'bg-danger', 'title' => 'Delete & Remove Records', 'sub' => 'Trash or remove entries from database'],
            'can_export' => ['icon' => 'fa-file-excel', 'badge' => 'bg-info text-dark', 'title' => 'Export CSV / Reports', 'sub' => 'Download spreadsheet data exports'],
          ];
        @endphp

        @foreach($actionPermissions as $actKey => $actLabel)
          @php
            $info = $actionIcons[$actKey] ?? ['icon' => 'fa-check', 'badge' => 'bg-secondary', 'title' => $actLabel, 'sub' => ''];
            $isChecked = in_array('*', $userPerms) || in_array($actKey, $userPerms);
          @endphp
          <div class="col-md-6 col-lg-4">
            <label class="d-flex align-items-start gap-3 p-3 rounded border h-100 action-checkbox-card {{ $isChecked ? 'bg-light border-primary' : 'bg-white' }}" style="cursor: pointer; transition: all 0.2s ease;">
              <input type="checkbox" name="permissions[]" value="{{ $actKey }}" class="form-check-input mt-1 fs-5 action-perm-checkbox" {{ $isChecked ? 'checked' : '' }}>
              <div>
                <div class="fw-bold text-dark d-flex align-items-center gap-2">
                  <i class="fas {{ $info['icon'] }}"></i>
                  <span>{{ $info['title'] }}</span>
                </div>
                <div class="text-muted small mt-1">{{ $info['sub'] }}</div>
                <span class="badge {{ $info['badge'] }} mt-2" style="font-size: 11px;">{{ $actKey }}</span>
              </div>
            </label>
          </div>
        @endforeach
      </div>
    </div>
  </div>

  <!-- 2. Menu and Submenu Permissions Matrix -->
  <div class="mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div>
        <h4 class="mb-0 fw-bold text-dark d-flex align-items-center gap-2">
          <i class="fas fa-sitemap text-warning"></i>
          <span>2. Menu &amp; Submenu Permissions Matrix</span>
        </h4>
        <span class="text-muted small">Select each Menu and individual Submenus that should be visible and accessible to this user.</span>
      </div>
    </div>

    <div class="row g-4">
      @foreach($menuTree as $groupKey => $group)
        <div class="col-12 col-lg-6">
          <div class="card border-0 shadow-sm h-100 menu-group-card" style="border-radius: 12px; border-top: 4px solid #f59e0b !important;">
            <!-- Menu Group Header -->
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
              <div class="d-flex align-items-center gap-2">
                <span class="badge bg-warning text-dark p-2 rounded-2 fs-6"><i class="{{ $group['icon'] }}"></i></span>
                <div>
                  <h6 class="mb-0 fw-bold text-dark">{{ $group['label'] }}</h6>
                  <span class="text-muted" style="font-size: 11px;">Parent Key: <code>{{ $group['key'] }}</code></span>
                </div>
              </div>
              <div>
                <button type="button" class="btn btn-sm btn-outline-warning text-dark btn-toggle-group" data-group="{{ $groupKey }}" title="Select/Deselect all submenus in this group">
                  <i class="fas fa-check-double me-1"></i> Toggle All
                </button>
              </div>
            </div>

            <!-- Submenus List -->
            <div class="card-body p-3">
              <div class="list-group list-group-flush">
                @foreach($group['submenus'] as $subKey => $subData)
                  @php
                    $isSubChecked = in_array('*', $userPerms) 
                      || in_array($subKey, $userPerms) 
                      || in_array($group['key'], $userPerms)
                      || ($subKey === 'menu_users' && in_array('manage_users', $userPerms))
                      || ($subKey === 'menu_roles' && in_array('manage_roles', $userPerms))
                      || ($subKey === 'menu_settings' && in_array('manage_settings', $userPerms))
                      || ($subKey === 'menu_deploy_runner' && in_array('deploy_runner', $userPerms))
                      || ($subKey === 'menu_dashboard' && in_array('manage_dashboard', $userPerms));
                  @endphp
                  <label class="list-group-item d-flex align-items-start gap-3 py-2 px-3 rounded mb-2 border submenu-item-card {{ $isSubChecked ? 'bg-light border-primary' : 'bg-white' }}" style="cursor: pointer; transition: all 0.15s ease;">
                    <input type="checkbox" name="permissions[]" value="{{ $subKey }}" class="form-check-input mt-1 fs-5 menu-perm-checkbox group-{{ $groupKey }}" {{ $isSubChecked ? 'checked' : '' }}>
                    <div class="flex-grow-1">
                      <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-semibold text-dark">{{ $subData['label'] }}</span>
                        <span class="badge bg-light text-secondary border font-monospace" style="font-size: 11px;">{{ $subData['route'] }}</span>
                      </div>
                      <div class="text-muted small mt-1" style="font-size: 12px;">{{ $subData['desc'] }}</div>
                      <div class="mt-1">
                        <code style="font-size: 10px; color: #64748b;">{{ $subKey }}</code>
                      </div>
                    </div>
                  </label>
                @endforeach
              </div>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>

  <!-- Action Bar -->
  <div class="card border-0 shadow-lg sticky-bottom py-3 px-4 mb-4" style="border-radius: 12px; background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(8px); border-top: 2px solid #e2e8f0 !important;">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
      <div class="d-flex align-items-center gap-2">
        <button type="submit" class="btn btn-warning text-dark fw-bold px-4 py-2 shadow-sm d-inline-flex align-items-center gap-2">
          <i class="fas fa-save"></i>
          <span>Save Permissions &amp; Menu Access</span>
        </button>
        <a href="{{ route('admin.roles.index') }}" class="btn btn-light px-4 py-2 border">Cancel</a>
      </div>

      <div>
        <button type="submit" name="reset_defaults" value="1" class="btn btn-outline-danger btn-sm d-inline-flex align-items-center gap-2" data-confirm="Clear custom permissions and revert {{ $user->name }} to role defaults?">
          <i class="fas fa-rotate-left"></i>
          <span>Reset to {{ $user->role_label }} Defaults</span>
        </button>
      </div>
    </div>
  </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function () {
  // Select All Menus
  document.getElementById('btnSelectAllMenus').addEventListener('click', function () {
    document.querySelectorAll('.menu-perm-checkbox').forEach(function (cb) {
      cb.checked = true;
      cb.closest('.submenu-item-card').classList.add('bg-light', 'border-primary');
    });
  });

  // Deselect All Menus
  document.getElementById('btnDeselectAllMenus').addEventListener('click', function () {
    document.querySelectorAll('.menu-perm-checkbox').forEach(function (cb) {
      cb.checked = false;
      cb.closest('.submenu-item-card').classList.remove('bg-light', 'border-primary');
    });
  });

  // Toggle All Actions
  document.getElementById('btnToggleAllActions').addEventListener('click', function () {
    const actionCbs = document.querySelectorAll('.action-perm-checkbox');
    const allChecked = Array.from(actionCbs).every(cb => cb.checked);
    actionCbs.forEach(function (cb) {
      cb.checked = !allChecked;
      if (cb.checked) {
        cb.closest('.action-checkbox-card').classList.add('bg-light', 'border-primary');
      } else {
        cb.closest('.action-checkbox-card').classList.remove('bg-light', 'border-primary');
      }
    });
  });

  // Toggle Group Submenus
  document.querySelectorAll('.btn-toggle-group').forEach(function (btn) {
    btn.addEventListener('click', function () {
      const group = this.getAttribute('data-group');
      const cbs = document.querySelectorAll('.group-' + group);
      const allChecked = Array.from(cbs).every(cb => cb.checked);
      cbs.forEach(function (cb) {
        cb.checked = !allChecked;
        if (cb.checked) {
          cb.closest('.submenu-item-card').classList.add('bg-light', 'border-primary');
        } else {
          cb.closest('.submenu-item-card').classList.remove('bg-light', 'border-primary');
        }
      });
    });
  });

  // Visual highlight for checkboxes on click
  document.querySelectorAll('.menu-perm-checkbox, .action-perm-checkbox').forEach(function (cb) {
    cb.addEventListener('change', function () {
      const card = this.closest('.submenu-item-card, .action-checkbox-card');
      if (card) {
        if (this.checked) {
          card.classList.add('bg-light', 'border-primary');
        } else {
          card.classList.remove('bg-light', 'border-primary');
        }
      }
    });
  });
});
</script>
@endsection
