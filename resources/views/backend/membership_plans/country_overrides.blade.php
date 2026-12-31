@extends('backend.layouts.master')
@section('title', 'Country Price Overrides - ' . $plan->name)

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
  <div>
    <nav aria-label="breadcrumb" class="mb-1">
      <ol class="breadcrumb mb-0 small">
        <li class="breadcrumb-item"><a href="{{ url('/admin') }}" class="text-decoration-none text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.membership-plans.index') }}" class="text-decoration-none text-muted">Plans</a></li>
        <li class="breadcrumb-item active text-primary fw-semibold" aria-current="page">Country Overrides</li>
      </ol>
    </nav>
    <h3 class="mb-0 fw-bold d-flex align-items-center gap-2">
      <span class="stat-icon stat-icon--blue mb-0" style="width: 38px; height: 38px; font-size: 16px; background: #e0f2fe; color: #0284c7; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center;"><i class="fa fa-globe"></i></span>
      <span>Country-Specific Overrides: {{ $plan->name }}</span>
    </h3>
    <p class="text-muted small mb-0 mt-1">Configure special custom rates for specific nations that override the standard GDP economic tier.</p>
  </div>

  <div class="d-flex align-items-center gap-2">
    <button type="button" class="btn btn-primary d-inline-flex align-items-center gap-2 fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#addOverrideModal">
      <i class="fa fa-plus-circle"></i>
      <span>Add Country Override</span>
    </button>
    <a href="{{ route('admin.membership-plans.index') }}" class="btn btn-outline-secondary fw-semibold">
      <i class="fa fa-arrow-left me-1"></i> Back to Plans
    </a>
  </div>
</div>

@if(session('success'))
  <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm py-3 px-4 mb-4" role="alert" style="background-color: #ecfdf5; color: #065f46; border-left: 4px solid #10b981 !important; border-radius: 10px;">
    <i class="fa fa-check-circle me-2"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

<!-- Overrides Table -->
<div class="iassw-dt-card">
  <div class="table-responsive">
    <table class="display stripe hover w-100 iassw-dt js-iassw-dt" data-order-col="1" data-order-dir="asc">
      <thead>
        <tr>
          <th>Flag</th>
          <th>Country</th>
          <th>Standard Tier</th>
          <th>Custom Price (USD)</th>
          <th>Registration Fee</th>
          <th>Administrative Notes</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($plan->countryPrices as $override)
          @php
            $c = $override->country;
          @endphp
          <tr>
            <td class="ps-3 fs-4">{{ $c->flag_emoji ?? '🏳️' }}</td>
            <td>
              <div class="fw-bold text-dark">{{ $c->name }}</div>
              <small class="text-muted">{{ $c->iso2 }} &bull; {{ $c->currency_code }}</small>
            </td>
            <td>
              @if($c->economicCategory)
                <span class="badge" style="background-color: {{ $c->economicCategory->badge_color ?? '#3b82f6' }}">
                  {{ $c->economicCategory->code }}
                </span>
              @else
                <span class="text-muted small">&mdash;</span>
              @endif
            </td>
            <td>
              <span class="fw-bold fs-6 text-success">${{ number_format($override->price, 2) }}</span>
            </td>
            <td>
              <span class="text-muted">${{ number_format($override->registration_fee, 2) }}</span>
            </td>
            <td>
              <small class="text-muted">{{ $override->notes ?: 'Manual override' }}</small>
            </td>
            <td class="text-end pe-3">
              <form action="{{ route('admin.membership-plans.country-overrides.delete', ['plan' => $plan->id, 'override' => $override->id]) }}" method="POST" class="d-inline" data-confirm="Remove custom rate override for {{ $c->name }}?">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger" title="Remove Override">
                  <i class="fa fa-trash"></i> Remove
                </button>
              </form>
            </td>
          </tr>
          @endforeach
        </tbody>
        <tfoot>
          <tr>
            <th>Flag</th>
            <th>Country</th>
            <th>Standard Tier</th>
            <th>Custom Price (USD)</th>
            <th>Registration Fee</th>
            <th>Administrative Notes</th>
            <th>Actions</th>
          </tr>
        </tfoot>
      </table>
    </div>
</div>

<!-- Add Country Override Modal -->
<div class="modal fade" id="addOverrideModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="{{ route('admin.membership-plans.country-overrides.store', $plan->id) }}" method="POST">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title fw-bold">Add Country Rate Override</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label fw-semibold">Select Country <span class="text-danger">*</span></label>
            <select name="country_id" class="form-select" required>
              <option value="">-- Choose Country --</option>
              @foreach($countries as $c)
                <option value="{{ $c->id }}">
                  {{ $c->flag_emoji }} {{ $c->name }} ({{ $c->iso2 }} - {{ $c->economicCategory->code ?? 'N/A' }})
                </option>
              @endforeach
            </select>
          </div>

          <div class="row g-2 mb-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold">Custom Price (USD) <span class="text-danger">*</span></label>
              <div class="input-group">
                <span class="input-group-text">$</span>
                <input type="number" step="any" min="0" name="price" class="form-control fw-bold" placeholder="0.00" required>
              </div>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Registration Fee (USD)</label>
              <div class="input-group">
                <span class="input-group-text">$</span>
                <input type="number" step="any" min="0" name="registration_fee" class="form-control" value="0.00">
              </div>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Administrative Reason / Notes</label>
            <textarea name="notes" class="form-control" rows="2" placeholder="e.g. Special bilateral partnership rate for national social work council"></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary fw-semibold">Save Override Rate</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
