@extends('backend.layouts.master')
@section('title', 'Roles & Permissions Master Management')

@section('content')
<!-- Page Header -->
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
  <div>
    <nav aria-label="breadcrumb" class="mb-1">
      <ol class="breadcrumb mb-0 small">
        <li class="breadcrumb-item"><a href="{{ url('/admin') }}" class="text-decoration-none text-muted">Dashboard</a></li>
        <li class="breadcrumb-item active text-primary fw-semibold" aria-current="page">Roles &amp; Permissions</li>
      </ol>
    </nav>
    <h3 class="mb-0 fw-bold d-flex align-items-center gap-2">
      <span class="badge bg-warning text-dark p-2 rounded-3 shadow-sm"><i class="fas fa-user-shield"></i></span>
      <span>Roles &amp; Permissions Control Center</span>
    </h3>
    <p class="text-muted small mb-0 mt-1">
      Manage individual menu visibility, submenus access, and 5 action capabilities (<strong>View, Create, Edit, Delete, Export</strong>) per user on dedicated pages.
    </p>
  </div>

  <div class="d-flex align-items-center gap-2">
    <a href="{{ route('admin.roles.create') }}" class="btn btn-warning text-dark fw-bold d-inline-flex align-items-center gap-2 shadow-sm">
      <i class="fas fa-user-plus"></i>
      <span>Create User &amp; Assign Permissions</span>
    </a>
    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2 shadow-sm">
      <i class="fas fa-users-cog"></i>
      <span>Users List</span>
    </a>
  </div>
</div>



<!-- Success Alert -->
@if(session('success'))
  <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm py-3 px-4 mb-4 d-flex align-items-center gap-3" role="alert" style="background-color: #ecfdf5; color: #065f46; border-left: 4px solid #10b981 !important; border-radius: 10px;">
    <i class="fa fa-circle-check fs-4 text-success"></i>
    <div class="flex-grow-1">
      <div class="fw-bold">Success</div>
      <div class="small">{{ session('success') }}</div>
    </div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

<!-- Error Alert -->
@if(session('error'))
  <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm py-3 px-4 mb-4 d-flex align-items-center gap-3" role="alert" style="background-color: #fef2f2; color: #991b1b; border-left: 4px solid #ef4444 !important; border-radius: 10px;">
    <i class="fa fa-circle-exclamation fs-4 text-danger"></i>
    <div class="flex-grow-1">
      <div class="fw-bold">Error</div>
      <div class="small">{{ session('error') }}</div>
    </div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

<!-- KPI Summary Cards -->
<div class="row mb-4">
  <div class="col-6 col-md-4 col-lg-2">
    <div class="info-box shadow-sm mb-2">
      <span class="info-box-icon bg-warning text-dark elevation-1"><i class="fas fa-crown"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Super Admins</span>
        <span class="info-box-number text-dark">{{ $stats['superadmins'] }}</span>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-4 col-lg-2">
    <div class="info-box shadow-sm mb-2">
      <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-user-shield"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Admins</span>
        <span class="info-box-number">{{ $stats['admins'] }}</span>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-4 col-lg-2">
    <div class="info-box shadow-sm mb-2">
      <span class="info-box-icon bg-success elevation-1"><i class="fas fa-pen-nib"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Editors</span>
        <span class="info-box-number">{{ $stats['editors'] }}</span>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-4 col-lg-2">
    <div class="info-box shadow-sm mb-2">
      <span class="info-box-icon bg-info elevation-1"><i class="fas fa-eye"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Clients</span>
        <span class="info-box-number">{{ $stats['clients'] }}</span>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-4 col-lg-2">
    <div class="info-box shadow-sm mb-2">
      <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-sliders-h"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Customized</span>
        <span class="info-box-number">{{ $stats['custom'] }}</span>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-4 col-lg-2">
    <div class="info-box shadow-sm mb-2">
      <span class="info-box-icon bg-secondary elevation-1"><i class="fas fa-users"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Total Staff</span>
        <span class="info-box-number">{{ $stats['total'] }}</span>
      </div>
    </div>
  </div>
</div>

<!-- Filter Card -->
<div class="iassw-filter-card">
  <div class="iassw-filter-head">
    <div class="iassw-filter-title">
      <i class="fa fa-sliders text-primary"></i>
      <span>Filter by Role</span>
    </div>
    <button type="button" id="rolesFilterResetBtn" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1">
      <i class="fa fa-rotate-left"></i>
      <span>Reset</span>
    </button>
  </div>
  <div class="iassw-filter-body">
    <div class="row g-3">
      <div class="col-md-5 col-lg-4">
        <label class="iassw-filter-label" for="rolesFilterSelect">Role</label>
        <select id="rolesFilterSelect" class="form-select">
          <option value="all" {{ $roleFilter === 'all' ? 'selected' : '' }}>All Roles ({{ $stats['total'] }})</option>
          @foreach($roles as $key => $label)
            <option value="{{ $key }}" {{ $roleFilter === $key ? 'selected' : '' }}>{{ $label }}</option>
          @endforeach
        </select>
      </div>
    </div>
  </div>
</div>

<!-- Server-Side DataTables v2 Card -->
<div class="iassw-dt-card mb-4">
  <div class="table-responsive">
    <table id="rolesDataTable" class="display stripe hover w-100 iassw-dt">
      <thead>
        <tr>
          <th>Staff Member</th>
          <th>Role</th>
          <th>Permitted Menus &amp; Submenus</th>
          <th>Action Rights (5 Core)</th>
          <th>Mode</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody></tbody>
      <tfoot>
        <tr>
          <th>Staff Member</th>
          <th>Role</th>
          <th>Permitted Menus &amp; Submenus</th>
          <th>Action Rights (5 Core)</th>
          <th>Mode</th>
          <th>Actions</th>
        </tr>
      </tfoot>
    </table>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const roleEl = document.getElementById('rolesFilterSelect');
  const rolesTable = new DataTable('#rolesDataTable', {
    processing: true,
    serverSide: true,
    pageLength: 10,
    lengthMenu: [10, 25, 50, 100],
    pagingType: 'full_numbers',
    order: [[0, 'asc']],
    language: Object.assign({}, window.iasswDtLanguage, {
      processing: 'Loading staff accounts...',
      emptyTable: 'No staff accounts found.'
    }),
    ajax: {
      url: "{{ route('admin.roles.data') }}",
      type: 'GET',
      data: function (d) {
        d.role = roleEl ? roleEl.value : 'all';
      }
    },
    columns: [
      { data: 'staff', name: 'name' },
      { data: 'role', name: 'role' },
      { data: 'menus', name: 'menus', orderable: false, searchable: false },
      { data: 'rights', name: 'rights', orderable: false, searchable: false },
      { data: 'mode', name: 'mode', orderable: false, searchable: false },
      { data: 'actions', name: 'actions', orderable: false, searchable: false }
    ]
  });

  if (roleEl) roleEl.addEventListener('change', () => rolesTable.ajax.reload());
  const resetBtn = document.getElementById('rolesFilterResetBtn');
  if (resetBtn) {
    resetBtn.addEventListener('click', function () {
      if (roleEl) roleEl.value = 'all';
      rolesTable.search('');
      rolesTable.ajax.reload();
    });
  }
});
</script>
@endpush
