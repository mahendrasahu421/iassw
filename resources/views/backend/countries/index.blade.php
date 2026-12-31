@extends('backend.layouts.master')
@section('title', 'Countries Master')

@section('content')
<!-- Header & Actions -->
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
  <div>
    <nav aria-label="breadcrumb" class="mb-1">
      <ol class="breadcrumb mb-0 small">
        <li class="breadcrumb-item"><a href="{{ url('/admin') }}" class="text-decoration-none text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.membership-plans.index') }}" class="text-decoration-none text-muted">Membership</a></li>
        <li class="breadcrumb-item active text-primary fw-semibold" aria-current="page">Countries Master</li>
      </ol>
    </nav>
    <h3 class="mb-0 fw-bold d-flex align-items-center gap-2">
      <span class="stat-icon stat-icon--blue mb-0" style="width: 38px; height: 38px; font-size: 16px; background: #e0f2fe; color: #0284c7; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center;"><i class="fa fa-globe-americas"></i></span>
      <span>Countries Master</span>
    </h3>
    <p class="text-muted small mb-0 mt-1">Manage global countries, flags, dial codes, currencies, states, and cities.</p>
  </div>

  <div class="d-flex flex-wrap align-items-center gap-2">
    <a href="{{ route('admin.states.index') }}" class="btn btn-outline-info d-inline-flex align-items-center gap-2 fw-semibold shadow-sm">
      <i class="fa fa-map-marked-alt"></i>
      <span>States Master ({{ number_format($totalStates ?? 0) }})</span>
    </a>
    <a href="{{ route('admin.cities.index') }}" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2 fw-semibold shadow-sm">
      <i class="fa fa-city"></i>
      <span>Cities Master ({{ number_format($totalCities ?? 0) }})</span>
    </a>
    <button type="button" class="btn btn-primary d-inline-flex align-items-center gap-2 fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#addCountryModal">
      <i class="fa fa-plus"></i>
      <span>Add Country</span>
    </button>
    <form action="{{ route('admin.countries.sync-worldbank') }}" method="POST" class="d-inline">
      @csrf
      <button type="submit" class="btn btn-success d-inline-flex align-items-center gap-2 shadow-sm fw-semibold" data-confirm="Fetch latest GDP indicators from Open Source GDP API (World Bank Open Data) for active countries?">
        <i class="fa fa-sync-alt"></i>
        <span>Sync GDP API</span>
      </button>
    </form>
  </div>
</div>

@if(session('success'))
  <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm py-3 px-4 mb-4" role="alert" style="background-color: #ecfdf5; color: #065f46; border-left: 4px solid #10b981 !important; border-radius: 10px;">
    <i class="fa fa-check-circle me-2"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

@include('backend.locations.summary-cards', ['totals' => [
  'countries' => $totalCountries,
  'states' => $totalStates ?? 0,
  'cities' => $totalCities ?? 0,
]])

<!-- Server-Side DataTables v2 Card -->
<div class="iassw-dt-card">
  <div class="table-responsive">
    <table id="countriesDataTable" class="display stripe hover w-100 iassw-dt">
      <thead>
        <tr>
          <th>Flag</th>
          <th>Country Name</th>
          <th>ISO Codes</th>
          <th>States &amp; Cities</th>
          <th>Members</th>
          <th>Currency</th>
          <th>World Bank GDP / Capita</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody></tbody>
      <tfoot>
        <tr>
          <th>Flag</th>
          <th>Country Name</th>
          <th>ISO Codes</th>
          <th>States &amp; Cities</th>
          <th>Members</th>
          <th>Currency</th>
          <th>World Bank GDP / Capita</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </tfoot>
    </table>
  </div>
</div>

<!-- Shared Override Category Modal -->
<div class="modal fade" id="overrideCountryModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="overrideCountryForm" action="" method="POST">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title fw-bold" id="overrideCountryTitle">Override Economic Tier</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label fw-semibold">Economic Category Tier</label>
            <select name="economic_category_id" id="overrideCategorySelect" class="form-select" required>
              @foreach($categories as $cat)
                <option value="{{ $cat->id }}">
                  {{ $cat->code }} &mdash; {{ $cat->name }} (Multiplier: {{ $cat->pricing_multiplier }}x)
                </option>
              @endforeach
            </select>
            <small class="text-muted">Membership plans will automatically apply prices configured for this category.</small>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Administrative Reason / Notes</label>
            <textarea name="notes" id="overrideCategoryNotes" class="form-control" rows="3" placeholder="e.g. Special institutional relief grant approved by Board"></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary fw-semibold">Save Override</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Add Country Modal -->
<div class="modal fade" id="addCountryModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="{{ route('admin.countries.store') }}" method="POST">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title fw-bold">Add New Country</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body row g-3">
          <div class="col-12">
            <label class="form-label fw-semibold">Country Name <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control" placeholder="e.g. India" required>
          </div>
          <div class="col-md-4">
            <label class="form-label fw-semibold">ISO2 <span class="text-danger">*</span></label>
            <input type="text" name="iso2" class="form-control text-uppercase" maxlength="2" placeholder="IN" required>
          </div>
          <div class="col-md-4">
            <label class="form-label fw-semibold">ISO3</label>
            <input type="text" name="iso3" class="form-control text-uppercase" maxlength="3" placeholder="IND">
          </div>
          <div class="col-md-4">
            <label class="form-label fw-semibold">Phone Code</label>
            <input type="text" name="phone_code" class="form-control" placeholder="+91">
          </div>
          <div class="col-md-4">
            <label class="form-label fw-semibold">Currency Code</label>
            <input type="text" name="currency_code" class="form-control text-uppercase" maxlength="3" value="USD">
          </div>
          <div class="col-md-4">
            <label class="form-label fw-semibold">Symbol</label>
            <input type="text" name="currency_symbol" class="form-control" value="$">
          </div>
          <div class="col-md-4">
            <label class="form-label fw-semibold">Flag Emoji</label>
            <input type="text" name="flag_emoji" class="form-control" placeholder="🇮🇳">
          </div>
          <div class="col-12">
            <label class="form-label fw-semibold">Economic Tier</label>
            <select name="economic_category_id" class="form-select">
              @foreach($categories as $cat)
                <option value="{{ $cat->id }}">{{ $cat->code }} &mdash; {{ $cat->name }}</option>
              @endforeach
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary fw-semibold">Create Country</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const catEl = document.getElementById('countryFilterCategory');

  const countriesTable = new DataTable('#countriesDataTable', {
    processing: true,
    serverSide: true,
    pageLength: 10,
    lengthMenu: [10, 25, 50, 100],
    pagingType: 'full_numbers',
    order: [[1, 'asc']],
    language: Object.assign({}, window.iasswDtLanguage, {
      processing: 'Loading countries...',
      emptyTable: 'No countries found matching your criteria.'
    }),
    ajax: {
      url: "{{ route('admin.countries.data') }}",
      type: 'GET',
      data: function (d) {
        d.category_id = catEl ? catEl.value : '';
      }
    },
    columns: [
      { data: 'flag', name: 'flag', orderable: false, searchable: false },
      { data: 'name', name: 'name' },
      { data: 'iso', name: 'iso2' },
      { data: 'locations', name: 'states_count' },
      { data: 'members', name: 'members_count' },
      { data: 'currency', name: 'currency_code' },
      { data: 'gdp', name: 'gdp', orderable: false, searchable: false },
      { data: 'status', name: 'status', orderable: false, searchable: false },
      { data: 'actions', name: 'actions', orderable: false, searchable: false }
    ]
  });

  if (catEl) {
    catEl.addEventListener('change', () => countriesTable.ajax.reload());
  }

  const resetBtn = document.getElementById('countriesFilterResetBtn');
  if (resetBtn) {
    resetBtn.addEventListener('click', function () {
      if (catEl) catEl.value = '';
      countriesTable.search('');
      countriesTable.ajax.reload();
    });
  }

  // Delegated click handler for shared Override Category Modal
  document.addEventListener('click', function (e) {
    const btn = e.target.closest('.js-override-country-btn');
    if (!btn) return;
    document.getElementById('overrideCountryForm').action = btn.dataset.action || '';
    const titleEl = document.getElementById('overrideCountryTitle');
    titleEl.innerHTML = '';
    if (btn.dataset.flagUrl) {
      const img = document.createElement('img');
      img.src = btn.dataset.flagUrl;
      img.alt = btn.dataset.flag || '';
      img.style.cssText = 'width:26px;height:18px;object-fit:cover;border-radius:3px;border:1px solid #cbd5e1;margin-right:8px;vertical-align:middle;';
      titleEl.appendChild(img);
    }
    titleEl.appendChild(document.createTextNode(`Override Economic Tier — ${btn.dataset.name || ''}`));
    const sel = document.getElementById('overrideCategorySelect');
    if (sel && btn.dataset.categoryId) sel.value = btn.dataset.categoryId;
    const notes = document.getElementById('overrideCategoryNotes');
    if (notes) notes.value = btn.dataset.notes || '';
    new bootstrap.Modal(document.getElementById('overrideCountryModal')).show();
  });
});
</script>
@endpush
