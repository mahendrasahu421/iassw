@extends('backend.layouts.master')
@section('title', 'Economic Categories & Indicator Thresholds')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
  <div>
    <nav aria-label="breadcrumb" class="mb-1">
      <ol class="breadcrumb mb-0 small">
        <li class="breadcrumb-item"><a href="{{ url('/admin') }}" class="text-decoration-none text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.countries.index') }}" class="text-decoration-none text-muted">Countries</a></li>
        <li class="breadcrumb-item active text-primary fw-semibold" aria-current="page">Economic Categories</li>
      </ol>
    </nav>
    <h3 class="mb-0 fw-bold d-flex align-items-center gap-2">
      <span class="stat-icon stat-icon--purple mb-0" style="width: 38px; height: 38px; font-size: 16px; background: #ede9fe; color: #7c3aed; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center;"><i class="fa fa-chart-line"></i></span>
      <span>Economic Categories &amp; Indicator Thresholds</span>
    </h3>
    <p class="text-muted small mb-0 mt-1">Configure World Bank income classification thresholds (GDP per capita / PPP) and default plan pricing multipliers.</p>
  </div>

  <div class="d-flex align-items-center gap-2">
    <a href="{{ route('admin.membership-plans.pricing-matrix') }}" class="btn btn-outline-success d-inline-flex align-items-center gap-2 fw-semibold shadow-sm">
      <i class="fa fa-table"></i>
      <span>Edit Pricing Matrix</span>
    </a>
    <a href="{{ route('admin.countries.index') }}" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2 fw-semibold shadow-sm">
      <i class="fa fa-globe"></i>
      <span>View Countries List</span>
    </a>
  </div>
</div>

@if(session('success'))
  <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm py-3 px-4 mb-4" role="alert" style="background-color: #ecfdf5; color: #065f46; border-left: 4px solid #10b981 !important; border-radius: 10px;">
    <i class="fa fa-check-circle me-2"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

<!-- Categories Grid -->
<div class="row g-4">
  @foreach($categories as $cat)
  <div class="col-lg-6">
    <div class="card border-0 shadow-sm rounded-3 h-100" style="border-top: 4px solid {{ $cat->badge_color ?? '#3b82f6' }} !important;">
      <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-start mb-3">
          <div>
            <span class="badge mb-2" style="background-color: {{ $cat->badge_color ?? '#3b82f6' }}; font-size: 13px; padding: 6px 12px;">
              {{ $cat->code }}
            </span>
            <h4 class="fw-bold mb-1 text-dark">{{ $cat->name }}</h4>
            <p class="text-muted small mb-0">{{ $cat->description }}</p>
          </div>
          <div class="text-end">
            <span class="badge bg-light text-dark border px-3 py-2 fs-6">
              <i class="fa fa-flag me-1 text-primary"></i> {{ $cat->countries_count }} Countries
            </span>
          </div>
        </div>

        <hr class="my-3 text-muted opacity-25">

        <form action="{{ route('admin.economic-categories.update', $cat->id) }}" method="POST">
          @csrf
          @method('PUT')

          <div class="row g-3">
            <div class="col-md-12">
              <label class="form-label small fw-semibold text-muted">Category Display Title</label>
              <input type="text" name="name" class="form-control" value="{{ $cat->name }}" required>
            </div>

            <div class="col-md-6">
              <label class="form-label small fw-semibold text-muted">Min Threshold (USD / Year)</label>
              <div class="input-group">
                <span class="input-group-text">$</span>
                <input type="number" step="any" name="min_indicator_value" class="form-control" value="{{ $cat->min_indicator_value }}" placeholder="0">
              </div>
              <small class="text-muted" style="font-size: 11px;">Leave blank if no lower bound</small>
            </div>

            <div class="col-md-6">
              <label class="form-label small fw-semibold text-muted">Max Threshold (USD / Year)</label>
              <div class="input-group">
                <span class="input-group-text">$</span>
                <input type="number" step="any" name="max_indicator_value" class="form-control" value="{{ $cat->max_indicator_value }}" placeholder="Unlimited">
              </div>
              <small class="text-muted" style="font-size: 11px;">Leave blank if unlimited</small>
            </div>

            <div class="col-md-6">
              <label class="form-label small fw-semibold text-muted">Pricing Multiplier</label>
              <div class="input-group">
                <input type="number" step="0.01" min="0.01" max="5.0" name="pricing_multiplier" class="form-control fw-bold" value="{{ $cat->pricing_multiplier }}" required>
                <span class="input-group-text">&times;</span>
              </div>
              <small class="text-muted" style="font-size: 11px;">e.g., 0.50 means 50% discount</small>
            </div>

            <div class="col-md-6 d-flex align-items-end">
              <button type="submit" class="btn btn-primary w-100 fw-semibold">
                <i class="fa fa-save me-1"></i> Update Tier
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
  @endforeach
</div>
@endsection
