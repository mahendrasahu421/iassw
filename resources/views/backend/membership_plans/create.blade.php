@extends('backend.layouts.master')
@section('title', 'Create Membership Plan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
  <div>
    <nav aria-label="breadcrumb" class="mb-1">
      <ol class="breadcrumb mb-0 small">
        <li class="breadcrumb-item"><a href="{{ url('/admin') }}" class="text-decoration-none text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.membership-plans.index') }}" class="text-decoration-none text-muted">Plans</a></li>
        <li class="breadcrumb-item active text-primary fw-semibold" aria-current="page">Create Plan</li>
      </ol>
    </nav>
    <h3 class="mb-0 fw-bold">Create Membership Plan</h3>
  </div>
  <a href="{{ route('admin.membership-plans.index') }}" class="btn btn-outline-secondary fw-semibold">
    <i class="fa fa-arrow-left me-1"></i> Back to Plans
  </a>
</div>

<form action="{{ route('admin.membership-plans.store') }}" method="POST">
  @csrf

  <div class="row g-4">
    <div class="col-lg-8">
      <!-- General Plan Info -->
      <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-header bg-white py-3">
          <h5 class="card-title fw-bold mb-0">Plan Information</h5>
        </div>
        <div class="card-body p-4">
          <div class="row g-3">
            <div class="col-md-8">
              <label class="form-label fw-semibold">Plan Name <span class="text-danger">*</span></label>
              <input type="text" name="name" class="form-control" placeholder="e.g. School / Institutional Membership" required>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold">URL Slug</label>
              <input type="text" name="slug" class="form-control" placeholder="auto-generated-if-empty">
            </div>

            <div class="col-md-12">
              <label class="form-label fw-semibold">Description</label>
              <textarea name="description" class="form-control" rows="3" placeholder="Brief overview of who this membership plan is designed for..."></textarea>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold">Duration Type <span class="text-danger">*</span></label>
              <select name="duration_type" class="form-select" required>
                <option value="yearly" selected>Yearly (Annual)</option>
                <option value="monthly">Monthly</option>
                <option value="lifetime">Lifetime</option>
                <option value="fixed">Fixed Term</option>
              </select>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold">Duration (Months)</label>
              <input type="number" name="duration_months" class="form-control" value="12" min="1">
            </div>
          </div>
        </div>
      </div>

      <!-- Economic Tier Prices -->
      <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-header bg-white py-3">
          <h5 class="card-title fw-bold mb-0">Category Tier Pricing (USD)</h5>
          <small class="text-muted">Enter specific rates for each World Bank income category tier.</small>
        </div>
        <div class="card-body p-4">
          <div class="row g-3">
            @foreach($categories as $cat)
            <div class="col-md-6">
              <div class="p-3 border rounded-3 bg-light">
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <span class="badge" style="background-color: {{ $cat->badge_color ?? '#3b82f6' }}">{{ $cat->code }}</span>
                  <span class="small fw-semibold text-dark">{{ $cat->name }}</span>
                </div>
                <div class="input-group">
                  <span class="input-group-text">$</span>
                  <input type="number" step="any" min="0" name="category_prices[{{ $cat->id }}][price]" class="form-control fw-bold" placeholder="0.00" required>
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
          <div class="input-group mb-2 feature-row">
            <span class="input-group-text"><i class="fa fa-check text-success"></i></span>
            <input type="text" name="features[]" class="form-control" placeholder="e.g. Free subscription to International Social Work Journal">
            <button type="button" class="btn btn-light border remove-feature"><i class="fa fa-times text-danger"></i></button>
          </div>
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
              <input type="number" step="any" min="0" name="base_price" class="form-control fw-bold" value="100.00" required>
            </div>
            <small class="text-muted">Applied if country has no specific tier or override.</small>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Currency</label>
            <input type="text" name="base_currency" class="form-control" value="USD" readonly>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Display Sort Order</label>
            <input type="number" name="display_order" class="form-control" value="1">
          </div>

          <div class="form-check form-switch mb-3">
            <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="isFeatured">
            <label class="form-check-label fw-semibold" for="isFeatured">Mark as Featured / Recommended</label>
          </div>

          <div class="form-check form-switch mb-4">
            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive" checked>
            <label class="form-check-label fw-semibold" for="isActive">Plan is Active &amp; Visible</label>
          </div>

          <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold shadow-sm">
            <i class="fa fa-save me-1"></i> Save Membership Plan
          </button>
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
