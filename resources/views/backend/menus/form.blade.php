@extends('backend.layouts.master')
@section('title', ($menu->exists ? 'Edit Menu: ' . $menu->title : 'Create New Menu Page'))

@section('content')
<div class="mb-4">
  <nav aria-label="breadcrumb" class="mb-1">
    <ol class="breadcrumb mb-0 small">
      <li class="breadcrumb-item"><a href="{{ url('/admin') }}" class="text-decoration-none text-muted">Dashboard</a></li>
      <li class="breadcrumb-item"><a href="{{ route('admin.menus.index') }}" class="text-decoration-none text-muted">Navigation &amp; Pages</a></li>
      <li class="breadcrumb-item active text-primary fw-semibold" aria-current="page">{{ $menu->exists ? 'Edit Item' : 'Create Item' }}</li>
    </ol>
  </nav>
  <div class="d-flex justify-content-between align-items-center">
    <h3 class="mb-0 fw-bold d-flex align-items-center gap-2">
      <span>{{ $menu->exists ? '✏️' : '➕' }}</span>
      <span>{{ $menu->exists ? 'Edit Menu Page: ' . $menu->title : 'Create New Navigation Page' }}</span>
    </h3>
    <a href="{{ route('admin.menus.index') }}" class="btn btn-outline-secondary btn-sm">
      ← Back to List
    </a>
  </div>
</div>

@if(isset($errors) && $errors->any())
  <div class="alert alert-danger border-0 shadow-sm mb-4" role="alert">
    <div class="fw-bold mb-1">Please correct the following errors:</div>
    <ul class="mb-0 ps-3 small">
      @foreach($errors->all() as $err)
        <li>{{ $err }}</li>
      @endforeach
    </ul>
  </div>
@endif

<form method="POST" action="{{ $menu->exists ? route('admin.menus.update', $menu->id) : route('admin.menus.store') }}">
  @csrf
  @if($menu->exists)
    @method('PUT')
  @endif

  <div class="row g-4">
    <!-- Left Column: Core Navigation Settings -->
    <div class="col-lg-8">
      <!-- 1. Menu Info Card -->
      <div class="card p-4 border-0 shadow-sm mb-4" style="border-radius: 12px;">
        <h5 class="fw-bold text-dark mb-3 d-flex align-items-center gap-2">
          <span>📌</span>
          <span>Menu &amp; Routing Details</span>
        </h5>

        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label fw-semibold text-dark">Menu Item Title <span class="text-danger">*</span></label>
            <input type="text" name="title" value="{{ old('title', $menu->title) }}" class="form-control" required placeholder="e.g. Our History, Member Portal">
            <div class="form-text">Displayed on the frontend navbar and dropdowns.</div>
          </div>

          <div class="col-md-6">
            <label class="form-label fw-semibold text-dark">Target URL / Route <span class="text-danger">*</span></label>
            <input type="text" name="url" value="{{ old('url', $menu->url) }}" class="form-control" required placeholder="e.g. /about/history, /members/portal">
            <div class="form-text">Every menu has its own standalone dedicated URL.</div>
          </div>

          <div class="col-md-6">
            <label class="form-label fw-semibold text-dark">Parent Menu (Hierarchy)</label>
            <select name="parent_id" class="form-select">
              <option value="">— None (Top-Level Menu) —</option>
              @foreach($parents as $parent)
                <option value="{{ $parent->id }}" {{ old('parent_id', $menu->parent_id) == $parent->id ? 'selected' : '' }}>
                  {{ $parent->title }} ({{ $parent->location }})
                </option>
              @endforeach
            </select>
            <div class="form-text">Select a parent to make this item a dropdown submenu.</div>
          </div>

          <div class="col-md-3">
            <label class="form-label fw-semibold text-dark">Navigation Location</label>
            <select name="location" class="form-select" required>
              <option value="main" {{ old('location', $menu->location) === 'main' ? 'selected' : '' }}>Main Navbar</option>
              <option value="topbar" {{ old('location', $menu->location) === 'topbar' ? 'selected' : '' }}>Topbar Utility</option>
              <option value="footer" {{ old('location', $menu->location) === 'footer' ? 'selected' : '' }}>Footer</option>
            </select>
          </div>

          <div class="col-md-3">
            <label class="form-label fw-semibold text-dark">Sort Order</label>
            <input type="number" name="sort_order" value="{{ old('sort_order', $menu->sort_order ?? 1) }}" class="form-control" min="0">
            <div class="form-text">Lower numbers appear first.</div>
          </div>
        </div>
      </div>

      <!-- 2. Standalone Page Content Card -->
      <div class="card p-4 border-0 shadow-sm mb-4" style="border-radius: 12px;">
        <h5 class="fw-bold text-dark mb-3 d-flex align-items-center gap-2">
          <span>📄</span>
          <span>Standalone Page Presentation</span>
        </h5>
        <p class="text-muted small">Configure the header banner and editorial content for this page when accessed directly.</p>

        <div class="row g-3">
          <div class="col-md-8">
            <label class="form-label fw-semibold text-dark">Page Hero Headline</label>
            <input type="text" name="page_title" value="{{ old('page_title', $menu->page_title) }}" class="form-control" placeholder="Defaults to Menu Title if empty">
          </div>

          <div class="col-md-4">
            <label class="form-label fw-semibold text-dark">Hero Badge / Tag</label>
            <input type="text" name="hero_badge" value="{{ old('hero_badge', $menu->hero_badge) }}" class="form-control" placeholder="e.g. Working Group, Since 1928">
          </div>

          <div class="col-12">
            <label class="form-label fw-semibold text-dark">Hero Subtitle / Summary</label>
            <textarea name="page_subtitle" rows="2" class="form-control" placeholder="Brief 1-2 sentence description displayed prominently beneath the title">{{ old('page_subtitle', $menu->page_subtitle) }}</textarea>
          </div>

          <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <label class="form-label fw-semibold text-dark mb-0">Custom Page Content (HTML / Text)</label>
              <span class="badge bg-light text-primary border" style="font-size: 11px;">⚡ CK Editor Active</span>
            </div>
            <textarea name="page_content" id="page_content" rows="9" class="form-control ckeditor" data-height="360" placeholder="Optional HTML or rich content. If left empty, our standard structured layout with overview, key areas, and download modules will be rendered automatically.">{{ old('page_content', $menu->page_content) }}</textarea>
            <div class="form-text">Full WYSIWYG rich text and HTML Source editing powered by CK Editor.</div>
          </div>
        </div>
      </div>
    </div>

    <!-- Right Column: Role Permissions & Status -->
    <div class="col-lg-4">
      <!-- Role Permissions Card -->
      <div class="card p-4 border-0 shadow-sm mb-4" style="border-radius: 12px; border-top: 4px solid #058cd9 !important;">
        <h5 class="fw-bold text-dark mb-1 d-flex align-items-center gap-2">
          <span>🛡️</span>
          <span>Role &amp; Permissions</span>
        </h5>
        <p class="text-muted small mb-3">Who is authorized to see this menu item and access this page?</p>

        @php
          $selectedRoles = old('roles', $menu->roles ?? ['public']);
          if (!is_array($selectedRoles)) {
            $selectedRoles = ['public'];
          }
        @endphp

        <!-- Quick Presets -->
        <div class="d-flex flex-wrap gap-1 mb-3">
          <button type="button" class="btn btn-xs btn-outline-primary" style="font-size: 11px;" onclick="selectAllRoles()">All Roles</button>
          <button type="button" class="btn btn-xs btn-outline-success" style="font-size: 11px;" onclick="selectMembersOnly()">Members Only</button>
          <button type="button" class="btn btn-xs btn-outline-info" style="font-size: 11px;" onclick="selectPublicOnly()">Public Only</button>
          <button type="button" class="btn btn-xs btn-outline-dark" style="font-size: 11px;" onclick="selectStaffOnly()">Admins Only</button>
        </div>

        <div class="d-flex flex-column gap-2 p-3 bg-light rounded border">
          <!-- Public Role -->
          <div class="form-check">
            <input class="form-check-input role-checkbox" type="checkbox" name="roles[]" value="public" id="role_public" {{ in_array('public', $selectedRoles) ? 'checked' : '' }}>
            <label class="form-check-label fw-bold text-dark" for="role_public">
              🌐 Public (Guest Visitors)
            </label>
            <div class="text-muted small ms-1" style="font-size: 11px;">Unauthenticated general public visitors.</div>
          </div>

          <hr class="my-1">

          @foreach($roles as $roleKey => $roleLabel)
            @php
              $roleIcon = match($roleKey) {
                'superadmin' => '👑',
                'admin'      => '🛡️',
                'editor'     => '✏️',
                'member'     => '🎓',
                'user'       => '👤',
                default      => '🔹',
              };
            @endphp
            <div class="form-check">
              <input class="form-check-input role-checkbox" type="checkbox" name="roles[]" value="{{ $roleKey }}" id="role_{{ $roleKey }}" {{ in_array($roleKey, $selectedRoles) ? 'checked' : '' }}>
              <label class="form-check-label fw-semibold text-dark" for="role_{{ $roleKey }}">
                {{ $roleIcon }} {{ $roleLabel }}
              </label>
            </div>
          @endforeach
        </div>

        <div class="form-text mt-2 small text-muted">
          💡 If <strong>Public</strong> is checked, anyone can view it. If unchecked, guests are prompted to log in.
        </div>
      </div>

      <!-- Visibility & Actions Card -->
      <div class="card p-4 border-0 shadow-sm" style="border-radius: 12px;">
        <h5 class="fw-bold text-dark mb-3">Publishing Status</h5>

        <div class="form-check form-switch mb-3">
          <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" {{ old('is_active', $menu->is_active ?? true) ? 'checked' : '' }} style="width: 2.2em; height: 1.2em;">
          <label class="form-check-label fw-bold text-dark ms-2" for="is_active">
            Menu Item Active
          </label>
          <div class="text-muted small">Disabled items are hidden from navigation.</div>
        </div>

        <hr class="my-3">

        <div class="d-grid gap-2">
          <button type="submit" class="btn btn-primary shadow-sm py-2 fw-semibold">
            💾 Save Menu Page
          </button>
          @if($menu->exists)
            <a href="{{ url($menu->url) }}" target="_blank" class="btn btn-outline-secondary py-2">
              👁️ View Live Standalone Page
            </a>
          @endif
        </div>
      </div>
    </div>
  </div>
</form>

<script>
  function selectAllRoles() {
    document.querySelectorAll('.role-checkbox').forEach(cb => cb.checked = true);
  }
  function selectMembersOnly() {
    document.querySelectorAll('.role-checkbox').forEach(cb => cb.checked = false);
    document.getElementById('role_member').checked = true;
    document.getElementById('role_admin').checked = true;
    document.getElementById('role_superadmin').checked = true;
  }
  function selectPublicOnly() {
    document.querySelectorAll('.role-checkbox').forEach(cb => cb.checked = false);
    document.getElementById('role_public').checked = true;
  }
  function selectStaffOnly() {
    document.querySelectorAll('.role-checkbox').forEach(cb => cb.checked = false);
    document.getElementById('role_superadmin').checked = true;
    document.getElementById('role_admin').checked = true;
    document.getElementById('role_editor').checked = true;
  }
</script>
@endsection
