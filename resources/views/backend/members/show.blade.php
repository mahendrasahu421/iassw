@extends('backend.layouts.master')
@section('title', ($member->arm_display_name ?: $member->arm_user_login) . ' — Member Details')

@section('content')
@php
  $displayName = $member->arm_display_name ?: $member->arm_user_login;
  $initials = strtoupper(substr(preg_replace('/^(dr\.|prof\.|mr\.|ms\.|mrs\.)\s+/i', '', trim($displayName)), 0, 2) ?: 'M');
  $startDt = $member->is_paid ? ($member->membership_started_at ?? $member->last_payment_at ?? $member->arm_user_registered) : null;
  $effPlanIds = $member->effective_plan_ids;
  $daysLeft = $member->days_until_expiry;
@endphp

<!-- Header & Actions -->
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
  <div>
    <nav aria-label="breadcrumb" class="mb-1">
      <ol class="breadcrumb mb-0 small">
        <li class="breadcrumb-item"><a href="{{ url('/admin') }}" class="text-decoration-none text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.members.index') }}" class="text-decoration-none text-muted">Members &amp; Community</a></li>
        <li class="breadcrumb-item active text-primary fw-semibold" aria-current="page">Member #{{ $member->arm_member_id }}</li>
      </ol>
    </nav>
    <div class="d-flex flex-wrap align-items-center gap-2">
      <h3 class="mb-0 fw-bold text-dark">{{ $displayName }}</h3>
      <span class="badge bg-light text-secondary border font-monospace fs-6">#{{ $member->arm_member_id }}</span>
      <span class="badge {{ $member->status_badge_class }} border px-3 py-2" style="font-size: 0.85rem;">
        {{ $member->status_label }}
      </span>
    </div>
  </div>

  <div class="d-flex flex-wrap align-items-center gap-2">
    @if($member->is_paid)
      <a href="{{ route('admin.members.certificate', ['id' => $member->arm_member_id, 'doc' => 'letter']) }}" target="_blank" class="btn btn-outline-primary fw-semibold shadow-sm">
        <i class="fa fa-envelope-open-text me-1"></i> Joining Letter
      </a>
      <a href="{{ route('admin.members.certificate', ['id' => $member->arm_member_id, 'doc' => 'cert']) }}" target="_blank" class="btn btn-outline-success fw-semibold shadow-sm">
        <i class="fa fa-certificate me-1"></i> Membership Certificate
      </a>
    @endif
    <a href="{{ route('admin.members.invoice-pdf', $member->arm_member_id) }}" target="_blank" class="btn btn-outline-danger fw-semibold shadow-sm">
      <i class="fa fa-file-pdf me-1"></i> Invoice PDF
    </a>
    @if(auth()->user()?->canEdit('members'))
      <a href="{{ route('admin.members.edit', $member->arm_member_id) }}" class="btn btn-primary fw-semibold shadow-sm">
        <i class="fa fa-pen-to-square me-1"></i> Edit Member
      </a>
    @endif
    <a href="{{ route('admin.members.index') }}" class="btn btn-light border fw-semibold">
      <i class="fa fa-arrow-left me-1"></i> Back to Directory
    </a>
  </div>
</div>

<!-- Top KPI Summary Strip -->
<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3">
    <div class="info-box mb-0">
      <span class="info-box-icon {{ $member->is_paid ? 'bg-success' : 'bg-secondary' }} elevation-1"><i class="fas fa-id-card"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Membership Type</span>
        <span class="info-box-number" style="font-size: 1.05rem;">
          {{ $member->is_paid ? ($member->is_lifetime ? 'Lifetime Paid' : 'Paid Member') : 'Free Subscriber' }}
        </span>
      </div>
    </div>
  </div>

  <div class="col-6 col-lg-3">
    <div class="info-box mb-0">
      <span class="info-box-icon bg-info elevation-1"><i class="fas fa-calendar-check"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Membership Taken</span>
        <span class="info-box-number" style="font-size: 1.05rem;">
          {{ $startDt ? $startDt->format('d/m/y') : '—' }}
        </span>
      </div>
    </div>
  </div>

  <div class="col-6 col-lg-3">
    <div class="info-box mb-0">
      @php
        $expIconBg = !$member->is_paid ? 'bg-secondary' : ($member->is_lifetime ? 'bg-primary' : ($member->membership_state === 'expired' ? 'bg-danger' : ($member->membership_state === 'expiring_soon' ? 'bg-warning' : 'bg-success')));
      @endphp
      <span class="info-box-icon {{ $expIconBg }} elevation-1"><i class="fas fa-hourglass-end"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Membership Expiry</span>
        <span class="info-box-number" style="font-size: 1.05rem;">
          @if(!$member->is_paid)
            —
          @elseif($member->is_lifetime)
            Lifetime
          @elseif($member->membership_expires_at)
            {{ $member->membership_expires_at->format('d/m/y') }}
          @else
            —
          @endif
        </span>
      </div>
    </div>
  </div>

  <div class="col-6 col-lg-3">
    <div class="info-box mb-0">
      <span class="info-box-icon bg-purple elevation-1"><i class="fas fa-dollar-sign"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Total Paid ({{ $successfulPaymentsCount }} {{ \Illuminate\Support\Str::plural('payment', $successfulPaymentsCount) }})</span>
        <span class="info-box-number" style="font-size: 1.05rem;">
          ${{ number_format($totalSpent, 2) }} <small class="text-muted fw-normal">USD</small>
        </span>
      </div>
    </div>
  </div>
</div>

<div class="row g-4">
  <!-- LEFT COLUMN: Complete Member Profile, Location & Current Plan -->
  <div class="col-lg-4">
    <!-- Profile Details Card -->
    <div class="card border-0 shadow-sm rounded-3 mb-4">
      <div class="card-header bg-white py-3">
        <h5 class="card-title fw-bold mb-0"><i class="fa fa-user text-primary me-2"></i>Member Profile</h5>
      </div>
      <div class="card-body p-4">
        <div class="d-flex align-items-center gap-3 mb-3">
          <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold fs-5" style="width: 52px; height: 52px; flex-shrink: 0;">
            {{ $initials }}
          </div>
          <div class="min-w-0">
            <h5 class="fw-bold mb-0 text-dark text-truncate">{{ $displayName }}</h5>
            <a href="mailto:{{ $member->arm_user_email }}" class="text-decoration-none small text-muted font-monospace text-break">
              {{ $member->arm_user_email ?: 'No email' }}
            </a>
          </div>
        </div>

        <ul class="list-group list-group-flush small">
          <li class="list-group-item px-0 d-flex justify-content-between">
            <span class="text-muted">Member ID</span>
            <span class="fw-bold font-monospace text-dark">#{{ $member->arm_member_id }}</span>
          </li>
          @php $officialMemNo = $member->membership_number ?: ($linkedMembership->membership_number ?? null); @endphp
          @if($officialMemNo)
          <li class="list-group-item px-0 d-flex justify-content-between">
            <span class="text-muted">Membership No.</span>
            <span class="fw-bold font-monospace text-success">{{ $officialMemNo }}</span>
          </li>
          @endif
          @if(!empty($member->institution_name) || !empty($linkedMembership?->institution_name))
          <li class="list-group-item px-0 d-flex justify-content-between gap-2">
            <span class="text-muted">Institution</span>
            <span class="fw-semibold text-dark text-end">{{ $member->institution_name ?: $linkedMembership->institution_name }}</span>
          </li>
          @endif
          <li class="list-group-item px-0 d-flex justify-content-between">
            <span class="text-muted">User ID (WP/ARM)</span>
            <span class="fw-semibold font-monospace text-dark">#{{ $member->arm_user_id }}</span>
          </li>
          <li class="list-group-item px-0 d-flex justify-content-between">
            <span class="text-muted">Username / Login</span>
            <code class="text-dark">{{ $member->arm_user_login }}</code>
          </li>
          <li class="list-group-item px-0 d-flex justify-content-between">
            <span class="text-muted">Account Standing</span>
            <span class="fw-semibold text-dark">
              @switch((int) $member->arm_primary_status)
                @case(1) Active @break
                @case(2) Inactive @break
                @case(4) Suspended @break
                @default Active
              @endswitch
            </span>
          </li>
          <li class="list-group-item px-0 d-flex justify-content-between">
            <span class="text-muted">Account Registered</span>
            <span class="fw-semibold text-dark">{{ $member->formatted_date }}</span>
          </li>
          @if(!empty($member->arm_user_url))
          <li class="list-group-item px-0 d-flex justify-content-between gap-2">
            <span class="text-muted">Website</span>
            <a href="{{ $member->arm_user_url }}" target="_blank" rel="noopener" class="text-truncate" style="max-width: 190px;">{{ $member->arm_user_url }}</a>
          </li>
          @endif
        </ul>
      </div>
    </div>

    <!-- Location Card -->
    <div class="card border-0 shadow-sm rounded-3 mb-4">
      <div class="card-header bg-white py-3">
        <h5 class="card-title fw-bold mb-0"><i class="fa fa-globe text-info me-2"></i>Location</h5>
      </div>
      <div class="card-body p-4">
        @if($member->country)
          <div class="d-flex align-items-center gap-3 mb-3">
            @if(!empty($member->country->flag_url))
              <img src="{{ $member->country->flag_url }}" alt="{{ $member->country->iso2 }}" style="width:36px;height:26px;object-fit:cover;border-radius:4px;border:1px solid #cbd5e1;">
            @else
              <span style="font-size: 2rem; line-height: 1;">{{ $member->country->flag_emoji ?? '🏳️' }}</span>
            @endif
            <div>
              <h6 class="fw-bold mb-0 text-dark">{{ $member->country->name }}</h6>
              <small class="text-muted">ISO: {{ $member->country->iso2 }} &bull; Currency: {{ $member->country->currency_code ?? 'USD' }}</small>
            </div>
          </div>
          <ul class="list-group list-group-flush small">
            <li class="list-group-item px-0 d-flex justify-content-between">
              <span class="text-muted">State / Province</span>
              <span class="fw-semibold text-dark">{{ $member->state->name ?? '—' }}</span>
            </li>
            <li class="list-group-item px-0 d-flex justify-content-between">
              <span class="text-muted">City</span>
              <span class="fw-semibold text-dark">{{ $member->city->name ?? '—' }}</span>
            </li>
          </ul>
        @else
          <p class="text-muted small mb-0">No country or location assigned for this member.</p>
        @endif
      </div>
    </div>

    <!-- Current Membership Plan & Validity Card -->
    <div class="card border-0 shadow-sm rounded-3">
      <div class="card-header bg-white py-3">
        <h5 class="card-title fw-bold mb-0"><i class="fa fa-award text-success me-2"></i>Current Plan &amp; Validity</h5>
      </div>
      <div class="card-body p-4">
        <div class="mb-3">
          <div class="text-muted small mb-2">Assigned / Latest Plan:</div>
          @if(!empty($effPlanIds))
            <div class="d-flex flex-wrap gap-1">
              @foreach($effPlanIds as $pid)
                @if(isset($plans[$pid]))
                  <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1" style="font-size: 12px;">
                    {{ $plans[$pid]->arm_subscription_plan_name }} (${{ number_format($plans[$pid]->arm_subscription_plan_amount, 2) }})
                  </span>
                @else
                  <span class="badge bg-light text-muted border">Plan #{{ $pid }}</span>
                @endif
              @endforeach
            </div>
          @elseif(!empty($linkedMembership?->membershipPlan))
            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1" style="font-size: 12px;">
              {{ $linkedMembership->membershipPlan->name }}
              @if($member->last_paid_amount !== null)
                (${{ number_format((float) $member->last_paid_amount, 2) }})
              @endif
            </span>
          @elseif($member->is_paid)
            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">Paid Member</span>
          @else
            <span class="badge bg-light text-muted border px-2 py-1">Free / No Paid Plan</span>
          @endif
        </div>

        <ul class="list-group list-group-flush small">
          <li class="list-group-item px-0 d-flex justify-content-between">
            <span class="text-muted">Current Status</span>
            <span class="badge {{ $member->status_badge_class }} border">{{ $member->status_label }}</span>
          </li>
          <li class="list-group-item px-0 d-flex justify-content-between">
            <span class="text-muted">Membership Taken</span>
            <span class="fw-semibold text-dark">{{ $startDt ? $startDt->format('d/m/y') : '—' }}</span>
          </li>
          <li class="list-group-item px-0 d-flex justify-content-between">
            <span class="text-muted">Membership Expiry</span>
            <span class="fw-semibold {{ $member->membership_state === 'expired' ? 'text-danger' : ($member->membership_state === 'expiring_soon' ? 'text-warning-emphasis' : 'text-dark') }}">
              @if(!$member->is_paid)
                —
              @elseif($member->is_lifetime)
                Lifetime (Never Expires)
              @elseif($member->membership_expires_at)
                {{ $member->membership_expires_at->format('d/m/y') }}
              @else
                —
              @endif
            </span>
          </li>
          @if($member->is_paid && !$member->is_lifetime && $daysLeft !== null)
          <li class="list-group-item px-0 d-flex justify-content-between">
            <span class="text-muted">Validity Remaining</span>
            @if($daysLeft < 0)
              <span class="fw-bold text-danger">Expired {{ abs($daysLeft) }} {{ \Illuminate\Support\Str::plural('day', abs($daysLeft)) }} ago</span>
            @elseif($daysLeft <= 7)
              <span class="badge bg-warning text-dark">Expires in {{ $daysLeft }} {{ \Illuminate\Support\Str::plural('day', $daysLeft) }}</span>
            @else
              <span class="fw-semibold text-success">{{ $daysLeft }} {{ \Illuminate\Support\Str::plural('day', $daysLeft) }} left</span>
            @endif
          </li>
          @endif
          <li class="list-group-item px-0 d-flex justify-content-between">
            <span class="text-muted">Last Paid Amount</span>
            <span class="fw-bold text-dark">
              {{ $member->last_paid_amount !== null ? '$' . number_format((float) $member->last_paid_amount, 2) . ' USD' : '—' }}
            </span>
          </li>
          <li class="list-group-item px-0 d-flex justify-content-between">
            <span class="text-muted">Last Payment Date</span>
            <span class="fw-semibold text-dark">{{ $member->last_payment_at ? $member->last_payment_at->format('d/m/y') : '—' }}</span>
          </li>
        </ul>
      </div>
    </div>
  </div>

  <!-- RIGHT COLUMN: Complete Plan & Payment History, Applications, Invoices -->
  <div class="col-lg-8">
    <!-- Unified Plan & Payment History -->
    <div class="card border-0 shadow-sm rounded-3 mb-4">
      <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
          <h5 class="card-title fw-bold mb-0">
            <i class="fa fa-receipt text-primary me-2"></i>Complete Plan &amp; Payment History
          </h5>
          <small class="text-muted">All subscription plans, renewals, and payment transactions recorded for this member</small>
        </div>
        <div class="d-flex align-items-center gap-2">
          <span class="badge bg-success-subtle text-success border border-success-subtle">{{ $successfulPaymentsCount }} Paid</span>
          <span class="badge bg-light text-secondary border">{{ $totalPaymentsCount }} Total</span>
        </div>
      </div>

      <div class="card-body p-0">
        @if($planHistory->isNotEmpty())
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
              <thead class="table-light text-muted text-uppercase" style="font-size: 11px;">
                <tr>
                  <th class="ps-3">Date</th>
                  <th>Plan / Package</th>
                  <th>Gateway &amp; Ref</th>
                  <th class="text-end">Amount</th>
                  <th class="text-center pe-3">Status</th>
                </tr>
              </thead>
              <tbody>
                @foreach($planHistory as $item)
                  <tr>
                    <td class="ps-3" style="white-space: nowrap;">
                      <div class="fw-semibold text-dark">{{ $item['date_formatted'] }}</div>
                      <span class="badge {{ $item['source'] === 'Portal' ? 'bg-info-subtle text-info border border-info-subtle' : 'bg-light text-muted border' }}" style="font-size: 10px;">
                        {{ $item['source'] }}
                      </span>
                    </td>
                    <td>
                      <div class="fw-bold text-dark">{{ $item['plan_name'] }}</div>
                      <div class="text-muted" style="font-size: 11px;">{{ $item['payment_type'] }}</div>
                      @if(!empty($item['notes']))
                        <div class="text-muted mt-1" style="font-size: 11px;">{{ $item['notes'] }}</div>
                      @endif
                    </td>
                    <td>
                      <div class="fw-semibold text-dark">{{ $item['gateway'] }}</div>
                      @if(!empty($item['transaction_id']) && $item['transaction_id'] !== '-')
                        <div class="text-muted font-monospace" style="font-size: 11px;">TXN: {{ \Illuminate\Support\Str::limit($item['transaction_id'], 28) }}</div>
                      @endif
                      @if(!empty($item['invoice_ref']))
                        <div class="text-muted font-monospace" style="font-size: 11px;">
                          Ref: {{ $item['invoice_ref'] }}
                          @if(!empty($item['application_id']))
                            <a href="{{ route('admin.applications.show', $item['application_id']) }}" class="ms-1 text-primary text-decoration-none">View App &rarr;</a>
                          @endif
                        </div>
                      @endif
                    </td>
                    <td class="text-end" style="white-space: nowrap;">
                      <span class="fw-bold {{ $item['status_key'] === 'success' ? 'text-success' : 'text-dark' }}">
                        ${{ number_format($item['amount'], 2) }}
                      </span>
                      <div class="text-muted" style="font-size: 10.5px;">{{ $item['currency'] }}</div>
                    </td>
                    <td class="text-center pe-3">
                      @if($item['status_key'] === 'success')
                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">{{ $item['status_label'] }}</span>
                      @elseif($item['status_key'] === 'canceled')
                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1">{{ $item['status_label'] }}</span>
                      @else
                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1">{{ $item['status_label'] }}</span>
                      @endif
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @else
          <div class="text-center py-5 px-3 text-muted">
            <i class="fa fa-receipt fa-3x opacity-25 mb-3"></i>
            <h6 class="fw-bold text-dark mb-1">No Plan or Payment History Recorded</h6>
            <p class="small mb-0">
              @if($member->is_paid)
                This member is marked as paid, but no individual transaction logs were found in the payment ledger.
              @else
                This member is a free community subscriber and has not purchased any paid membership plan yet.
              @endif
            </p>
          </div>
        @endif
      </div>
    </div>

    <!-- Portal Membership Applications & Official Memberships (when linked by email) -->
    @if($applications->isNotEmpty())
    <div class="card border-0 shadow-sm rounded-3 mb-4">
      <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <div>
          <h5 class="card-title fw-bold mb-0"><i class="fa fa-file-signature text-success me-2"></i>Portal Applications &amp; Official Memberships</h5>
          <small class="text-muted">Applications submitted through the new membership registration portal</small>
        </div>
        <span class="badge bg-light text-secondary border">{{ $applications->count() }} {{ \Illuminate\Support\Str::plural('record', $applications->count()) }}</span>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light text-muted text-uppercase" style="font-size: 11px;">
              <tr>
                <th class="ps-3">Application #</th>
                <th>Plan</th>
                <th>Membership ID &amp; Validity</th>
                <th class="text-end">Amount</th>
                <th class="text-center">Status</th>
                <th class="text-end pe-3">Action</th>
              </tr>
            </thead>
            <tbody>
              @foreach($applications as $app)
                <tr>
                  <td class="ps-3">
                    <a href="{{ route('admin.applications.show', $app->id) }}" class="fw-bold font-monospace text-primary text-decoration-none">
                      {{ $app->application_number }}
                    </a>
                    <div class="text-muted" style="font-size: 11px;">{{ $app->created_at ? $app->created_at->format('d/m/y') : '—' }}</div>
                  </td>
                  <td>
                    <div class="fw-semibold text-dark">{{ $app->membershipPlan->name ?? 'Membership Plan' }}</div>
                    @if($app->organization_name)
                      <div class="text-muted" style="font-size: 11px;">{{ $app->organization_name }}</div>
                    @endif
                  </td>
                  <td>
                    @if($app->membership)
                      <div class="fw-bold font-monospace text-success">{{ $app->membership->membership_number }}</div>
                      <div class="text-muted" style="font-size: 11px;">
                        {{ $app->membership->starts_at ? \Carbon\Carbon::parse($app->membership->starts_at)->format('d/m/y') : '—' }}
                        &rarr;
                        {{ $app->membership->is_lifetime ? 'Lifetime' : ($app->membership->expires_at ? \Carbon\Carbon::parse($app->membership->expires_at)->format('d/m/y') : '—') }}
                      </div>
                    @else
                      <span class="text-muted">—</span>
                    @endif
                  </td>
                  <td class="text-end fw-bold text-dark">
                    ${{ number_format((float) $app->applied_total_amount, 2) }}
                    <div class="text-muted fw-normal" style="font-size: 10.5px;">{{ ucfirst($app->payment_status ?? 'pending') }}</div>
                  </td>
                  <td class="text-center">
                    @if($app->payment_status === 'paid' || $app->status === 'approved')
                      <span class="badge bg-success-subtle text-success border border-success-subtle">Active</span>
                    @else
                      <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">{{ ucwords(str_replace('_', ' ', $app->status)) }}</span>
                    @endif
                  </td>
                  <td class="text-end pe-3">
                    <a href="{{ route('admin.applications.show', $app->id) }}" class="btn btn-sm btn-outline-primary">View &rarr;</a>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
    @endif

    <!-- Status / Activity Audit Trail (when present) -->
    @if($auditHistories->isNotEmpty())
    <div class="card border-0 shadow-sm rounded-3">
      <div class="card-header bg-white py-3">
        <h5 class="card-title fw-bold mb-0"><i class="fa fa-history text-secondary me-2"></i>Membership Activity Log</h5>
      </div>
      <div class="card-body p-4">
        @foreach($auditHistories as $h)
          <div class="d-flex gap-3 {{ !$loop->last ? 'mb-3 pb-3 border-bottom' : '' }}">
            <div class="rounded-circle bg-light border d-flex align-items-center justify-content-center" style="width: 34px; height: 34px; flex-shrink: 0;">
              <i class="fa fa-check text-primary small"></i>
            </div>
            <div class="flex-grow-1">
              <div class="d-flex justify-content-between align-items-center">
                <div class="fw-semibold text-dark small">
                  Status changed to <span class="badge bg-secondary">{{ ucwords(str_replace('_', ' ', $h->to_status)) }}</span>
                </div>
                <small class="text-muted">{{ $h->created_at ? $h->created_at->format('d/m/y h:i A') : '' }}</small>
              </div>
              @if($h->remarks)
                <p class="small text-muted mb-1 mt-1">{{ $h->remarks }}</p>
              @endif
              <small class="text-secondary">By: {{ $h->user->name ?? 'System Automated' }}</small>
            </div>
          </div>
        @endforeach
      </div>
    </div>
    @endif
  </div>
</div>
@endsection
