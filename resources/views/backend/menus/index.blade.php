@extends('backend.layouts.master')
@section('title', 'Navigation & Page Manager')

@section('content')
<!-- Page Header & Action Bar -->
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
  <div>
    <nav aria-label="breadcrumb" class="mb-1">
      <ol class="breadcrumb mb-0 small">
        <li class="breadcrumb-item"><a href="{{ url('/admin') }}" class="text-decoration-none text-muted">Dashboard</a></li>
        <li class="breadcrumb-item active text-primary fw-semibold" aria-current="page">Navigation &amp; Pages</li>
      </ol>
    </nav>
    <h3 class="mb-0 fw-bold d-flex align-items-center gap-2">
      <span class="stat-icon stat-icon--blue mb-0" style="width: 38px; height: 38px; font-size: 16px;"><i class="fa fa-sitemap"></i></span>
      <span>Navigation &amp; Page Manager</span>
    </h3>
    <p class="text-muted small mb-0 mt-1">Manage header menus, standalone page routes, and dynamic role permissions.</p>
  </div>

  <div class="d-flex align-items-center gap-2">
    <a href="{{ route('admin.menus.create') }}" class="btn btn-primary d-inline-flex align-items-center gap-2 shadow-sm px-3">
      <i class="fa fa-plus-circle"></i>
      <span>Add New Page / Menu</span>
    </a>
  </div>
</div>

<!-- KPI Summary Cards -->
<div class="row g-3 mb-4">
  <div class="col-6 col-md-3">
    <div class="card p-3 border-0 shadow-sm" style="border-radius: 12px; border-left: 4px solid #058cd9 !important;">
      <div class="text-muted small fw-semibold">Total Pages &amp; Menus</div>
      <div class="fs-4 fw-bold text-dark mt-1">{{ $stats['total'] }}</div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="card p-3 border-0 shadow-sm" style="border-radius: 12px; border-left: 4px solid #0c4c81 !important;">
      <div class="text-muted small fw-semibold">Main Navbar Items</div>
      <div class="fs-4 fw-bold text-dark mt-1">{{ $stats['main'] }}</div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="card p-3 border-0 shadow-sm" style="border-radius: 12px; border-left: 4px solid #10b981 !important;">
      <div class="text-muted small fw-semibold">Topbar Utility Links</div>
      <div class="fs-4 fw-bold text-dark mt-1">{{ $stats['topbar'] }}</div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="card p-3 border-0 shadow-sm" style="border-radius: 12px; border-left: 4px solid #f59e0b !important;">
      <div class="text-muted small fw-semibold">Role-Restricted Pages</div>
      <div class="fs-4 fw-bold text-dark mt-1">{{ $stats['restricted'] }}</div>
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

<!-- Location Filter Card -->
<div class="iassw-filter-card">
  <div class="iassw-filter-head">
    <div class="iassw-filter-title">
      <i class="fa fa-sliders text-primary"></i>
      <span>Filter by Menu Location</span>
    </div>
    <button type="button" id="menusFilterResetBtn" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1">
      <i class="fa fa-rotate-left"></i>
      <span>Reset</span>
    </button>
  </div>
  <div class="iassw-filter-body">
    <div class="btn-group btn-group-sm" role="group" id="menuLocationTabs">
      <button type="button" class="btn menu-loc-tab {{ $location === 'all' ? 'btn-primary' : 'btn-outline-secondary' }}" data-location="all">
        All Items ({{ $stats['total'] }})
      </button>
      <button type="button" class="btn menu-loc-tab {{ $location === 'main' ? 'btn-primary' : 'btn-outline-secondary' }}" data-location="main">
        Main Nav ({{ $stats['main'] }})
      </button>
      <button type="button" class="btn menu-loc-tab {{ $location === 'topbar' ? 'btn-primary' : 'btn-outline-secondary' }}" data-location="topbar">
        Topbar ({{ $stats['topbar'] }})
      </button>
    </div>
  </div>
</div>

<!-- Server-Side DataTables v2 Card -->
<div class="iassw-dt-card">
  <div class="table-responsive">
    <table id="menusDataTable" class="display stripe hover w-100 iassw-dt">
      <thead>
        <tr>
          <th>Order</th>
          <th>Menu Title &amp; Page Details</th>
          <th>Location / Hierarchy</th>
          <th>Target URL / Path</th>
          <th>Permitted Roles (Access)</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody></tbody>
      <tfoot>
        <tr>
          <th>Order</th>
          <th>Menu Title &amp; Page Details</th>
          <th>Location / Hierarchy</th>
          <th>Target URL / Path</th>
          <th>Permitted Roles (Access)</th>
          <th>Status</th>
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
  let activeLocation = @json($location ?? 'all');

  const menusTable = new DataTable('#menusDataTable', {
    processing: true,
    serverSide: true,
    pageLength: 10,
    lengthMenu: [10, 25, 50, 100],
    pagingType: 'full_numbers',
    order: [[0, 'asc']],
    language: Object.assign({}, window.iasswDtLanguage, {
      processing: 'Loading navigation items...',
      emptyTable: 'No navigation items found.'
    }),
    ajax: {
      url: "{{ route('admin.menus.data') }}",
      type: 'GET',
      data: function (d) {
        d.location = activeLocation;
      }
    },
    columns: [
      { data: 'order', name: 'sort_order' },
      { data: 'title', name: 'title' },
      { data: 'location', name: 'location' },
      { data: 'url', name: 'url' },
      { data: 'roles', name: 'roles', orderable: false, searchable: false },
      { data: 'status', name: 'is_active' },
      { data: 'actions', name: 'actions', orderable: false, searchable: false }
    ]
  });

  function setLocation(loc) {
    activeLocation = loc;
    document.querySelectorAll('#menuLocationTabs .menu-loc-tab').forEach(btn => {
      const match = btn.dataset.location === activeLocation;
      btn.classList.toggle('btn-primary', match);
      btn.classList.toggle('btn-outline-secondary', !match);
    });
    menusTable.ajax.reload();
  }

  document.querySelectorAll('#menuLocationTabs .menu-loc-tab').forEach(btn => {
    btn.addEventListener('click', function () {
      setLocation(this.dataset.location || 'all');
    });
  });

  const resetBtn = document.getElementById('menusFilterResetBtn');
  if (resetBtn) {
    resetBtn.addEventListener('click', function () {
      menusTable.search('');
      setLocation('all');
    });
  }
});
</script>
@endpush
