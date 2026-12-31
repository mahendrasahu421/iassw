@extends('backend.layouts.master')
@section('title', 'Membership Plans')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
  <div>
    <nav aria-label="breadcrumb" class="mb-1">
      <ol class="breadcrumb mb-0 small">
        <li class="breadcrumb-item"><a href="{{ url('/admin') }}" class="text-decoration-none text-muted">Dashboard</a></li>
        <li class="breadcrumb-item active text-primary fw-semibold" aria-current="page">Membership Plans</li>
      </ol>
    </nav>
    <h3 class="mb-0 fw-bold d-flex align-items-center gap-2">
      <span class="d-inline-flex align-items-center justify-content-center rounded-2" style="width: 36px; height: 36px; background: #e0f2fe; color: #0284c7; font-size: 16px;">
        <i class="fas fa-layer-group"></i>
      </span>
      <span>Membership Plans</span>
    </h3>
    <p class="text-muted small mb-0 mt-1">Step 1: Create and manage core membership plans. Use <strong>Plan Categories</strong> in the sidebar for GDP subcategories (IMA, IMB, IMC, etc.).</p>
  </div>

  <div class="d-flex flex-wrap align-items-center gap-2">
    <a href="{{ route('admin.membership-categories.index') }}" class="btn btn-outline-info btn-sm px-3 fw-semibold">
      <i class="fas fa-tags me-1"></i> Plan Categories (IM Codes)
    </a>
    <a href="{{ route('admin.membership-plans.pricing-matrix') }}" class="btn btn-outline-success btn-sm px-3 fw-semibold">
      <i class="fa fa-table me-1"></i> GDP Pricing Matrix
    </a>
    <a href="{{ route('admin.membership-plans.create') }}" class="btn btn-primary btn-sm px-3 fw-semibold shadow-sm">
      <i class="fa fa-plus-circle me-1"></i> Add New Plan
    </a>
  </div>
</div>

@if(session('success') || session('ok'))
  <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm py-2.5 px-3 mb-4 d-flex align-items-center gap-2" role="alert" style="background-color: #ecfdf5; color: #065f46; border-left: 4px solid #10b981 !important; border-radius: 8px;">
    <i class="fa fa-check-circle text-success"></i>
    <span class="fw-semibold small">{{ session('success') ?? session('ok') }}</span>
    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

<div class="iassw-dt-card">
  <div class="table-responsive">
    <table class="display stripe hover w-100 iassw-dt js-iassw-dt" data-order-col="0" data-order-dir="asc">
      <thead>
        <tr>
          <th>Order</th>
          <th>Plan Name &amp; Duration</th>
          <th>Base Price</th>
          <th>Category Tier Pricing (Cat A / B / C / D)</th>
          <th>Country Overrides</th>
          <th>Application Form</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($plans as $plan)
          <tr>
            <td class="ps-3 text-muted fw-bold">#{{ $plan->display_order }}</td>
            <td>
              <div class="d-flex align-items-center gap-2">
                <span class="fw-bold text-dark">{{ $plan->name }}</span>
                @if($plan->is_featured)
                  <span class="badge bg-warning text-dark"><i class="fa fa-star me-1"></i> Featured</span>
                @endif
              </div>
              <div class="small text-muted">
                {{ ucfirst($plan->duration_type) }}
                @if($plan->duration_months) &bull; {{ $plan->duration_months }} Months @endif
                &bull; <code>{{ $plan->slug }}</code>
              </div>
            </td>
            <td>
              <div class="fw-bold text-dark">${{ number_format($plan->base_price, 2) }}</div>
              <small class="text-muted">{{ $plan->base_currency }}</small>
            </td>
            <td>
              <div class="d-flex flex-wrap gap-1">
                @foreach($categories as $cat)
                  @php
                    $cp = $plan->categoryPrices->firstWhere('economic_category_id', $cat->id);
                  @endphp
                  <span class="badge bg-light text-dark border" style="font-size: 11px;">
                    {{ str_replace('CAT_', '', $cat->code) }}: ${{ $cp ? number_format($cp->price, 0) : '-' }}
                  </span>
                @endforeach
              </div>
            </td>
            <td>
              <a href="{{ route('admin.membership-plans.country-overrides', $plan->id) }}" class="badge bg-light text-primary border text-decoration-none px-2 py-1">
                <i class="fa fa-flag me-1"></i> {{ $plan->countryPrices->count() }} Overrides
              </a>
            </td>
            <td>
              @if($plan->forms->count() > 0)
                @php $assignedForm = $plan->forms->first(); @endphp
                <a href="{{ route('admin.forms.builder', $assignedForm->id) }}" class="badge bg-info-subtle text-info-emphasis border border-info-subtle text-decoration-none" title="Edit this application form">
                  <i class="fa fa-magic me-1"></i>{{ $assignedForm->name ?? 'Dynamic Form' }}
                </a>
              @else
                <a href="{{ route('admin.forms.index') }}" class="badge bg-light text-muted border text-decoration-none">Default Form</a>
              @endif
            </td>
            <td>
              @if($plan->is_active)
                <span class="badge bg-success-subtle text-success border border-success-subtle">Active</span>
              @else
                <span class="badge bg-secondary-subtle text-secondary border">Inactive</span>
              @endif
            </td>
            <td class="text-end pe-3 text-nowrap">
              <a href="{{ route('admin.membership-categories.index', ['plan_id' => $plan->id]) }}"
                 class="btn btn-sm btn-light border text-info"
                 title="View Categories under this Plan">
                <i class="fas fa-tags"></i>
              </a>
              <a href="{{ route('admin.membership-plans.edit', $plan->id) }}" class="btn btn-sm btn-light border text-primary ms-1" title="Edit Plan">
                <i class="fa fa-edit"></i>
              </a>
              <a href="{{ route('admin.membership-plans.country-overrides', $plan->id) }}" class="btn btn-sm btn-light border text-success ms-1" title="Country Overrides">
                <i class="fa fa-globe"></i>
              </a>
              <form action="{{ route('admin.membership-plans.destroy', $plan->id) }}" method="POST" class="d-inline ms-1" data-confirm="Delete membership plan {{ $plan->name }}?">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-light border text-danger" title="Delete Plan">
                  <i class="fa fa-trash"></i>
                </button>
              </form>
            </td>
          </tr>
          @endforeach
        </tbody>
        <tfoot>
          <tr>
            <th>Order</th>
            <th>Plan Name &amp; Duration</th>
            <th>Base Price</th>
            <th>Category Tier Pricing (Cat A / B / C / D)</th>
            <th>Country Overrides</th>
            <th>Application Form</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </tfoot>
      </table>
    </div>
</div>
@endsection
