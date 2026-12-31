@extends('backend.layouts.master')
@section('title', 'Discounts & Offers Master')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
  <div>
    <nav aria-label="breadcrumb" class="mb-1">
      <ol class="breadcrumb mb-0 small">
        <li class="breadcrumb-item"><a href="{{ url('/admin') }}" class="text-decoration-none text-muted">Dashboard</a></li>
        <li class="breadcrumb-item active text-primary fw-semibold">Discounts &amp; Offers Master</li>
      </ol>
    </nav>
    <h3 class="mb-0 fw-bold"><i class="fa fa-percent text-success me-2"></i>Discounts, Coupons &amp; Offers Master</h3>
    <p class="text-muted small mb-0 mt-1">Manage Promo Codes, Group Student Offers, Bulk School Discounts (25%), Referral Rewards, and Seasonal Offers.</p>
  </div>
  <div>
    <button type="button" class="btn btn-primary fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#addOfferModal">
      <i class="fa fa-plus me-1"></i> Create Discount / Offer
    </button>
  </div>
</div>

@if(session('ok'))
  <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm">
    <i class="fa fa-check-circle me-2"></i>{{ session('ok') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
@endif

@if($errors->any())
  <div class="alert alert-danger border-0 shadow-sm">
    <ul class="mb-0 small">
      @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
    </ul>
  </div>
@endif

<!-- KPI Cards -->
<div class="row g-3 mb-4">
  <div class="col-6 col-md-3">
    <div class="card border-0 shadow-sm rounded-3 p-3" style="border-left: 4px solid #0c4c81 !important;">
      <div class="small text-muted fw-semibold">Total Offers</div>
      <div class="fs-3 fw-bold text-dark">{{ $stats['total'] }}</div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="card border-0 shadow-sm rounded-3 p-3" style="border-left: 4px solid #16a34a !important;">
      <div class="small text-muted fw-semibold">Active Offers</div>
      <div class="fs-3 fw-bold text-success">{{ $stats['active'] }}</div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="card border-0 shadow-sm rounded-3 p-3" style="border-left: 4px solid #d97706 !important;">
      <div class="small text-muted fw-semibold">Public / Featured</div>
      <div class="fs-3 fw-bold text-warning">{{ $stats['public'] }}</div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="card border-0 shadow-sm rounded-3 p-3" style="border-left: 4px solid #0284c7 !important;">
      <div class="small text-muted fw-semibold">Total Redemptions</div>
      <div class="fs-3 fw-bold text-primary">{{ $stats['redemptions'] }}</div>
    </div>
  </div>
</div>

<!-- Offer Type Filter Pills -->
<div class="d-flex flex-wrap gap-2 mb-3">
  <a href="{{ route('admin.discounts.index') }}" class="btn btn-sm {{ $offerType === 'all' ? 'btn-primary fw-semibold' : 'btn-white border' }}">All Offers</a>
  @foreach($offerTypes as $key => $label)
    <a href="{{ route('admin.discounts.index', ['offer_type' => $key]) }}" class="btn btn-sm {{ $offerType === $key ? 'btn-primary fw-semibold' : 'btn-white border' }}">
      {{ $label }}
    </a>
  @endforeach
</div>

<!-- Offers Table -->
<div class="card border-0 shadow-sm rounded-3">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light small text-uppercase text-muted">
        <tr>
          <th class="ps-4">Code &amp; Title</th>
          <th>Offer Type</th>
          <th>Discount</th>
          <th>Plan / Group Rule</th>
          <th>Validity</th>
          <th class="text-center">Usage</th>
          <th class="text-center">Status</th>
          <th class="text-end pe-4" style="width:185px;">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($discounts as $d)
          <tr>
            <td class="ps-4">
              <div class="d-flex align-items-center gap-2">
                <span class="badge bg-dark font-monospace px-2 py-1">{{ $d->code }}</span>
                @if($d->show_on_frontend)
                  <span class="badge bg-info-subtle text-info border border-info-subtle" style="font-size:10px;">Public</span>
                @endif
              </div>
              <div class="fw-bold text-dark mt-1">{{ $d->title }}</div>
              @if($d->description)
                <div class="small text-muted">{{ \Illuminate\Support\Str::limit($d->description, 80) }}</div>
              @endif
            </td>
            <td>
              <span class="badge bg-light text-dark border">{{ $d->offer_type_label }}</span>
            </td>
            <td>
              <span class="badge bg-success-subtle text-success border border-success-subtle fs-6 px-2 py-1">
                {{ $d->formatted_value }}
              </span>
              @if($d->max_discount)
                <div class="small text-muted mt-1">Cap: ${{ number_format((float) $d->max_discount, 2) }}</div>
              @endif
            </td>
            <td class="small">
              <div class="fw-semibold text-dark">{{ $d->plan->name ?? 'All Membership Plans' }}</div>
              @if($d->min_group_size)
                <div class="text-muted">Min Group / Refs: {{ $d->min_group_size }}</div>
              @endif
              @if($d->min_amount)
                <div class="text-muted">Min Fee: ${{ number_format((float) $d->min_amount, 2) }}</div>
              @endif
            </td>
            <td class="small text-muted">
              @if($d->starts_at || $d->expires_at)
                {{ $d->starts_at ? $d->starts_at->format('d/m/y') : 'Immediate' }} &rarr;
                {{ $d->expires_at ? $d->expires_at->format('d/m/y') : 'No Expiry' }}
              @else
                Always Valid
              @endif
            </td>
            <td class="text-center small fw-semibold">
              {{ $d->used_count }} / {{ $d->max_uses ?: '∞' }}
            </td>
            <td class="text-center">
              <form method="POST" action="{{ route('admin.discounts.toggle', $d->id) }}" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-sm {{ $d->is_active ? 'btn-success' : 'btn-outline-secondary' }} py-0 px-2" style="font-size:11.5px;">
                  {{ $d->is_active ? 'Active' : 'Inactive' }}
                </button>
              </form>
            </td>
            <td class="text-end pe-4">
              <button type="button" class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#editOfferModal{{ $d->id }}">
                <i class="fa fa-edit"></i> Edit
              </button>
              <form method="POST" action="{{ route('admin.discounts.destroy', $d->id) }}" class="d-inline" data-confirm="Delete offer {{ $d->code }}?">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa fa-trash"></i></button>
              </form>
            </td>
          </tr>

          <!-- Edit Modal -->
          <div class="modal fade" id="editOfferModal{{ $d->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg">
              <div class="modal-content">
                <form method="POST" action="{{ route('admin.discounts.update', $d->id) }}">
                  @csrf
                  @method('PUT')
                  <div class="modal-header">
                    <h5 class="modal-title fw-bold">Edit Offer — <code>{{ $d->code }}</code></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                  </div>
                  <div class="modal-body">
                    <div class="row g-3">
                      <div class="col-md-4">
                        <label class="form-label fw-semibold small">Offer / Promo Code *</label>
                        <input type="text" name="code" class="form-control font-monospace text-uppercase" value="{{ $d->code }}" required maxlength="50">
                      </div>
                      <div class="col-md-8">
                        <label class="form-label fw-semibold small">Offer Title *</label>
                        <input type="text" name="title" class="form-control" value="{{ $d->title }}" required maxlength="150">
                      </div>
                      <div class="col-md-4">
                        <label class="form-label fw-semibold small">Offer Type *</label>
                        <select name="offer_type" class="form-select" required>
                          @foreach($offerTypes as $k => $lbl)
                            <option value="{{ $k }}" @selected($d->offer_type === $k)>{{ $lbl }}</option>
                          @endforeach
                        </select>
                      </div>
                      <div class="col-md-4">
                        <label class="form-label fw-semibold small">Discount Type *</label>
                        <select name="discount_type" class="form-select" required>
                          <option value="percentage" @selected($d->discount_type === 'percentage')>Percentage (%)</option>
                          <option value="fixed" @selected($d->discount_type === 'fixed')>Fixed Amount (USD $)</option>
                        </select>
                      </div>
                      <div class="col-md-4">
                        <label class="form-label fw-semibold small">Discount Value *</label>
                        <input type="number" step="0.01" min="0.01" name="discount_value" class="form-control" value="{{ $d->discount_value }}" required>
                      </div>
                      <div class="col-md-6">
                        <label class="form-label fw-semibold small">Applicable Membership Plan</label>
                        <select name="membership_plan_id" class="form-select">
                          <option value="">All Membership Plans</option>
                          @foreach($plans as $p)
                            <option value="{{ $p->id }}" @selected($d->membership_plan_id == $p->id)>{{ $p->name }}</option>
                          @endforeach
                        </select>
                      </div>
                      <div class="col-md-3">
                        <label class="form-label fw-semibold small">Min Group / Refs</label>
                        <input type="number" min="1" name="min_group_size" class="form-control" value="{{ $d->min_group_size }}" placeholder="e.g. 5">
                      </div>
                      <div class="col-md-3">
                        <label class="form-label fw-semibold small">Max Uses</label>
                        <input type="number" min="1" name="max_uses" class="form-control" value="{{ $d->max_uses }}" placeholder="Unlimited">
                      </div>
                      <div class="col-md-3">
                        <label class="form-label fw-semibold small">Min Fee ($)</label>
                        <input type="number" step="0.01" min="0" name="min_amount" class="form-control" value="{{ $d->min_amount }}">
                      </div>
                      <div class="col-md-3">
                        <label class="form-label fw-semibold small">Max Discount Cap ($)</label>
                        <input type="number" step="0.01" min="0" name="max_discount" class="form-control" value="{{ $d->max_discount }}">
                      </div>
                      <div class="col-md-3">
                        <label class="form-label fw-semibold small">Valid From</label>
                        <input type="date" name="starts_at" class="form-control" value="{{ $d->starts_at ? $d->starts_at->format('Y-m-d') : '' }}">
                      </div>
                      <div class="col-md-3">
                        <label class="form-label fw-semibold small">Valid Until</label>
                        <input type="date" name="expires_at" class="form-control" value="{{ $d->expires_at ? $d->expires_at->format('Y-m-d') : '' }}">
                      </div>
                      <div class="col-12">
                        <label class="form-label fw-semibold small">Description / Terms</label>
                        <textarea name="description" class="form-control" rows="2">{{ $d->description }}</textarea>
                      </div>
                      <div class="col-md-6">
                        <div class="form-check">
                          <input type="hidden" name="show_on_frontend" value="0">
                          <input type="checkbox" name="show_on_frontend" value="1" class="form-check-input" id="editPub{{ $d->id }}" @checked($d->show_on_frontend)>
                          <label class="form-check-label small fw-semibold" for="editPub{{ $d->id }}">Highlight as Public Offer on Checkout / Categories</label>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-check">
                          <input type="hidden" name="is_active" value="0">
                          <input type="checkbox" name="is_active" value="1" class="form-check-input" id="editAct{{ $d->id }}" @checked($d->is_active)>
                          <label class="form-check-label small fw-semibold" for="editAct{{ $d->id }}">Offer Active</label>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary fw-semibold">Save Changes</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        @empty
          <tr>
            <td colspan="8" class="text-center py-5 text-muted">
              No discounts or offers configured yet. Click <strong>Create Discount / Offer</strong> to add one.
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<!-- Add New Offer Modal -->
<div class="modal fade" id="addOfferModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form method="POST" action="{{ route('admin.discounts.store') }}">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title fw-bold"><i class="fa fa-percent text-success me-1"></i> Create New Discount / Offer</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label fw-semibold small">Offer / Promo Code *</label>
              <input type="text" name="code" class="form-control font-monospace text-uppercase" placeholder="e.g. IASSW2026" required maxlength="50">
            </div>
            <div class="col-md-8">
              <label class="form-label fw-semibold small">Offer Title *</label>
              <input type="text" name="title" class="form-control" placeholder="e.g. SWESD 2026 Early-Bird Discount" required maxlength="150">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold small">Offer Type *</label>
              <select name="offer_type" class="form-select" required>
                @foreach($offerTypes as $k => $lbl)
                  <option value="{{ $k }}">{{ $lbl }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold small">Discount Type *</label>
              <select name="discount_type" class="form-select" required>
                <option value="percentage">Percentage (%)</option>
                <option value="fixed">Fixed Amount (USD $)</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold small">Discount Value *</label>
              <input type="number" step="0.01" min="0.01" name="discount_value" class="form-control" placeholder="e.g. 20" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Applicable Membership Plan</label>
              <select name="membership_plan_id" class="form-select">
                <option value="">All Membership Plans</option>
                @foreach($plans as $p)
                  <option value="{{ $p->id }}">{{ $p->name }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label fw-semibold small">Min Group / Refs</label>
              <input type="number" min="1" name="min_group_size" class="form-control" placeholder="Optional">
            </div>
            <div class="col-md-3">
              <label class="form-label fw-semibold small">Max Uses</label>
              <input type="number" min="1" name="max_uses" class="form-control" placeholder="Unlimited">
            </div>
            <div class="col-md-3">
              <label class="form-label fw-semibold small">Min Fee ($)</label>
              <input type="number" step="0.01" min="0" name="min_amount" class="form-control" placeholder="Optional">
            </div>
            <div class="col-md-3">
              <label class="form-label fw-semibold small">Max Discount Cap ($)</label>
              <input type="number" step="0.01" min="0" name="max_discount" class="form-control" placeholder="Optional">
            </div>
            <div class="col-md-3">
              <label class="form-label fw-semibold small">Valid From</label>
              <input type="date" name="starts_at" class="form-control">
            </div>
            <div class="col-md-3">
              <label class="form-label fw-semibold small">Valid Until</label>
              <input type="date" name="expires_at" class="form-control">
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold small">Description / Terms</label>
              <textarea name="description" class="form-control" rows="2" placeholder="Optional eligibility terms or description"></textarea>
            </div>
            <div class="col-md-6">
              <div class="form-check">
                <input type="hidden" name="show_on_frontend" value="0">
                <input type="checkbox" name="show_on_frontend" value="1" class="form-check-input" id="addPub" checked>
                <label class="form-check-label small fw-semibold" for="addPub">Highlight as Public Offer on Checkout / Categories</label>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-check">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" class="form-check-input" id="addAct" checked>
                <label class="form-check-label small fw-semibold" for="addAct">Offer Active</label>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary fw-semibold">Create Offer</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
