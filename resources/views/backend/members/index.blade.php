@extends('backend.layouts.master')
@section('title', 'Members & Community Directory')

@push('styles')
<style>
  .member-kpi-card {
    cursor: pointer;
    transition: transform 0.15s ease, box-shadow 0.15s ease;
    margin-bottom: 0;
  }
  .member-kpi-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.08);
  }
  .member-kpi-card.active-kpi {
    box-shadow: 0 0 0 2px #0284c7, 0 4px 14px rgba(2, 132, 199, 0.16);
  }
  #membersDataTable tbody tr {
    cursor: pointer;
  }
  .member-name-link:hover {
    color: #0284c7 !important;
    text-decoration: underline !important;
  }
  .report-bar {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 12px 14px;
    margin-bottom: 14px;
  }
  .report-mode-group .btn {
    font-size: 12.5px;
    font-weight: 600;
    padding: 6px 12px;
  }
  .report-mode-group .btn.active {
    background-color: #0284c7;
    border-color: #0284c7;
    color: #ffffff;
  }
  .report-cal-wrap {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 10px;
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
        <li class="breadcrumb-item active text-primary fw-semibold" aria-current="page">Members &amp; Community</li>
      </ol>
    </nav>
    <h3 class="mb-0 fw-bold d-flex align-items-center gap-2">
      <span class="stat-icon stat-icon--green mb-0" style="width: 38px; height: 38px; font-size: 16px;"><i class="fa fa-users"></i></span>
      <span>Members &amp; Community Directory</span>
    </h3>
    <p class="text-muted small mb-0 mt-1">Click any KPI card below to instantly filter Paid, Active, Expiring Soon (7 days), or Expired memberships.</p>
  </div>

  <div class="d-flex flex-wrap align-items-center gap-2">
    @if(auth()->user()->canCreate('members'))
      <a href="{{ route('admin.members.bulk-import') }}" class="btn btn-outline-primary d-inline-flex align-items-center gap-2 fw-semibold shadow-sm">
        <i class="fa fa-school"></i>
        <span>Bulk School Import</span>
      </a>
      <a href="{{ route('admin.members.create') }}" class="btn btn-primary d-inline-flex align-items-center gap-2 fw-semibold shadow-sm">
        <i class="fa fa-user-plus"></i>
        <span>Add Member</span>
      </a>
    @endif
    @if(auth()->user()->canExport('members'))
      <a href="{{ route('admin.members.export', request()->query()) }}" id="membersExportBtn" class="btn btn-outline-success d-inline-flex align-items-center gap-2 fw-semibold shadow-sm">
        <i class="fa fa-file-excel"></i>
        <span id="membersExportLabel">Export Excel / CSV</span>
      </a>
    @endif
  </div>
</div>

@if(session('ok'))
  <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm py-3 px-4 mb-4 d-flex align-items-center gap-3" role="alert" style="background-color: #ecfdf5; color: #065f46; border-left: 4px solid #10b981 !important; border-radius: 10px;">
    <i class="fa fa-circle-check fs-4 text-success"></i>
    <div class="flex-grow-1">
      <div class="fw-bold">Success</div>
      <div class="small">{{ session('ok') }}</div>
    </div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

<!-- Clickable KPI Summary Cards -->
<div class="row g-3 mb-3">
  <div class="col-6 col-md-4 col-xl-2">
    <div class="info-box member-kpi-card {{ ($selectedMembershipFilter ?? 'all') === 'all' ? 'active-kpi' : '' }}" data-kpi-filter="all" title="Show all members">
      <span class="info-box-icon bg-info elevation-1"><i class="fas fa-users"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Total Members</span>
        <span class="info-box-number">{{ number_format($totalMembers) }}</span>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-4 col-xl-2">
    <div class="info-box member-kpi-card {{ ($selectedMembershipFilter ?? '') === 'paid' ? 'active-kpi' : '' }}" data-kpi-filter="paid" title="Show all paid members">
      <span class="info-box-icon bg-purple elevation-1"><i class="fas fa-credit-card"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Paid Members</span>
        <span class="info-box-number">{{ number_format($paidMembers) }}</span>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-4 col-xl-2">
    <div class="info-box member-kpi-card {{ ($selectedMembershipFilter ?? '') === 'active_paid' ? 'active-kpi' : '' }}" data-kpi-filter="active_paid" title="Show currently active paid & lifetime members">
      <span class="info-box-icon bg-success elevation-1"><i class="fas fa-user-check"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Active Paid</span>
        <span class="info-box-number text-success">{{ number_format($activePaidMembers) }}</span>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-4 col-xl-2">
    <div class="info-box member-kpi-card {{ ($selectedMembershipFilter ?? '') === 'expiring_7d' ? 'active-kpi' : '' }}" data-kpi-filter="expiring_7d" title="Show memberships expiring within 7 days (1 week)">
      <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-clock"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Expiring (7 Days)</span>
        <span class="info-box-number text-warning">{{ number_format($expiringSoonMembers) }}</span>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-4 col-xl-2">
    <div class="info-box member-kpi-card {{ ($selectedMembershipFilter ?? '') === 'expired' ? 'active-kpi' : '' }}" data-kpi-filter="expired" title="Show expired paid memberships">
      <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-calendar-times"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Expired</span>
        <span class="info-box-number text-danger">{{ number_format($expiredMembers) }}</span>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-4 col-xl-2">
    <div class="info-box member-kpi-card {{ ($selectedMembershipFilter ?? '') === 'unpaid' ? 'active-kpi' : '' }}" data-kpi-filter="unpaid" title="Show free / unpaid subscribers">
      <span class="info-box-icon bg-secondary elevation-1"><i class="fas fa-user"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Free / Unpaid</span>
        <span class="info-box-number text-secondary">{{ number_format($unpaidMembers) }}</span>
      </div>
    </div>
  </div>
</div>

<!-- Unified Filters Card -->
<div class="iassw-filter-card">
  <div class="iassw-filter-head">
    <div class="iassw-filter-title">
      <i class="fa fa-sliders text-primary"></i>
      <span>Filters</span>
    </div>
    <button type="button" id="membersFilterResetBtn" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1">
      <i class="fa fa-rotate-left"></i>
      <span>Reset Filters</span>
    </button>
  </div>
  <div class="iassw-filter-body">
    <!-- Daily / Monthly / Custom Report Calendar Bar -->
    @php
      $curRepType = $selectedReportType ?? 'all';
    @endphp
    <div class="report-bar">
      <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="d-flex flex-wrap align-items-center gap-2">
          <span class="small fw-bold text-dark d-inline-flex align-items-center gap-1 me-1">
            <i class="fa fa-calendar-alt text-primary"></i>
            <span>Report Period:</span>
          </span>
          <input type="hidden" id="memberReportType" value="{{ $curRepType }}">
          <div class="btn-group report-mode-group" role="group" aria-label="Report period">
            <button type="button" class="btn btn-outline-secondary {{ $curRepType === 'all' ? 'active' : '' }}" data-report-mode="all">All Time</button>
            <button type="button" class="btn btn-outline-secondary {{ $curRepType === 'daily' ? 'active' : '' }}" data-report-mode="daily">
              <i class="fa fa-calendar-day me-1"></i>Daily
            </button>
            <button type="button" class="btn btn-outline-secondary {{ $curRepType === 'monthly' ? 'active' : '' }}" data-report-mode="monthly">
              <i class="fa fa-calendar-alt me-1"></i>Monthly
            </button>
            <button type="button" class="btn btn-outline-secondary {{ $curRepType === 'custom' ? 'active' : '' }}" data-report-mode="custom">
              <i class="fa fa-calendar-week me-1"></i>Custom Range
            </button>
          </div>
        </div>

        <div class="report-cal-wrap">
          <!-- Daily Calendar -->
          <div id="wrapReportDaily" class="align-items-center gap-2 {{ $curRepType === 'daily' ? 'd-flex' : 'd-none' }}">
            <label for="memberReportDate" class="small fw-semibold text-muted mb-0 text-nowrap">Select Date:</label>
            <input type="date" id="memberReportDate" class="form-control form-control-sm" style="width: 155px;" value="{{ $selectedReportDate ?? date('Y-m-d') }}">
          </div>

          <!-- Monthly Calendar -->
          <div id="wrapReportMonthly" class="align-items-center gap-2 {{ $curRepType === 'monthly' ? 'd-flex' : 'd-none' }}">
            <label for="memberReportMonth" class="small fw-semibold text-muted mb-0 text-nowrap">Select Month:</label>
            <input type="month" id="memberReportMonth" class="form-control form-control-sm" style="width: 165px;" value="{{ $selectedReportMonth ?? date('Y-m') }}">
          </div>

          <!-- Custom Date Range Calendars -->
          <div id="wrapReportCustom" class="flex-wrap align-items-center gap-2 {{ $curRepType === 'custom' ? 'd-flex' : 'd-none' }}">
            <label for="memberReportFrom" class="small fw-semibold text-muted mb-0">From:</label>
            <input type="date" id="memberReportFrom" class="form-control form-control-sm" style="width: 150px;" value="{{ $selectedDateFrom ?? date('Y-m-01') }}">
            <label for="memberReportTo" class="small fw-semibold text-muted mb-0">To:</label>
            <input type="date" id="memberReportTo" class="form-control form-control-sm" style="width: 150px;" value="{{ $selectedDateTo ?? date('Y-m-d') }}">
          </div>

          <!-- Date Field Selector (shown when Daily / Monthly / Custom is active) -->
          <div id="wrapReportField" class="align-items-center gap-2 {{ $curRepType !== 'all' ? 'd-flex' : 'd-none' }}">
            <label for="memberDateField" class="small fw-semibold text-muted mb-0 text-nowrap">Filter By:</label>
            <select id="memberDateField" class="form-select form-select-sm" style="width: 195px;">
              <option value="activity" @selected(($selectedDateField ?? 'activity') === 'activity')>Activity / Join Date</option>
              <option value="registered" @selected(($selectedDateField ?? '') === 'registered')>Registered Date Only</option>
              <option value="membership_start" @selected(($selectedDateField ?? '') === 'membership_start')>Membership Start / Payment</option>
              <option value="expiry" @selected(($selectedDateField ?? '') === 'expiry')>Membership Expiry Date</option>
            </select>
          </div>
        </div>
      </div>
    </div>

    <div class="row g-3">
      <div class="col-md-4 col-lg-2">
        <label class="iassw-filter-label" for="memberFilterMembership">Membership Validity</label>
        <select id="memberFilterMembership" class="form-select">
          <option value="all" @selected(($selectedMembershipFilter ?? 'all') === 'all')>All Members</option>
          <option value="paid" @selected(($selectedMembershipFilter ?? '') === 'paid')>Paid Members (All)</option>
          <option value="active_paid" @selected(($selectedMembershipFilter ?? '') === 'active_paid')>Active Paid</option>
          <option value="expiring_7d" @selected(($selectedMembershipFilter ?? '') === 'expiring_7d')>Expiring in 7 Days (1 Week)</option>
          <option value="expiring_30d" @selected(($selectedMembershipFilter ?? '') === 'expiring_30d')>Expiring in 30 Days</option>
          <option value="expired" @selected(($selectedMembershipFilter ?? '') === 'expired')>Expired Memberships</option>
          <option value="lifetime" @selected(($selectedMembershipFilter ?? '') === 'lifetime')>Lifetime Members ({{ number_format($lifetimeMembers) }})</option>
          <option value="unpaid" @selected(($selectedMembershipFilter ?? '') === 'unpaid')>Free / Unpaid Only</option>
        </select>
      </div>
      <div class="col-md-4 col-lg-2">
        <label class="iassw-filter-label" for="memberFilterPlan">Subscription Plan</label>
        <select id="memberFilterPlan" class="form-select">
          <option value="all">All Subscription Plans</option>
          <option value="no_plan" @selected(request('plan') === 'no_plan')>No Plan Assigned</option>
          @foreach($plans as $p)
            <option value="{{ $p->arm_subscription_plan_id }}" @selected(request('plan') == $p->arm_subscription_plan_id)>
              {{ $p->arm_subscription_plan_name }} (${{ $p->arm_subscription_plan_amount }})
            </option>
          @endforeach
        </select>
      </div>
      <div class="col-md-4 col-lg-2">
        <label class="iassw-filter-label" for="memberFilterStatus">Account Standing</label>
        <select id="memberFilterStatus" class="form-select">
          <option value="all">All Accounts</option>
          <option value="1" @selected(request('status') === '1')>Active</option>
          <option value="2" @selected(request('status') === '2')>Inactive</option>
          <option value="4" @selected(request('status') === '4')>Suspended</option>
        </select>
      </div>
      <div class="col-md-4 col-lg-2">
        <label class="iassw-filter-label" for="memberFilterCountry">Country</label>
        <select id="memberFilterCountry" class="form-select">
          <option value="">All Countries</option>
          <option value="unassigned" @selected((string)$selectedCountryId === 'unassigned')>— Unassigned / No Country —</option>
          @foreach($countries as $c)
            <option value="{{ $c->id }}" @selected((string)$selectedCountryId === (string)$c->id)>
              {{ $c->name }} ({{ $c->iso2 }}){{ ($c->members_count ?? 0) > 0 ? ' — ' . $c->members_count : '' }}
            </option>
          @endforeach
        </select>
      </div>
      <div class="col-md-4 col-lg-2">
        <label class="iassw-filter-label" for="memberFilterState">State / Province</label>
        <select id="memberFilterState" class="form-select">
          <option value="">All States</option>
          @foreach($states as $st)
            <option value="{{ $st->id }}" @selected((string)$selectedStateId === (string)$st->id)>
              {{ $st->name }}{{ $st->state_code ? ' (' . $st->state_code . ')' : '' }}
            </option>
          @endforeach
        </select>
      </div>
      <div class="col-md-4 col-lg-2">
        <label class="iassw-filter-label" for="memberFilterCity">City</label>
        <select id="memberFilterCity" class="form-select">
          <option value="">All Cities</option>
          @foreach($cities as $ct)
            <option value="{{ $ct->id }}" @selected((string)$selectedCityId === (string)$ct->id)>
              {{ $ct->name }}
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
    <table id="membersDataTable" class="display stripe hover w-100 iassw-dt">
      <thead>
        <tr>
          <th>ID</th>
          <th>Member Profile</th>
          <th>Email Address</th>
          <th>Location</th>
          <th>Subscription Plan</th>
          <th>Membership Taken</th>
          <th>Membership Expiry</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody></tbody>
      <tfoot>
        <tr>
          <th>ID</th>
          <th>Member Profile</th>
          <th>Email Address</th>
          <th>Location</th>
          <th>Subscription Plan</th>
          <th>Membership Taken</th>
          <th>Membership Expiry</th>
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
  const membershipEl = document.getElementById('memberFilterMembership');
  const planEl = document.getElementById('memberFilterPlan');
  const statusEl = document.getElementById('memberFilterStatus');
  const countryEl = document.getElementById('memberFilterCountry');
  const stateEl = document.getElementById('memberFilterState');
  const cityEl = document.getElementById('memberFilterCity');
  const reportTypeEl = document.getElementById('memberReportType');
  const reportDateEl = document.getElementById('memberReportDate');
  const reportMonthEl = document.getElementById('memberReportMonth');
  const reportFromEl = document.getElementById('memberReportFrom');
  const reportToEl = document.getElementById('memberReportTo');
  const dateFieldEl = document.getElementById('memberDateField');
  const wrapDaily = document.getElementById('wrapReportDaily');
  const wrapMonthly = document.getElementById('wrapReportMonthly');
  const wrapCustom = document.getElementById('wrapReportCustom');
  const wrapField = document.getElementById('wrapReportField');
  const reportModeBtns = document.querySelectorAll('[data-report-mode]');
  const exportBtn = document.getElementById('membersExportBtn');
  const exportLabelEl = document.getElementById('membersExportLabel');
  const kpiCards = document.querySelectorAll('.member-kpi-card');

  function getParams() {
    const rType = reportTypeEl ? reportTypeEl.value : 'all';
    const params = {
      membership_filter: membershipEl ? membershipEl.value : 'all',
      plan: planEl ? planEl.value : 'all',
      status: statusEl ? statusEl.value : 'all',
      country_id: countryEl ? countryEl.value : '',
      state_id: stateEl ? stateEl.value : '',
      city_id: cityEl ? cityEl.value : '',
      report_type: rType
    };
    if (rType === 'daily' && reportDateEl && reportDateEl.value) {
      params.report_date = reportDateEl.value;
      params.date_field = dateFieldEl ? dateFieldEl.value : 'activity';
    } else if (rType === 'monthly' && reportMonthEl && reportMonthEl.value) {
      params.report_month = reportMonthEl.value;
      params.date_field = dateFieldEl ? dateFieldEl.value : 'activity';
    } else if (rType === 'custom') {
      if (reportFromEl && reportFromEl.value) params.date_from = reportFromEl.value;
      if (reportToEl && reportToEl.value) params.date_to = reportToEl.value;
      params.date_field = dateFieldEl ? dateFieldEl.value : 'activity';
    }
    return params;
  }

  function syncReportUi(openPicker = false) {
    const rType = reportTypeEl ? reportTypeEl.value : 'all';
    reportModeBtns.forEach(btn => {
      btn.classList.toggle('active', btn.dataset.reportMode === rType);
    });
    if (wrapDaily) {
      wrapDaily.classList.toggle('d-none', rType !== 'daily');
      wrapDaily.classList.toggle('d-flex', rType === 'daily');
    }
    if (wrapMonthly) {
      wrapMonthly.classList.toggle('d-none', rType !== 'monthly');
      wrapMonthly.classList.toggle('d-flex', rType === 'monthly');
    }
    if (wrapCustom) {
      wrapCustom.classList.toggle('d-none', rType !== 'custom');
      wrapCustom.classList.toggle('d-flex', rType === 'custom');
    }
    if (wrapField) {
      wrapField.classList.toggle('d-none', rType === 'all');
      wrapField.classList.toggle('d-flex', rType !== 'all');
    }
    if (exportLabelEl) {
      if (rType === 'daily') exportLabelEl.textContent = 'Export Daily Report (Excel)';
      else if (rType === 'monthly') exportLabelEl.textContent = 'Export Monthly Report (Excel)';
      else if (rType === 'custom') exportLabelEl.textContent = 'Export Custom Report (Excel)';
      else exportLabelEl.textContent = 'Export Excel / CSV';
    }
    if (openPicker) {
      const targetInp = rType === 'daily' ? reportDateEl : (rType === 'monthly' ? reportMonthEl : (rType === 'custom' ? reportFromEl : null));
      if (targetInp) {
        setTimeout(() => {
          targetInp.focus();
          if (typeof targetInp.showPicker === 'function') {
            try { targetInp.showPicker(); } catch (e) {}
          }
        }, 40);
      }
    }
  }

  function syncKpiHighlight() {
    const cur = membershipEl ? membershipEl.value : 'all';
    kpiCards.forEach(card => {
      card.classList.toggle('active-kpi', card.dataset.kpiFilter === cur);
    });
  }

  function syncExportLink() {
    if (!exportBtn) return;
    const p = getParams();
    const qs = new URLSearchParams();
    Object.entries(p).forEach(([k, v]) => {
      if (v && v !== 'all') qs.set(k, v);
    });
    const qVal = membersTable ? membersTable.search() : '';
    if (qVal) qs.set('q', qVal);
    exportBtn.href = "{{ route('admin.members.export') }}" + (qs.toString() ? '?' + qs.toString() : '');
  }

  const membersTable = new DataTable('#membersDataTable', {
    processing: true,
    serverSide: true,
    pageLength: 10,
    lengthMenu: [10, 25, 50, 100],
    pagingType: 'full_numbers',
    order: [[0, 'desc']],
    language: Object.assign({}, window.iasswDtLanguage, {
      processing: 'Loading members...',
      emptyTable: 'No members found matching your criteria.'
    }),
    ajax: {
      url: "{{ route('admin.members.data') }}",
      type: 'GET',
      data: function (d) {
        Object.assign(d, getParams());
      }
    },
    columns: [
      { data: 'id', name: 'arm_member_id' },
      { data: 'profile', name: 'arm_display_name' },
      { data: 'email', name: 'arm_user_email' },
      { data: 'location', name: 'country_id' },
      { data: 'plans', name: 'latest_plan_id' },
      { data: 'started', name: 'membership_started_at' },
      { data: 'expiry', name: 'membership_expires_at' },
      { data: 'status', name: 'is_paid' },
      { data: 'actions', name: 'actions', orderable: false, searchable: false }
    ]
  });

  membersTable.on('draw', syncExportLink);

  // Navigate to full member details & plan history when clicking any row
  document.querySelector('#membersDataTable tbody').addEventListener('click', function (e) {
    if (e.target.closest('a, button, form, input, select')) {
      return;
    }
    const tr = e.target.closest('tr');
    if (!tr) return;
    const rowData = membersTable.row(tr).data();
    if (rowData && rowData.show_url) {
      window.location.href = rowData.show_url;
    }
  });

  function reloadMembers() {
    syncKpiHighlight();
    syncExportLink();
    membersTable.ajax.reload();
  }

  kpiCards.forEach(card => {
    card.addEventListener('click', function () {
      if (membershipEl) {
        membershipEl.value = this.dataset.kpiFilter || 'all';
      }
      reloadMembers();
    });
  });

  [membershipEl, planEl, statusEl, cityEl, reportDateEl, reportMonthEl, reportFromEl, reportToEl, dateFieldEl].forEach(el => {
    if (el) el.addEventListener('change', reloadMembers);
  });

  reportModeBtns.forEach(btn => {
    btn.addEventListener('click', function () {
      if (reportTypeEl) {
        reportTypeEl.value = this.dataset.reportMode || 'all';
      }
      syncReportUi(true);
      reloadMembers();
    });
  });

  function loadStatesAndReload(cid) {
    stateEl.innerHTML = '<option value="">All States</option>';
    cityEl.innerHTML = '<option value="">All Cities</option>';
    if (!cid || cid === 'unassigned') {
      reloadMembers();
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
        reloadMembers();
      })
      .catch(reloadMembers);
  }

  if (countryEl) {
    countryEl.addEventListener('change', function () {
      loadStatesAndReload(this.value);
    });
  }

  if (stateEl) {
    stateEl.addEventListener('change', function () {
      const sid = this.value;
      cityEl.innerHTML = '<option value="">All Cities</option>';
      if (!sid) {
        reloadMembers();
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
          reloadMembers();
        })
        .catch(reloadMembers);
    });
  }

  const resetBtn = document.getElementById('membersFilterResetBtn');
  if (resetBtn) {
    resetBtn.addEventListener('click', function () {
      if (membershipEl) membershipEl.value = 'all';
      if (planEl) planEl.value = 'all';
      if (statusEl) statusEl.value = 'all';
      if (countryEl) countryEl.value = '';
      if (stateEl) stateEl.innerHTML = '<option value="">All States</option>';
      if (cityEl) cityEl.innerHTML = '<option value="">All Cities</option>';
      if (reportTypeEl) reportTypeEl.value = 'all';
      if (dateFieldEl) dateFieldEl.value = 'activity';
      syncReportUi(false);
      membersTable.search('');
      reloadMembers();
    });
  }

  syncReportUi(false);
  syncKpiHighlight();
  syncExportLink();
});
</script>
@endpush
