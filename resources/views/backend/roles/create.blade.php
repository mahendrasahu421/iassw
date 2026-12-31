@extends('backend.layouts.master')
@section('title', 'Create User & Assign Permissions')

@section('content')
<!-- Page Breadcrumb & Header -->
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
  <div>
    <nav aria-label="breadcrumb" class="mb-1">
      <ol class="breadcrumb mb-0 small">
        <li class="breadcrumb-item"><a href="{{ url('/admin') }}" class="text-decoration-none text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.roles.index') }}" class="text-decoration-none text-muted">Roles &amp; Permissions</a></li>
        <li class="breadcrumb-item active text-primary fw-semibold" aria-current="page">Create New User</li>
      </ol>
    </nav>
    <h3 class="mb-0 fw-bold d-flex align-items-center gap-2">
      <span class="badge bg-warning text-dark p-2 rounded-3 shadow-sm"><i class="fas fa-user-plus"></i></span>
      <span>Create Staff User &amp; Assign Permissions</span>
    </h3>
    <p class="text-muted small mb-0 mt-1">
      Create a new staff or editor account, choose their role, and customize exact Menu &amp; Submenu access.
    </p>
  </div>

  <div class="d-flex align-items-center gap-2">
    <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2 shadow-sm">
      <i class="fas fa-arrow-left"></i>
      <span>Back to Staff List</span>
    </a>
  </div>
</div>

<!-- Form -->
<form action="{{ route('admin.roles.store') }}" method="POST">
  @csrf

  <!-- 1. Basic Account Credentials Card -->
  <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px; border-left: 5px solid #3b82f6 !important;">
    <div class="card-header bg-white py-3 border-bottom">
      <h5 class="mb-0 fw-bold text-dark d-flex align-items-center gap-2">
        <i class="fas fa-user-circle text-primary"></i>
        <span>1. Basic Account Credentials</span>
      </h5>
    </div>
    <div class="card-body p-4">
      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label fw-bold text-secondary small">Full Name <span class="text-danger">*</span></label>
          <input type="text" name="name" class="form-control form-control-lg @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="e.g. John Doe" required>
          @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="col-md-4">
          <label class="form-label fw-bold text-secondary small">Email Address <span class="text-danger">*</span></label>
          <input type="email" name="email" class="form-control form-control-lg @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="staff@iassw.org" required>
          @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="col-md-4">
          <label class="form-label fw-bold text-secondary small">Password <span class="text-danger">*</span></label>
          <input type="password" name="password" class="form-control form-control-lg @error('password') is-invalid @enderror" placeholder="Min. 6 characters" required>
          @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="col-md-4">
          <label class="form-label fw-bold text-secondary small">System Role <span class="text-danger">*</span></label>
          <select name="role" id="roleSelect" class="form-select form-select-lg @error('role') is-invalid @enderror" required>
            @foreach($roles as $slug => $label)
              <option value="{{ $slug }}" {{ old('role', 'editor') === $slug ? 'selected' : '' }}>{{ $label }} ({{ $slug }})</option>
            @endforeach
          </select>
          @error('role')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="col-md-8 d-flex align-items-center">
          <div class="p-3 rounded bg-light border w-100">
            <span class="fw-semibold text-dark small"><i class="fas fa-info-circle text-info me-1"></i> Tip:</span>
            <span class="text-muted small">Aap niche se har menu aur submenu ko alag-alag on/off kar sakte hain. Jo checked hoga, sidebar mein sirf wahi dikhega.</span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- 2. Granular 5-Action Capabilities -->
  <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px; border-left: 5px solid #10b981 !important;">
    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
      <div>
        <h5 class="mb-0 fw-bold text-dark d-flex align-items-center gap-2">
          <i class="fas fa-bolt text-success"></i>
          <span>2. Action Capabilities (5 Core Rights)</span>
        </h5>
        <span class="text-muted small">Choose what actions this user can perform across permitted modules.</span>
      </div>
      <div>
        <button type="button" class="btn btn-sm btn-outline-success" id="btnToggleAllActions">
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
            $defaultChecked = in_array($actKey, ['can_view', 'can_create', 'can_edit']);
          @endphp
          <div class="col-md-6 col-lg-4">
            <label class="d-flex align-items-start gap-3 p-3 rounded border h-100 action-checkbox-card {{ $defaultChecked ? 'bg-light border-primary' : 'bg-white' }}" style="cursor: pointer; transition: all 0.2s ease;">
              <input type="checkbox" name="permissions[]" value="{{ $actKey }}" class="form-check-input mt-1 fs-5 action-perm-checkbox" {{ $defaultChecked ? 'checked' : '' }}>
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

  <!-- 3. Menu and Submenu Permissions Matrix -->
  <div class="mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
      <div>
        <h4 class="mb-0 fw-bold text-dark d-flex align-items-center gap-2">
          <i class="fas fa-sitemap text-warning"></i>
          <span>3. Menu &amp; Submenu Permissions Matrix</span>
        </h4>
        <span class="text-muted small">Select each Menu and individual Submenus that should be visible in the sidebar.</span>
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
                <button type="button" class="btn btn-sm btn-outline-warning text-dark btn-toggle-group" data-group="{{ $groupKey }}" title="Toggle all submenus in this group">
                  <i class="fas fa-check-double me-1"></i> Toggle All
                </button>
              </div>
            </div>

            <!-- Submenus List -->
            <div class="card-body p-3">
              <div class="list-group list-group-flush">
                @foreach($group['submenus'] as $subKey => $subData)
                  @php
                    $isSubChecked = in_array($groupKey, ['dashboard', 'posts', 'members']);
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
          <i class="fas fa-user-plus"></i>
          <span>Create User &amp; Assign Permissions</span>
        </button>
        <a href="{{ route('admin.roles.index') }}" class="btn btn-light px-4 py-2 border">Cancel</a>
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
