@extends('layouts.master')
@section('title', 'Join or Renew Your IASSW Membership – IASSW AIETS')
@section('meta_description', 'Connect with a worldwide network of social work educators and institutions. Secure online bulk membership submission, multi-year payment calculator, and annual membership renewals.')

@section('content')
@php
    $categories = \App\Services\MembershipService::CATEGORIES;
    $tiers = \App\Services\MembershipService::TIERS;
    $countries = \App\Services\MembershipService::getCountries();

    $selectedCategory = request('category', 'school');
    if (!isset($categories[$selectedCategory])) {
        $selectedCategory = 'school';
    }

    $selectedCountry = request('country', 'IN');
    if (!isset($countries[$selectedCountry])) {
        $selectedCountry = 'IN';
    }
@endphp

<style>
  /* ==========================================================
     JOIN OR RENEW MEMBERSHIP — EXACT FIGMA MATCH
     Matches Node 1497:3622 ("Members - Join or Renew Membership")
     ========================================================== */

  :root {
    --join-navy-950: #06152d;
    --join-navy-900: #081d3b;
    --join-navy-800: #0c2b54;
    --join-navy-700: #0c4c81;
    --join-blue-600: #0284c7;
    --join-blue-500: #0ea5e9;
    --join-blue-200: #bae6fd;
    --join-blue-100: #e0f2fe;
    --join-blue-50:  #f0f9ff;
    --join-gold-500: #f59e0b;
    --join-gold-600: #d97706;
    --join-slate-900: #0f172a;
    --join-slate-800: #1e293b;
    --join-slate-600: #475569;
    --join-slate-500: #64748b;
    --join-slate-100: #f1f5f9;
  }

  /* --- HERO SECTION --- */
  .join-hero {
    position: relative;
    background-color: var(--join-navy-900);
    background-image: 
      linear-gradient(to right, rgba(8, 24, 48, 0.90) 0%, rgba(12, 32, 64, 0.70) 50%, rgba(8, 22, 44, 0.85) 100%),
      url('{{ asset("images/membership/bg-hero.jpg") }}');
    background-size: cover;
    background-position: center center;
    background-repeat: no-repeat;
    padding: 85px 0 80px;
    color: #ffffff;
    overflow: hidden;
  }
  .join-hero-content {
    max-width: 920px;
    position: relative;
    z-index: 2;
  }
  .join-hero-title {
    font-size: clamp(34px, 4.8vw, 54px);
    font-weight: 800;
    color: #ffffff;
    line-height: 1.15;
    letter-spacing: -0.8px;
    margin-bottom: 20px;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
  }
  .join-hero-desc {
    font-size: clamp(15.5px, 1.8vw, 18px);
    line-height: 1.65;
    color: rgba(255, 255, 255, 0.94);
    margin-bottom: 0;
    max-width: 840px;
    font-weight: 400;
  }
  .join-hero-desc a {
    color: #38bdf8;
    text-decoration: underline;
  }

  /* --- BREADCRUMB --- */
  .join-breadcrumb-bar {
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
    padding: 14px 0;
    font-size: 13.5px;
  }
  .join-breadcrumb-list {
    display: flex;
    align-items: center;
    gap: 10px;
    list-style: none;
    margin: 0;
    padding: 0;
    flex-wrap: wrap;
  }
  .join-breadcrumb-list li {
    display: flex;
    align-items: center;
    gap: 10px;
    color: var(--join-slate-500);
  }
  .join-breadcrumb-list a {
    color: var(--join-slate-600);
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: color 0.15s ease;
  }
  .join-breadcrumb-list a:hover {
    color: var(--join-blue-600);
  }
  .join-breadcrumb-list .sep {
    color: #cbd5e1;
    font-size: 12px;
  }
  .join-breadcrumb-list .current {
    color: var(--join-blue-600);
    font-weight: 600;
  }

  /* --- MAIN CONTENT CONTAINER --- */
  .join-main-section {
    padding: 60px 0 90px;
    background: #ffffff;
  }
  .join-wrapper {
    max-width: 1180px;
    margin: 0 auto;
    padding: 0 15px;
  }

  /* --- CARD COMPONENT --- */
  .join-figma-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 36px 36px 40px;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
    margin-bottom: 36px;
    transition: border-color 0.2s ease;
  }
  .join-figma-card:hover {
    border-color: #cbd5e1;
  }
  .join-card-header {
    display: flex;
    align-items: flex-start;
    gap: 16px;
    margin-bottom: 24px;
  }
  .join-card-iconbox {
    width: 46px;
    height: 46px;
    border-radius: 10px;
    background: var(--join-blue-600);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #ffffff;
    flex-shrink: 0;
    box-shadow: 0 4px 10px rgba(2, 132, 199, 0.25);
  }
  .join-card-iconbox svg {
    width: 24px;
    height: 24px;
    fill: currentColor;
  }
  .join-card-title {
    font-size: 22px;
    font-weight: 800;
    color: var(--join-slate-900);
    margin-bottom: 6px;
    letter-spacing: -0.4px;
  }
  .join-card-desc {
    font-size: 14.5px;
    color: var(--join-slate-600);
    line-height: 1.6;
    margin: 0;
  }

  /* --- INNER PORTAL BOX --- */
  .join-inner-box {
    background: var(--join-blue-50);
    border: 1px solid var(--join-blue-200);
    border-radius: 12px;
    padding: 30px 28px;
  }
  .join-inner-box-title {
    font-size: 18px;
    font-weight: 700;
    color: var(--join-slate-900);
    margin-bottom: 20px;
  }

  /* 2-Column Responsive Grid */
  .join-grid-2col {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
  }
  @media (max-width: 768px) {
    .join-grid-2col {
      grid-template-columns: 1fr;
      gap: 16px;
    }
  }

  /* Form Elements */
  .join-form-group {
    margin-bottom: 20px;
  }
  .join-form-label {
    display: block;
    font-size: 13.5px;
    font-weight: 700;
    color: var(--join-slate-900);
    margin-bottom: 8px;
  }
  .join-form-control, .join-form-select {
    width: 100%;
    padding: 12px 16px;
    font-size: 14.5px;
    border: 1px solid #7dd3fc;
    border-radius: 8px;
    background: #ffffff;
    color: var(--join-slate-900);
    transition: all 0.2s ease;
    outline: none;
    box-sizing: border-box;
  }
  .join-form-control:focus, .join-form-select:focus {
    border-color: var(--join-blue-600);
    box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
  }
  .join-form-control::placeholder {
    color: #94a3b8;
  }

  /* Drag & Drop Upload Zone */
  .join-upload-dropzone {
    border: 2px dashed #38bdf8;
    background: #ffffff;
    border-radius: 10px;
    padding: 36px 20px;
    text-align: center;
    cursor: pointer;
    transition: all 0.2s ease;
    position: relative;
  }
  .join-upload-dropzone:hover {
    border-color: var(--join-blue-600);
    background: #f8fafc;
  }
  .join-upload-icon {
    width: 44px;
    height: 44px;
    margin: 0 auto 12px;
    color: var(--join-blue-600);
  }
  .join-upload-icon svg {
    width: 44px;
    height: 44px;
    fill: currentColor;
  }
  .join-upload-text {
    font-size: 15px;
    font-weight: 700;
    color: var(--join-slate-900);
    margin-bottom: 4px;
  }
  .join-upload-subtext {
    font-size: 13px;
    color: var(--join-slate-500);
    margin: 0;
  }

  /* Buttons */
  .btn-join-submit {
    background: var(--join-gold-600);
    color: #ffffff;
    font-weight: 700;
    font-size: 15px;
    padding: 13px 32px;
    border-radius: 8px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 14px rgba(217, 119, 6, 0.28);
    transition: all 0.2s ease;
    border: none;
    cursor: pointer;
  }
  .btn-join-submit:hover {
    background: #b45309;
    color: #ffffff;
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(180, 83, 9, 0.38);
  }

  .btn-calc-checkout {
    background: var(--join-gold-600);
    color: #ffffff;
    font-weight: 700;
    font-size: 15.5px;
    padding: 14px 28px;
    border-radius: 8px;
    text-decoration: none;
    display: block;
    width: 100%;
    text-align: center;
    box-shadow: 0 4px 14px rgba(217, 119, 6, 0.28);
    transition: all 0.2s ease;
    border: none;
    cursor: pointer;
    box-sizing: border-box;
  }
  .btn-calc-checkout:hover {
    background: #b45309;
    color: #ffffff;
    transform: translateY(-2px);
  }

  /* Range Slider */
  .join-range-slider {
    -webkit-appearance: none;
    width: 100%;
    height: 6px;
    border-radius: 5px;
    background: #bae6fd;
    outline: none;
    margin: 16px 0 8px;
  }
  .join-range-slider::-webkit-slider-thumb {
    -webkit-appearance: none;
    appearance: none;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    background: var(--join-blue-600);
    cursor: pointer;
    box-shadow: 0 2px 6px rgba(2, 132, 199, 0.4);
    border: 2px solid #ffffff;
  }
  .join-range-slider::-moz-range-thumb {
    width: 20px;
    height: 20px;
    border-radius: 50%;
    background: var(--join-blue-600);
    cursor: pointer;
    box-shadow: 0 2px 6px rgba(2, 132, 199, 0.4);
    border: 2px solid #ffffff;
  }
  .join-slider-ticks {
    display: flex;
    justify-content: space-between;
    font-size: 12px;
    font-weight: 600;
    color: var(--join-slate-500);
  }

  /* Payment Breakdown Lines */
  .join-breakdown-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 14px;
    font-size: 14.5px;
    color: var(--join-slate-700);
  }
  .join-breakdown-row.total {
    border-top: 1px solid var(--join-blue-200);
    padding-top: 16px;
    margin-top: 16px;
    margin-bottom: 24px;
  }
  .join-breakdown-val {
    font-weight: 700;
    color: var(--join-slate-900);
  }
  .join-breakdown-val.total-val {
    font-size: 22px;
    font-weight: 800;
    color: var(--join-slate-900);
  }

  /* --- MEMBERSHIP FAQS SECTION --- */
  .join-faq-section {
    padding: 70px 0 40px;
  }
  .join-faq-header {
    text-align: center;
    max-width: 800px;
    margin: 0 auto 40px;
  }
  .join-faq-title {
    font-size: clamp(28px, 3.8vw, 36px);
    font-weight: 800;
    color: var(--join-slate-900);
    letter-spacing: -0.5px;
    margin-bottom: 10px;
  }
  .join-faq-subtitle {
    font-size: 15.5px;
    color: var(--join-slate-500);
    margin: 0;
  }
  .join-faq-card {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 24px 28px;
    margin-bottom: 16px;
    transition: all 0.2s ease;
  }
  .join-faq-card:hover {
    background: #ffffff;
    border-color: #cbd5e1;
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
  }
  .join-faq-q {
    font-size: 16px;
    font-weight: 700;
    color: var(--join-slate-900);
    margin-bottom: 8px;
  }
  .join-faq-a {
    font-size: 14px;
    color: var(--join-slate-600);
    line-height: 1.6;
    margin: 0;
  }
  .join-faq-a a {
    color: var(--join-blue-600);
    text-decoration: underline;
  }

  /* Standard Application Toggle Tab */
  .join-toggle-bar {
    display: flex;
    justify-content: center;
    gap: 12px;
    margin-bottom: 30px;
    flex-wrap: wrap;
  }
  .join-tab-btn {
    padding: 10px 24px;
    border-radius: 50px;
    font-size: 14px;
    font-weight: 700;
    border: 1px solid #cbd5e1;
    background: #ffffff;
    color: var(--join-slate-700);
    cursor: pointer;
    transition: all 0.2s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
  }
  .join-tab-btn.active, .join-tab-btn:hover {
    background: var(--join-navy-700);
    color: #ffffff;
    border-color: var(--join-navy-700);
  }
</style>

<!-- ==========================================================
     HERO SECTION
     ========================================================== -->
<section class="site-hero join-hero">
  <div class="container site-hero__frame">
    <div class="join-hero-content site-hero__copy">
      <h1 class="join-hero-title">Join or Renew Your IASSW Membership</h1>
      <p class="join-hero-desc">
        Connect with a worldwide network of social work educators and institutions. Membership runs on a calendar year (January–December). For assistance or alternate payments, contact Secretary Dr. Janestic Twikirize at <a href="mailto:secretary25@iassw-aiets.org">secretary25@iassw-aiets.org</a>.
      </p>
    </div>
  </div>
</section>

@include('partials.breadcrumb', [
    'items' => [
        ['label' => 'Members', 'url' => url('/members')],
        ['label' => 'Join or Renew Membership'],
    ],
    'badge' => 'Membership Application',
    'badgeIcon' => '📝',
])

<!-- ==========================================================
     MAIN CONTENT WRAPPER
     ========================================================== -->
<section class="join-main-section">
  <div class="container">
    <div class="join-wrapper">

      @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show p-3 rounded-3 mb-4 d-flex align-items-center gap-2" role="alert" style="background:#ecfdf5; border:1px solid #6ee7b7; color:#065f46;">
          <svg style="width:20px;height:20px;fill:currentColor;flex-shrink:0" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
          <div>{{ session('success') }}</div>
          <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close" style="background:none; border:none; font-size:16px;">&times;</button>
        </div>
      @endif

      @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show p-3 rounded-3 mb-4 d-flex align-items-center gap-2" role="alert" style="background:#fef2f2; border:1px solid #fca5a5; color:#991b1b;">
          <svg style="width:20px;height:20px;fill:currentColor;flex-shrink:0" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
          <div>{{ session('error') }}</div>
          <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close" style="background:none; border:none; font-size:16px;">&times;</button>
        </div>
      @endif

      <!-- Navigation Tabs -->
      <div class="join-toggle-bar">
        <a href="#bulk" class="join-tab-btn active" id="tab-bulk-btn" onclick="showTab('bulk'); return false;">
          <svg style="width:16px;height:16px;fill:currentColor" viewBox="0 0 24 24"><path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/></svg>
          <span>Bulk &amp; Multi-Year Payments</span>
        </a>
        <a href="#standard" class="join-tab-btn" id="tab-standard-btn" onclick="showTab('standard'); return false;">
          <svg style="width:16px;height:16px;fill:currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
          <span>Individual / Single School Sign-up</span>
        </a>
      </div>

      <!-- ==========================================================
           TAB 1: BULK & MULTI-YEAR PAYMENTS (EXACT FIGMA MATCH)
           ========================================================== -->
      <div id="view-bulk-multiyear">
        <!-- 1. BULK MEMBERSHIP PAYMENT -->
        <div class="join-figma-card" id="bulk">
          <div class="join-card-header">
            <div class="join-card-iconbox" aria-hidden="true">
              <svg viewBox="0 0 24 24"><path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/></svg>
            </div>
            <div>
              <h2 class="join-card-title">Bulk Membership Payment</h2>
              <p class="join-card-desc">
                Designed for institutions and organisations enrolling multiple members at once. Requires payment type (new/renewal), invoice number (or "NEW"), organisation billing details, country, and a spreadsheet upload (xls / xlsx / numbers, max 20MB) listing each organisation's name, email, contact person, and address.
              </p>
            </div>
          </div>

          <!-- Submission Portal Box -->
          <div class="join-inner-box">
            <h3 class="join-inner-box-title">Bulk Payment Submission Portal</h3>

            <form action="{{ route('members.join.submit') }}" method="POST" enctype="multipart/form-data">
              @csrf
              <input type="hidden" name="submission_type" value="bulk">

              <div class="join-grid-2col join-form-group">
                <div>
                  <label class="join-form-label">Payment Type *</label>
                  <select name="payment_type" class="join-form-select" required>
                    <option value="new_bulk">New Bulk Enrolment</option>
                    <option value="renewal_bulk">Annual Renewal</option>
                  </select>
                </div>
                <div>
                  <label class="join-form-label">Membership / Invoice Number (or "NEW") *</label>
                  <input type="text" name="invoice_number" class="join-form-control" value="NEW" required>
                </div>
              </div>

              <div class="join-form-group">
                <label class="join-form-label">Organisation Billing Details *</label>
                <input type="text" name="org_billing" class="join-form-control" placeholder="Organisation Name, Tax ID/Reg Number" required>
              </div>

              <div class="join-grid-2col join-form-group">
                <div>
                  <label class="join-form-label">Country *</label>
                  <select name="country" class="join-form-select" required>
                    <option value="">--Select Country--</option>
                    @foreach($countries as $cCode => $cInfo)
                      <option value="{{ $cCode }}">{{ $cInfo['name'] }}</option>
                    @endforeach
                  </select>
                </div>
                <div>
                  <label class="join-form-label">Contact Person Email *</label>
                  <input type="email" name="contact_email" class="join-form-control" placeholder="billing@institution.edu" required>
                </div>
              </div>

              <div class="join-form-group" style="margin-bottom: 24px;">
                <label class="join-form-label">Spreadsheet Upload (.xls, .xlsx, .numbers, max 20MB) *</label>
                <div class="join-upload-dropzone" onclick="document.getElementById('spreadsheet-file').click();">
                  <input type="file" id="spreadsheet-file" name="spreadsheet" accept=".xls,.xlsx,.numbers,.csv" style="display:none;" onchange="updateFileName(this);">
                  <div class="join-upload-icon">
                    <svg viewBox="0 0 24 24"><path d="M19.35 10.04C18.67 6.59 15.64 4 12 4 9.11 4 6.6 5.64 5.35 8.04 2.34 8.36 0 10.91 0 14c0 3.31 2.69 6 6 6h13c2.76 0 5-2.24 5-5 0-2.64-2.05-4.78-4.65-4.96zM14 13v4h-4v-4H7l5-5 5 5h-3z"/></svg>
                  </div>
                  <div class="join-upload-text" id="upload-label-text">Click to upload spreadsheet or drag and drop</div>
                  <p class="join-upload-subtext" id="upload-label-sub">Must list: Name, Email, Contact Person, Address</p>
                </div>
              </div>

              <div style="text-align: right;">
                <button type="submit" class="btn-join-submit">Submit Bulk Membership Request</button>
              </div>
            </form>
          </div>
        </div>

        <!-- 2. MULTI-YEAR PAYMENTS CALCULATOR -->
        <div class="join-figma-card" id="multiyear">
          <div class="join-card-header">
            <div class="join-card-iconbox" aria-hidden="true">
              <svg viewBox="0 0 24 24"><path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7z"/></svg>
            </div>
            <div>
              <h2 class="join-card-title">Multi-Year Payments Calculator</h2>
              <p class="join-card-desc">
                Renew your membership for <strong>2 to 20 years</strong> at once across Individual, Affiliate, and School tiers. Enjoy seamless renewals with built-in coupon code support.
              </p>
            </div>
          </div>

          <!-- 2-Column Calculator Layout (Exact Side-by-Side Grid) -->
          <div class="join-grid-2col">
            <!-- Left Column: Inputs -->
            <div class="join-inner-box">
              <div class="join-form-group">
                <label class="join-form-label">Select Membership Tier *</label>
                <select id="my-tier-select" class="join-form-select" onchange="recalculateMultiYear();">
                  <option value="50" selected>Individual Membership ($50/yr - High GDP)</option>
                  <option value="35">Individual Membership ($35/yr - Middle GDP)</option>
                  <option value="20">Individual Membership ($20/yr - Low GDP)</option>
                  <option value="345">School Membership ($345/yr - High GDP)</option>
                  <option value="115">School Membership ($115/yr - Middle GDP)</option>
                  <option value="60">School Membership ($60/yr - Low GDP)</option>
                  <option value="345">Affiliate Membership ($345/yr - High GDP)</option>
                  <option value="115">Affiliate Membership ($115/yr - Middle GDP)</option>
                  <option value="60">Affiliate Membership ($60/yr - Low GDP)</option>
                  <option value="20">Student Membership ($20/yr flat rate)</option>
                </select>
              </div>

              <div class="join-form-group">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 4px;">
                  <label class="join-form-label" style="margin-bottom:0;">Renewal Duration:</label>
                  <span id="my-years-display" style="color: #0284c7; font-weight: 700; font-size: 15px;">3 Years</span>
                </div>
                <input type="range" id="my-duration-slider" class="join-range-slider" min="2" max="20" step="1" value="3" oninput="recalculateMultiYear();">
                <div class="join-slider-ticks">
                  <span>2 Years</span>
                  <span>10 Years</span>
                  <span>20 Years</span>
                </div>
              </div>

              <div>
                <label class="join-form-label">Coupon Code (Optional)</label>
                <div style="display:flex; gap:8px;">
                  <input type="text" id="my-coupon-input" class="join-form-control" placeholder="E.G. IASSW2026" style="text-transform: uppercase;">
                  <button type="button" class="btn" style="background:#0284c7; color:#fff; font-weight:700; padding:12px 24px; border-radius:8px; border:none; cursor:pointer;" onclick="applyCoupon();">Apply</button>
                </div>
                <div id="coupon-feedback" style="font-size:12.5px; margin-top:6px;"></div>
              </div>
            </div>

            <!-- Right Column: Breakdown -->
            <div class="join-inner-box" style="display:flex; flex-direction:column; justify-content:space-between;">
              <div>
                <h3 class="join-inner-box-title">Payment Breakdown</h3>

                <div class="join-breakdown-row">
                  <span>Base Annual Rate:</span>
                  <span class="join-breakdown-val" id="my-base-rate">$50.00</span>
                </div>
                <div class="join-breakdown-row">
                  <span>Selected Duration:</span>
                  <span class="join-breakdown-val" id="my-duration-text">3 Years</span>
                </div>
                <div class="join-breakdown-row">
                  <span>Discount / Coupon Applied:</span>
                  <span class="join-breakdown-val text-success" id="my-discount-text">-$0.00</span>
                </div>

                <div class="join-breakdown-row total">
                  <span style="font-size: 16px; font-weight: 700;">Total Amount Payable:</span>
                  <span class="join-breakdown-val total-val" id="my-total-text">$150.00</span>
                </div>
              </div>

              <div>
                <button type="button" class="btn-calc-checkout" onclick="proceedToMultiYearCheckout();">
                  Proceed to secure multi-year Checkout
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- ==========================================================
           TAB 2: STANDARD APPLICATION FORM (INDIVIDUAL / SCHOOL)
           ========================================================== -->
      <div id="view-standard-registration" style="display: none;">
        <div class="join-figma-card">
          <div class="join-card-header">
            <div class="join-card-iconbox" aria-hidden="true">
              <svg viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
            </div>
            <div>
              <h2 class="join-card-title">Standard Online Registration</h2>
              <p class="join-card-desc">Complete your individual, single school, or student membership application online.</p>
            </div>
          </div>

          <form action="{{ route('members.join.submit') }}" method="POST">
            @csrf
            <input type="hidden" name="submission_type" value="standard">

            <div class="join-grid-2col join-form-group">
              <div>
                <label class="join-form-label">Membership Category *</label>
                <select name="category" class="join-form-select" required>
                  <option value="school" {{ $selectedCategory === 'school' ? 'selected' : '' }}>School / Institutional Membership</option>
                  <option value="individual" {{ $selectedCategory === 'individual' ? 'selected' : '' }}>Individual Membership</option>
                  <option value="affiliate" {{ $selectedCategory === 'affiliate' ? 'selected' : '' }}>Affiliate Membership</option>
                  <option value="student" {{ $selectedCategory === 'student' ? 'selected' : '' }}>Student Membership</option>
                  <option value="life" {{ $selectedCategory === 'life' ? 'selected' : '' }}>Individual Life Membership</option>
                </select>
              </div>
              <div>
                <label class="join-form-label">Country of Residence / Institution *</label>
                <select name="country" class="join-form-select" required>
                  @foreach($countries as $cCode => $cInfo)
                    <option value="{{ $cCode }}" {{ $selectedCountry === $cCode ? 'selected' : '' }}>{{ $cInfo['name'] }} ({{ $cInfo['tier'] }})</option>
                  @endforeach
                </select>
              </div>
            </div>

            <div class="join-grid-2col join-form-group">
              <div>
                <label class="join-form-label">First Name *</label>
                <input type="text" name="first_name" class="join-form-control" value="{{ old('first_name') }}" required>
              </div>
              <div>
                <label class="join-form-label">Last Name</label>
                <input type="text" name="last_name" class="join-form-control" value="{{ old('last_name') }}">
              </div>
            </div>

            <div class="join-grid-2col join-form-group">
              <div>
                <label class="join-form-label">Email Address *</label>
                <input type="email" name="user_email" class="join-form-control" value="{{ old('user_email') }}" required>
              </div>
              <div>
                <label class="join-form-label">Phone Number</label>
                <input type="text" name="phone" class="join-form-control" value="{{ old('phone') }}">
              </div>
            </div>

            <div class="join-grid-2col join-form-group">
              <div>
                <label class="join-form-label">Institution / Organisation Name</label>
                <input type="text" name="institution_name" class="join-form-control" value="{{ old('institution_name') }}">
              </div>
              <div>
                <label class="join-form-label">Department / Faculty</label>
                <input type="text" name="department" class="join-form-control" value="{{ old('department') }}">
              </div>
            </div>

            <div class="join-form-group" style="margin-bottom: 24px;">
              <label class="join-form-label">Payment Method *</label>
              <select name="payment_method" class="join-form-select" required>
                <option value="card">Credit / Debit Card (Online Gateway)</option>
                <option value="bank_wire">Institutional Bank Wire / SWIFT Transfer</option>
                <option value="invoice">Formal University Invoice Required</option>
              </select>
            </div>

            <div style="text-align: right;">
              <button type="submit" class="btn-join-submit">Complete Online Application</button>
            </div>
          </form>
        </div>
      </div>

      <!-- ==========================================================
           SECTION 3: MEMBERSHIP FAQS (EXACT FIGMA MATCH)
           ========================================================== -->
      <section class="join-faq-section">
        <div class="join-faq-header">
          <h2 class="join-faq-title">Membership FAQs</h2>
          <p class="join-faq-subtitle">Common questions regarding invoicing, payments, and registration errors.</p>
        </div>

        <div class="join-faq-card">
          <h3 class="join-faq-q">How can I pay for a membership on IASSW?</h3>
          <p class="join-faq-a">
            Payment can be made securely using any major credit card. For alternate payment methods or wire transfers, please email <a href="mailto:communication@iassw-aiets.org">communication@iassw-aiets.org</a>.
          </p>
        </div>

        <div class="join-faq-card">
          <h3 class="join-faq-q">I received an error while signing up. What do I do?</h3>
          <p class="join-faq-a">
            Double-check that all information entered is accurate. If the error persists, please email <a href="mailto:communication@iassw-aiets.org">communication@iassw-aiets.org</a> with screenshots.
          </p>
        </div>

        <div class="join-faq-card">
          <h3 class="join-faq-q">I don't have an invoice number. What do I do?</h3>
          <p class="join-faq-a">
            If signing up for a new membership, enter "NEW" in the invoice number field. If renewing without an invoice number, email <a href="mailto:communication@iassw-aiets.org">communication@iassw-aiets.org</a>.
          </p>
        </div>
      </section>

    </div>
  </div>
</section>

<script>
  let currentDiscount = 0;

  function showTab(tabName) {
    const bulkView = document.getElementById('view-bulk-multiyear');
    const stdView = document.getElementById('view-standard-registration');
    const bulkBtn = document.getElementById('tab-bulk-btn');
    const stdBtn = document.getElementById('tab-standard-btn');

    if (tabName === 'bulk') {
      bulkView.style.display = 'block';
      stdView.style.display = 'none';
      bulkBtn.classList.add('active');
      stdBtn.classList.remove('active');
    } else {
      bulkView.style.display = 'none';
      stdView.style.display = 'block';
      stdBtn.classList.add('active');
      bulkBtn.classList.remove('active');
    }
  }

  function updateFileName(input) {
    if (input.files && input.files[0]) {
      document.getElementById('upload-label-text').innerText = 'Selected: ' + input.files[0].name;
      document.getElementById('upload-label-sub').innerText = (input.files[0].size / 1024).toFixed(1) + ' KB ready for submission';
    }
  }

  function recalculateMultiYear() {
    const tierSelect = document.getElementById('my-tier-select');
    const slider = document.getElementById('my-duration-slider');
    const yearsDisplay = document.getElementById('my-years-display');
    const baseRateEl = document.getElementById('my-base-rate');
    const durationTextEl = document.getElementById('my-duration-text');
    const discountTextEl = document.getElementById('my-discount-text');
    const totalTextEl = document.getElementById('my-total-text');

    const rate = parseFloat(tierSelect.value) || 50;
    const years = parseInt(slider.value) || 3;

    yearsDisplay.innerText = years + ' Years';
    durationTextEl.innerText = years + ' Years';
    baseRateEl.innerText = '$' + rate.toFixed(2);

    const subtotal = rate * years;
    const discountAmount = subtotal * currentDiscount;
    const total = Math.max(0, subtotal - discountAmount);

    discountTextEl.innerText = '-$' + discountAmount.toFixed(2);
    totalTextEl.innerText = '$' + total.toFixed(2);
  }

  function applyCoupon() {
    const code = document.getElementById('my-coupon-input').value.trim().toUpperCase();
    const feedback = document.getElementById('coupon-feedback');

    if (code === 'IASSW2026' || code === 'IASSW20' || code === 'REGIONAL10') {
      currentDiscount = 0.10; // 10% discount
      feedback.style.color = '#10b981';
      feedback.innerText = '✓ Coupon ' + code + ' applied successfully (10% discount)!';
    } else if (code === '') {
      currentDiscount = 0;
      feedback.innerText = '';
    } else {
      currentDiscount = 0;
      feedback.style.color = '#ef4444';
      feedback.innerText = '✕ Invalid or expired coupon code.';
    }
    recalculateMultiYear();
  }

  function proceedToMultiYearCheckout() {
    const tierSelect = document.getElementById('my-tier-select');
    const years = document.getElementById('my-duration-slider').value;
    const total = document.getElementById('my-total-text').innerText;
    const tierName = tierSelect.options[tierSelect.selectedIndex].text;

    IasswDialogs.notify('Proceeding to checkout:\n• Tier: ' + tierName + '\n• Duration: ' + years + ' Years\n• Total: ' + total + '\n\nRedirecting to secure gateway...');
  }

  // Initialize on load
  document.addEventListener('DOMContentLoaded', function() {
    recalculateMultiYear();
  });
</script>
@endsection
