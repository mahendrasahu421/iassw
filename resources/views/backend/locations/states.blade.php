@extends('backend.layouts.master')
@section('title', 'States / Provinces Master')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
  <div>
    <nav aria-label="breadcrumb" class="mb-1">
      <ol class="breadcrumb mb-0 small">
        <li class="breadcrumb-item"><a href="{{ url('/admin') }}" class="text-decoration-none text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.countries.index') }}" class="text-decoration-none text-muted">Countries Master</a></li>
        <li class="breadcrumb-item active text-primary fw-semibold" aria-current="page">States Master</li>
      </ol>
    </nav>
    <h3 class="mb-0 fw-bold d-flex align-items-center gap-2">
      <span class="stat-icon mb-0" style="width: 38px; height: 38px; font-size: 16px; background: #e0f2fe; color: #0284c7; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center;"><i class="fa fa-map-marked-alt"></i></span>
      <span>States / Provinces Master</span>
    </h3>
    <p class="text-muted small mb-0 mt-1">Manage all global states and provinces mapped under every country, and drill down directly into cities.</p>
  </div>

  <div class="d-flex flex-wrap align-items-center gap-2">
    <a href="{{ route('admin.countries.index') }}" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2 fw-semibold">
      <i class="fa fa-globe-americas"></i>
      <span>Countries Master</span>
    </a>
    <a href="{{ route('admin.cities.index', $selectedCountryId ? ['country_id' => $selectedCountryId] : []) }}" class="btn btn-outline-info d-inline-flex align-items-center gap-2 fw-semibold">
      <i class="fa fa-city"></i>
      <span>Cities Master</span>
    </a>
    <button type="button" class="btn btn-primary d-inline-flex align-items-center gap-2 fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#addStateModal">
      <i class="fa fa-plus"></i>
      <span>Add State</span>
    </button>
  </div>
</div>

@if(session('success'))
  <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm py-3 px-4 mb-4" role="alert" style="background-color: #ecfdf5; color: #065f46; border-left: 4px solid #10b981 !important; border-radius: 10px;">
    <i class="fa fa-check-circle me-2"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
@endif

@if($errors->any())
  <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4">
    <ul class="mb-0 small">
      @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
@endif

@include('backend.locations.summary-cards', [
  'countriesLabel' => 'Countries Covered',
  'totals' => [
    'states' => $stats['total_states'],
    'countries' => $stats['total_countries'],
    'cities' => $stats['total_cities'],
  ],
])

<!-- Unified Filter Card -->
<div class="iassw-filter-card">
  <div class="iassw-filter-head">
    <div class="iassw-filter-title">
      <i class="fa fa-sliders text-primary"></i>
      <span>Filter by Country</span>
    </div>
    <button type="button" id="statesFilterResetBtn" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1">
      <i class="fa fa-rotate-left"></i>
      <span>Reset</span>
    </button>
  </div>
  <div class="iassw-filter-body">
    <div class="row g-3">
      <div class="col-md-5 col-lg-4">
        <label class="iassw-filter-label" for="stateFilterCountry">Country</label>
        <select id="stateFilterCountry" class="form-select">
          <option value="">All Countries ({{ number_format($stats['total_countries']) }})</option>
          @foreach($countries as $c)
            <option value="{{ $c->id }}" @selected((string)$selectedCountryId === (string)$c->id)>
              {{ $c->name }} ({{ $c->iso2 }}) — {{ $c->states_count }} states
            </option>
          @endforeach
        </select>
      </div>
    </div>
  </div>
</div>

<!-- Server-Side DataTables v2 Card -->
<div class="iassw-dt-card">
  <div class="table-responsive">
    <table id="statesDataTable" class="display stripe hover w-100 iassw-dt">
      <thead>
        <tr>
          <th>ID</th>
          <th>State / Province Name</th>
          <th>Code</th>
          <th>Country</th>
          <th>Cities</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody></tbody>
      <tfoot>
        <tr>
          <th>ID</th>
          <th>State / Province Name</th>
          <th>Code</th>
          <th>Country</th>
          <th>Cities</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </tfoot>
    </table>
  </div>
</div>

<!-- Shared Edit State Modal -->
<div class="modal fade" id="editStateModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="editStateForm" action="" method="POST">
        @csrf
        @method('PUT')
        <div class="modal-header">
          <h5 class="modal-title fw-bold" id="editStateTitle">Edit State</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label fw-semibold">Country <span class="text-danger">*</span></label>
            <select name="country_id" id="editStateCountry" class="form-select" required>
              @foreach($countries as $c)
                <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->iso2 }})</option>
              @endforeach
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">State / Province Name <span class="text-danger">*</span></label>
            <input type="text" name="name" id="editStateName" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">State Code</label>
            <input type="text" name="state_code" id="editStateCode" class="form-control">
          </div>
          <div class="form-check">
            <input type="hidden" name="is_active" value="0">
            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="editStateActive">
            <label class="form-check-label" for="editStateActive">Active</label>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary fw-semibold">Save Changes</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Add State Modal -->
<div class="modal fade" id="addStateModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="{{ route('admin.states.store') }}" method="POST">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title fw-bold">Add New State / Province</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label fw-semibold">Country <span class="text-danger">*</span></label>
            <select name="country_id" class="form-select" required>
              <option value="">-- Select Country --</option>
              @foreach($countries as $c)
                <option value="{{ $c->id }}" @selected((string)$selectedCountryId === (string)$c->id)>{{ $c->name }} ({{ $c->iso2 }})</option>
              @endforeach
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">State / Province Name <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control" placeholder="e.g. Maharashtra, California" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">State Code (Optional)</label>
            <input type="text" name="state_code" class="form-control" placeholder="e.g. MH, CA">
          </div>
          <div class="form-check">
            <input type="hidden" name="is_active" value="0">
            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="addStActive" checked>
            <label class="form-check-label" for="addStActive">Active</label>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary fw-semibold">Create State</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const countryEl = document.getElementById('stateFilterCountry');

  const statesTable = new DataTable('#statesDataTable', {
    processing: true,
    serverSide: true,
    pageLength: 10,
    lengthMenu: [10, 25, 50, 100],
    pagingType: 'full_numbers',
    order: [[1, 'asc']],
    language: Object.assign({}, window.iasswDtLanguage, {
      processing: 'Loading states...',
      emptyTable: 'No states found matching your criteria.'
    }),
    ajax: {
      url: "{{ route('admin.states.data') }}",
      type: 'GET',
      data: function (d) {
        d.country_id = countryEl ? countryEl.value : '';
      }
    },
    columns: [
      { data: 'id', name: 'id' },
      { data: 'name', name: 'name' },
      { data: 'code', name: 'state_code' },
      { data: 'country', name: 'country_id' },
      { data: 'cities', name: 'cities_count' },
      { data: 'status', name: 'is_active' },
      { data: 'actions', name: 'actions', orderable: false, searchable: false }
    ]
  });

  if (countryEl) {
    countryEl.addEventListener('change', () => statesTable.ajax.reload());
  }

  const resetBtn = document.getElementById('statesFilterResetBtn');
  if (resetBtn) {
    resetBtn.addEventListener('click', function () {
      if (countryEl) countryEl.value = '';
      statesTable.search('');
      statesTable.ajax.reload();
    });
  }

  document.addEventListener('click', function (e) {
    const btn = e.target.closest('.js-edit-state-btn');
    if (!btn) return;
    document.getElementById('editStateForm').action = btn.dataset.action || '';
    document.getElementById('editStateTitle').textContent = `Edit State — ${btn.dataset.name || ''}`;
    document.getElementById('editStateCountry').value = btn.dataset.countryId || '';
    document.getElementById('editStateName').value = btn.dataset.name || '';
    document.getElementById('editStateCode').value = btn.dataset.code || '';
    document.getElementById('editStateActive').checked = btn.dataset.active === '1';
    new bootstrap.Modal(document.getElementById('editStateModal')).show();
  });
});
</script>
@endpush
