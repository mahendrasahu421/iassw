@extends('backend.layouts.master')
@section('title', 'Bank / Wire Transfer Proofs & Renewal Reminders')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
  <div>
    <nav aria-label="breadcrumb" class="mb-1">
      <ol class="breadcrumb mb-0 small">
        <li class="breadcrumb-item"><a href="{{ url('/admin') }}" class="text-decoration-none text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.members.index') }}" class="text-decoration-none text-muted">Members</a></li>
        <li class="breadcrumb-item active text-primary fw-semibold">Wire Transfer Proofs &amp; Reminders</li>
      </ol>
    </nav>
    <h3 class="mb-0 fw-bold"><i class="fa fa-building-columns text-primary me-2"></i>Bank / Wire Transfer Proofs &amp; Renewal Automation</h3>
    <p class="text-muted small mb-0 mt-1">Verify member-uploaded wire transfer receipts to auto-renew memberships and manage automated 30-day &amp; 15-day renewal reminder emails.</p>
  </div>
  <div class="d-flex gap-2">
    <form method="POST" action="{{ route('admin.members.run-renewal-reminders') }}" class="d-inline">
      @csrf
      <button type="submit" class="btn btn-outline-warning fw-semibold">
        <i class="fa fa-bell me-1"></i> Run 30d / 15d Renewal Reminders Now
      </button>
    </form>
  </div>
</div>

@if(session('ok'))
  <div class="alert alert-success border-0 shadow-sm">{{ session('ok') }}</div>
@endif

<!-- Filter Tabs -->
<ul class="nav nav-pills mb-3 gap-2">
  <li class="nav-item"><a class="nav-link {{ $status === 'all' ? 'active' : 'bg-white border text-dark' }}" href="{{ route('admin.wire-proofs.index') }}">All ({{ $counts['all'] }})</a></li>
  <li class="nav-item"><a class="nav-link {{ $status === 'pending' ? 'active' : 'bg-white border text-dark' }}" href="{{ route('admin.wire-proofs.index', ['status' => 'pending']) }}">Pending ({{ $counts['pending'] }})</a></li>
  <li class="nav-item"><a class="nav-link {{ $status === 'approved' ? 'active' : 'bg-white border text-dark' }}" href="{{ route('admin.wire-proofs.index', ['status' => 'approved']) }}">Approved ({{ $counts['approved'] }})</a></li>
  <li class="nav-item"><a class="nav-link {{ $status === 'rejected' ? 'active' : 'bg-white border text-dark' }}" href="{{ route('admin.wire-proofs.index', ['status' => 'rejected']) }}">Rejected ({{ $counts['rejected'] }})</a></li>
</ul>

<div class="card border-0 shadow-sm rounded-3 mb-4">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0 small">
        <thead class="table-light text-muted text-uppercase" style="font-size:11px;">
          <tr>
            <th class="ps-3">ID</th>
            <th>Member</th>
            <th>Plan &amp; Bank Details</th>
            <th>Amount</th>
            <th>Transfer Proof</th>
            <th>Status</th>
            <th class="text-end pe-3">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($proofs as $p)
            <tr>
              <td class="ps-3 font-monospace">#{{ $p->id }}</td>
              <td>
                <div class="fw-bold text-dark">{{ $p->member_name ?: 'Member' }}</div>
                <div class="text-muted font-monospace" style="font-size:11px;">{{ $p->member_email }}</div>
                @if($p->arm_member_id)
                  <a href="{{ route('admin.members.show', $p->arm_member_id) }}" class="small text-primary text-decoration-none">Profile #{{ $p->arm_member_id }} &rarr;</a>
                @endif
              </td>
              <td>
                <div class="fw-semibold text-dark">{{ $p->plan->name ?? 'Membership Renewal' }}</div>
                <div class="text-muted">{{ $p->bank_name }} &bull; Ref: <code>{{ $p->transaction_reference }}</code></div>
                <div class="text-muted" style="font-size:11px;">Date: {{ $p->transfer_date ? $p->transfer_date->format('d/m/y') : '—' }}</div>
                @if($p->notes)<div class="text-muted fst-italic" style="font-size:11px;">"{{ $p->notes }}"</div>@endif
              </td>
              <td class="fw-bold text-success">${{ number_format((float)$p->amount, 2) }} {{ $p->currency }}</td>
              <td>
                <a href="{{ $p->proof_url }}" target="_blank" class="btn btn-sm btn-outline-primary">
                  <i class="fa fa-file-arrow-down me-1"></i> View Slip
                </a>
              </td>
              <td>
                @if($p->status === 'approved')
                  <span class="badge bg-success-subtle text-success border border-success-subtle">Approved</span>
                @elseif($p->status === 'rejected')
                  <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Rejected</span>
                @else
                  <span class="badge bg-warning-subtle text-warning-emphasis border border-warning">Pending</span>
                @endif
                @if($p->admin_remarks)
                  <div class="text-muted mt-1" style="font-size:11px;">{{ $p->admin_remarks }}</div>
                @endif
              </td>
              <td class="text-end pe-3">
                @if($p->status === 'pending')
                  <form method="POST" action="{{ route('admin.wire-proofs.approve', $p->id) }}" class="d-inline" data-confirm="Approve wire transfer and automatically renew this membership?">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-success fw-semibold">Approve &amp; Renew</button>
                  </form>
                  <form method="POST" action="{{ route('admin.wire-proofs.reject', $p->id) }}" class="d-inline" data-prompt="Enter the reason for rejection." data-prompt-field="admin_remarks">
                    @csrf
                    <input type="hidden" name="admin_remarks" value="">
                    <button type="submit" class="btn btn-sm btn-outline-danger">Reject</button>
                  </form>
                @else
                  <span class="text-muted small">{{ $p->reviewed_at ? $p->reviewed_at->format('d/m/y') : '—' }}</span>
                @endif
              </td>
            </tr>
          @empty
            <tr><td colspan="7" class="text-center py-5 text-muted">No bank/wire transfer proofs uploaded yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Automated Renewal Reminders Log -->
<div class="card border-0 shadow-sm rounded-3">
  <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
    <h6 class="fw-bold mb-0"><i class="fa fa-envelope-open-text text-info me-1"></i> Recent Automated Renewal Reminders (30-Day &amp; 15-Day)</h6>
    <span class="badge bg-light text-secondary border">Runs Daily 09:00 &bull; Auto-stops on Renewal</span>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-sm mb-0 small">
        <thead class="table-light">
          <tr>
            <th class="ps-3">Sent At</th>
            <th>Email</th>
            <th>Notice Type</th>
            <th>Expiry Date Snapshot</th>
          </tr>
        </thead>
        <tbody>
          @forelse($recentReminders as $rem)
            <tr>
              <td class="ps-3">{{ $rem->sent_at ? $rem->sent_at->format('d/m/y h:i A') : '—' }}</td>
              <td class="font-monospace">{{ $rem->email }}</td>
              <td><span class="badge bg-info-subtle text-info border">{{ $rem->reminder_type === '15_days' ? '15 Days Before Expiry' : '30 Days (1 Month) Before Expiry' }}</span></td>
              <td>{{ $rem->expiry_date_snapshot ? $rem->expiry_date_snapshot->format('d/m/y') : '—' }}</td>
            </tr>
          @empty
            <tr><td colspan="4" class="text-center py-4 text-muted">No automated renewal reminders dispatched yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
