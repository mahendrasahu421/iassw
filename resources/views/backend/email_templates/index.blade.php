@extends('backend.layouts.master')
@section('title', 'Dynamic Email Templates & Mailers')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
<style>
  .et-kpi-card {
    border-radius: 12px;
    color: #ffffff;
    transition: transform 0.16s ease, box-shadow 0.16s ease;
  }
  .et-kpi-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 22px rgba(15, 23, 42, 0.14) !important;
  }
  .et-kpi-icon {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.2);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
  }
  .et-cat-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 12px;
    border-radius: 999px;
    font-size: 12.5px;
    font-weight: 600;
    text-decoration: none;
    border: 1px solid #cbd5e1;
    background: #ffffff;
    color: #334155;
    transition: all 0.15s ease;
  }
  .et-cat-pill:hover {
    border-color: #0c4c81;
    color: #0c4c81;
    background: #f0f9ff;
  }
  .et-cat-pill.active {
    background: #0c4c81;
    border-color: #0c4c81;
    color: #ffffff;
  }
  .et-cat-pill.active .badge {
    background: rgba(255, 255, 255, 0.22) !important;
    color: #ffffff !important;
  }
  .et-row-icon {
    width: 36px;
    height: 36px;
    border-radius: 9px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #ffffff;
    font-size: 14px;
    flex-shrink: 0;
  }
  .select2-container--bootstrap-5 .select2-selection--single {
    min-height: 31px;
    padding: 0.2rem 1.8rem 0.2rem 0.65rem;
    font-size: 0.86rem;
    border-color: #cbd5e1;
    border-radius: 6px;
  }
</style>
@endpush

@section('content')
@php
  $totalTplCount = $templates->count();
  $activeTplCount = $templates->where('is_active', true)->count();
  $inactiveTplCount = $totalTplCount - $activeTplCount;
  $selectedCatId = request('email_category_id', 'all');
@endphp

<!-- AdminLTE Content Header -->
<div class="content-header px-0 pt-1 pb-3">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div class="d-flex align-items-center gap-3">
      <span class="d-inline-flex align-items-center justify-content-center rounded-3 text-white shadow-sm" style="width: 46px; height: 46px; background: linear-gradient(135deg, #0c4c81, #0284c7); font-size: 20px;">
        <i class="fas fa-envelope-open-text"></i>
      </span>
      <div>
        <nav aria-label="breadcrumb" class="mb-1">
          <ol class="breadcrumb mb-0 small">
            <li class="breadcrumb-item"><a href="{{ url('/admin') }}" class="text-decoration-none text-muted">Dashboard</a></li>
            <li class="breadcrumb-item text-muted">Email Management</li>
            <li class="breadcrumb-item active text-primary fw-semibold">Email Templates</li>
          </ol>
        </nav>
        <h3 class="mb-0 fw-bold text-dark">Dynamic Email Templates &amp; Mailers</h3>
        <p class="text-muted small mb-0">Manage Welcome Confirmation Letters, Certificates, Renewal Notices, and Plan-Specific Mailers.</p>
      </div>
    </div>

    <div class="d-flex gap-2 flex-wrap">
      <a href="{{ route('admin.email-categories.index') }}" class="btn btn-outline-secondary fw-semibold shadow-sm">
        <i class="fas fa-tags me-1"></i> Manage Categories ({{ $categories->count() }})
      </a>
      <a href="{{ route('admin.email-templates.preview-certificate') }}" target="_blank" class="btn btn-outline-info fw-semibold shadow-sm">
        <i class="fas fa-certificate me-1"></i> Preview Certificate &amp; Letter
      </a>
      <a href="{{ route('admin.email-templates.create') }}" class="btn btn-primary fw-semibold shadow-sm">
        <i class="fas fa-plus me-1"></i> Add New Template
      </a>
    </div>
  </div>
</div>

@if(session('ok'))
  <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm">
    <i class="fas fa-check-circle me-2"></i>{{ session('ok') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
@endif
@if(session('error'))
  <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm">
    <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
@endif

{{-- Row 1: 4 Colourful Executive KPI Cards --}}
<div class="row g-3 mb-4">
  <div class="col-sm-6 col-xl-3">
    <div class="et-kpi-card p-3 shadow-sm h-100 d-flex justify-content-between align-items-start" style="background: linear-gradient(135deg, #0c4c81 0%, #0284c7 100%);">
      <div>
        <div class="small fw-semibold text-uppercase" style="font-size: 11px; opacity: 0.9;">Active Email Templates</div>
        <div class="fs-3 fw-bold mt-1">{{ $activeTplCount }} <span class="fs-6 fw-normal" style="opacity: 0.85;">/ {{ $totalTplCount }}</span></div>
        <div class="small" style="opacity: 0.85;">{{ $inactiveTplCount }} inactive &bull; WYSIWYG enabled</div>
      </div>
      <span class="et-kpi-icon"><i class="fas fa-mail-bulk"></i></span>
    </div>
  </div>

  <div class="col-sm-6 col-xl-3">
    <a href="{{ route('admin.email-categories.index') }}" class="text-decoration-none d-block h-100">
      <div class="et-kpi-card p-3 shadow-sm h-100 d-flex justify-content-between align-items-start" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%);">
        <div>
          <div class="small fw-semibold text-uppercase" style="font-size: 11px; opacity: 0.9;">Email Categories</div>
          <div class="fs-3 fw-bold mt-1">{{ $categories->count() }}</div>
          <div class="small" style="opacity: 0.85;">Dynamic ID-linked categories &rarr;</div>
        </div>
        <span class="et-kpi-icon"><i class="fas fa-tags"></i></span>
      </div>
    </a>
  </div>

  <div class="col-sm-6 col-xl-3">
    <div class="et-kpi-card p-3 shadow-sm h-100 d-flex justify-content-between align-items-start" style="background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);">
      <div>
        <div class="small fw-semibold text-uppercase" style="font-size: 11px; opacity: 0.9;">Auto Membership ID</div>
        <div class="fs-4 fw-bold mt-1 font-monospace">038-5-5-USA</div>
        <div class="small" style="opacity: 0.85;">Seq &bull; Category &bull; Region &bull; ISO3</div>
      </div>
      <span class="et-kpi-icon"><i class="fas fa-fingerprint"></i></span>
    </div>
  </div>

  <div class="col-sm-6 col-xl-3">
    <div class="et-kpi-card p-3 shadow-sm h-100 d-flex justify-content-between align-items-start" style="background: linear-gradient(135deg, #d97706 0%, #f59e0b 100%);">
      <div>
        <div class="small fw-semibold text-uppercase" style="font-size: 11px; opacity: 0.9;">Renewal Cutoff Rule</div>
        <div class="fs-5 fw-bold mt-1">Valid Through 31 Dec</div>
        <div class="small" style="opacity: 0.9;">Renewals &ge; 1 Oct 2026 &rarr; 31 Dec 2027</div>
      </div>
      <span class="et-kpi-icon"><i class="fas fa-calendar-check"></i></span>
    </div>
  </div>
</div>

{{-- Row 2: Search & Category Filter Card --}}
<div class="card card-primary card-outline shadow-sm mb-4">
  <div class="card-body py-3">
    <form method="GET" action="{{ route('admin.email-templates.index') }}" class="row g-2 align-items-center mb-3">
      <div class="col-md-5">
        <div class="input-group input-group-sm">
          <span class="input-group-text bg-light"><i class="fas fa-search text-muted"></i></span>
          <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search by template name, trigger slug, or subject...">
        </div>
      </div>
      <div class="col-md-4">
        <select name="email_category_id" id="etCatFilter" class="form-select form-select-sm js-et-select2">
          <option value="all">All Categories</option>
          @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ (string) $selectedCatId === (string) $cat->id ? 'selected' : '' }}>
              {{ $cat->name }} ({{ $cat->email_templates_count }})
            </option>
          @endforeach
        </select>
      </div>
      <div class="col-auto d-flex gap-2">
        <button type="submit" class="btn btn-sm btn-primary fw-semibold px-3">
          <i class="fas fa-filter me-1"></i> Filter
        </button>
        @if(request()->hasAny(['q', 'email_category_id']))
          <a href="{{ route('admin.email-templates.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-undo-alt me-1"></i> Reset
          </a>
        @endif
      </div>
    </form>

    {{-- One-Click Category Filter Pills --}}
    <div class="d-flex flex-wrap align-items-center gap-2 pt-2 border-top">
      <span class="small text-muted fw-semibold me-1">Quick filter:</span>
      <a href="{{ route('admin.email-templates.index', array_filter(['q' => request('q')])) }}"
         class="et-cat-pill {{ ($selectedCatId === 'all' || empty($selectedCatId)) ? 'active' : '' }}">
        <span>All</span>
        <span class="badge bg-light text-dark border rounded-pill">{{ $categories->sum('email_templates_count') }}</span>
      </a>
      @foreach($categories as $cat)
        <a href="{{ route('admin.email-templates.index', array_filter(['email_category_id' => $cat->id, 'q' => request('q')])) }}"
           class="et-cat-pill {{ (string) $selectedCatId === (string) $cat->id ? 'active' : '' }}">
          <span class="rounded-circle d-inline-block" style="width: 8px; height: 8px; background: {{ $cat->badge_color ?: '#0c4c81' }};"></span>
          <span>{{ $cat->name }}</span>
          <span class="badge bg-light text-dark border rounded-pill">{{ $cat->email_templates_count }}</span>
        </a>
      @endforeach
    </div>
  </div>
</div>

{{-- Row 3: Templates Table --}}
<div class="card border-0 shadow-sm overflow-hidden" style="border-top: 3px solid #0c4c81 !important;">
  <div class="card-header py-3 d-flex justify-content-between align-items-center" style="background: linear-gradient(90deg, #f0f9ff 0%, #ffffff 100%);">
    <h5 class="card-title fw-bold mb-0 text-dark">
      <i class="fas fa-list-alt text-primary me-2"></i>Configured Templates &amp; Mailers
    </h5>
    <span class="badge bg-primary rounded-pill px-3 py-2">{{ $totalTplCount }} {{ \Illuminate\Support\Str::plural('Template', $totalTplCount) }}</span>
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light text-muted text-uppercase" style="font-size: 11.5px; letter-spacing: 0.3px;">
        <tr>
          <th class="ps-3">Template Name &amp; Trigger Slug</th>
          <th>Category</th>
          <th>Assigned Plan</th>
          <th>Subject Line</th>
          <th class="text-center">Status</th>
          <th class="text-end pe-3">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($templates as $tpl)
          @php
            $catColor = $tpl->emailCategory->badge_color ?? '#0c4c81';
            $isCert = ($tpl->emailCategory->slug ?? $tpl->category) === 'certificate';
          @endphp
          <tr>
            <td class="ps-3">
              <div class="d-flex align-items-start gap-2">
                <span class="et-row-icon mt-1 shadow-xs" style="background: {{ $catColor }};">
                  <i class="fas {{ $isCert ? 'fa-certificate' : 'fa-envelope' }}"></i>
                </span>
                <div class="min-w-0">
                  <div class="fw-bold text-dark">
                    <a href="{{ route('admin.email-templates.edit', $tpl->id) }}" class="text-dark text-decoration-none">
                      {{ $tpl->name }}
                    </a>
                    @if($tpl->is_system)
                      <span class="badge bg-info-subtle text-info border border-info-subtle ms-1" style="font-size: 10px;">System</span>
                    @endif
                    @if($tpl->isInvoiceLayout())
                      <span class="badge bg-danger-subtle text-danger border border-danger-subtle ms-1" style="font-size: 10px;"><i class="fas fa-paperclip me-1"></i>PDF Attached</span>
                    @endif
                  </div>
                  <div class="small text-muted font-monospace">{{ $tpl->slug }}</div>
                  @if($tpl->description)
                    <div class="small text-muted mt-1">{{ \Illuminate\Support\Str::limit($tpl->description, 95) }}</div>
                  @endif
                </div>
              </div>
            </td>
            <td>
              @if($tpl->emailCategory)
                <span class="badge rounded-pill text-white px-2 py-1 shadow-xs" style="background: {{ $catColor }}; font-size: 11.5px;">
                  {{ $tpl->emailCategory->name }}
                </span>
              @else
                <span class="badge rounded-pill bg-light text-muted border">Uncategorised</span>
              @endif
            </td>
            <td>
              @if($tpl->membershipPlan)
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1">{{ $tpl->membershipPlan->name }}</span>
              @else
                <span class="badge bg-light text-secondary border fw-normal">All Plans (Default)</span>
              @endif
            </td>
            <td style="max-width: 280px;">
              <div class="small text-dark fw-medium">{{ \Illuminate\Support\Str::limit($tpl->subject, 72) }}</div>
            </td>
            <td class="text-center">
              <form method="POST" action="{{ route('admin.email-templates.toggle', $tpl->id) }}" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-sm rounded-pill {{ $tpl->is_active ? 'btn-success' : 'btn-outline-secondary' }} py-0 px-3 fw-semibold" style="font-size: 12px;" title="Toggle Active Status">
                  <i class="fas fa-circle me-1" style="font-size: 7px; vertical-align: middle;"></i>{{ $tpl->is_active ? 'Active' : 'Inactive' }}
                </button>
              </form>
            </td>
            <td class="text-end text-nowrap pe-3">
              <div class="btn-group btn-group-sm shadow-xs" role="group">
                @if($tpl->isInvoiceLayout())
                  <a href="{{ route('admin.email-templates.preview-pdf', $tpl->id) }}" target="_blank" class="btn btn-outline-danger" title="Preview Attached Invoice PDF">
                    <i class="fas fa-file-pdf"></i>
                  </a>
                @endif
                <a href="{{ route('admin.email-templates.preview', $tpl->id) }}" target="_blank" class="btn btn-outline-info" title="Live Preview">
                  <i class="fas fa-eye"></i>
                </a>
                <a href="{{ route('admin.email-templates.edit', $tpl->id) }}" class="btn btn-outline-primary fw-semibold" title="Edit Template">
                  <i class="fas fa-edit me-1"></i>Edit
                </a>
                <form method="POST" action="{{ route('admin.email-templates.duplicate', $tpl->id) }}" class="d-inline">
                  @csrf
                  <button type="submit" class="btn btn-outline-secondary" title="Duplicate as New Mailer">
                    <i class="fas fa-copy"></i>
                  </button>
                </form>
                @if(!$tpl->is_system)
                  <form method="POST" action="{{ route('admin.email-templates.destroy', $tpl->id) }}" class="d-inline" data-confirm="Delete this email template permanently?">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger" title="Delete">
                      <i class="fas fa-trash"></i>
                    </button>
                  </form>
                @endif
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" class="text-center py-5 text-muted">
              <i class="fas fa-envelope-open fa-2x opacity-25 mb-2 d-block"></i>
              No email templates found. Click <strong>Add New Template</strong> to create your first dynamic mailer.
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    if (window.jQuery && typeof jQuery.fn.select2 === 'function') {
      jQuery('.js-et-select2').select2({
        theme: 'bootstrap-5',
        width: '100%'
      });
    }
  });
</script>
@endpush
