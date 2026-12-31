@extends('backend.layouts.master')
@section('title', 'Users & Roles Management')

@section('content')
<!-- Page Header -->
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
  <div>
    <nav aria-label="breadcrumb" class="mb-1">
      <ol class="breadcrumb mb-0 small">
        <li class="breadcrumb-item"><a href="{{ url('/admin') }}" class="text-decoration-none text-muted">Dashboard</a></li>
        <li class="breadcrumb-item active text-primary fw-semibold" aria-current="page">Users &amp; Roles</li>
      </ol>
    </nav>
    <h3 class="mb-0 fw-bold d-flex align-items-center gap-2">
      <span class="stat-icon stat-icon--blue mb-0" style="width: 38px; height: 38px; font-size: 16px;"><i class="fa fa-user-shield"></i></span>
      <span>Users &amp; Role Management</span>
    </h3>
    <p class="text-muted small mb-0 mt-1">Assign roles (Superadmin, Admin, Editor, Member, User) to govern frontend and backend access permissions.</p>
  </div>

  <div class="d-flex align-items-center gap-2">
    @if(auth()->user()->isSuperAdmin() || auth()->user()->hasPermission('manage_roles'))
      <a href="{{ route('admin.roles.index') }}" class="btn btn-warning text-dark fw-bold d-inline-flex align-items-center gap-2 shadow-sm">
        <i class="fas fa-shield-alt"></i>
        <span>Roles &amp; Permissions Master</span>
      </a>
    @endif
    <button type="button" class="btn btn-primary d-inline-flex align-items-center gap-2 shadow-sm px-3" data-bs-toggle="modal" data-bs-target="#addUserModal">
      <i class="fa fa-user-plus"></i>
      <span>Add New User</span>
    </button>
  </div>
</div>

<!-- Role Stats Cards -->
<div class="row g-3 mb-4">
  <div class="col-6 col-md-2">
    <div class="card p-3 border-0 shadow-sm" style="border-radius: 12px; border-left: 4px solid #b91c1c !important;">
      <div class="text-muted small fw-semibold">Super Admins</div>
      <div class="fs-4 fw-bold text-dark mt-1">{{ $stats['superadmins'] }}</div>
    </div>
  </div>
  <div class="col-6 col-md-2">
    <div class="card p-3 border-0 shadow-sm" style="border-radius: 12px; border-left: 4px solid #b45309 !important;">
      <div class="text-muted small fw-semibold">Admins</div>
      <div class="fs-4 fw-bold text-dark mt-1">{{ $stats['admins'] }}</div>
    </div>
  </div>
  <div class="col-6 col-md-2">
    <div class="card p-3 border-0 shadow-sm" style="border-radius: 12px; border-left: 4px solid #4338ca !important;">
      <div class="text-muted small fw-semibold">Editors</div>
      <div class="fs-4 fw-bold text-dark mt-1">{{ $stats['editors'] }}</div>
    </div>
  </div>
  <div class="col-6 col-md-2">
    <div class="card p-3 border-0 shadow-sm" style="border-radius: 12px; border-left: 4px solid #0284c7 !important;">
      <div class="text-muted small fw-semibold">Clients / Viewers</div>
      <div class="fs-4 fw-bold text-dark mt-1">{{ $stats['clients'] ?? 0 }}</div>
    </div>
  </div>
  <div class="col-6 col-md-2">
    <div class="card p-3 border-0 shadow-sm" style="border-radius: 12px; border-left: 4px solid #15803d !important;">
      <div class="text-muted small fw-semibold">Members</div>
      <div class="fs-4 fw-bold text-dark mt-1">{{ $stats['members'] }}</div>
    </div>
  </div>
  <div class="col-6 col-md-2">
    <div class="card p-3 border-0 shadow-sm" style="border-radius: 12px; border-left: 4px solid #64748b !important;">
      <div class="text-muted small fw-semibold">Normal Users</div>
      <div class="fs-4 fw-bold text-dark mt-1">{{ $stats['users'] }}</div>
    </div>
  </div>
</div>

<!-- Role Permissions Matrix (Collapsible) -->
<div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
  <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
    <span class="fw-bold text-dark">
      <i class="fas fa-shield-halved text-primary me-2"></i>Role Permissions Matrix &amp; Access Hierarchy
    </span>
    <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#permMatrixCollapse" aria-expanded="false">
      <i class="fas fa-eye me-1"></i> Toggle Matrix
    </button>
  </div>
  <div class="collapse" id="permMatrixCollapse">
    <div class="card-body p-0 table-responsive">
      <table class="table table-sm admin-table align-middle mb-0" style="font-size: 12.5px;">
        <thead class="bg-light">
          <tr>
            <th style="width: 170px;">Role</th>
            <th class="text-center">Dashboard</th>
            <th class="text-center">Posts / News</th>
            <th class="text-center">Categories / Tags</th>
            <th class="text-center">Members Directory</th>
            <th class="text-center">Page CMS</th>
            <th class="text-center">Menus &amp; Pages</th>
            <th class="text-center">Users &amp; Roles</th>
            <th class="text-center">Setting Master</th>
            <th class="text-center">Deploy Runner</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><strong class="text-danger">👑 Super Administrator</strong></td>
            <td class="text-center text-success"><i class="fa fa-check-circle"></i> Full</td>
            <td class="text-center text-success"><i class="fa fa-check-circle"></i> Full</td>
            <td class="text-center text-success"><i class="fa fa-check-circle"></i> Full</td>
            <td class="text-center text-success"><i class="fa fa-check-circle"></i> Full</td>
            <td class="text-center text-success"><i class="fa fa-check-circle"></i> Full</td>
            <td class="text-center text-success"><i class="fa fa-check-circle"></i> Full</td>
            <td class="text-center text-success"><i class="fa fa-check-circle"></i> Full</td>
            <td class="text-center text-success"><i class="fa fa-check-circle"></i> Full</td>
            <td class="text-center text-success"><i class="fa fa-check-circle"></i> Full</td>
          </tr>
          <tr>
            <td><strong class="text-warning">🛡️ Administrator</strong></td>
            <td class="text-center text-success"><i class="fa fa-check-circle"></i> Yes</td>
            <td class="text-center text-success"><i class="fa fa-check-circle"></i> Yes</td>
            <td class="text-center text-success"><i class="fa fa-check-circle"></i> Yes</td>
            <td class="text-center text-success"><i class="fa fa-check-circle"></i> Yes</td>
            <td class="text-center text-success"><i class="fa fa-check-circle"></i> Yes</td>
            <td class="text-center text-success"><i class="fa fa-check-circle"></i> Yes</td>
            <td class="text-center text-success"><i class="fa fa-check-circle"></i> Yes</td>
            <td class="text-center text-muted"><i class="fa fa-times-circle"></i> No</td>
            <td class="text-center text-muted"><i class="fa fa-times-circle"></i> No</td>
          </tr>
          <tr>
            <td><strong class="text-primary">✏️ Editor</strong></td>
            <td class="text-center text-success"><i class="fa fa-check-circle"></i> Yes</td>
            <td class="text-center text-success"><i class="fa fa-check-circle"></i> Yes</td>
            <td class="text-center text-success"><i class="fa fa-check-circle"></i> Yes</td>
            <td class="text-center text-muted"><i class="fa fa-times-circle"></i> No</td>
            <td class="text-center text-success"><i class="fa fa-check-circle"></i> Yes</td>
            <td class="text-center text-muted"><i class="fa fa-times-circle"></i> No</td>
            <td class="text-center text-muted"><i class="fa fa-times-circle"></i> No</td>
            <td class="text-center text-muted"><i class="fa fa-times-circle"></i> No</td>
            <td class="text-center text-muted"><i class="fa fa-times-circle"></i> No</td>
          </tr>
          <tr>
            <td><strong class="text-info">👁️ Client (Preview / Read Only)</strong></td>
            <td class="text-center text-success"><i class="fa fa-check-circle"></i> Preview</td>
            <td class="text-center text-success"><i class="fa fa-check-circle"></i> Preview</td>
            <td class="text-center text-muted"><i class="fa fa-times-circle"></i> No</td>
            <td class="text-center text-muted"><i class="fa fa-times-circle"></i> No</td>
            <td class="text-center text-success"><i class="fa fa-check-circle"></i> Preview</td>
            <td class="text-center text-muted"><i class="fa fa-times-circle"></i> No</td>
            <td class="text-center text-muted"><i class="fa fa-times-circle"></i> No</td>
            <td class="text-center text-muted"><i class="fa fa-times-circle"></i> No</td>
            <td class="text-center text-muted"><i class="fa fa-times-circle"></i> No</td>
          </tr>
          <tr>
            <td><strong class="text-success">🎓 Member</strong></td>
            <td colspan="9" class="text-muted text-center py-1">Frontend Member Portal Only (/member/login &bull; Resource Downloads &bull; No Admin Access)</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>

@if(session('success'))
  <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm py-2 px-3 mb-4 d-flex align-items-center gap-2" role="alert" style="background-color: #ecfdf5; color: #065f46; border-left: 4px solid #10b981 !important;">
    <span>✅</span>
    <span>{{ session('success') }}</span>
    <button type="button" class="btn-close ms-auto p-2" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

@if(session('error'))
  <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm py-2 px-3 mb-4 d-flex align-items-center gap-2" role="alert">
    <span>⚠️</span>
    <span>{{ session('error') }}</span>
    <button type="button" class="btn-close ms-auto p-2" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

<!-- Role Filter Tabs -->
<div class="iassw-filter-card">
  <div class="iassw-filter-head">
    <div class="iassw-filter-title">
      <i class="fa fa-sliders text-primary"></i>
      <span>Filter by Role</span>
    </div>
    <button type="button" id="usersFilterResetBtn" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1">
      <i class="fa fa-rotate-left"></i>
      <span>Reset</span>
    </button>
  </div>
  <div class="iassw-filter-body">
    <div class="btn-group btn-group-sm flex-wrap" role="group" id="userRoleFilterGroup">
      <button type="button" class="btn user-role-tab {{ ($roleFilter ?? 'all') === 'all' ? 'btn-primary' : 'btn-outline-secondary' }}" data-role="all">
        All Roles ({{ $stats['total'] }})
      </button>
      @foreach($roles as $k => $lbl)
        <button type="button" class="btn user-role-tab {{ ($roleFilter ?? 'all') === $k ? 'btn-primary' : 'btn-outline-secondary' }}" data-role="{{ $k }}">
          {{ $lbl }}
        </button>
      @endforeach
    </div>
  </div>
</div>

<!-- Server-Side DataTables v2 Card -->
<div class="iassw-dt-card">
  <div class="table-responsive">
    <table id="usersDataTable" class="display stripe hover w-100 iassw-dt">
      <thead>
        <tr>
          <th>#ID</th>
          <th>User Profile</th>
          <th>Current Role</th>
          <th>Role Change Action</th>
          <th>Joined Date</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody></tbody>
      <tfoot>
        <tr>
          <th>#ID</th>
          <th>User Profile</th>
          <th>Current Role</th>
          <th>Role Change Action</th>
          <th>Joined Date</th>
          <th>Actions</th>
        </tr>
      </tfoot>
    </table>
  </div>
</div>

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow" style="border-radius: 14px;">
      <div class="modal-header border-bottom-0 pb-0">
        <h5 class="modal-title fw-bold" id="addUserModalLabel">➕ Add New User</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="POST" action="{{ route('admin.users.store') }}">
        @csrf
        <div class="modal-body py-3">
          <div class="mb-3">
            <label class="form-label fw-semibold small">Full Name <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control" required placeholder="e.g. Dr. Maria Rodriguez">
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold small">Email Address <span class="text-danger">*</span></label>
            <input type="email" name="email" class="form-control" required placeholder="e.g. maria@university.edu">
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold small">System Role <span class="text-danger">*</span></label>
            <select name="role" class="form-select" required>
              @foreach($roles as $key => $lbl)
                <option value="{{ $key }}" {{ $key === 'member' ? 'selected' : '' }}>{{ $lbl }}</option>
              @endforeach
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold small">Temporary Password <span class="text-danger">*</span></label>
            <input type="password" name="password" class="form-control" required minlength="6" placeholder="At least 6 characters">
          </div>
        </div>
        <div class="modal-footer border-top-0 pt-0">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary px-4">Create Account</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  let activeRole = @json($roleFilter ?? 'all');

  const usersTable = new DataTable('#usersDataTable', {
    processing: true,
    serverSide: true,
    pageLength: 10,
    lengthMenu: [10, 25, 50, 100],
    pagingType: 'full_numbers',
    order: [[4, 'desc']],
    language: Object.assign({}, window.iasswDtLanguage, {
      processing: 'Loading users...',
      emptyTable: 'No users found matching your criteria.'
    }),
    ajax: {
      url: "{{ route('admin.users.data') }}",
      type: 'GET',
      data: function (d) {
        d.role = activeRole;
      }
    },
    columns: [
      { data: 'id', name: 'id' },
      { data: 'profile', name: 'name' },
      { data: 'role', name: 'role' },
      { data: 'role_change', name: 'role_change', orderable: false, searchable: false },
      { data: 'created_at', name: 'created_at' },
      { data: 'actions', name: 'actions', orderable: false, searchable: false }
    ]
  });

  function setRoleTab(role) {
    activeRole = role;
    document.querySelectorAll('#userRoleFilterGroup .user-role-tab').forEach(tab => {
      const match = tab.dataset.role === activeRole;
      tab.classList.toggle('btn-primary', match);
      tab.classList.toggle('btn-outline-secondary', !match);
    });
    usersTable.ajax.reload();
  }

  document.querySelectorAll('#userRoleFilterGroup .user-role-tab').forEach(tab => {
    tab.addEventListener('click', function () {
      setRoleTab(this.dataset.role || 'all');
    });
  });

  const resetBtn = document.getElementById('usersFilterResetBtn');
  if (resetBtn) {
    resetBtn.addEventListener('click', function () {
      usersTable.search('');
      setRoleTab('all');
    });
  }
});
</script>
@endpush
