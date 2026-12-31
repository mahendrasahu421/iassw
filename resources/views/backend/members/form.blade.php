@extends('backend.layouts.master')
@section('title', ($isEdit ? 'Edit Member #' . $member->arm_member_id : 'Add New Member') . ' – Members Directory')

@section('content')
<!-- Page Header -->
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
  <div>
    <nav aria-label="breadcrumb" class="mb-1">
      <ol class="breadcrumb mb-0 small">
        <li class="breadcrumb-item"><a href="{{ url('/admin') }}" class="text-decoration-none text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.members.index') }}" class="text-decoration-none text-muted">Members &amp; Community</a></li>
        <li class="breadcrumb-item active text-primary fw-semibold" aria-current="page">{{ $isEdit ? 'Edit Member #' . $member->arm_member_id : 'Add New Member' }}</li>
      </ol>
    </nav>
    <h3 class="mb-0 fw-bold d-flex align-items-center gap-2">
      <span>{{ $isEdit ? '✏️' : '➕' }}</span>
      <span>{{ $isEdit ? 'Edit Member Details' : 'Add New Member' }}</span>
    </h3>
    <p class="text-muted small mb-0 mt-1">
      {{ $isEdit ? 'Update member contact profile, change standing, and assign institutional or individual subscription tiers.' : 'Register a new institutional school, scholar, or practitioner profile in the global directory.' }}
    </p>
  </div>

  <div class="d-flex align-items-center gap-2">
    <a href="{{ route('admin.members.index') }}" class="btn btn-outline-secondary d-inline-flex align-items-center gap-1">
      <span>←</span>
      <span>Back to Directory</span>
    </a>
  </div>
</div>

<!-- Server-Side Errors Display -->
@if($errors->any())
  <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm py-3 px-4 mb-4" role="alert" style="background-color: #fef2f2; color: #991b1b; border-left: 4px solid #ef4444 !important; border-radius: 10px;">
    <div class="d-flex align-items-center gap-2 fw-bold mb-1">
      <i class="fa fa-triangle-exclamation text-danger"></i>
      <span>Please fix the following validation errors:</span>
    </div>
    <ul class="mb-0 small ps-4">
      @foreach($errors->all() as $err)
        <li>{{ $err }}</li>
      @endforeach
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

<!-- Client-Side Summary Alert (shown on submit if invalid) -->
<div id="clientErrorBanner" class="alert alert-danger border-0 shadow-sm py-3 px-4 mb-4 d-none" role="alert" style="background-color: #fef2f2; color: #991b1b; border-left: 4px solid #ef4444 !important; border-radius: 10px;">
  <div class="d-flex align-items-center gap-2 fw-bold mb-1">
    <i class="fa fa-circle-exclamation text-danger"></i>
    <span>Please correct the highlighted fields below before submitting:</span>
  </div>
  <ul id="clientErrorList" class="mb-0 small ps-4"></ul>
</div>

<!-- Main Member Form -->
<form method="POST"
      id="memberForm"
      novalidate
      action="{{ $isEdit ? route('admin.members.update', $member->arm_member_id) : route('admin.members.store') }}">
  @csrf
  @if($isEdit)
    @method('PUT')
  @endif

  <div class="row g-4">
    <!-- LEFT COLUMN: Profile Details (7 cols) -->
    <div class="col-lg-7">
      <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
          <span class="fw-bold text-dark">Member Profile &amp; Account Details</span>
          @if($isEdit)
            <span class="badge bg-light text-muted border font-monospace">Member #{{ $member->arm_member_id }}</span>
          @else
            <span class="small text-muted"><span class="text-danger">*</span> Required fields</span>
          @endif
        </div>
        <div class="card-body p-4 row g-3">
          <!-- Display Name -->
          <div class="col-12">
            <label class="form-label fw-bold text-dark" for="displayName">
              Full Name / Institution Name <span class="text-danger">*</span>
            </label>
            <input type="text"
                   name="display_name"
                   id="displayName"
                   class="form-control form-control-lg @error('display_name') is-invalid @enderror"
                   placeholder="e.g. Prof. Maria Santos or University of Cape Town"
                   value="{{ old('display_name', $member->arm_display_name) }}"
                   required
                   minlength="2"
                   maxlength="250"
                   style="border-radius: 8px; font-weight: 600; font-size: 1.05rem;">
            <div class="invalid-feedback" id="err_displayName">
              @error('display_name') {{ $message }} @else Full Name / Institution Name is required (minimum 2 characters). @enderror
            </div>
          </div>

          <!-- User Login / Username -->
          <div class="col-md-6">
            <label class="form-label fw-semibold text-dark small" for="userLogin">
              Username / Login ID <span class="text-danger">*</span>
            </label>
            <input type="text"
                   name="user_login"
                   id="userLogin"
                   class="form-control @error('user_login') is-invalid @enderror {{ $isEdit ? 'bg-light' : '' }}"
                   placeholder="e.g. msantos"
                   value="{{ old('user_login', $member->arm_user_login) }}"
                   {{ $isEdit ? 'readonly' : 'required' }}
                   minlength="3"
                   maxlength="100"
                   autocomplete="username"
                   style="border-radius: 8px;">
            <div class="invalid-feedback" id="err_userLogin">
              @error('user_login') {{ $message }} @else Username must be at least 3 characters (letters, numbers, ., _, -, @; no spaces). @enderror
            </div>
            @if(!$isEdit)
              <div class="form-text small text-muted">Letters, numbers, <code>.</code>, <code>_</code>, <code>-</code>, <code>@</code> only (no spaces).</div>
            @endif
          </div>

          <!-- Email Address -->
          <div class="col-md-6">
            <label class="form-label fw-semibold text-dark small" for="userEmail">
              Email Address <span class="text-danger">*</span>
            </label>
            <input type="email"
                   name="user_email"
                   id="userEmail"
                   class="form-control @error('user_email') is-invalid @enderror"
                   placeholder="name@university.edu"
                   value="{{ old('user_email', $member->arm_user_email) }}"
                   required
                   maxlength="150"
                   autocomplete="email"
                   style="border-radius: 8px;">
            <div class="invalid-feedback" id="err_userEmail">
              @error('user_email') {{ $message }} @else Please enter a valid email address (e.g. name@university.edu). @enderror
            </div>
          </div>

          @if(!$isEdit)
            <!-- Password (only for new members) -->
            <div class="col-12">
              <label class="form-label fw-semibold text-dark small" for="userPassword">
                Initial Password <span class="text-muted fw-normal">(Optional)</span>
              </label>
              <div class="input-group">
                <input type="password"
                       name="password"
                       id="userPassword"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="Leave blank to default to 'password123' (min 8 characters if custom)"
                       minlength="8"
                       maxlength="100"
                       autocomplete="new-password"
                       style="border-radius: 8px 0 0 8px;">
                <button type="button" class="btn btn-outline-secondary" id="togglePwdBtn" title="Show/Hide Password" style="border-radius: 0 8px 8px 0;">
                  <i class="fa fa-eye"></i>
                </button>
                <div class="invalid-feedback" id="err_userPassword">
                  @error('password') {{ $message }} @else Password must be at least 8 characters (or leave blank for default). @enderror
                </div>
              </div>
              <div class="form-text small text-muted">If entered, password must be at least 8 characters long.</div>
            </div>
          @endif

          <!-- Status Selection -->
          <div class="col-md-6">
            <label class="form-label fw-semibold text-dark small" for="memberStatus">
              Account Standing <span class="text-danger">*</span>
            </label>
            <select name="status" id="memberStatus" class="form-select @error('status') is-invalid @enderror" required style="border-radius: 8px;">
              <option value="1" @selected(old('status', $member->arm_primary_status) == 1)>Active</option>
              <option value="2" @selected(old('status', $member->arm_primary_status) == 2)>Inactive</option>
              <option value="4" @selected(old('status', $member->arm_primary_status) == 4)>Suspended</option>
            </select>
            <div class="invalid-feedback" id="err_memberStatus">
              @error('status') {{ $message }} @else Please select an account standing. @enderror
            </div>
          </div>

          <!-- Registration Date info -->
          @if($isEdit)
            <div class="col-md-6">
              <label class="form-label fw-semibold text-secondary small">Registration Date</label>
              <input type="text" class="form-control bg-light" value="{{ $member->formatted_date }}" readonly style="border-radius: 8px;">
            </div>
          @endif

          <div class="col-12"><hr class="my-1"></div>

          <!-- Paid Membership & Expiry Tracking -->
          <div class="col-md-4">
            <label class="form-label fw-semibold text-dark small" for="memberStartDate">Membership Taken Date</label>
            <input type="date"
                   name="membership_started_at"
                   id="memberStartDate"
                   class="form-control @error('membership_started_at') is-invalid @enderror"
                   value="{{ old('membership_started_at', $member->membership_started_at ? $member->membership_started_at->format('Y-m-d') : '') }}"
                   style="border-radius: 8px;">
            <div class="invalid-feedback" id="err_memberStartDate">
              @error('membership_started_at') {{ $message }} @else Please enter a valid start date. @enderror
            </div>
          </div>

          <div class="col-md-4">
            <label class="form-label fw-semibold text-dark small" for="memberExpiryDate">Membership Expiry Date</label>
            <input type="date"
                   name="membership_expires_at"
                   id="memberExpiryDate"
                   class="form-control @error('membership_expires_at') is-invalid @enderror"
                   value="{{ old('membership_expires_at', $member->membership_expires_at ? $member->membership_expires_at->format('Y-m-d') : '') }}"
                   style="border-radius: 8px;">
            <div class="invalid-feedback" id="err_memberExpiryDate">
              @error('membership_expires_at') {{ $message }} @else Expiry date cannot be earlier than Membership Taken Date. @enderror
            </div>
          </div>

          <div class="col-md-4">
            <label class="form-label fw-semibold text-dark small" for="memberPaidAmount">Last Paid Amount (USD)</label>
            <input type="number"
                   step="0.01"
                   min="0"
                   max="999999.99"
                   name="last_paid_amount"
                   id="memberPaidAmount"
                   class="form-control @error('last_paid_amount') is-invalid @enderror"
                   placeholder="e.g. 60.00"
                   value="{{ old('last_paid_amount', $member->last_paid_amount) }}"
                   style="border-radius: 8px;">
            <div class="invalid-feedback" id="err_memberPaidAmount">
              @error('last_paid_amount') {{ $message }} @else Amount must be 0 or greater (max 999,999.99). @enderror
            </div>
          </div>

          <div class="col-12 d-flex flex-wrap gap-4 pt-1">
            <div class="form-check">
              <input type="hidden" name="is_paid" value="0">
              <input class="form-check-input" type="checkbox" name="is_paid" value="1" id="memberIsPaid" @checked(old('is_paid', $member->is_paid))>
              <label class="form-check-label small fw-semibold text-dark" for="memberIsPaid">Paid Member</label>
            </div>
            <div class="form-check">
              <input type="hidden" name="is_lifetime" value="0">
              <input class="form-check-input" type="checkbox" name="is_lifetime" value="1" id="memberIsLifetime" @checked(old('is_lifetime', $member->is_lifetime))>
              <label class="form-check-label small fw-semibold text-primary" for="memberIsLifetime">Lifetime (Never Expires)</label>
            </div>
          </div>

          <div class="col-12"><hr class="my-1"></div>

          <!-- Country, State & City Cascading Dropdowns -->
          <div class="col-md-4">
            <label class="form-label fw-semibold text-dark small" for="memberCountrySelect">
              Country @if(!$isEdit)<span class="text-danger">*</span>@endif
            </label>
            <select name="country_id"
                    id="memberCountrySelect"
                    class="form-select @error('country_id') is-invalid @enderror"
                    {{ !$isEdit ? 'required' : '' }}
                    style="border-radius: 8px;">
              <option value="">-- Select Country --</option>
              @foreach($countries ?? [] as $c)
                <option value="{{ $c->id }}" @selected(old('country_id', $member->country_id) == $c->id)>
                  {{ $c->name }} ({{ $c->iso2 }})
                </option>
              @endforeach
            </select>
            <div class="invalid-feedback" id="err_memberCountrySelect">
              @error('country_id') {{ $message }} @else Please select a Country. @enderror
            </div>
          </div>

          <div class="col-md-4">
            <label class="form-label fw-semibold text-dark small" for="memberStateSelect">State / Province</label>
            <select name="state_id"
                    id="memberStateSelect"
                    class="form-select @error('state_id') is-invalid @enderror"
                    style="border-radius: 8px;">
              <option value="">-- Select State --</option>
              @foreach($states ?? [] as $st)
                <option value="{{ $st->id }}" @selected(old('state_id', $member->state_id) == $st->id)>
                  {{ $st->name }}{{ $st->state_code ? ' (' . $st->state_code . ')' : '' }}
                </option>
              @endforeach
            </select>
            <div class="invalid-feedback" id="err_memberStateSelect">
              @error('state_id') {{ $message }} @else Invalid state selection. @enderror
            </div>
          </div>

          <div class="col-md-4">
            <label class="form-label fw-semibold text-dark small" for="memberCitySelect">City</label>
            <select name="city_id"
                    id="memberCitySelect"
                    class="form-select @error('city_id') is-invalid @enderror"
                    style="border-radius: 8px;">
              <option value="">-- Select City --</option>
              @foreach($cities ?? [] as $ct)
                <option value="{{ $ct->id }}" @selected(old('city_id', $member->city_id) == $ct->id)>
                  {{ $ct->name }}
                </option>
              @endforeach
            </select>
            <div class="invalid-feedback" id="err_memberCitySelect">
              @error('city_id') {{ $message }} @else Invalid city selection. @enderror
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- RIGHT COLUMN: Subscription Plans & Actions (5 cols) -->
    <div class="col-lg-5">
      <!-- Subscription Plans Card -->
      <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
          <span class="fw-bold text-dark">📋 Assigned Subscription Plans</span>
          <span class="badge bg-light text-muted border">{{ count($plans) }} tiers</span>
        </div>
        <div class="card-body p-4">
          <div class="text-muted small mb-2">
            Select one or more membership plans assigned to this account:
          </div>

          @php
            $groupedPlans = $plans->groupBy(fn($p) => $p->membershipPlan?->name ?: 'Other Plans');
          @endphp

          <div id="plansContainer"
               style="max-height: 380px; overflow-y: auto; border-radius: 8px;"
               class="p-2 {{ $errors->has('plans') || $errors->has('plans.*') ? 'border border-danger bg-danger-subtle bg-opacity-10' : 'border border-light-subtle' }}">
            @foreach($groupedPlans as $group => $items)
              <div class="mb-3">
                <div class="fw-bold text-primary small text-uppercase mb-2 border-bottom pb-1" style="font-size: 11px; letter-spacing: 0.5px;">
                  {{ $group }}
                </div>
                @foreach($items as $p)
                  @php
                    $isChecked = in_array($p->arm_subscription_plan_id, old('plans', $selectedPlanIds));
                    $isLifePlan = in_array((int) $p->arm_subscription_plan_id, [5, 6, 7], true);
                  @endphp
                  <div class="form-check mb-2">
                    <input class="form-check-input js-plan-chk"
                           type="checkbox"
                           name="plans[]"
                           value="{{ $p->arm_subscription_plan_id }}"
                           data-life="{{ $isLifePlan ? '1' : '0' }}"
                           id="plan_{{ $p->arm_subscription_plan_id }}"
                           @checked($isChecked)>
                    <label class="form-check-label small d-flex justify-content-between align-items-center" for="plan_{{ $p->arm_subscription_plan_id }}">
                      <span class="{{ $isChecked ? 'fw-bold text-dark' : 'text-secondary' }}">
                        {{ $p->arm_subscription_plan_name }}
                      </span>
                      <span class="badge bg-light text-dark border font-monospace ms-2" style="font-size: 11px;">
                        ${{ number_format($p->arm_subscription_plan_amount) }} USD
                      </span>
                    </label>
                  </div>
                @endforeach
              </div>
            @endforeach
          </div>

          <div id="err_plans" class="text-danger small mt-2 {{ $errors->has('plans') || $errors->has('plans.*') ? '' : 'd-none' }}">
            <i class="fa fa-circle-exclamation me-1"></i>
            <span>{{ $errors->first('plans') ?: $errors->first('plans.*') ?: 'Please select at least one Subscription Plan when marking a member as Paid.' }}</span>
          </div>

          <div class="d-grid gap-2 pt-3 border-top mt-3">
            <button type="submit" class="btn btn-primary btn-lg fw-bold shadow-sm" style="border-radius: 8px;">
              {{ $isEdit ? '💾 Update Member' : '➕ Create Member Profile' }}
            </button>
            <a href="{{ route('admin.members.index') }}" class="btn btn-light border text-muted">
              Cancel &amp; Go Back
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</form>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const isEdit = {{ $isEdit ? 'true' : 'false' }};
  const form = document.getElementById('memberForm');
  const displayName = document.getElementById('displayName');
  const userLogin = document.getElementById('userLogin');
  const userEmail = document.getElementById('userEmail');
  const userPassword = document.getElementById('userPassword');
  const togglePwdBtn = document.getElementById('togglePwdBtn');
  const startDate = document.getElementById('memberStartDate');
  const expiryDate = document.getElementById('memberExpiryDate');
  const paidAmount = document.getElementById('memberPaidAmount');
  const isPaidChk = document.getElementById('memberIsPaid');
  const isLifetimeChk = document.getElementById('memberIsLifetime');
  const cSel = document.getElementById('memberCountrySelect');
  const sSel = document.getElementById('memberStateSelect');
  const ctSel = document.getElementById('memberCitySelect');
  const plansContainer = document.getElementById('plansContainer');
  const errPlans = document.getElementById('err_plans');
  const planChks = Array.from(document.querySelectorAll('.js-plan-chk'));
  const clientErrorBanner = document.getElementById('clientErrorBanner');
  const clientErrorList = document.getElementById('clientErrorList');

  // Password eye toggle
  if (togglePwdBtn && userPassword) {
    togglePwdBtn.addEventListener('click', function () {
      const showing = userPassword.type === 'text';
      userPassword.type = showing ? 'password' : 'text';
      this.innerHTML = showing ? '<i class="fa fa-eye"></i>' : '<i class="fa fa-eye-slash"></i>';
    });
  }

  // Helper to set valid/invalid state
  function setFieldError(el, errElId, msg) {
    if (!el) return;
    const errEl = document.getElementById(errElId);
    if (msg) {
      el.classList.add('is-invalid');
      el.classList.remove('is-valid');
      if (errEl) errEl.textContent = msg;
    } else {
      el.classList.remove('is-invalid');
      if (el.value && el.value.trim() !== '') {
        el.classList.add('is-valid');
      } else {
        el.classList.remove('is-valid');
      }
    }
  }

  function validateDisplayName() {
    const val = (displayName.value || '').trim();
    if (!val) return setFieldError(displayName, 'err_displayName', 'Full Name / Institution Name is required.'), 'Full Name / Institution Name is required.';
    if (val.length < 2) return setFieldError(displayName, 'err_displayName', 'Full Name must be at least 2 characters.'), 'Full Name must be at least 2 characters.';
    if (val.length > 250) return setFieldError(displayName, 'err_displayName', 'Full Name cannot exceed 250 characters.'), 'Full Name cannot exceed 250 characters.';
    setFieldError(displayName, 'err_displayName', '');
    return '';
  }

  function validateUserLogin() {
    if (isEdit || !userLogin) return '';
    const val = (userLogin.value || '').trim();
    if (!val) return setFieldError(userLogin, 'err_userLogin', 'Username / Login ID is required.'), 'Username / Login ID is required.';
    if (val.length < 3) return setFieldError(userLogin, 'err_userLogin', 'Username must be at least 3 characters.'), 'Username must be at least 3 characters.';
    if (!/^[a-zA-Z0-9._@-]+$/.test(val)) return setFieldError(userLogin, 'err_userLogin', 'Username can only contain letters, numbers, ., _, -, @ with no spaces.'), 'Username contains invalid characters or spaces.';
    setFieldError(userLogin, 'err_userLogin', '');
    return '';
  }

  function validateEmail() {
    const val = (userEmail.value || '').trim();
    if (!val) return setFieldError(userEmail, 'err_userEmail', 'Email Address is required.'), 'Email Address is required.';
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(val)) return setFieldError(userEmail, 'err_userEmail', 'Please enter a valid email address (e.g. name@university.edu).'), 'Please enter a valid Email Address.';
    setFieldError(userEmail, 'err_userEmail', '');
    return '';
  }

  function validatePassword() {
    if (isEdit || !userPassword) return '';
    const val = userPassword.value || '';
    if (val.length > 0 && val.length < 8) {
      setFieldError(userPassword, 'err_userPassword', 'Initial Password must be at least 8 characters (or leave blank for default).');
      return 'Initial Password must be at least 8 characters.';
    }
    setFieldError(userPassword, 'err_userPassword', '');
    return '';
  }

  function validateCountry() {
    if (isEdit || !cSel) return '';
    if (!cSel.value) {
      setFieldError(cSel, 'err_memberCountrySelect', 'Please select a Country.');
      return 'Please select a Country.';
    }
    setFieldError(cSel, 'err_memberCountrySelect', '');
    return '';
  }

  function validateDates() {
    if (!startDate || !expiryDate) return '';
    if (startDate.value) {
      expiryDate.min = startDate.value;
    } else {
      expiryDate.removeAttribute('min');
    }
    if (isLifetimeChk && isLifetimeChk.checked) {
      setFieldError(expiryDate, 'err_memberExpiryDate', '');
      return '';
    }
    if (startDate.value && expiryDate.value && expiryDate.value < startDate.value) {
      const msg = 'Membership Expiry Date cannot be earlier than the Membership Taken Date.';
      setFieldError(expiryDate, 'err_memberExpiryDate', msg);
      return msg;
    }
    setFieldError(expiryDate, 'err_memberExpiryDate', '');
    return '';
  }

  function validateAmount() {
    if (!paidAmount) return '';
    const raw = (paidAmount.value || '').trim();
    if (raw === '') {
      setFieldError(paidAmount, 'err_memberPaidAmount', '');
      return '';
    }
    const num = Number(raw);
    if (Number.isNaN(num) || num < 0) {
      const msg = 'Last Paid Amount must be 0 or greater.';
      setFieldError(paidAmount, 'err_memberPaidAmount', msg);
      return msg;
    }
    if (num > 999999.99) {
      const msg = 'Last Paid Amount cannot exceed 999,999.99.';
      setFieldError(paidAmount, 'err_memberPaidAmount', msg);
      return msg;
    }
    setFieldError(paidAmount, 'err_memberPaidAmount', '');
    return '';
  }

  function validatePlans() {
    if (isEdit) return '';
    const checkedCount = planChks.filter(c => c.checked).length;
    if (isPaidChk && isPaidChk.checked && checkedCount === 0) {
      plansContainer.classList.add('border-danger');
      errPlans.classList.remove('d-none');
      return 'Please select at least one Subscription Plan when marking a member as Paid.';
    }
    plansContainer.classList.remove('border-danger');
    errPlans.classList.add('d-none');
    return '';
  }

  // Sync Lifetime & Expiry Date state
  function syncLifetimeState() {
    if (!isLifetimeChk || !expiryDate) return;
    if (isLifetimeChk.checked) {
      if (isPaidChk) isPaidChk.checked = true;
      expiryDate.value = '';
      expiryDate.disabled = true;
      expiryDate.classList.add('bg-light');
      setFieldError(expiryDate, 'err_memberExpiryDate', '');
    } else {
      expiryDate.disabled = false;
      expiryDate.classList.remove('bg-light');
    }
  }
  if (isLifetimeChk) {
    isLifetimeChk.addEventListener('change', function () {
      syncLifetimeState();
      validatePlans();
    });
    syncLifetimeState();
  }

  // Sync Paid / Lifetime when selecting subscription plans
  planChks.forEach(function (chk) {
    chk.addEventListener('change', function () {
      const anyChecked = planChks.some(c => c.checked);
      const anyLife = planChks.some(c => c.checked && c.dataset.life === '1');
      if (anyChecked && isPaidChk) isPaidChk.checked = true;
      if (anyLife && isLifetimeChk) {
        isLifetimeChk.checked = true;
        syncLifetimeState();
      }
      validatePlans();
    });
  });

  if (isPaidChk) {
    isPaidChk.addEventListener('change', validatePlans);
  }

  // Real-time field listeners
  displayName.addEventListener('blur', validateDisplayName);
  displayName.addEventListener('input', function () { if (this.classList.contains('is-invalid')) validateDisplayName(); });
  if (userLogin && !isEdit) {
    userLogin.addEventListener('blur', validateUserLogin);
    userLogin.addEventListener('input', validateUserLogin);
  }
  userEmail.addEventListener('blur', validateEmail);
  userEmail.addEventListener('input', function () { if (this.classList.contains('is-invalid')) validateEmail(); });
  if (userPassword) {
    userPassword.addEventListener('blur', validatePassword);
    userPassword.addEventListener('input', validatePassword);
  }
  if (cSel) cSel.addEventListener('change', validateCountry);
  if (startDate) startDate.addEventListener('change', validateDates);
  if (expiryDate) expiryDate.addEventListener('change', validateDates);
  if (paidAmount) {
    paidAmount.addEventListener('blur', validateAmount);
    paidAmount.addEventListener('input', validateAmount);
  }

  // Submit validation
  form.addEventListener('submit', function (e) {
    const errors = [
      validateDisplayName(),
      validateUserLogin(),
      validateEmail(),
      validatePassword(),
      validateDates(),
      validateAmount(),
      validateCountry(),
      validatePlans(),
    ].filter(Boolean);

    if (errors.length > 0) {
      e.preventDefault();
      clientErrorList.innerHTML = errors.map(msg => `<li>${msg}</li>`).join('');
      clientErrorBanner.classList.remove('d-none');
      const firstInvalid = form.querySelector('.is-invalid, #plansContainer.border-danger');
      if (firstInvalid) {
        firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
        if (typeof firstInvalid.focus === 'function') firstInvalid.focus();
      } else {
        clientErrorBanner.scrollIntoView({ behavior: 'smooth', block: 'center' });
      }
    } else {
      clientErrorBanner.classList.add('d-none');
    }
  });

  // Country -> State -> City Cascading Dropdowns
  if (cSel && sSel && ctSel) {
    cSel.addEventListener('change', function () {
      const cid = this.value;
      sSel.innerHTML = '<option value="">Loading states...</option>';
      ctSel.innerHTML = '<option value="">-- Select City --</option>';
      if (!cid) {
        sSel.innerHTML = '<option value="">-- Select State --</option>';
        return;
      }
      fetch(`{{ route('api.locations.states') }}?country_id=${encodeURIComponent(cid)}`)
        .then(r => r.json())
        .then(data => {
          sSel.innerHTML = '<option value="">-- Select State --</option>';
          (data.states || []).forEach(st => {
            const opt = document.createElement('option');
            opt.value = st.id;
            opt.textContent = st.name + (st.state_code ? ` (${st.state_code})` : '');
            sSel.appendChild(opt);
          });
        });
    });

    sSel.addEventListener('change', function () {
      const sid = this.value;
      ctSel.innerHTML = '<option value="">Loading cities...</option>';
      if (!sid) {
        ctSel.innerHTML = '<option value="">-- Select City --</option>';
        return;
      }
      fetch(`{{ route('api.locations.cities') }}?state_id=${encodeURIComponent(sid)}`)
        .then(r => r.json())
        .then(data => {
          ctSel.innerHTML = '<option value="">-- Select City --</option>';
          (data.cities || []).forEach(ct => {
            const opt = document.createElement('option');
            opt.value = ct.id;
            opt.textContent = ct.name;
            ctSel.appendChild(opt);
          });
        });
    });
  }
});
</script>
@endpush
@endsection
