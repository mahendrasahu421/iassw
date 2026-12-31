@extends('layouts.master')
@section('title', 'Review & Checkout – Application #' . $application->application_number)

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
@endpush

@section('content')
<style>
  .mj-bs-wrap .fa { font-family: "Font Awesome 6 Free"; font-weight: 900; font-style: normal; }
  .mj-bs-wrap .fab { font-family: "Font Awesome 6 Brands"; font-weight: 400; font-style: normal; }
  .mj-bs-wrap .d-none { display: none !important; }
  .mj-bs-wrap .d-flex { display: flex; }
  .mj-bs-wrap .d-inline-flex { display: inline-flex; }
  .mj-bs-wrap .flex-wrap { flex-wrap: wrap; }
  .mj-bs-wrap .justify-content-between { justify-content: space-between; }
  .mj-bs-wrap .justify-content-center { justify-content: center; }
  .mj-bs-wrap .align-items-center { align-items: center; }
  .mj-bs-wrap .align-items-start { align-items: flex-start; }
  .mj-bs-wrap .gap-2 { gap: 8px; }
  .mj-bs-wrap .gap-3 { gap: 16px; }
  .mj-bs-wrap .w-100 { width: 100%; }
  .mj-bs-wrap .row { display: grid; grid-template-columns: repeat(12, minmax(0, 1fr)); gap: 24px; }
  .mj-bs-wrap .col-12 { grid-column: span 12; }
  .mj-bs-wrap .col-lg-10 { grid-column: span 12; max-width: 1100px; margin: 0 auto; width: 100%; }
  .mj-bs-wrap .col-lg-7 { grid-column: span 7; }
  .mj-bs-wrap .col-lg-5 { grid-column: span 5; }
  @media (max-width: 960px) {
    .mj-bs-wrap .col-lg-7, .mj-bs-wrap .col-lg-5 { grid-column: span 12; }
  }
  .mj-bs-wrap .bg-primary { background: linear-gradient(95deg, #06152d 0%, #0c4c81 100%); }
  .mj-bs-wrap .bg-light { background: #f1f5f9 !important; }
  .mj-bs-wrap .bg-white { background: #ffffff !important; }
  .mj-bs-wrap .bg-transparent { background: transparent !important; }
  .mj-bs-wrap .text-white { color: #ffffff !important; }
  .mj-bs-wrap .text-dark { color: #0f172a !important; }
  .mj-bs-wrap .text-muted, .mj-bs-wrap .text-secondary { color: #64748b !important; }
  .mj-bs-wrap .text-primary { color: #0284c7 !important; }
  .mj-bs-wrap .text-success { color: #16a34a !important; }
  .mj-bs-wrap .text-end { text-align: right; }
  .mj-bs-wrap .small { font-size: 13px; line-height: 1.5; }
  .mj-bs-wrap .fs-4 { font-size: 1.45rem; }
  .mj-bs-wrap .fs-6 { font-size: 1rem; }
  .mj-bs-wrap .fw-bold { font-weight: 800; }
  .mj-bs-wrap .fw-semibold { font-weight: 600; }
  .mj-bs-wrap .font-monospace { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; }
  .mj-bs-wrap .p-3 { padding: 16px; }
  .mj-bs-wrap .p-4 { padding: 24px; }
  .mj-bs-wrap .py-2 { padding-top: 8px; padding-bottom: 8px; }
  .mj-bs-wrap .py-3 { padding-top: 16px; padding-bottom: 16px; }
  .mj-bs-wrap .px-0 { padding-left: 0; padding-right: 0; }
  .mj-bs-wrap .px-3 { padding-left: 16px; padding-right: 16px; }
  .mj-bs-wrap .pt-2 { padding-top: 8px; }
  .mj-bs-wrap .pt-3 { padding-top: 16px; }
  .mj-bs-wrap .pb-2 { padding-bottom: 8px; }
  .mj-bs-wrap .pb-3 { padding-bottom: 16px; }
  .mj-bs-wrap .mb-0 { margin-bottom: 0; }
  .mj-bs-wrap .mb-1 { margin-bottom: 4px; }
  .mj-bs-wrap .mb-2 { margin-bottom: 8px; }
  .mj-bs-wrap .mb-3 { margin-bottom: 16px; }
  .mj-bs-wrap .mb-4 { margin-bottom: 24px; }
  .mj-bs-wrap .mt-0 { margin-top: 0; }
  .mj-bs-wrap .mt-1 { margin-top: 4px; }
  .mj-bs-wrap .mt-3 { margin-top: 16px; }
  .mj-bs-wrap .mt-4 { margin-top: 24px; }
  .mj-bs-wrap .my-2 { margin-top: 10px; margin-bottom: 10px; }
  .mj-bs-wrap .me-1 { margin-right: 6px; }
  .mj-bs-wrap .me-2 { margin-right: 10px; }
  .mj-bs-wrap .border { border: 1px solid #e2e8f0; }
  .mj-bs-wrap .border-0 { border: 0; }
  .mj-bs-wrap .border-top { border-top: 1px solid #e2e8f0; }
  .mj-bs-wrap .border-bottom { border-bottom: 1px solid #e2e8f0; }
  .mj-bs-wrap .rounded-3 { border-radius: 12px; }
  .mj-bs-wrap .rounded-4 { border-radius: 16px; }
  .mj-bs-wrap .card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; overflow: hidden; }
  .mj-bs-wrap .card-header { padding: 18px 24px; background: #ffffff; }
  .mj-bs-wrap .card-body { padding: 24px; }
  .mj-bs-wrap .card-title { margin: 0; font-size: 1.15rem; }
  .mj-bs-wrap .badge { display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 700; }
  .mj-bs-wrap .list-group { list-style: none; margin: 0; padding: 0; }
  .mj-bs-wrap .list-group-item { padding: 6px 0; border-bottom: 1px dashed #e2e8f0; }
  .mj-bs-wrap .form-check-input { width: 18px; height: 18px; accent-color: #0284c7; }
  .mj-bs-wrap .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; border-radius: 10px; font-weight: 700; cursor: pointer; text-decoration: none; border: 1.5px solid transparent; transition: all 0.2s ease; font-family: inherit; }
  .mj-bs-wrap .btn-primary { background: #d97706; color: #ffffff; box-shadow: 0 6px 18px rgba(217, 119, 6, 0.28); }
  .mj-bs-wrap .btn-primary:hover { background: #b45309; }
  .mj-bs-wrap .btn-outline-secondary { background: #ffffff; color: #475569; border-color: #cbd5e1; }
  .mj-bs-wrap .btn-outline-secondary:hover { background: #f8fafc; }
  .mj-bs-wrap .btn-lg { padding: 14px 24px; font-size: 1rem; }
  .mj-bs-wrap .btn-sm { padding: 6px 12px; font-size: 12.5px; }
  .checkout-section {
    background: #f8fafc;
    padding: 48px 0 80px;
  }
  .payment-method-card {
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    padding: 18px 20px;
    background: #ffffff;
    cursor: pointer;
    transition: all 0.2s ease;
    margin-bottom: 12px;
  }
  .payment-method-card:hover {
    border-color: #0284c7;
  }
  .payment-method-card.selected {
    border-color: #0284c7 !important;
    background: #f0f9ff !important;
    box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
  }
  .transfer-proof { display: grid; gap: 18px; padding: clamp(16px, 4vw, 32px); background: white; }
  .transfer-proof label { display: grid; gap: 6px; color: #23324b; font-size: 14px; }
  .transfer-proof input, .transfer-proof textarea {
    box-sizing: border-box; width: 100%; padding: 12px 14px; border: 1px solid #cbdaef;
    border-radius: 10px; background: white; color: inherit; font: inherit;
  }
  .transfer-proof textarea { resize: vertical; }
  .transfer-proof input:focus, .transfer-proof textarea:focus { outline: 2px solid #0c4c81; outline-offset: 2px; }
</style>

<div class="mj-bs-wrap">
<!-- Top Notification Bar -->
<div class="bg-primary text-white py-3">
  <div class="container text-center small fw-semibold">
    <i class="fa fa-lock me-1"></i> Application #{{ $application->application_number }} successfully registered. Complete payment below to finalise standing.
  </div>
</div>

@include('partials.breadcrumb', [
    'items' => [
        ['label' => 'Members', 'url' => route('members')],
        ['label' => 'Join or Renew', 'url' => route('members.join')],
        ['label' => 'Checkout'],
    ],
    'badge' => 'Secure Checkout',
    'badgeIcon' => '💳',
])

<section class="checkout-section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-10">
        <div class="row g-4">
          <!-- Left Column: Payment Gateway Selection & Action -->
          <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
              <div class="card-body p-4 p-md-5">
                <h4 class="fw-bold text-dark mb-1">Select Payment Gateway</h4>
                <p class="text-muted small mb-4">Choose your preferred secure payment method to complete membership fee.</p>

                <!-- Gateways List -->
                <div id="gatewaysList">
                  @foreach($gateways as $gw)
                  <div class="payment-method-card {{ $loop->first ? 'selected' : '' }}" data-gateway="{{ $gw->name }}" onclick="selectGateway('{{ $gw->name }}')">
                    <div class="d-flex align-items-center justify-content-between">
                      <div class="d-flex align-items-center gap-3">
                        <input class="form-check-input mt-0" type="radio" name="gateway_choice" value="{{ $gw->name }}" {{ $loop->first ? 'checked' : '' }}>
                        <div>
                          <div class="fw-bold text-dark fs-6">{{ $gw->display_name }}</div>
                          <div class="small text-muted">{{ $gw->description }}</div>
                        </div>
                      </div>
                      <div class="text-end">
                        @if($gw->name === 'stripe')
                          <span class="badge bg-light text-primary border"><i class="fab fa-stripe fa-lg"></i> Card / Apple Pay</span>
                        @elseif($gw->name === 'razorpay')
                          <span class="badge bg-light text-info border"><i class="fa fa-bolt"></i> UPI / Netbanking</span>
                        @else
                          <span class="badge bg-light text-secondary border"><i class="fa fa-university"></i> Bank Wire</span>
                        @endif
                      </div>
                    </div>
                  </div>
                  @endforeach
                </div>

                <!-- Offline Wire Instructions Box (Shown if Bank Transfer chosen) -->
                <div id="offlineWireDetails" class="p-4 border rounded-3 bg-light mt-4 d-none">
                  <h6 class="fw-bold text-dark mb-2"><i class="fa fa-university text-primary me-2"></i> For Wire Transfer / Electronic Transfer</h6>
                  <p class="small text-muted mb-3">Please use the official bank details below and <strong>include your invoice / application number (#{{ $application->application_number }})</strong> in all electronic transfers.</p>

                  <ul class="list-group list-group-flush small bg-transparent">
                    <li class="list-group-item bg-transparent px-0 d-flex justify-content-between gap-3">
                      <span class="text-muted">Beneficiary Name:</span>
                      <span class="fw-bold text-dark text-end">International Association of Schools of Social Work</span>
                    </li>
                    <li class="list-group-item bg-transparent px-0 d-flex justify-content-between gap-3">
                      <span class="text-muted">Beneficiary Address:</span>
                      <span class="fw-bold text-dark text-end">1701 Duke St, Suite 200, Alexandria, VA 22314, USA</span>
                    </li>
                    <li class="list-group-item bg-transparent px-0 d-flex justify-content-between gap-3">
                      <span class="text-muted">Beneficiary Bank:</span>
                      <span class="fw-bold text-dark text-end">Amalgamated Bank</span>
                    </li>
                    <li class="list-group-item bg-transparent px-0 d-flex justify-content-between gap-3">
                      <span class="text-muted">SWIFT Code:</span>
                      <span class="fw-bold font-monospace text-dark">ANYOUS31</span>
                    </li>
                    <li class="list-group-item bg-transparent px-0 d-flex justify-content-between gap-3">
                      <span class="text-muted">Beneficiary Account #:</span>
                      <span class="fw-bold font-monospace text-dark">81034736</span>
                    </li>
                    <li class="list-group-item bg-transparent px-0 d-flex justify-content-between gap-3">
                      <span class="text-muted">Intermediary Bank:</span>
                      <span class="fw-bold text-dark text-end">Chase Bank, 270 Park Ave, New York, NY 10017, USA</span>
                    </li>
                    <li class="list-group-item bg-transparent px-0 d-flex justify-content-between gap-3">
                      <span class="text-muted">Intermediary Bank Account #:</span>
                      <span class="fw-bold font-monospace text-dark">310001293</span>
                    </li>
                    <li class="list-group-item bg-transparent px-0 d-flex justify-content-between gap-3">
                      <span class="text-muted">Intermediary SWIFT Code:</span>
                      <span class="fw-bold font-monospace text-dark">CHASUS33</span>
                    </li>
                    <li class="list-group-item bg-transparent px-0 d-flex justify-content-between gap-3">
                      <span class="text-muted">Payment Reference / Invoice #:</span>
                      <span class="fw-bold font-monospace text-primary">{{ $application->application_number }}</span>
                    </li>
                  </ul>
                  <div class="alert alert-warning small fw-semibold py-2 px-3 mt-3 mb-0">
                    Note: PLEASE INCLUDE YOUR INVOICE NUMBER IN ALL ELECTRONIC TRANSFERS
                  </div>
                  <form id="transferProof" class="transfer-proof border rounded-3 mt-4" onsubmit="event.preventDefault(); processPayment()">
                    <h4 class="mb-0">Bank transfer details</h4>
                    <label>Transaction ID
                      <input name="transaction_id" maxlength="100" required>
                    </label>
                    <label>Bank Name
                      <input name="bank_name" maxlength="200" required>
                    </label>
                    <label>Account Holder Name
                      <input name="account_holder_name" maxlength="200" required>
                    </label>
                    <label>Additional Info / Note (optional)
                      <textarea name="notes" rows="3" maxlength="1000"></textarea>
                    </label>
                    <label>Upload transfer receipt (optional)
                      <input type="file" name="receipt" accept=".pdf,.jpg,.jpeg,.png" aria-describedby="receiptHelp">
                      <small id="receiptHelp">PDF, JPG or PNG, up to 5 MB.</small>
                    </label>
                  </form>
                </div>

                <!-- Pay Button -->
                <div class="mt-4 pt-3 border-top">
                  <button type="button" class="btn btn-primary btn-lg w-100 py-3 fw-bold shadow-sm" id="btnProcessPayment" onclick="processPayment()">
                    <i class="fa fa-lock me-2"></i> Pay ${{ number_format($application->applied_total_amount, 2) }} {{ $application->applied_currency }} Now
                  </button>
                  <p class="text-center text-muted small mt-2 mb-0">
                    <i class="fa fa-shield-alt text-success me-1"></i> 256-bit SSL encrypted &amp; verified checkout.
                  </p>
                </div>
              </div>
            </div>
          </div>

          <!-- Right Column: Application Order Summary -->
          <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4">
              <div class="card-header bg-white py-3 border-bottom">
                <h5 class="card-title fw-bold mb-0 text-dark">Application Summary</h5>
              </div>
              <div class="card-body p-4">
                <div class="mb-3 pb-3 border-bottom">
                  <div class="small text-muted">Selected Membership Plan:</div>
                  <h5 class="fw-bold text-dark mb-0">{{ $application->membershipPlan->name ?? 'Membership Plan' }}</h5>
                  <div class="small text-muted">{{ ucfirst($application->membershipPlan->duration_type ?? 'yearly') }} duration</div>
                </div>

                <div class="mb-3 pb-3 border-bottom">
                  <div class="small text-muted">Applicant Details:</div>
                  <div class="fw-bold text-dark">{{ $application->first_name }} {{ $application->last_name }}</div>
                  <div class="small text-muted">{{ $application->email }}</div>
                  @if($application->organization_name)
                    <div class="small text-secondary"><i class="fa fa-university me-1"></i> {{ $application->organization_name }}</div>
                  @endif
                </div>

                <div class="mb-3 pb-3 border-bottom">
                  <div class="small text-muted">Country:</div>
                  <div class="d-flex align-items-center gap-2 mt-1">
                    @if(!empty($application->country->flag_url))
                      <img src="{{ $application->country->flag_url }}" alt="{{ $application->country->iso2 }}" style="width:28px;height:20px;object-fit:cover;border-radius:3px;border:1px solid #cbd5e1;">
                    @else
                      <span class="fs-4">{{ $application->country->flag_emoji ?? '🏳️' }}</span>
                    @endif
                    <span class="fw-bold text-dark">{{ $application->country->name ?? 'Global' }}</span>
                  </div>
                </div>

                @if(session('success'))
                  <div class="p-3 rounded-3 mb-3 small fw-semibold" style="background:#ecfdf5;color:#065f46;border:1px solid #a7f3d0;">
                    <i class="fa fa-check-circle me-1"></i> {{ session('success') }}
                  </div>
                @endif
                @if(session('error'))
                  <div class="p-3 rounded-3 mb-3 small fw-semibold" style="background:#fef2f2;color:#991b1b;border:1px solid #fecaca;">
                    <i class="fa fa-exclamation-circle me-1"></i> {{ session('error') }}
                  </div>
                @endif

                <!-- Promo / Discount Code Box -->
                @if($application->payment_status !== 'paid')
                <div class="p-3 rounded-3 mb-3 border" style="background:#f8fafc;">
                  <div class="small fw-bold text-dark mb-2"><i class="fa fa-tag text-primary me-1"></i> Have a Discount or Offer Code?</div>
                  @if($application->discount_code && (float) $application->discount_amount > 0)
                    <div class="d-flex justify-content-between align-items-center p-2 rounded-3" style="background:#ecfdf5;border:1px solid #a7f3d0;">
                      <div class="small">
                        <span class="badge" style="background:#166534;color:#fff;">{{ $application->discount_code }}</span>
                        <span class="fw-semibold text-success ms-1">-${{ number_format((float) $application->discount_amount, 2) }} applied</span>
                      </div>
                      <form method="POST" action="{{ route('membership.checkout.remove-discount', $application->application_number) }}" style="margin:0;">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-secondary" style="padding:3px 9px;font-size:11.5px;">Remove</button>
                      </form>
                    </div>
                  @else
                    <form method="POST" action="{{ route('membership.checkout.apply-discount', $application->application_number) }}" class="d-flex gap-2" style="margin:0;">
                      @csrf
                      <input type="text" name="discount_code" placeholder="Enter code (e.g. STUDENTGRP15)" required style="flex:1;padding:8px 11px;border:1px solid #cbd5e1;border-radius:8px;font-size:13px;text-transform:uppercase;font-family:ui-monospace,monospace;">
                      <button type="submit" class="btn btn-sm btn-primary" style="padding:8px 14px;background:#0c4c81;box-shadow:none;">Apply</button>
                    </form>
                    @if(isset($publicOffers) && $publicOffers->isNotEmpty())
                      <div class="mt-2">
                        <div class="small text-muted mb-1" style="font-size:11.5px;">Available Offers (click to apply):</div>
                        <div class="d-flex flex-wrap gap-2">
                          @foreach($publicOffers as $off)
                            <form method="POST" action="{{ route('membership.checkout.apply-discount', $application->application_number) }}" style="margin:0;">
                              @csrf
                              <input type="hidden" name="discount_code" value="{{ $off->code }}">
                              <button type="submit" class="badge border" style="background:#e0f2fe;color:#0369a1;cursor:pointer;padding:4px 9px;font-size:11.5px;">
                                {{ $off->code }} ({{ $off->formatted_value }})
                              </button>
                            </form>
                          @endforeach
                        </div>
                      </div>
                    @endif
                  @endif
                </div>
                @endif

                <!-- Price Breakdown -->
                <div class="p-3 bg-light rounded-3 mb-3">
                  <div class="d-flex justify-content-between mb-2 small">
                    <span class="text-muted">Base Tier Fee:</span>
                    <span class="fw-semibold text-dark">${{ number_format($application->applied_plan_price, 2) }}</span>
                  </div>
                  @if($application->applied_registration_fee > 0)
                  <div class="d-flex justify-content-between mb-2 small">
                    <span class="text-muted">Registration / App Fee:</span>
                    <span class="fw-semibold text-dark">${{ number_format($application->applied_registration_fee, 2) }}</span>
                  </div>
                  @endif
                  @if((float) ($application->discount_amount ?? 0) > 0)
                  <div class="d-flex justify-content-between mb-2 small">
                    <span class="text-success fw-semibold">Discount ({{ $application->discount_code }}):</span>
                    <span class="fw-bold text-success">-${{ number_format((float) $application->discount_amount, 2) }}</span>
                  </div>
                  @endif
                  <hr class="my-2 text-muted">
                  <div class="d-flex justify-content-between align-items-center">
                    <span class="fw-bold text-dark fs-6">Total Due:</span>
                    <span class="fw-bold text-success fs-4">${{ number_format($application->applied_total_amount, 2) }} <span class="small">{{ $application->applied_currency }}</span></span>
                  </div>
                </div>

                <div class="small text-muted">
                  <i class="fa fa-check text-success me-1"></i> Instant electronic invoice generated upon verification.
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
</div>

<!-- Razorpay Checkout Script (If Razorpay is configured) -->
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<script>
let selectedGateway = '{{ $gateways->first()->name ?? "stripe" }}';

function selectGateway(name) {
  if (document.getElementById('btnProcessPayment').disabled) return;
  selectedGateway = name;
  document.querySelectorAll('.payment-method-card').forEach(c => {
    if (c.dataset.gateway === name) {
      c.classList.add('selected');
      c.querySelector('input[type="radio"]').checked = true;
    } else {
      c.classList.remove('selected');
      c.querySelector('input[type="radio"]').checked = false;
    }
  });

  const wireDetails = document.getElementById('offlineWireDetails');
  const payBtn = document.getElementById('btnProcessPayment');

  if (name === 'bank_transfer' || name === 'offline') {
    wireDetails.classList.remove('d-none');
    payBtn.innerHTML = '<i class="fa fa-check me-2"></i> Submit bank transfer details';
  } else {
    wireDetails.classList.add('d-none');
    payBtn.innerHTML = `<i class="fa fa-lock me-2"></i> Pay ${{ number_format($application->applied_total_amount, 2) }} {{ $application->applied_currency }} Now`;
  }
}

async function processPayment() {
  const payBtn = document.getElementById('btnProcessPayment');
  if (payBtn.disabled) return;
  const gateway = selectedGateway;
  const isWire = gateway === 'bank_transfer' || gateway === 'offline';
  const proofForm = document.getElementById('transferProof');
  if (isWire && !proofForm.reportValidity()) return;
  const payload = isWire ? new FormData(proofForm) : new FormData();
  payload.set('gateway', gateway);
  const origText = payBtn.innerHTML;
  payBtn.disabled = true;
  payBtn.innerHTML = '<i class="fa fa-spinner fa-spin me-2"></i> Opening checkout...';

  const successUrl = new URL(@js(route('membership.checkout.success', $application->application_number)));
  const restoreButton = () => {
    payBtn.disabled = false;
    payBtn.innerHTML = origText;
  };

  try {
    const response = await fetch(@js(route('membership.checkout.initiate', $application->application_number)), {
      method: 'POST',
      headers: { 'X-CSRF-TOKEN': @js(csrf_token()), 'Accept': 'application/json' },
      body: payload
    });
    const data = await response.json();
    if (!response.ok || !data.success) {
      throw new Error(Object.values(data.errors || {}).flat().join('\n') || data.error || data.message || 'Failed to initialize payment.');
    }

    if (data.is_offline) {
      window.location.replace(successUrl.href);
      return;
    }
    if (gateway === 'stripe' && data.checkout_url) {
      window.location.assign(data.checkout_url);
      return;
    }
    if (data.is_simulation) {
      if (gateway === 'stripe') {
        successUrl.searchParams.set('session_id', data.order_id);
      } else {
        successUrl.searchParams.set('razorpay_order_id', data.order_id);
        successUrl.searchParams.set('razorpay_payment_id', 'pay_sim_' + Date.now());
      }
      window.location.replace(successUrl.href);
      return;
    }
    if (gateway === 'razorpay') {
      let returning = false;
      const checkout = new Razorpay({
        ...data.payload,
        handler(result) {
          if (returning) return;
          returning = true;
          for (const field of ['razorpay_order_id', 'razorpay_payment_id', 'razorpay_signature']) {
            successUrl.searchParams.set(field, result[field]);
          }
          try {
            checkout.close();
          } finally {
            window.location.replace(successUrl.href);
          }
        },
        modal: { ondismiss() { if (!returning) restoreButton(); } }
      });
      checkout.open();
      return;
    }
    throw new Error('The payment gateway did not provide a checkout session.');
  } catch (error) {
    restoreButton();
    IasswDialogs.notify(error.message, 'error');
  }
}
window.addEventListener('pageshow', event => {
  if (event.persisted) {
    document.getElementById('btnProcessPayment').disabled = false;
    selectGateway(selectedGateway);
  }
});
selectGateway(selectedGateway);
</script>
@endsection
