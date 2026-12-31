@extends('backend.layouts.master')
@section('title', 'Edit Membership Plan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
  <div>
    <nav aria-label="breadcrumb" class="mb-1">
      <ol class="breadcrumb mb-0 small">
        <li class="breadcrumb-item"><a href="{{ url('/admin') }}" class="text-decoration-none text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.membership-plans.index') }}" class="text-decoration-none text-muted">Plans &amp; Categories</a></li>
        <li class="breadcrumb-item active text-primary fw-semibold" aria-current="page">Edit {{ $plan->name }}</li>
      </ol>
    </nav>
    <h3 class="mb-0 fw-bold">Edit Membership Plan: {{ $plan->name }}</h3>
  </div>
  <div class="d-flex gap-2">
    <a href="{{ route('admin.membership-plans.country-overrides', $plan->id) }}" class="btn btn-outline-success fw-semibold">
      <i class="fa fa-globe me-1"></i> Country Overrides ({{ $plan->countryPrices->count() }})
    </a>
    <a href="{{ route('admin.membership-plans.index') }}" class="btn btn-outline-secondary fw-semibold">
      <i class="fa fa-arrow-left me-1"></i> Back to Plans
    </a>
  </div>
</div>

<form action="{{ route('admin.membership-plans.update', $plan->id) }}" method="POST">
  @csrf
  @method('PUT')

  <div class="row g-4">
    <div class="col-lg-8">
      <!-- General Plan Info -->
      <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-header bg-white py-3">
          <h5 class="card-title fw-bold mb-0">Plan &amp; Category Information</h5>
        </div>
        <div class="card-body p-4">
          <div class="row g-3">
            <div class="col-md-5">
              <label class="form-label fw-semibold">Plan Name <span class="text-danger">*</span></label>
              <input type="text" name="name" class="form-control" value="{{ $plan->name }}" required>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold">Category / Audience Tag</label>
              <input type="text" name="tag" class="form-control" value="{{ $plan->tag }}" placeholder="e.g. Institutional">
            </div>
            <div class="col-md-3">
              <label class="form-label fw-semibold">URL Slug</label>
              <input type="text" name="slug" class="form-control" value="{{ $plan->slug }}">
            </div>

            <div class="col-md-12">
              <label class="form-label fw-semibold">Description</label>
              <textarea name="description" class="form-control" rows="3">{{ $plan->description }}</textarea>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold">Duration Type <span class="text-danger">*</span></label>
              <select name="duration_type" class="form-select" required>
                <option value="yearly" {{ in_array($plan->duration_type, ['yearly', 'annual']) ? 'selected' : '' }}>Yearly (Annual)</option>
                <option value="monthly" {{ $plan->duration_type === 'monthly' ? 'selected' : '' }}>Monthly</option>
                <option value="lifetime" {{ $plan->duration_type === 'lifetime' ? 'selected' : '' }}>Lifetime</option>
                <option value="fixed" {{ $plan->duration_type === 'fixed' ? 'selected' : '' }}>Fixed Term</option>
              </select>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold">Duration (Months)</label>
              <input type="number" name="duration_months" class="form-control" value="{{ $plan->duration_months }}" min="1">
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold">Voting Rights</label>
              <input type="text" name="voting_rights" class="form-control" value="{{ $plan->voting_rights }}" placeholder="e.g. 1 Institutional General Assembly Vote">
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold">Rules / Eligibility Summary</label>
              <input type="text" name="rules_text" class="form-control" value="{{ $plan->rules_text }}" placeholder="Eligibility or verification notes">
            </div>
          </div>
        </div>
      </div>

      <!-- Mapped Official Subscription Categories (IM Codes) -->
      @if(isset($relatedArmPlans) && $relatedArmPlans->isNotEmpty())
      <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
          <div>
            <h5 class="card-title fw-bold mb-0"><i class="fa fa-tags text-primary me-1"></i> Mapped Subscription Categories ({{ $planGroup }})</h5>
            <small class="text-muted">Official IASSW subscription codes associated with this membership category.</small>
          </div>
          <a href="{{ route('admin.membership-plans.index') }}" class="btn btn-sm btn-outline-primary">
            Manage IM Codes
          </a>
        </div>
        <div class="card-body p-3">
          <div class="row g-2">
            @foreach($relatedArmPlans as $ap)
              <div class="col-md-4">
                <div class="p-3 border rounded-3 bg-light h-100 d-flex flex-column justify-content-between">
                  <div>
                    <div class="d-flex justify-content-between align-items-center mb-1">
                      <span class="badge bg-dark font-monospace">{{ $ap->plan_code }}</span>
                      <span class="badge bg-success">${{ number_format($ap->arm_subscription_plan_amount, 2) }} USD</span>
                    </div>
                    <div class="fw-bold text-dark small mt-1">{{ $ap->arm_subscription_plan_name }}</div>
                  </div>
                  <div class="small text-muted mt-2">{{ $ap->tier_label }}</div>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      </div>
      @endif

      <!-- Economic Tier Prices -->
      <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-header bg-white py-3">
          <h5 class="card-title fw-bold mb-0">World Bank Category Tier Pricing (USD)</h5>
          <small class="text-muted">Configure specific rates for each World Bank income category tier (Cat A, B, C, D).</small>
        </div>
        <div class="card-body p-4">
          <div class="row g-3">
            @foreach($categories as $cat)
            @php
              $cp = $plan->categoryPrices->firstWhere('economic_category_id', $cat->id);
            @endphp
            <div class="col-md-6">
              <div class="p-3 border rounded-3 bg-light">
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <span class="badge" style="background-color: {{ $cat->badge_color ?? '#3b82f6' }}">{{ $cat->code }}</span>
                  <span class="small fw-semibold text-dark">{{ $cat->name }}</span>
                </div>
                <div class="input-group">
                  <span class="input-group-text">$</span>
                  <input type="number" step="any" min="0" name="category_prices[{{ $cat->id }}][price]" class="form-control fw-bold" value="{{ $cp ? $cp->price : '' }}" placeholder="0.00">
                </div>
              </div>
            </div>
            @endforeach
          </div>
        </div>
      </div>

      <!-- Plan Features -->
      <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
          <h5 class="card-title fw-bold mb-0">Plan Features &amp; Benefits</h5>
          <button type="button" class="btn btn-sm btn-outline-primary" id="addFeatureBtn">
            <i class="fa fa-plus me-1"></i> Add Feature
          </button>
        </div>
        <div class="card-body p-4" id="featuresContainer">
          @forelse($plan->features as $feat)
            <div class="input-group mb-2 feature-row">
              <span class="input-group-text"><i class="fa fa-check text-success"></i></span>
              <input type="text" name="features[]" class="form-control" value="{{ $feat->feature_text }}">
              <button type="button" class="btn btn-light border remove-feature"><i class="fa fa-times text-danger"></i></button>
            </div>
          @empty
            <div class="input-group mb-2 feature-row">
              <span class="input-group-text"><i class="fa fa-check text-success"></i></span>
              <input type="text" name="features[]" class="form-control" placeholder="Plan feature / benefit...">
              <button type="button" class="btn btn-light border remove-feature"><i class="fa fa-times text-danger"></i></button>
            </div>
          @endforelse
        </div>
      </div>
    </div>

    <!-- Right Sidebar -->
    <div class="col-lg-4">
      <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-header bg-white py-3">
          <h5 class="card-title fw-bold mb-0">Pricing &amp; Display</h5>
        </div>
        <div class="card-body p-4">
          <div class="mb-3">
            <label class="form-label fw-semibold">Base Fallback Price (USD) <span class="text-danger">*</span></label>
            <div class="input-group">
              <span class="input-group-text">$</span>
              <input type="number" step="any" min="0" name="base_price" class="form-control fw-bold" value="{{ $plan->base_price }}" required>
            </div>
            <small class="text-muted">Applied if country has no specific tier or override.</small>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Currency</label>
            <input type="text" name="base_currency" class="form-control" value="{{ $plan->base_currency }}" readonly>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Display Sort Order</label>
            <input type="number" name="display_order" class="form-control" value="{{ $plan->display_order }}">
          </div>

          <div class="form-check form-switch mb-3">
            <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="isFeatured" {{ $plan->is_featured ? 'checked' : '' }}>
            <label class="form-check-label fw-semibold" for="isFeatured">Mark as Featured / Recommended</label>
          </div>

          <div class="form-check form-switch mb-4">
            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive" {{ $plan->is_active ? 'checked' : '' }}>
            <label class="form-check-label fw-semibold" for="isActive">Plan is Active &amp; Visible</label>
          </div>

          <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold shadow-sm">
            <i class="fa fa-save me-1"></i> Update Membership Plan
          </button>
        </div>
      </div>

      <!-- Quick Link to Pricing Matrix -->
      <div class="card border-0 shadow-sm rounded-3 bg-light">
        <div class="card-body p-3 text-center">
          <div class="fw-semibold text-dark mb-1">Looking for GDP Category Prices?</div>
          <p class="small text-muted mb-2">Category A, B, C, D prices can also be adjusted in the consolidated Pricing Matrix.</p>
          <a href="{{ route('admin.membership-plans.pricing-matrix') }}" class="btn btn-sm btn-outline-success">
            <i class="fa fa-table me-1"></i> Open Pricing Matrix
          </a>
        </div>
      </div>
    </div>
  </div>
</form>

<script>
document.getElementById('addFeatureBtn').addEventListener('click', function() {
  const container = document.getElementById('featuresContainer');
  const row = document.createElement('div');
  row.className = 'input-group mb-2 feature-row';
  row.innerHTML = `
    <span class="input-group-text"><i class="fa fa-check text-success"></i></span>
    <input type="text" name="features[]" class="form-control" placeholder="Plan feature / benefit...">
    <button type="button" class="btn btn-light border remove-feature"><i class="fa fa-times text-danger"></i></button>
  `;
  container.appendChild(row);
});

document.addEventListener('click', function(e) {
  if (e.target.closest('.remove-feature')) {
    e.target.closest('.feature-row').remove();
  }
});
</script>
@endsection
