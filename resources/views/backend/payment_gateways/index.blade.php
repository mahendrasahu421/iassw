@extends('backend.layouts.master')
@section('title', 'Payment Gateways & Checkout Settings')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
  <div>
    <nav aria-label="breadcrumb" class="mb-1">
      <ol class="breadcrumb mb-0 small">
        <li class="breadcrumb-item"><a href="{{ url('/admin') }}" class="text-decoration-none text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.membership-plans.index') }}" class="text-decoration-none text-muted">Membership</a></li>
        <li class="breadcrumb-item active text-primary fw-semibold" aria-current="page">Payment Gateways</li>
      </ol>
    </nav>
    <h3 class="mb-0 fw-bold d-flex align-items-center gap-2">
      <span class="stat-icon stat-icon--blue mb-0" style="width: 38px; height: 38px; font-size: 16px; background: #e0f2fe; color: #0284c7; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center;"><i class="fa fa-credit-card"></i></span>
      <span>Payment Gateways &amp; Processing Drivers</span>
    </h3>
    <p class="text-muted small mb-0 mt-1">Configure Stripe, Razorpay, and Bank Wire processing credentials, supported currencies, and test simulation modes.</p>
  </div>
</div>

@if(session('success'))
  <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm py-3 px-4 mb-4" role="alert" style="background-color: #ecfdf5; color: #065f46; border-left: 4px solid #10b981 !important; border-radius: 10px;">
    <i class="fa fa-check-circle me-2"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

<div class="row g-4">
  @foreach($gateways as $gw)
  @php
    $config = json_decode($gw->config ?? '{}', true) ?: [];
  @endphp
  <div class="col-lg-6">
    <div class="card border-0 shadow-sm rounded-3 h-100">
      <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-2">
          @if($gw->name === 'stripe')
            <i class="fab fa-stripe fa-2x text-primary"></i>
          @elseif($gw->name === 'razorpay')
            <i class="fa fa-bolt fa-2x text-info"></i>
          @else
            <i class="fa fa-university fa-2x text-secondary"></i>
          @endif
          <div>
            <h5 class="card-title fw-bold mb-0">{{ $gw->display_name }}</h5>
            <small class="text-muted">Driver: <code>{{ $gw->name }}</code></small>
          </div>
        </div>
        <div>
          @if($gw->is_active)
            <span class="badge bg-success">Active</span>
          @else
            <span class="badge bg-secondary">Disabled</span>
          @endif

          @if($gw->is_test_mode)
            <span class="badge bg-warning text-dark">Sandbox / Test Mode</span>
          @else
            <span class="badge bg-primary">Live Production</span>
          @endif
        </div>
      </div>

      <div class="card-body p-4">
        <form action="{{ route('admin.payment-gateways.update', $gw->id) }}" method="POST">
          @csrf
          @method('PUT')

          <div class="mb-3">
            <label class="form-label small fw-semibold text-muted">Gateway Display Title</label>
            <input type="text" name="display_name" class="form-control" value="{{ $gw->display_name }}" required>
          </div>

          <div class="mb-3">
            <label class="form-label small fw-semibold text-muted">Description / Checkout Subtitle</label>
            <textarea name="description" class="form-control" rows="2">{{ $gw->description }}</textarea>
          </div>

          <div class="row g-2 mb-3">
            <div class="col-6">
              <div class="form-check form-switch pt-2">
                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="active_{{ $gw->id }}" {{ $gw->is_active ? 'checked' : '' }}>
                <label class="form-check-label fw-semibold" for="active_{{ $gw->id }}">Enable Gateway</label>
              </div>
            </div>
            <div class="col-6">
              <div class="form-check form-switch pt-2">
                <input class="form-check-input" type="checkbox" name="is_test_mode" value="1" id="test_{{ $gw->id }}" {{ $gw->is_test_mode ? 'checked' : '' }}>
                <label class="form-check-label fw-semibold" for="test_{{ $gw->id }}">Test Sandbox Mode</label>
              </div>
            </div>
          </div>

          @if($gw->name === 'stripe')
            <div class="mb-3">
              <label class="form-label small fw-semibold text-muted">Stripe Publishable Key</label>
              <input type="text" name="config[publishable_key]" class="form-control font-monospace" value="{{ $config['publishable_key'] ?? '' }}" placeholder="pk_test_...">
            </div>
            <div class="mb-3">
              <label class="form-label small fw-semibold text-muted">Stripe Secret Key</label>
              <input type="password" name="config[secret_key]" class="form-control font-monospace" value="{{ $config['secret_key'] ?? '' }}" placeholder="sk_test_...">
            </div>
            <div class="mb-3">
              <label class="form-label small fw-semibold text-muted">Stripe Webhook Secret</label>
              <input type="text" name="config[webhook_secret]" class="form-control font-monospace" value="{{ $config['webhook_secret'] ?? '' }}" placeholder="whsec_...">
            </div>
          @elseif($gw->name === 'razorpay')
            <div class="mb-3">
              <label class="form-label small fw-semibold text-muted">Razorpay Key ID</label>
              <input type="text" name="config[key_id]" class="form-control font-monospace" value="{{ $config['key_id'] ?? '' }}" placeholder="rzp_test_...">
            </div>
            <div class="mb-3">
              <label class="form-label small fw-semibold text-muted">Razorpay Key Secret</label>
              <input type="password" name="config[key_secret]" class="form-control font-monospace" value="{{ $config['key_secret'] ?? '' }}" placeholder="secret key...">
            </div>
            <div class="mb-3">
              <label class="form-label small fw-semibold text-muted">Razorpay Webhook Secret</label>
              <input type="text" name="config[webhook_secret]" class="form-control font-monospace" value="{{ $config['webhook_secret'] ?? '' }}">
            </div>
          @else
            <!-- Bank Wire Settings -->
            <div class="row g-2 mb-3">
              <div class="col-6">
                <label class="form-label small fw-semibold text-muted">Bank Name</label>
                <input type="text" name="config[bank_name]" class="form-control" value="{{ $config['bank_name'] ?? 'Barclays Bank PLC' }}">
              </div>
              <div class="col-6">
                <label class="form-label small fw-semibold text-muted">Account Name</label>
                <input type="text" name="config[account_name]" class="form-control" value="{{ $config['account_name'] ?? 'IASSW' }}">
              </div>
              <div class="col-6">
                <label class="form-label small fw-semibold text-muted">SWIFT / BIC</label>
                <input type="text" name="config[swift_bic]" class="form-control" value="{{ $config['swift_bic'] ?? '' }}">
              </div>
              <div class="col-6">
                <label class="form-label small fw-semibold text-muted">IBAN</label>
                <input type="text" name="config[iban]" class="form-control" value="{{ $config['iban'] ?? '' }}">
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label small fw-semibold text-muted">Applicant Instructions</label>
              <textarea name="config[instructions]" class="form-control" rows="2">{{ $config['instructions'] ?? '' }}</textarea>
            </div>
          @endif

          <div class="mb-3">
            <label class="form-label small fw-semibold text-muted">Supported Currencies (Comma Separated)</label>
            <input type="text" name="currencies" class="form-control" value="{{ is_array($gw->supported_currencies) ? implode(', ', $gw->supported_currencies) : $gw->supported_currencies }}">
          </div>

          <div class="p-2 bg-light rounded-2 text-muted small mb-3">
            <i class="fa fa-link me-1"></i> Webhook URL: <code>{{ url('/membership/webhook/' . $gw->name) }}</code>
          </div>

          <button type="submit" class="btn btn-primary w-100 fw-semibold">
            <i class="fa fa-save me-1"></i> Save {{ $gw->display_name }} Settings
          </button>
        </form>
      </div>
    </div>
  </div>
  @endforeach
</div>
@endsection
