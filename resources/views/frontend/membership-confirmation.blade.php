@extends('layouts.master')
@section('title', 'Membership Application Confirmed – IASSW AIETS')

@section('content')
@php
    $appData = session('membership_application');
    $invoiceRef = $appData['invoice_ref'] ?? ('INV-IASSW-' . date('Y') . '-' . rand(10000, 99999));
    $appRef = $appData['application_ref'] ?? ('APP-' . date('Y') . '-' . strtoupper(\Illuminate\Support\Str::random(6)));
    $plan = $appData['plan'] ?? ['code' => 'IMA', 'name' => 'School Membership', 'amount' => 60, 'category_name' => 'School / Institutional', 'tier_name' => 'Tier 1 - Low Income'];
    $member = $appData['member'] ?? null;
    $amount = $appData['amount'] ?? ($plan['amount'] ?? 60);
    $paymentMethod = $appData['payment_method'] ?? 'bank_wire';
@endphp

<style>
  .confirm-wrap {
    max-width: 860px;
    margin: 40px auto 60px;
    padding: 0 20px;
  }
  .receipt-card {
    background: #ffffff;
    border: 1px solid #cbd5e1;
    border-radius: 16px;
    padding: 36px;
    box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
  }
  @media print {
    body * {
      visibility: hidden;
    }
    .receipt-card, .receipt-card * {
      visibility: visible;
    }
    .receipt-card {
      position: absolute;
      left: 0;
      top: 0;
      width: 100%;
      border: none;
      box-shadow: none;
      padding: 0;
    }
    .no-print {
      display: none !important;
    }
  }
</style>

<div class="no-print">
@include('partials.breadcrumb', [
    'items' => [
        ['label' => 'Members', 'url' => url('/members')],
        ['label' => 'Application Confirmation'],
    ],
    'badge' => 'Registration Receipt',
    'badgeIcon' => '🧾',
])
</div>

<div class="confirm-wrap">
  <!-- Success Alert Banner -->
  <div class="alert alert-success border-0 shadow-sm py-3 px-4 mb-4 rounded-4 d-flex align-items-center gap-3 no-print" style="background: #ecfdf5; color: #065f46; border-left: 5px solid #10b981 !important;">
    <i class="fa fa-circle-check fs-2 text-success"></i>
    <div>
      <h5 class="fw-bold mb-0">Application Successfully Submitted!</h5>
      <p class="mb-0 small">Welcome to the International Association of Schools of Social Work (IASSW). Your registration voucher and invoice details are provided below.</p>
    </div>
  </div>

  <div class="receipt-card">
    <!-- Receipt Header -->
    <div class="d-flex justify-content-between align-items-start border-bottom pb-4 mb-4">
      <div>
        <div class="d-flex align-items-center gap-2 mb-2">
          <img src="{{ asset('images/logo.svg') }}" alt="IASSW Logo" style="height: 48px;" onerror="this.style.display='none'">
          <div>
            <h4 class="fw-bold text-dark mb-0" style="letter-spacing: -0.5px;">IASSW AIETS</h4>
            <small class="text-muted">International Association of Schools of Social Work</small>
          </div>
        </div>
        <p class="small text-muted mb-0">Secretariat Office • global@iassw-aiets.org • invoicing@iassw-aiets.org</p>
      </div>

      <div class="text-end">
        <span class="badge bg-primary px-3 py-1.5 fw-bold text-uppercase fs-6">Pro-Forma Invoice</span>
        <div class="fw-bold text-dark fs-6 mt-2">{{ $invoiceRef }}</div>
        <small class="text-muted d-block">App Ref: {{ $appRef }}</small>
        <small class="text-muted d-block">Date: {{ date('d/m/y') }}</small>
      </div>
    </div>

    <!-- Applicant Info & Membership Details Grid -->
    <div class="row g-4 mb-4 pb-4 border-bottom">
      <div class="col-sm-6">
        <strong class="text-muted text-uppercase small d-block mb-1">Applicant / Voting Delegate:</strong>
        <h5 class="fw-bold text-dark mb-1">{{ $member->arm_display_name ?? 'IASSW Member' }}</h5>
        <div class="small text-muted mb-1"><i class="fa fa-envelope me-1 text-primary"></i>{{ $member->arm_user_email ?? 'Email on file' }}</div>
        <div class="small text-muted"><i class="fa fa-user me-1 text-primary"></i>Username: <strong>{{ $member->arm_user_login ?? 'Member' }}</strong></div>
      </div>

      <div class="col-sm-6 text-sm-end">
        <strong class="text-muted text-uppercase small d-block mb-1">Membership Plan:</strong>
        <h5 class="fw-bold text-primary mb-1">{{ $plan['code'] ?? 'IMA' }} - {{ $plan['name'] ?? 'Membership Plan' }}</h5>
        <span class="badge bg-light text-dark border px-2 py-1 mb-1">{{ $plan['category_name'] ?? 'Category' }}</span>
        <div class="small text-muted">GDP Tier: <strong class="text-dark">{{ $plan['tier_name'] ?? 'GDP Tier' }}</strong></div>
      </div>
    </div>

    <!-- Dues Breakdown Table -->
    <div class="table-responsive mb-4">
      <table class="table table-bordered mb-0">
        <thead class="table-light">
          <tr>
            <th>Description &amp; Entitlements</th>
            <th class="text-center" style="width: 140px;">GDP Slab</th>
            <th class="text-end" style="width: 140px;">Amount Due</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>
              <strong>{{ $plan['name'] ?? 'IASSW Membership Dues' }} (Plan Code: {{ $plan['code'] ?? 'IM' }})</strong>
              <div class="small text-muted mt-1">Includes international voting rights, scholarly resource access, and conference participation.</div>
            </td>
            <td class="text-center align-middle">
              <span class="badge bg-light text-primary border">{{ $plan['tier'] ?? 'Standard' }}</span>
            </td>
            <td class="text-end align-middle fw-bold fs-5 text-success">
              ${{ number_format($amount, 2) }} <small class="text-muted fs-6">USD</small>
            </td>
          </tr>
        </tbody>
        <tfoot>
          <tr class="table-light">
            <th colspan="2" class="text-end fs-6">Total Amount Payable:</th>
            <th class="text-end fs-5 text-success fw-bold">${{ number_format($amount, 2) }} USD</th>
          </tr>
        </tfoot>
      </table>
    </div>

    <!-- Payment Instructions -->
    <div class="p-3.5 rounded-3 border bg-light mb-4">
      <h6 class="fw-bold text-dark mb-2"><i class="fa fa-info-circle text-primary me-2"></i>Payment Instructions &amp; Bank Details:</h6>
      <div class="row g-2 small text-muted">
        <div class="col-sm-6">
          <strong>Bank Name:</strong> UBS Switzerland AG<br>
          <strong>Account Name:</strong> International Association of Schools of Social Work<br>
          <strong>SWIFT / BIC Code:</strong> UBSWCHZH80A
        </div>
        <div class="col-sm-6">
          <strong>Currency:</strong> United States Dollars (USD)<br>
          <strong>Payment Reference:</strong> <span class="badge bg-dark text-white">{{ $invoiceRef }}</span><br>
          <strong>Remittance Advice:</strong> invoicing@iassw-aiets.org
        </div>
      </div>
    </div>

    <!-- Footer Action Buttons -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-2 no-print">
      <div class="d-flex align-items-center gap-2">
        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="window.print()">
          <i class="fa fa-print me-1"></i>Print / Save PDF Receipt
        </button>
        <a href="{{ route('members') }}" class="btn btn-light btn-sm border">
          <i class="fa fa-arrow-left me-1"></i>Back to Membership
        </a>
      </div>

      <a href="{{ route('member.login') }}" class="btn btn-primary btn-sm px-3 fw-bold">
        <i class="fa fa-sign-in-alt me-1"></i>Proceed to Member Login
      </a>
    </div>
  </div>
</div>
@endsection
