@extends('backend.layouts.master')
@section('title', 'GDP Category Pricing Matrix')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
  <div>
    <nav aria-label="breadcrumb" class="mb-1">
      <ol class="breadcrumb mb-0 small">
        <li class="breadcrumb-item"><a href="{{ url('/admin') }}" class="text-decoration-none text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.membership-plans.index') }}" class="text-decoration-none text-muted">Plans</a></li>
        <li class="breadcrumb-item active text-primary fw-semibold" aria-current="page">Pricing Matrix</li>
      </ol>
    </nav>
    <h3 class="mb-0 fw-bold d-flex align-items-center gap-2">
      <span class="stat-icon stat-icon--green mb-0" style="width: 38px; height: 38px; font-size: 16px; background: #dcfce7; color: #16a34a; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center;"><i class="fa fa-table"></i></span>
      <span>GDP Economic Category Pricing Matrix</span>
    </h3>
    <p class="text-muted small mb-0 mt-1">Configure tiered prices and application fees for each membership plan across World Bank economic tiers (Cat A, B, C, D).</p>
  </div>

  <div class="d-flex align-items-center gap-2">
    <a href="{{ route('admin.countries.index') }}" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2 fw-semibold shadow-sm">
      <i class="fa fa-globe"></i>
      <span>Countries List</span>
    </a>
    <a href="{{ route('admin.membership-plans.index') }}" class="btn btn-outline-primary d-inline-flex align-items-center gap-2 fw-semibold shadow-sm">
      <i class="fa fa-arrow-left"></i>
      <span>Back to Plans</span>
    </a>
  </div>
</div>

@if(session('success'))
  <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm py-3 px-4 mb-4" role="alert" style="background-color: #ecfdf5; color: #065f46; border-left: 4px solid #10b981 !important; border-radius: 10px;">
    <i class="fa fa-check-circle me-2"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

<form action="{{ route('admin.membership-plans.pricing-matrix.save') }}" method="POST">
  @csrf

  <div class="card border-0 shadow-sm rounded-3">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-bordered align-middle mb-0">
          <thead class="table-light text-center">
            <tr>
              <th class="text-start ps-3" style="min-width: 200px;">Membership Plan</th>
              <th style="min-width: 120px;">Base Price (Default)</th>
              @foreach($categories as $cat)
              <th style="min-width: 180px;">
                <span class="badge" style="background-color: {{ $cat->badge_color ?? '#3b82f6' }}; font-size: 13px;">{{ $cat->code }}</span>
                <div class="small fw-semibold mt-1">{{ $cat->name }}</div>
                <div class="small text-muted" style="font-size: 11px;">Multiplier: {{ $cat->pricing_multiplier }}x</div>
              </th>
              @endforeach
            </tr>
          </thead>
          <tbody>
            @foreach($plans as $plan)
            <tr>
              <td class="ps-3 align-top">
                <div class="fw-bold text-dark fs-6">{{ $plan->name }}</div>
                <div class="small text-muted">{{ ucfirst($plan->duration_type) }} ({{ $plan->base_currency }})</div>
                <a href="{{ route('admin.membership-plans.country-overrides', $plan->id) }}" class="small text-decoration-none text-primary mt-1 d-inline-block">
                  <i class="fa fa-cog me-1"></i> Country Overrides ({{ $plan->countryPrices->count() }})
                </a>
              </td>

              <td class="text-center align-top bg-light">
                <div class="fw-bold fs-5 text-dark mt-2">${{ number_format($plan->base_price, 2) }}</div>
                <small class="text-muted">Fallback</small>
              </td>

              @foreach($categories as $cat)
              @php
                $cp = $plan->categoryPrices->firstWhere('economic_category_id', $cat->id);
                $priceVal = $cp ? $cp->price : round($plan->base_price * $cat->pricing_multiplier, 2);
                $regFee = $cp ? $cp->registration_fee : 0;
              @endphp
              <td class="p-2 align-top">
                <div class="mb-2">
                  <label class="form-label mb-1 text-muted" style="font-size: 11px;">Price (USD)</label>
                  <div class="input-group input-group-sm">
                    <span class="input-group-text">$</span>
                    <input type="number" step="any" min="0" 
                           name="matrix[{{ $plan->id }}][{{ $cat->id }}][price]" 
                           class="form-control fw-bold" 
                           value="{{ $priceVal }}" required>
                  </div>
                </div>

                <div class="mb-1">
                  <label class="form-label mb-1 text-muted" style="font-size: 11px;">Reg. / App Fee</label>
                  <div class="input-group input-group-sm">
                    <span class="input-group-text">$</span>
                    <input type="number" step="any" min="0" 
                           name="matrix[{{ $plan->id }}][{{ $cat->id }}][registration_fee]" 
                           class="form-control" 
                           value="{{ $regFee }}">
                  </div>
                </div>
              </td>
              @endforeach
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
    <div class="card-footer bg-white p-3 d-flex justify-content-between align-items-center">
      <div class="text-muted small">
        <i class="fa fa-info-circle me-1"></i> Changes will immediately take effect for all visitors from countries in these economic tiers.
      </div>
      <button type="submit" class="btn btn-success px-4 fw-semibold shadow-sm">
        <i class="fa fa-save me-1"></i> Save Pricing Matrix
      </button>
    </div>
  </div>
</form>
@endsection
