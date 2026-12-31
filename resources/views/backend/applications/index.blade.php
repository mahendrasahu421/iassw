@extends('backend.layouts.master')
@section('title', 'Membership Applications')

@push('styles')
<style>
  .apps-kpi-card {
    cursor: pointer;
    transition: transform 0.15s ease, box-shadow 0.15s ease;
    margin-bottom: 0;
  }
  .apps-kpi-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.08);
  }
  .apps-kpi-card.active-kpi {
    box-shadow: 0 0 0 2px #0284c7, 0 4px 14px rgba(2, 132, 199, 0.14);
  }
  .app-code-link {
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    font-weight: 700;
    color: #0284c7;
    text-decoration: none;
  }
  .app-code-link:hover {
    text-decoration: underline;
    color: #0c4c81;
  }
  .app-sub-meta {
    font-size: 0.77rem;
    color: #64748b;
    margin-top: 2px;
  }
  .app-tier-pill {
    display: inline-block;
    color: #ffffff;
    font-size: 10px;
    font-weight: 700;
    padding: 1px 6px;
    border-radius: 4px;
    vertical-align: middle;
  }
  .app-pill {
    display: inline-flex;
    align-items: center;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 0.76rem;
    font-weight: 700;
    white-space: nowrap;
  }
</style>
@endpush

@section('content')
<!-- Header & Actions -->
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
  <div>
    <nav aria-label="breadcrumb" class="mb-1">
      <ol class="breadcrumb mb-0 small">
        <li class="breadcrumb-item"><a href="{{ url('/admin') }}" class="text-decoration-none text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.membership-plans.index') }}" class="text-decoration-none text-muted">Membership</a></li>
        <li class="breadcrumb-item active text-primary fw-semibold" aria-current="page">Applications</li>
      </ol>
    </nav>
    <h3 class="mb-0 fw-bold d-flex align-items-center gap-2">
      <span style="width: 38px; height: 38px; font-size: 16px; background: #e0f2fe; color: #0284c7; border-radius: 10px; display: inline-flex; align-items: center; justify-content: center;">
        <i class="fa fa-inbox"></i>
      </span>
      <span>Membership Applications</span>
    </h3>
    <p class="text-muted small mb-0 mt-1">Manage institutional and individual membership applications. Paid applications activate membership automatically.</p>
  </div>

  <div class="d-flex align-items-center gap-2">
    <a href="{{ route('admin.applications.export') }}" id="appsExportBtn" class="btn btn-outline-success d-inline-flex align-items-center gap-2 fw-semibold shadow-sm">
      <i class="fa fa-file-excel"></i>
      <span>Export CSV</span>
    </a>
  </div>
</div>

@if(session('success'))
  <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm py-3 px-4 mb-4" role="alert" style="background-color: #ecfdf5; color: #065f46; border-left: 4px solid #10b981 !important; border-radius: 10px;">
    <i class="fa fa-check-circle me-2"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

<!-- KPI Summary Cards (AdminLTE Info Boxes — Click to filter DataTable via AJAX) -->
<div class="row g-3 mb-3">
  <div class="col-6 col-md-4 col-xl">
    <div class="info-box apps-kpi-card {{ !request('status') ? 'active-kpi' : '' }}" data-kpi-status="">
      <span class="info-box-icon bg-info elevation-1"><i class="fas fa-layer-group"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Total Submissions</span>
        <span class="info-box-number">{{ number_format($counts['total']) }}</span>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-4 col-xl">
    <div class="info-box apps-kpi-card {{ request('status') === 'under_review' ? 'active-kpi' : '' }}" data-kpi-status="under_review">
      <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-hourglass-half"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Under Review</span>
        <span class="info-box-number text-warning">{{ number_format($counts['under_review']) }}</span>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-4 col-xl">
    <div class="info-box apps-kpi-card {{ request('status') === 'pending_payment' ? 'active-kpi' : '' }}" data-kpi-status="pending_payment">
      <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-credit-card"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Pending Payment</span>
        <span class="info-box-number text-primary">{{ number_format($counts['pending_payment']) }}</span>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-6 col-xl">
    <div class="info-box apps-kpi-card {{ request('status') === 'approved' ? 'active-kpi' : '' }}" data-kpi-status="approved">
      <span class="info-box-icon bg-success elevation-1"><i class="fas fa-check-circle"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Active (Paid / Approved)</span>
        <span class="info-box-number text-success">{{ number_format($counts['approved']) }}</span>
      </div>
    </div>
  </div>
  <div class="col-12 col-md-6 col-xl">
    <div class="info-box apps-kpi-card {{ request('status') === 'rejected' ? 'active-kpi' : '' }}" data-kpi-status="rejected">
      <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-times-circle"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Rejected</span>
        <span class="info-box-number text-danger">{{ number_format($counts['rejected']) }}</span>
      </div>
    </div>
  </div>
</div>

<!-- Unified Filters Card (Instant AJAX Reload) -->
<div class="iassw-filter-card">
  <div class="iassw-filter-head">
    <div class="iassw-filter-title">
      <i class="fa fa-sliders text-primary"></i>
      <span>Filters</span>
      <span id="activeFiltersBadge" class="badge bg-primary-subtle text-primary rounded-pill d-none">0 active</span>
    </div>
    <button type="button" id="btnResetAppFilters" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1">
      <i class="fa fa-rotate-left"></i>
      <span>Reset Filters</span>
    </button>
  </div>
  <div class="iassw-filter-body">
    <div class="row g-3">
      <div class="col-md-4 col-lg-2">
        <label class="iassw-filter-label" for="appFilterStatus">Application Status</label>
        <select id="appFilterStatus" class="form-select">
          <option value="">All Statuses</option>
          <option value="under_review" @selected(request('status') === 'under_review')>Under Review</option>
          <option value="pending_payment" @selected(request('status') === 'pending_payment')>Pending Payment</option>
          <option value="approved" @selected(request('status') === 'approved')>Approved</option>
          <option value="rejected" @selected(request('status') === 'rejected')>Rejected</option>
          <option value="info_requested" @selected(request('status') === 'info_requested')>Info Requested</option>
        </select>
      </div>

      <div class="col-md-4 col-lg-2">
        <label class="iassw-filter-label" for="appFilterPlan">Membership Plan</label>
        <select id="appFilterPlan" class="form-select">
          <option value="">All Plans</option>
          @foreach($plans as $p)
            <option value="{{ $p->id }}" @selected(request('plan_id') == $p->id)>{{ $p->name }}</option>
          @endforeach
        </select>
      </div>

      <div class="col-md-4 col-lg-2">
        <label class="iassw-filter-label" for="appFilterPayment">Payment Status</label>
        <select id="appFilterPayment" class="form-select">
          <option value="">All Payments</option>
          <option value="paid" @selected(request('payment_status') === 'paid')>Paid</option>
          <option value="pending" @selected(request('payment_status') === 'pending')>Pending</option>
          <option value="failed" @selected(request('payment_status') === 'failed')>Failed</option>
        </select>
      </div>

      <div class="col-md-4 col-lg-2">
        <label class="iassw-filter-label" for="appFilterCountry">Country</label>
        <select id="appFilterCountry" class="form-select">
          <option value="">All Countries</option>
          @foreach($countries as $c)
            <option value="{{ $c->id }}" @selected(request('country_id') == $c->id)>{{ $c->name }} ({{ $c->iso2 }})</option>
          @endforeach
        </select>
      </div>

      <div class="col-md-4 col-lg-2">
        <label class="iassw-filter-label" for="appFilterState">State / Province</label>
        <select id="appFilterState" class="form-select">
          <option value="">All States</option>
          @foreach($states as $st)
            <option value="{{ $st->id }}" @selected(request('state_id') == $st->id)>{{ $st->name }}</option>
          @endforeach
        </select>
      </div>

      <div class="col-md-4 col-lg-2">
        <label class="iassw-filter-label" for="appFilterCity">City</label>
        <select id="appFilterCity" class="form-select">
          <option value="">All Cities</option>
          @foreach($cities as $ct)
            <option value="{{ $ct->id }}" @selected(request('city_id') == $ct->id)>{{ $ct->name }}</option>
          @endforeach
        </select>
      </div>
    </div>
  </div>
</div>

<!-- Server-Side DataTables v2 Card -->
<div class="iassw-dt-card">
  <div class="table-responsive">
    <table id="applicationsDataTable" class="display stripe hover w-100 iassw-dt">
      <thead>
        <tr>
          <th>Application #</th>
          <th>Applicant</th>
          <th>Country &amp; Tier</th>
          <th>Plan</th>
          <th>Fee</th>
          <th>Payment</th>
          <th>Status</th>
          <th>Date</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody></tbody>
      <tfoot>
        <tr>
          <th>Application #</th>
          <th>Applicant</th>
          <th>Country &amp; Tier</th>
          <th>Plan</th>
          <th>Fee</th>
          <th>Payment</th>
          <th>Status</th>
          <th>Date</th>
          <th>Action</th>
        </tr>
      </tfoot>
    </table>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const statusEl = document.getElementById('appFilterStatus');
  const planEl = document.getElementById('appFilterPlan');
  const paymentEl = document.getElementById('appFilterPayment');
  const countryEl = document.getElementById('appFilterCountry');
  const stateEl = document.getElementById('appFilterState');
  const cityEl = document.getElementById('appFilterCity');
  const exportBtn = document.getElementById('appsExportBtn');
  const activeBadge = document.getElementById('activeFiltersBadge');

  function getFilterParams() {
    return {
      status: statusEl ? statusEl.value : '',
      plan_id: planEl ? planEl.value : '',
      payment_status: paymentEl ? paymentEl.value : '',
      country_id: countryEl ? countryEl.value : '',
      state_id: stateEl ? stateEl.value : '',
      city_id: cityEl ? cityEl.value : ''
    };
  }

  function syncUiState() {
    const p = getFilterParams();
    const activeCount = Object.values(p).filter(v => v !== '').length;
    if (activeBadge) {
      activeBadge.textContent = `${activeCount} active`;
      activeBadge.classList.toggle('d-none', activeCount === 0);
    }

    document.querySelectorAll('.apps-kpi-card').forEach(card => {
      card.classList.toggle('active-kpi', (card.dataset.kpiStatus || '') === (p.status || ''));
    });

    if (exportBtn) {
      const qs = new URLSearchParams();
      Object.entries(p).forEach(([k, v]) => { if (v) qs.set(k, v); });
      const dtSearchVal = appsTable ? appsTable.search() : '';
      if (dtSearchVal) qs.set('search', dtSearchVal);
      exportBtn.href = "{{ route('admin.applications.export') }}" + (qs.toString() ? '?' + qs.toString() : '');
    }
  }

  const appsTable = new DataTable('#applicationsDataTable', {
    processing: true,
    serverSide: true,
    pageLength: 10,
    lengthMenu: [10, 25, 50, 100],
    pagingType: 'full_numbers',
    order: [[7, 'desc']],
    language: {
      lengthMenu: '_MENU_ entries per page',
      search: 'Search:',
      processing: 'Loading applications...',
      emptyTable: 'No membership applications found matching your criteria.'
    },
    ajax: {
      url: "{{ route('admin.applications.data') }}",
      type: 'GET',
      data: function (d) {
        Object.assign(d, getFilterParams());
      }
    },
    columns: [
      { data: 'application_number', name: 'application_number' },
      { data: 'applicant', name: 'first_name' },
      { data: 'location', name: 'country_id' },
      { data: 'plan', name: 'membership_plan_id' },
      { data: 'price', name: 'applied_total_amount' },
      { data: 'payment_status', name: 'payment_status' },
      { data: 'status', name: 'status' },
      { data: 'created_at', name: 'created_at' },
      { data: 'actions', name: 'actions', orderable: false, searchable: false }
    ]
  });

  appsTable.on('draw', syncUiState);

  function reloadTable() {
    syncUiState();
    appsTable.ajax.reload();
  }

  // Standard dropdown listeners
  [statusEl, planEl, paymentEl, cityEl].forEach(el => {
    if (el) el.addEventListener('change', reloadTable);
  });

  // Cascading Country -> State -> City
  if (countryEl) {
    countryEl.addEventListener('change', function () {
      const cid = this.value;
      stateEl.innerHTML = '<option value="">All States</option>';
      cityEl.innerHTML = '<option value="">All Cities</option>';
      if (!cid) {
        reloadTable();
        return;
      }
      fetch(`{{ route('api.locations.states') }}?country_id=${encodeURIComponent(cid)}`)
        .then(r => r.json())
        .then(data => {
          (data.states || []).forEach(st => {
            const opt = document.createElement('option');
            opt.value = st.id;
            opt.textContent = st.name + (st.state_code ? ` (${st.state_code})` : '');
            stateEl.appendChild(opt);
          });
          reloadTable();
        })
        .catch(reloadTable);
    });
  }

  if (stateEl) {
    stateEl.addEventListener('change', function () {
      const sid = this.value;
      cityEl.innerHTML = '<option value="">All Cities</option>';
      if (!sid) {
        reloadTable();
        return;
      }
      fetch(`{{ route('api.locations.cities') }}?state_id=${encodeURIComponent(sid)}`)
        .then(r => r.json())
        .then(data => {
          (data.cities || []).forEach(ct => {
            const opt = document.createElement('option');
            opt.value = ct.id;
            opt.textContent = ct.name;
            cityEl.appendChild(opt);
          });
          reloadTable();
        })
        .catch(reloadTable);
    });
  }

  // Clickable KPI Cards
  document.querySelectorAll('.apps-kpi-card').forEach(card => {
    card.addEventListener('click', function () {
      if (statusEl) {
        statusEl.value = this.dataset.kpiStatus || '';
        reloadTable();
      }
    });
  });

  // Reset Button
  const resetBtn = document.getElementById('btnResetAppFilters');
  if (resetBtn) {
    resetBtn.addEventListener('click', function () {
      if (statusEl) statusEl.value = '';
      if (planEl) planEl.value = '';
      if (paymentEl) paymentEl.value = '';
      if (countryEl) countryEl.value = '';
      if (stateEl) stateEl.innerHTML = '<option value="">All States</option>';
      if (cityEl) cityEl.innerHTML = '<option value="">All Cities</option>';
      appsTable.search('');
      reloadTable();
    });
  }

  syncUiState();
});
</script>
@endpush
