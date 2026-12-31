@extends('backend.layouts.master')
@section('title', 'Admin Dashboard')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
<style>
  #dashboardAnalyticsCard .select2-container--bootstrap-5 .select2-selection--single {
    min-height: 31px;
    padding: 0.2rem 1.8rem 0.2rem 0.65rem;
    font-size: 0.85rem;
    border-color: #cbd5e1;
    border-radius: 6px;
    background-color: #ffffff;
  }
  #dashboardAnalyticsCard .select2-container--bootstrap-5.select2-container--focus .select2-selection--single,
  #dashboardAnalyticsCard .select2-container--bootstrap-5.select2-container--open .select2-selection--single {
    border-color: #0c4c81;
    box-shadow: 0 0 0 0.18rem rgba(12, 76, 129, 0.16);
  }
  #dashboardAnalyticsCard .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
    line-height: 1.45;
    color: #0f172a;
    font-weight: 500;
  }
  #dashboardAnalyticsCard .select2-container--bootstrap-5 .select2-selection--single .select2-selection__clear {
    right: 1.55rem;
    width: 0.65rem;
    height: 0.65rem;
  }
  .select2-container--bootstrap-5 .select2-dropdown {
    border-color: #cbd5e1;
    border-radius: 8px;
    box-shadow: 0 10px 25px rgba(15, 23, 42, 0.12);
    font-size: 0.86rem;
  }
  .select2-container--bootstrap-5 .select2-results__option--selected {
    background-color: #0c4c81 !important;
  }
  .select2-container--bootstrap-5 .select2-results__option--highlighted {
    background-color: #e0f2fe !important;
    color: #0c4c81 !important;
  }
</style>
@endpush

@section('content')
@php
  $totalItems = collect($counts)->sum();
  $totalTypes = count($types ?? []);
@endphp

<!-- AdminLTE Content Header -->
<div class="content-header px-0 pt-1 pb-3">
  <div class="row align-items-center">
    <div class="col-sm-6">
      <h1 class="m-0">Dashboard <small class="text-muted fs-6 fw-normal">IASSW Executive Overview</small></h1>
    </div>
    <div class="col-sm-6">
      <ol class="breadcrumb float-sm-end mb-0 small">
        <li class="breadcrumb-item"><a href="{{ url('/admin') }}" class="text-decoration-none"><i class="fas fa-home me-1"></i>Home</a></li>
        <li class="breadcrumb-item active">Dashboard</li>
      </ol>
    </div>
  </div>
</div>

<!-- Row 1: 4 Client-Focused Executive KPI Cards -->
<div class="row">
  <!-- Box 1: Unified Posts (bg-info) -->
  @if(auth()->user()->hasPermission('manage_posts'))
  <div class="col-lg-3 col-6">
    <div class="small-box bg-info">
      <div class="inner">
        <h3>{{ number_format($totalNewsCount ?? 0) }}</h3>
        <p>All Publishing Posts ({{ number_format($newsCount ?? 0) }} Published)</p>
      </div>
      <div class="icon">
        <i class="fas fa-thumbtack"></i>
      </div>
      <a href="{{ route('admin.news.index') }}" class="small-box-footer">
        Manage All Posts <i class="fas fa-arrow-circle-right ms-1"></i>
      </a>
    </div>
  </div>
  @endif

  <!-- Box 2: Global Members (bg-success) -->
  @if(auth()->user()->hasPermission('manage_members'))
  <div class="col-lg-3 col-6">
    <div class="small-box bg-success">
      <div class="inner">
        <h3>{{ number_format($totalMembersCount ?? 0) }}</h3>
        <p>Global Members ({{ number_format($countriesCovered ?? 0) }} Countries)</p>
      </div>
      <div class="icon">
        <i class="fas fa-users"></i>
      </div>
      <a href="{{ route('admin.members.index') }}" class="small-box-footer">
        Open Member Directory <i class="fas fa-arrow-circle-right ms-1"></i>
      </a>
    </div>
  </div>
  @endif

  <!-- Box 3: Total Membership Revenue (bg-warning) -->
  @if(auth()->user()->hasPermission('manage_members'))
  <div class="col-lg-3 col-6">
    <div class="small-box bg-warning">
      <div class="inner">
        <h3>${{ number_format($totalRevenueUsd ?? 0, 0) }}<sup style="font-size: 16px; margin-left: 3px;">USD</sup></h3>
        <p>Membership Revenue (${{ number_format($currentYearRevenueUsd ?? 0, 0) }} in {{ $currentYear ?? date('Y') }})</p>
      </div>
      <div class="icon">
        <i class="fas fa-dollar-sign"></i>
      </div>
      <a href="{{ route('admin.members.index', ['membership_filter' => 'paid']) }}" class="small-box-footer">
        Paid Members &amp; Reports ({{ number_format($paidTransactionsCount ?? 0) }} Txns) <i class="fas fa-arrow-circle-right ms-1"></i>
      </a>
    </div>
  </div>
  @endif

  <!-- Box 4: Active Paid Members & Renewals Due (bg-primary) -->
  @if(auth()->user()->hasPermission('manage_members'))
  <div class="col-lg-3 col-6">
    <div class="small-box bg-primary">
      <div class="inner">
        <h3>{{ number_format($activePaidMembersCount ?? 0) }}</h3>
        <p>Active Paid ({{ number_format($lifetimeMembersCount ?? 0) }} Lifetime &bull; {{ number_format($expiringSoonCount ?? 0) }} Expiring 30d)</p>
      </div>
      <div class="icon">
        <i class="fas fa-award"></i>
      </div>
      <a href="{{ ($pendingReviewsCount ?? 0) > 0 ? route('admin.applications.index') : route('admin.members.index', ['membership_filter' => 'expiring_soon']) }}" class="small-box-footer">
        @if(($pendingReviewsCount ?? 0) > 0)
          {{ $pendingReviewsCount }} Pending Review(s) &amp; Renewals <i class="fas fa-arrow-circle-right ms-1"></i>
        @else
          Manage Renewals &amp; Applications <i class="fas fa-arrow-circle-right ms-1"></i>
        @endif
      </a>
    </div>
  </div>
  @endif
</div>

<!-- Row 2: Interactive Revenue & Membership Analytics (With Dynamic Filters) -->
@if(auth()->user()->hasPermission('manage_members'))
<div class="card border-0 shadow-sm mb-4 overflow-hidden" id="dashboardAnalyticsCard" style="border-top: 4px solid #0c4c81 !important;">
  <div class="card-header py-3 border-bottom" style="background: linear-gradient(90deg, #eff6ff 0%, #f8fafc 60%, #eef2ff 100%);">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
      <div class="d-flex align-items-center gap-2">
        <span class="d-inline-flex align-items-center justify-content-center rounded-3 text-white shadow-sm" style="width: 38px; height: 38px; background: linear-gradient(135deg, #0c4c81, #0284c7);">
          <i class="fas fa-chart-line"></i>
        </span>
        <div>
          <h5 class="card-title fw-bold mb-0 text-dark">Revenue &amp; Membership Analytics</h5>
          <small class="text-muted" id="analyticsPeriodSubtitle">{{ $initialAnalytics['period_label'] ?? ('Year ' . date('Y')) }}</small>
        </div>
      </div>

      <!-- Dynamic Filter Controls (Select2 Searchable Dropdowns) -->
      <div class="d-flex flex-wrap align-items-center gap-2">
        <div style="min-width: 195px;">
          <select id="dashPeriod" class="form-select form-select-sm js-dash-select2" data-nosearch="1" aria-label="Time Period">
            <option value="this_year" selected>This Year ({{ $currentYear ?? date('Y') }} Monthly)</option>
            <option value="all_years">All Years (Yearly Trend)</option>
            <option value="last_12_months">Last 12 Months</option>
            <option value="last_30_days">Last 30 Days (Daily)</option>
            <option value="year">Specific Year...</option>
            <option value="custom">Custom Date Range...</option>
          </select>
        </div>

        <div id="dashYearWrap" class="d-none" style="min-width: 96px;">
          <select id="dashYear" class="form-select form-select-sm js-dash-select2" aria-label="Select Year">
            @foreach($availableYears ?? [date('Y')] as $yr)
              <option value="{{ $yr }}" {{ (int)$yr === (int)($currentYear ?? date('Y')) ? 'selected' : '' }}>{{ $yr }}</option>
            @endforeach
          </select>
        </div>

        <div id="dashCustomDates" class="d-none align-items-center gap-1">
          <input type="date" id="dashDateFrom" class="form-control form-control-sm" value="{{ date('Y-01-01') }}" style="width: 132px;">
          <span class="small text-muted">to</span>
          <input type="date" id="dashDateTo" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" style="width: 132px;">
        </div>

        <div style="min-width: 200px;">
          <select id="dashPlan" class="form-select form-select-sm js-dash-select2" data-placeholder="All Membership Plans" data-clear="1" aria-label="Membership Plan">
            <option value="">All Membership Plans</option>
            @foreach($filterPlans ?? [] as $pl)
              <option value="{{ $pl->id }}">{{ $pl->name }}</option>
            @endforeach
          </select>
        </div>

        <div style="min-width: 195px;">
          <select id="dashCountry" class="form-select form-select-sm js-dash-select2" data-placeholder="All Countries" data-clear="1" aria-label="Country">
            <option value="">All Countries</option>
            @foreach($filterCountries ?? [] as $ct)
              <option value="{{ $ct->id }}">{{ $ct->flag_emoji }} {{ $ct->name }}</option>
            @endforeach
          </select>
        </div>

        <button type="button" id="dashResetBtn" class="btn btn-sm btn-outline-secondary" title="Reset Filters">
          <i class="fas fa-undo-alt"></i>
        </button>

        <span id="dashLoading" class="spinner-border spinner-border-sm text-primary d-none" role="status" aria-hidden="true"></span>
      </div>
    </div>
  </div>

  <div class="card-body">
    <!-- Colourful Filtered Summary Strip -->
    <div class="row g-3 mb-4">
      <div class="col-6 col-md-3">
        <div class="p-3 rounded-3 text-white shadow-sm h-100 d-flex justify-content-between align-items-start" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%);">
          <div>
            <div class="small fw-semibold text-uppercase" style="font-size: 11px; opacity: 0.9;">Filtered Revenue</div>
            <div class="fs-4 fw-bold mt-1" id="kpiFilteredRev">${{ number_format($initialAnalytics['summary']['revenue'] ?? 0, 2) }}</div>
            <div class="small" style="opacity: 0.85;">Verified USD collections</div>
          </div>
          <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 40px; height: 40px; background: rgba(255,255,255,0.2); font-size: 17px;">
            <i class="fas fa-dollar-sign"></i>
          </span>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="p-3 rounded-3 text-white shadow-sm h-100 d-flex justify-content-between align-items-start" style="background: linear-gradient(135deg, #0c4c81 0%, #0284c7 100%);">
          <div>
            <div class="small fw-semibold text-uppercase" style="font-size: 11px; opacity: 0.9;">Paid Transactions</div>
            <div class="fs-4 fw-bold mt-1" id="kpiFilteredTxns">{{ number_format($initialAnalytics['summary']['transactions'] ?? 0) }}</div>
            <div class="small" style="opacity: 0.85;">Completed payments in range</div>
          </div>
          <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 40px; height: 40px; background: rgba(255,255,255,0.2); font-size: 17px;">
            <i class="fas fa-receipt"></i>
          </span>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="p-3 rounded-3 text-white shadow-sm h-100 d-flex justify-content-between align-items-start" style="background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);">
          <div>
            <div class="small fw-semibold text-uppercase" style="font-size: 11px; opacity: 0.9;">Paid Members Active/Joined</div>
            <div class="fs-4 fw-bold mt-1" id="kpiFilteredMembers">{{ number_format($initialAnalytics['summary']['paid_members'] ?? 0) }}</div>
            <div class="small" style="opacity: 0.85;">Matching selected filters</div>
          </div>
          <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 40px; height: 40px; background: rgba(255,255,255,0.2); font-size: 17px;">
            <i class="fas fa-user-check"></i>
          </span>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="p-3 rounded-3 text-white shadow-sm h-100 d-flex justify-content-between align-items-start" style="background: linear-gradient(135deg, #d97706 0%, #f59e0b 100%);">
          <div>
            <div class="small fw-semibold text-uppercase" style="font-size: 11px; opacity: 0.9;">Avg. Payment Value</div>
            <div class="fs-4 fw-bold mt-1" id="kpiFilteredAvg">${{ number_format($initialAnalytics['summary']['avg_payment'] ?? 0, 2) }}</div>
            <div class="small" style="opacity: 0.85;">Per completed transaction</div>
          </div>
          <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 40px; height: 40px; background: rgba(255,255,255,0.2); font-size: 17px;">
            <i class="fas fa-coins"></i>
          </span>
        </div>
      </div>
    </div>

    <!-- Primary Charts Row: Revenue Trend + Revenue by Plan -->
    <div class="row g-4">
      <div class="col-lg-8">
        <div class="border rounded-3 shadow-xs h-100 bg-white overflow-hidden" style="border-top: 3px solid #0284c7 !important;">
          <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom" style="background: linear-gradient(90deg, #f0f9ff 0%, #ffffff 100%);">
            <h6 class="fw-bold text-dark mb-0"><i class="fas fa-chart-bar text-primary me-1"></i> Membership Revenue (USD) &amp; Payment Volume</h6>
            <span class="badge bg-primary text-white" id="trendGranularityBadge">{{ ucfirst($initialAnalytics['granularity'] ?? 'monthly') }}</span>
          </div>
          <div class="p-3">
            <div style="position: relative; height: 290px;">
              <canvas id="revenueTrendChart"></canvas>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="border rounded-3 shadow-xs h-100 bg-white overflow-hidden d-flex flex-column" style="border-top: 3px solid #f59e0b !important;">
          <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom" style="background: linear-gradient(90deg, #fffbeb 0%, #ffffff 100%);">
            <h6 class="fw-bold text-dark mb-0"><i class="fas fa-chart-pie text-warning me-1"></i> Revenue by Plan</h6>
            <span class="badge bg-warning text-dark">USD share</span>
          </div>
          <div class="p-3 d-flex flex-column flex-grow-1">
            <div style="position: relative; height: 250px; flex: 1;">
              <canvas id="planDistributionChart"></canvas>
            </div>
            <div id="planEmptyNotice" class="text-center text-muted small py-4 d-none">No paid transactions for the selected filter.</div>
          </div>
        </div>
      </div>
    </div>

    <!-- Secondary Charts Row: Top Countries + Membership Health -->
    <div class="row g-4 mt-1">
      <div class="col-lg-7">
        <div class="border rounded-3 shadow-xs h-100 bg-white overflow-hidden" style="border-top: 3px solid #10b981 !important;">
          <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom" style="background: linear-gradient(90deg, #ecfdf5 0%, #ffffff 100%);">
            <h6 class="fw-bold text-dark mb-0"><i class="fas fa-globe-americas text-success me-1"></i> Top Countries by Revenue (USD)</h6>
            <a href="{{ route('admin.members.index', ['membership_filter' => 'paid']) }}" class="badge bg-success-subtle text-success border border-success-subtle text-decoration-none">Explore all &rarr;</a>
          </div>
          <div class="p-3">
            <div style="position: relative; height: 260px;">
              <canvas id="topCountriesChart"></canvas>
            </div>
            <div id="countryEmptyNotice" class="text-center text-muted small py-4 d-none">No country revenue data for the selected filter.</div>
          </div>
        </div>
      </div>

      <div class="col-lg-5">
        <div class="border rounded-3 shadow-xs h-100 bg-white overflow-hidden" style="border-top: 3px solid #6366f1 !important;">
          <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom" style="background: linear-gradient(90deg, #eef2ff 0%, #ffffff 100%);">
            <h6 class="fw-bold text-dark mb-0"><i class="fas fa-heartbeat text-danger me-1"></i> Membership Standing &amp; Renewals</h6>
            <span class="badge text-white" style="background:#6366f1;">Paid accounts</span>
          </div>
          <div class="p-3">
            <div class="row align-items-center g-2">
            <div class="col-sm-6">
              <div style="position: relative; height: 215px;">
                <canvas id="membershipHealthChart"></canvas>
              </div>
            </div>
            <div class="col-sm-6">
              <ul class="list-group list-group-flush small">
                <li class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center">
                  <a href="{{ route('admin.members.index', ['membership_filter' => 'active_paid']) }}" class="text-decoration-none text-dark">
                    <span class="badge rounded-pill me-1" style="background:#10b981;">&nbsp;</span> Active Annual
                  </a>
                  <strong id="healthActiveAnnual">{{ number_format($initialAnalytics['health']['active_annual'] ?? 0) }}</strong>
                </li>
                <li class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center">
                  <a href="{{ route('admin.members.index', ['membership_filter' => 'lifetime']) }}" class="text-decoration-none text-dark">
                    <span class="badge rounded-pill me-1" style="background:#0c4c81;">&nbsp;</span> Lifetime Paid
                  </a>
                  <strong id="healthLifetime">{{ number_format($initialAnalytics['health']['lifetime'] ?? 0) }}</strong>
                </li>
                <li class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center">
                  <a href="{{ route('admin.members.index', ['membership_filter' => 'expiring_soon']) }}" class="text-decoration-none text-dark">
                    <span class="badge rounded-pill me-1" style="background:#f59e0b;">&nbsp;</span> Expiring (30d)
                  </a>
                  <strong class="text-warning-emphasis" id="healthExpiring">{{ number_format($initialAnalytics['health']['expiring_30d'] ?? 0) }}</strong>
                </li>
                <li class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center">
                  <a href="{{ route('admin.members.index', ['membership_filter' => 'expired']) }}" class="text-decoration-none text-dark">
                    <span class="badge rounded-pill me-1" style="background:#ef4444;">&nbsp;</span> Expired Paid
                  </a>
                  <strong class="text-danger" id="healthExpired">{{ number_format($initialAnalytics['health']['expired'] ?? 0) }}</strong>
                </li>
                <li class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center">
                  <a href="{{ route('admin.applications.index') }}" class="text-decoration-none text-dark">
                    <span class="badge rounded-pill me-1" style="background:#6366f1;">&nbsp;</span> Pending Reviews
                  </a>
                  <strong class="text-primary">{{ number_format($pendingReviewsCount ?? 0) }}</strong>
                </li>
              </ul>
            </div>
          </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endif

<!-- Row 3: Quick Operations Strip -->
<div class="row mb-2">
  @if(auth()->user()->hasPermission('manage_posts'))
  <div class="col-12 col-sm-6 col-md-3">
    <a href="{{ route('admin.news.create') }}" class="text-decoration-none">
      <div class="info-box">
        <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-thumbtack"></i></span>
        <div class="info-box-content">
          <span class="info-box-text">Unified Publishing</span>
          <span class="info-box-number text-primary">Add New Post</span>
        </div>
      </div>
    </a>
  </div>
  @endif

  @if(auth()->user()->hasPermission('manage_members'))
  <div class="col-12 col-sm-6 col-md-3">
    <a href="{{ route('admin.applications.index') }}" class="text-decoration-none">
      <div class="info-box">
        <span class="info-box-icon bg-success elevation-1"><i class="fas fa-inbox"></i></span>
        <div class="info-box-content">
          <span class="info-box-text">Membership Desk</span>
          <span class="info-box-number text-success">Applications ({{ $pendingAppsCount ?? 0 }})</span>
        </div>
      </div>
    </a>
  </div>
  @endif

  @if(auth()->user()->hasPermission('manage_emails'))
  <div class="col-12 col-sm-6 col-md-3">
    <a href="{{ route('admin.email-templates.index') }}" class="text-decoration-none">
      <div class="info-box">
        <span class="info-box-icon bg-info elevation-1"><i class="fas fa-envelope-open-text"></i></span>
        <div class="info-box-content">
          <span class="info-box-text">Mailers &amp; Certificates</span>
          <span class="info-box-number text-info">Email Templates</span>
        </div>
      </div>
    </a>
  </div>
  @endif

  @if(auth()->user()->hasPermission('manage_users'))
  <div class="col-12 col-sm-6 col-md-3">
    <a href="{{ route('admin.roles.index') }}" class="text-decoration-none">
      <div class="info-box">
        <span class="info-box-icon bg-orange elevation-1"><i class="fas fa-user-shield"></i></span>
        <div class="info-box-content">
          <span class="info-box-text">Access Control</span>
          <span class="info-box-number">Roles &amp; Users</span>
        </div>
      </div>
    </a>
  </div>
  @endif
</div>

<!-- Row 4: Recent Activity Previews (Posts & Members) -->
<div class="row mb-4">
  <!-- Col 1: Recent Global Posts -->
  @if(auth()->user()->hasPermission('manage_posts'))
  <div class="col-lg-6 mb-3 mb-lg-0">
    <div class="card card-primary card-outline h-100 mb-0 shadow-sm">
      <div class="card-header border-bottom-0 pb-2 d-flex justify-content-between align-items-center">
        <h3 class="card-title fw-bold">
          <i class="fas fa-newspaper text-primary me-2"></i>Recent Global Publications
        </h3>
        <a href="{{ route('admin.news.index') }}" class="btn btn-xs btn-outline-primary" style="font-size: 12px; padding: 2px 8px;">
          View All ({{ number_format($totalNewsCount ?? 0) }}) <i class="fas fa-arrow-right ms-1"></i>
        </a>
      </div>
      <div class="card-body p-0 table-responsive">
        <table class="table admin-table align-middle mb-0" style="font-size: 13px;">
          <thead class="bg-light">
            <tr>
              <th>Title &amp; Category</th>
              <th>Date</th>
              <th class="text-end">Status</th>
            </tr>
          </thead>
          <tbody>
            @forelse($recentPosts ?? [] as $post)
              <tr>
                <td>
                  <div class="fw-semibold text-dark text-truncate" style="max-width: 280px;" title="{{ $post->clean_title }}">
                    {{ $post->clean_title }}
                  </div>
                  <div class="small text-muted d-flex align-items-center gap-2 mt-0.5">
                    <span class="badge bg-light text-secondary border">{{ ucfirst(str_replace('-', ' ', $post->post_section ?? 'news')) }}</span>
                    <span>&bull; {{ $post->author_name }}</span>
                    @if($post->is_members_only)
                      <span class="text-warning"><i class="fa fa-lock ms-1"></i> Members</span>
                    @endif
                  </div>
                </td>
                <td class="text-muted text-nowrap">
                  {{ $post->post_date ? $post->post_date->format('d/m/y') : '—' }}
                </td>
                <td class="text-end">
                  @if($post->post_status === 'publish')
                    <span class="badge-status-published"><i class="fa fa-circle-check"></i> Published</span>
                  @else
                    <span class="badge-status-hidden"><i class="fa fa-eye-slash"></i> {{ ucfirst($post->post_status) }}</span>
                  @endif
                </td>
              </tr>
            @empty
              <tr><td colspan="3" class="text-center text-muted py-3">No posts found.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
  @endif

  <!-- Col 2: Recent Member Registrations -->
  @if(auth()->user()->hasPermission('manage_members'))
  <div class="col-lg-6">
    <div class="card card-success card-outline h-100 mb-0 shadow-sm">
      <div class="card-header border-bottom-0 pb-2 d-flex justify-content-between align-items-center">
        <h3 class="card-title fw-bold">
          <i class="fas fa-user-graduate text-success me-2"></i>Recent Member Registrations
        </h3>
        <a href="{{ route('admin.members.index') }}" class="btn btn-xs btn-outline-success" style="font-size: 12px; padding: 2px 8px;">
          View All ({{ number_format($totalMembersCount ?? 0) }}) <i class="fas fa-arrow-right ms-1"></i>
        </a>
      </div>
      <div class="card-body p-0 table-responsive">
        <table class="table admin-table align-middle mb-0" style="font-size: 13px;">
          <thead class="bg-light">
            <tr>
              <th>Member / Country</th>
              <th>Plan</th>
              <th class="text-end">Status</th>
            </tr>
          </thead>
          <tbody>
            @forelse($recentMembers ?? [] as $member)
              <tr>
                <td>
                  <a href="{{ route('admin.members.show', $member->arm_member_id) }}" class="fw-semibold text-dark text-decoration-none d-block text-truncate" style="max-width: 250px;" title="{{ $member->arm_display_name ?: $member->arm_user_login }}">
                    {{ $member->arm_display_name ?: $member->arm_user_login }}
                  </a>
                  <div class="small text-muted mt-0.5">
                    @if($member->country)
                      <span class="me-1">{{ $member->country->flag_emoji }} {{ $member->country->name }}</span>&bull;
                    @endif
                    <span>{{ $member->formatted_date }}</span>
                  </div>
                </td>
                <td>
                  @php
                    $effPids = $member->effective_plan_ids;
                    $firstPid = $member->latest_plan_id ?: ($effPids[0] ?? null);
                    $planLabel = ($firstPid && isset($armPlansMap[$firstPid]))
                        ? $armPlansMap[$firstPid]
                        : ($member->is_paid ? 'Paid Member' : 'Free / Subscriber');
                  @endphp
                  <span class="badge bg-light {{ $member->is_paid ? 'text-primary' : 'text-muted' }} border text-truncate" style="font-size: 11px; max-width: 150px;" title="{{ $planLabel }}">
                    {{ \Illuminate\Support\Str::limit($planLabel, 24) }}
                  </span>
                </td>
                <td class="text-end">
                  <span class="badge {{ $member->status_badge_class }} border" style="font-size: 11px;">
                    {{ $member->status_label }}
                  </span>
                </td>
              </tr>
            @empty
              <tr><td colspan="3" class="text-center text-muted py-3">No members found.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
  @endif
</div>

<!-- Row 5: Content Sections Grouped in AdminLTE Outlined Cards -->
@if(auth()->user()->hasPermission('manage_cms'))
<div id="cmsModulesSection">
  @php
    $groupThemes = [
      'News & Events'        => ['card' => 'card-primary', 'icon' => 'fas fa-bullhorn text-primary', 'badge' => 'bg-primary'],
      'About'                => ['card' => 'card-info',    'icon' => 'fas fa-landmark text-info',    'badge' => 'bg-info'],
      'Members'              => ['card' => 'card-success', 'icon' => 'fas fa-graduation-cap text-success', 'badge' => 'bg-success'],
      'Regions'              => ['card' => 'card-warning', 'icon' => 'fas fa-globe-americas text-warning', 'badge' => 'bg-warning text-dark'],
      'Research & Projects'  => ['card' => 'card-danger',  'icon' => 'fas fa-microscope text-danger', 'badge' => 'bg-danger'],
      'SIGs'                 => ['card' => 'card-purple',  'icon' => 'fas fa-users-cog text-purple',  'badge' => 'bg-purple'],
      'Resources & Podcasts' => ['card' => 'card-teal',    'icon' => 'fas fa-folder-open text-success', 'badge' => 'bg-teal'],
    ];
  @endphp

  @foreach(collect($types)->groupBy('group') as $group => $items)
    @php
      $theme = $groupThemes[$group] ?? ['card' => 'card-primary', 'icon' => 'fas fa-cube text-primary', 'badge' => 'bg-primary'];
    @endphp
    <div class="card {{ $theme['card'] }} card-outline mb-4">
      <div class="card-header">
        <h3 class="card-title">
          <i class="{{ $theme['icon'] }}"></i>
          <span>{{ $group }} CMS Modules</span>
        </h3>
        <div class="card-tools">
          <span class="badge {{ $theme['badge'] }} me-2">{{ count($items) }} Modules</span>
          <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
            <i class="fas fa-minus"></i>
          </button>
          <button type="button" class="btn btn-tool" data-card-widget="maximize" title="Maximize">
            <i class="fas fa-expand"></i>
          </button>
        </div>
      </div>

      <div class="card-body">
        <div class="row g-3">
          @foreach($items as $key => $t)
            @php $key = collect($types)->search($t); @endphp
            <div class="col-sm-6 col-md-4 col-xl-3">
              <div class="border rounded p-3 h-100 d-flex flex-column justify-content-between bg-white shadow-xs">
                <div>
                  <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="stat-icon stat-icon--navy" style="width: 40px; height: 40px; font-size: 16px;">
                      <i class="{{ $t['icon'] }}"></i>
                    </div>
                    <span class="badge bg-light text-dark border px-2 py-1">
                      {{ $counts[$key] ?? 0 }} entries
                    </span>
                  </div>
                  <h6 class="fw-bold text-dark mb-1 mt-2">{{ $t['label'] }}</h6>
                  <p class="text-muted small mb-3">Manage {{ strtolower($t['label']) }} records and ordering.</p>
                </div>

                <div class="d-flex gap-2 pt-2 border-top">
                  <a href="{{ route('admin.content.index', $key) }}" class="btn btn-sm btn-outline-primary flex-grow-1 d-inline-flex align-items-center justify-content-center gap-1">
                    <i class="fas fa-list-ul"></i>
                    <span>Manage</span>
                  </a>
                  <a href="{{ route('admin.content.create', $key) }}" class="btn btn-sm btn-primary d-inline-flex align-items-center justify-content-center px-2.5" title="Create New {{ $t['label'] }}">
                    <i class="fas fa-plus"></i>
                  </a>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  @endforeach
</div>
@endif

@if(auth()->user()->hasPermission('manage_members'))
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
  (function () {
    const initialData = @json($initialAnalytics);
    const analyticsEndpoint = @json(route('admin.dashboard.analytics'));

    const palette = [
      '#0c4c81', '#0284c7', '#10b981', '#f59e0b',
      '#6366f1', '#ec4899', '#14b8a6', '#8b5cf6', '#f97316', '#64748b'
    ];

    const fmtUsd = (val) => '$' + Number(val || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    const fmtUsdShort = (val) => '$' + Number(val || 0).toLocaleString('en-US', { maximumFractionDigits: 0 });
    const fmtNum = (val) => Number(val || 0).toLocaleString('en-US');

    let trendChart = null;
    let planChart = null;
    let countryChart = null;
    let healthChart = null;

    function renderAnalytics(data) {
      if (!data || typeof Chart === 'undefined') return;

      document.getElementById('analyticsPeriodSubtitle').textContent = data.period_label || '';
      document.getElementById('trendGranularityBadge').textContent = (data.granularity || 'monthly').replace(/^\w/, c => c.toUpperCase());

      // Summary Strip
      document.getElementById('kpiFilteredRev').textContent = fmtUsd(data.summary?.revenue);
      document.getElementById('kpiFilteredTxns').textContent = fmtNum(data.summary?.transactions);
      document.getElementById('kpiFilteredMembers').textContent = fmtNum(data.summary?.paid_members);
      document.getElementById('kpiFilteredAvg').textContent = fmtUsd(data.summary?.avg_payment);

      // 1. Revenue & Transactions Combo Chart
      const trendCtx = document.getElementById('revenueTrendChart');
      if (trendCtx) {
        if (trendChart) trendChart.destroy();
        trendChart = new Chart(trendCtx, {
          type: 'bar',
          data: {
            labels: data.trend?.labels || [],
            datasets: [
              {
                type: 'bar',
                label: 'Revenue (USD)',
                data: data.trend?.revenue || [],
                backgroundColor: 'rgba(12, 76, 129, 0.82)',
                hoverBackgroundColor: '#0c4c81',
                borderRadius: 6,
                maxBarThickness: 38,
                yAxisID: 'y'
              },
              {
                type: 'line',
                label: 'Paid Transactions',
                data: data.trend?.count || [],
                borderColor: '#10b981',
                backgroundColor: 'rgba(16, 185, 129, 0.14)',
                borderWidth: 2.5,
                pointRadius: 3.5,
                pointHoverRadius: 5,
                tension: 0.3,
                fill: false,
                yAxisID: 'y1'
              }
            ]
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
              legend: { position: 'top', labels: { usePointStyle: true, boxWidth: 8, font: { size: 12 } } },
              tooltip: {
                callbacks: {
                  label: (ctx) => ctx.dataset.yAxisID === 'y'
                    ? ' Revenue: ' + fmtUsd(ctx.parsed.y)
                    : ' Payments: ' + fmtNum(ctx.parsed.y)
                }
              }
            },
            scales: {
              x: { grid: { display: false } },
              y: {
                position: 'left',
                beginAtZero: true,
                ticks: { callback: (v) => fmtUsdShort(v) },
                grid: { color: 'rgba(148, 163, 184, 0.18)' }
              },
              y1: {
                position: 'right',
                beginAtZero: true,
                grid: { drawOnChartArea: false },
                ticks: { precision: 0 }
              }
            }
          }
        });
      }

      // 2. Plan Revenue Doughnut Chart
      const planCanvas = document.getElementById('planDistributionChart');
      const planEmpty = document.getElementById('planEmptyNotice');
      const planLabels = data.plans?.labels || [];
      const planRevs = data.plans?.revenue || [];
      const planCounts = data.plans?.count || [];
      if (planChart) planChart.destroy();
      if (planLabels.length === 0) {
        planCanvas.style.display = 'none';
        planEmpty.classList.remove('d-none');
      } else {
        planCanvas.style.display = 'block';
        planEmpty.classList.add('d-none');
        planChart = new Chart(planCanvas, {
          type: 'doughnut',
          data: {
            labels: planLabels,
            datasets: [{
              data: planRevs,
              backgroundColor: planLabels.map((_, i) => palette[i % palette.length]),
              borderWidth: 2,
              borderColor: '#ffffff'
            }]
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '58%',
            plugins: {
              legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, font: { size: 11 } } },
              tooltip: {
                callbacks: {
                  label: (ctx) => {
                    const idx = ctx.dataIndex;
                    return ' ' + ctx.label + ': ' + fmtUsd(ctx.parsed) + ' (' + fmtNum(planCounts[idx] || 0) + ' txns)';
                  }
                }
              }
            }
          }
        });
      }

      // 3. Top Countries Horizontal Bar Chart
      const countryCanvas = document.getElementById('topCountriesChart');
      const countryEmpty = document.getElementById('countryEmptyNotice');
      const cLabels = data.countries?.labels || [];
      const cRevs = data.countries?.revenue || [];
      const cCounts = data.countries?.count || [];
      if (countryChart) countryChart.destroy();
      if (cLabels.length === 0) {
        countryCanvas.style.display = 'none';
        countryEmpty.classList.remove('d-none');
      } else {
        countryCanvas.style.display = 'block';
        countryEmpty.classList.add('d-none');
        countryChart = new Chart(countryCanvas, {
          type: 'bar',
          data: {
            labels: cLabels,
            datasets: [{
              label: 'Revenue (USD)',
              data: cRevs,
              backgroundColor: cLabels.map((_, i) => palette[i % palette.length]),
              borderRadius: 6,
              maxBarThickness: 22
            }]
          },
          options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
              legend: { display: false },
              tooltip: {
                callbacks: {
                  label: (ctx) => ' ' + fmtUsd(ctx.parsed.x) + ' (' + fmtNum(cCounts[ctx.dataIndex] || 0) + ' payments)'
                }
              }
            },
            scales: {
              x: {
                beginAtZero: true,
                ticks: { callback: (v) => fmtUsdShort(v) },
                grid: { color: 'rgba(148, 163, 184, 0.18)' }
              },
              y: { grid: { display: false } }
            }
          }
        });
      }

      // 4. Membership Standing & Health Doughnut
      const h = data.health || {};
      document.getElementById('healthActiveAnnual').textContent = fmtNum(h.active_annual);
      document.getElementById('healthLifetime').textContent = fmtNum(h.lifetime);
      document.getElementById('healthExpiring').textContent = fmtNum(h.expiring_30d);
      document.getElementById('healthExpired').textContent = fmtNum(h.expired);

      const healthCanvas = document.getElementById('membershipHealthChart');
      if (healthCanvas) {
        if (healthChart) healthChart.destroy();
        healthChart = new Chart(healthCanvas, {
          type: 'doughnut',
          data: {
            labels: ['Active Annual', 'Lifetime Paid', 'Expiring (30d)', 'Expired Paid'],
            datasets: [{
              data: [h.active_annual || 0, h.lifetime || 0, h.expiring_30d || 0, h.expired || 0],
              backgroundColor: ['#10b981', '#0c4c81', '#f59e0b', '#ef4444'],
              borderWidth: 2,
              borderColor: '#ffffff'
            }]
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '62%',
            plugins: {
              legend: { display: false },
              tooltip: {
                callbacks: {
                  label: (ctx) => ' ' + ctx.label + ': ' + fmtNum(ctx.parsed) + ' members'
                }
              }
            }
          }
        });
      }
    }

    async function fetchFilteredAnalytics() {
      const period = document.getElementById('dashPeriod').value;
      const year = document.getElementById('dashYear').value;
      const dateFrom = document.getElementById('dashDateFrom').value;
      const dateTo = document.getElementById('dashDateTo').value;
      const planId = document.getElementById('dashPlan').value;
      const countryId = document.getElementById('dashCountry').value;
      const loader = document.getElementById('dashLoading');

      const params = new URLSearchParams({ period });
      if (period === 'year') params.set('year', year);
      if (period === 'custom') {
        if (dateFrom) params.set('date_from', dateFrom);
        if (dateTo) params.set('date_to', dateTo);
      }
      if (planId) params.set('membership_plan_id', planId);
      if (countryId) params.set('country_id', countryId);

      loader.classList.remove('d-none');
      try {
        const res = await fetch(analyticsEndpoint + '?' + params.toString(), {
          headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        });
        if (res.ok) {
          const json = await res.json();
          renderAnalytics(json);
        }
      } catch (err) {
        console.error('Dashboard analytics load error:', err);
      } finally {
        loader.classList.add('d-none');
      }
    }

    function syncPeriodControls() {
      const period = document.getElementById('dashPeriod').value;
      const yearWrap = document.getElementById('dashYearWrap');
      const customWrap = document.getElementById('dashCustomDates');
      if (yearWrap) yearWrap.classList.toggle('d-none', period !== 'year');
      if (period === 'custom') {
        customWrap.classList.remove('d-none');
        customWrap.classList.add('d-flex');
      } else {
        customWrap.classList.add('d-none');
        customWrap.classList.remove('d-flex');
      }
    }

    document.addEventListener('DOMContentLoaded', function () {
      renderAnalytics(initialData);

      // Initialize Select2 searchable dropdowns on all dashboard filters
      if (window.jQuery && typeof jQuery.fn.select2 === 'function') {
        jQuery('.js-dash-select2').each(function () {
          const $el = jQuery(this);
          $el.select2({
            theme: 'bootstrap-5',
            width: '100%',
            placeholder: $el.data('placeholder') || '',
            allowClear: !!$el.data('clear'),
            minimumResultsForSearch: $el.data('nosearch') ? Infinity : 0
          });
        });

        jQuery('#dashPeriod, #dashYear, #dashPlan, #dashCountry').on('change', function () {
          if (this.id === 'dashPeriod') syncPeriodControls();
          fetchFilteredAnalytics();
        });
      } else {
        ['dashPeriod', 'dashYear', 'dashPlan', 'dashCountry'].forEach(id => {
          const el = document.getElementById(id);
          if (el) {
            el.addEventListener('change', function () {
              if (id === 'dashPeriod') syncPeriodControls();
              fetchFilteredAnalytics();
            });
          }
        });
      }

      ['dashDateFrom', 'dashDateTo'].forEach(id => {
        const el = document.getElementById(id);
        if (el) {
          el.addEventListener('change', fetchFilteredAnalytics);
        }
      });

      const resetBtn = document.getElementById('dashResetBtn');
      if (resetBtn) {
        resetBtn.addEventListener('click', function () {
          if (window.jQuery && typeof jQuery.fn.select2 === 'function') {
            jQuery('#dashPeriod').val('this_year').trigger('change.select2');
            jQuery('#dashPlan').val('').trigger('change.select2');
            jQuery('#dashCountry').val('').trigger('change.select2');
          } else {
            document.getElementById('dashPeriod').value = 'this_year';
            document.getElementById('dashPlan').value = '';
            document.getElementById('dashCountry').value = '';
          }
          syncPeriodControls();
          fetchFilteredAnalytics();
        });
      }
    });
  })();
</script>
@endpush
@endif
@endsection
