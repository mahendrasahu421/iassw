@extends('backend.layouts.master')
@section('title', 'Cities Master')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
  <div>
    <nav aria-label="breadcrumb" class="mb-1">
      <ol class="breadcrumb mb-0 small">
        <li class="breadcrumb-item"><a href="{{ url('/admin') }}" class="text-decoration-none text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.countries.index') }}" class="text-decoration-none text-muted">Countries Master</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.states.index', $selectedCountryId ? ['country_id' => $selectedCountryId] : []) }}" class="text-decoration-none text-muted">States Master</a></li>
        <li class="breadcrumb-item active text-primary fw-semibold" aria-current="page">Cities Master</li>
      </ol>
    </nav>
    <h3 class="mb-0 fw-bold d-flex align-items-center gap-2">
      <span class="stat-icon mb-0" style="width: 38px; height: 38px; font-size: 16px; background: #f1f5f9; color: #334155; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center;"><i class="fa fa-city"></i></span>
      <span>Cities Master</span>
    </h3>
    <p class="text-muted small mb-0 mt-1">Browse and manage all global cities linked to every country and state/province.</p>
  </div>

  <div class="d-flex flex-wrap align-items-center gap-2">
    <a href="{{ route('admin.countries.index') }}" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2 fw-semibold">
      <i class="fa fa-globe-americas"></i>
      <span>Countries Master</span>
    </a>
    <a href="{{ route('admin.states.index', $selectedCountryId ? ['country_id' => $selectedCountryId] : []) }}" class="btn btn-outline-info d-inline-flex align-items-center gap-2 fw-semibold">
      <i class="fa fa-map-marked-alt"></i>
      <span>States Master</span>
    </a>
    <button type="button" class="btn btn-primary d-inline-flex align-items-center gap-2 fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#addCityModal">
      <i class="fa fa-plus"></i>
      <span>Add City</span>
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

@include('backend.locations.summary-cards', ['totals' => [
  'cities' => $stats['total_cities'],
  'states' => $stats['total_states'],
  'countries' => $stats['total_countries'],
]])

<!-- Cascading Filter Card -->
<div class="iassw-filter-card">
  <div class="iassw-filter-head">
    <div class="iassw-filter-title">
      <i class="fa fa-sliders text-primary"></i>
      <span>Filter by Country &amp; State</span>
    </div>
    <button type="button" id="citiesFilterResetBtn" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1">
      <i class="fa fa-rotate-left"></i>
      <span>Reset</span>
    </button>
  </div>
  <div class="iassw-filter-body">
    <div class="row g-3">
      <div class="col-md-5 col-lg-4">
        <label class="iassw-filter-label" for="filterCityCountry">Country</label>
        <select id="filterCityCountry" class="form-select">
          <option value="">All Countries</option>
          @foreach($countries as $c)
            <option value="{{ $c->id }}" @selected((string)$selectedCountryId === (string)$c->id)>
              {{ $c->name }} ({{ $c->iso2 }})
            </option>
          @endforeach
        </select>
      </div>
      <div class="col-md-5 col-lg-4">
        <label class="iassw-filter-label" for="filterCityState">State / Province</label>
        <select id="filterCityState" class="form-select">
          <option value="">All States / Provinces</option>
          @foreach($states as $st)
            <option value="{{ $st->id }}" @selected((string)$selectedStateId === (string)$st->id)>
              {{ $st->name }}{{ $st->state_code ? ' (' . $st->state_code . ')' : '' }}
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
    <table id="citiesDataTable" class="display stripe hover w-100 iassw-dt">
      <thead>
        <tr>
          <th>ID</th>
          <th>City Name</th>
          <th>State / Province</th>
          <th>Country</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody></tbody>
      <tfoot>
        <tr>
          <th>ID</th>
          <th>City Name</th>
          <th>State / Province</th>
          <th>Country</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </tfoot>
    </table>
  </div>
</div>

<!-- Add City Modal -->
<div class="modal fade" id="addCityModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="{{ route('admin.cities.store') }}" method="POST">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title fw-bold">Add New City</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label fw-semibold">Country <span class="text-danger">*</span></label>
            <select name="country_id" id="modalCityCountry" class="form-select" required>
              <option value="">-- Select Country --</option>
              @foreach($countries as $c)
                <option value="{{ $c->id }}" @selected((string)$selectedCountryId === (string)$c->id)>{{ $c->name }} ({{ $c->iso2 }})</option>
              @endforeach
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">State / Province <span class="text-danger">*</span></label>
            <select name="state_id" id="modalCityState" class="form-select" required>
              <option value="">-- Select State --</option>
              @foreach($states as $st)
                <option value="{{ $st->id }}" @selected((string)$selectedStateId === (string)$st->id)>{{ $st->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">City Name <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control" placeholder="e.g. Mumbai, New York, Pretoria" required>
          </div>
          <div class="form-check">
            <input type="hidden" name="is_active" value="0">
            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="addCityActive" checked>
            <label class="form-check-label" for="addCityActive">Active</label>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary fw-semibold">Create City</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const countryEl = document.getElementById('filterCityCountry');
  const stateEl = document.getElementById('filterCityState');

  const citiesTable = new DataTable('#citiesDataTable', {
    processing: true,
    serverSide: true,
    pageLength: 10,
    lengthMenu: [10, 25, 50, 100],
    pagingType: 'full_numbers',
    order: [[1, 'asc']],
    language: Object.assign({}, window.iasswDtLanguage, {
      processing: 'Loading cities...',
      emptyTable: 'No cities found matching your criteria.'
    }),
    ajax: {
      url: "{{ route('admin.cities.data') }}",
      type: 'GET',
      data: function (d) {
        d.country_id = countryEl ? countryEl.value : '';
        d.state_id = stateEl ? stateEl.value : '';
      }
    },
    columns: [
      { data: 'id', name: 'id' },
      { data: 'name', name: 'name' },
      { data: 'state', name: 'state_id' },
      { data: 'country', name: 'country_id' },
      { data: 'status', name: 'is_active' },
      { data: 'actions', name: 'actions', orderable: false, searchable: false }
    ]
  });

  function populateStates(cEl, sEl, onDone) {
    if (!cEl || !sEl) return;
    cEl.addEventListener('change', function () {
      const cid = this.value;
      sEl.innerHTML = '<option value="">All States / Provinces</option>';
      if (!cid) {
        if (onDone) onDone();
        return;
      }
      fetch(`{{ route('api.locations.states') }}?country_id=${encodeURIComponent(cid)}`)
        .then(r => r.json())
        .then(data => {
          (data.states || []).forEach(st => {
            const opt = document.createElement('option');
            opt.value = st.id;
            opt.textContent = st.name + (st.state_code ? ` (${st.state_code})` : '');
            sEl.appendChild(opt);
          });
          if (onDone) onDone();
        })
        .catch(() => { if (onDone) onDone(); });
    });
  }

  populateStates(countryEl, stateEl, () => citiesTable.ajax.reload());
  populateStates(document.getElementById('modalCityCountry'), document.getElementById('modalCityState'), null);

  if (stateEl) {
    stateEl.addEventListener('change', () => citiesTable.ajax.reload());
  }

  const resetBtn = document.getElementById('citiesFilterResetBtn');
  if (resetBtn) {
    resetBtn.addEventListener('click', function () {
      if (countryEl) countryEl.value = '';
      if (stateEl) stateEl.innerHTML = '<option value="">All States / Provinces</option>';
      citiesTable.search('');
      citiesTable.ajax.reload();
    });
  }
});
</script>
@endpush
