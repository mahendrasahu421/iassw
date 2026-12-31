@extends('backend.layouts.master')
@section('title', 'Application #' . $application->application_number)

@section('content')
<!-- Header & Status Actions -->
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
  <div>
    <nav aria-label="breadcrumb" class="mb-1">
      <ol class="breadcrumb mb-0 small">
        <li class="breadcrumb-item"><a href="{{ url('/admin') }}" class="text-decoration-none text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.applications.index') }}" class="text-decoration-none text-muted">Applications</a></li>
        <li class="breadcrumb-item active text-primary fw-semibold" aria-current="page">Review #{{ $application->application_number }}</li>
      </ol>
    </nav>
    <div class="d-flex align-items-center gap-3">
      <h3 class="mb-0 fw-bold font-monospace text-dark">#{{ $application->application_number }}</h3>
      @php
        $statusColors = [
          'draft' => 'bg-secondary',
          'pending_payment' => 'bg-warning text-dark',
          'under_review' => 'bg-primary',
          'approved' => 'bg-success',
          'rejected' => 'bg-danger',
          'info_requested' => 'bg-info',
        ];
      @endphp
      <span class="badge {{ $statusColors[$application->status] ?? 'bg-secondary' }} fs-6 px-3 py-2">
        {{ ucwords(str_replace('_', ' ', $application->status)) }}
      </span>
      @if($application->membership)
        <span class="badge bg-success-subtle text-success border border-success-subtle fs-6 px-3 py-2">
          <i class="fa fa-id-badge me-1"></i> Member ID: {{ $application->membership->membership_number }}
        </span>
      @endif
    </div>
  </div>

  <!-- Action Buttons -->
  <div class="d-flex align-items-center gap-2">
    @if($application->status !== 'approved')
      <button type="button" class="btn btn-success fw-semibold shadow-sm px-3" data-bs-toggle="modal" data-bs-target="#approveModal">
        <i class="fa fa-check-circle me-1"></i> Approve &amp; Activate Membership
      </button>

      <button type="button" class="btn btn-outline-danger fw-semibold" data-bs-toggle="modal" data-bs-target="#rejectModal">
        <i class="fa fa-times-circle me-1"></i> Reject
      </button>
    @endif

    @if($application->membership)
      <a href="{{ route('admin.members.certificate', ['id' => \App\Models\ArmMember::whereRaw('LOWER(arm_user_email) = ?', [strtolower($application->email ?? '')])->value('arm_member_id') ?: 0]) }}" target="_blank" class="btn btn-outline-primary fw-semibold {{ \App\Models\ArmMember::whereRaw('LOWER(arm_user_email) = ?', [strtolower($application->email ?? '')])->exists() ? '' : 'd-none' }}">
        <i class="fa fa-certificate me-1"></i> Joining Letter &amp; Certificate
      </a>
    @endif

    @if($application->payment_status !== 'paid')
      <button type="button" class="btn btn-outline-secondary fw-semibold" data-bs-toggle="modal" data-bs-target="#recordPaymentModal">
        <i class="fa fa-money-bill-wave me-1"></i> Record Offline Payment
      </button>
    @endif

    <a href="{{ route('admin.applications.index') }}" class="btn btn-light border fw-semibold">
      <i class="fa fa-arrow-left me-1"></i> Back
    </a>
  </div>
</div>

@if(session('success'))
  <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm py-3 px-4 mb-4" role="alert" style="background-color: #ecfdf5; color: #065f46; border-left: 4px solid #10b981 !important; border-radius: 10px;">
    <i class="fa fa-check-circle me-2"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

<div class="row g-4">
  <!-- Left Column: Applicant & Economic Tier Details -->
  <div class="col-lg-4">
    <!-- Applicant Profile -->
    <div class="card border-0 shadow-sm rounded-3 mb-4">
      <div class="card-header bg-white py-3">
        <h5 class="card-title fw-bold mb-0">Applicant Profile</h5>
      </div>
      <div class="card-body p-4">
        <div class="d-flex align-items-center gap-3 mb-3">
          <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold fs-4" style="width: 50px; height: 50px;">
            {{ strtoupper(substr($application->first_name, 0, 1)) }}
          </div>
          <div>
            <h5 class="fw-bold mb-0 text-dark">{{ $application->first_name }} {{ $application->last_name }}</h5>
            <small class="text-muted">{{ $application->email }}</small>
          </div>
        </div>

        <ul class="list-group list-group-flush small">
          <li class="list-group-item px-0 d-flex justify-content-between">
            <span class="text-muted">Phone Number:</span>
            <span class="fw-semibold text-dark">{{ $application->phone ?: 'Not provided' }}</span>
          </li>
          <li class="list-group-item px-0 d-flex justify-content-between">
            <span class="text-muted">Organization:</span>
            <span class="fw-semibold text-dark">{{ $application->organization_name ?: 'Individual' }}</span>
          </li>
          <li class="list-group-item px-0 d-flex justify-content-between">
            <span class="text-muted">Location:</span>
            <span class="fw-semibold text-dark">{{ $application->city ?: '' }}, {{ $application->country->name ?? '' }}</span>
          </li>
          <li class="list-group-item px-0 d-flex justify-content-between">
            <span class="text-muted">Submitted At:</span>
            <span class="fw-semibold text-dark">{{ $application->created_at->format('d/m/y h:i A') }}</span>
          </li>
        </ul>
      </div>
    </div>

    <!-- Country & Pricing Information -->
    <div class="card border-0 shadow-sm rounded-3 mb-4">
      <div class="card-header bg-white py-3">
        <h5 class="card-title fw-bold mb-0">Country &amp; Pricing</h5>
      </div>
      <div class="card-body p-4">
        @php
          $c = $application->country;
        @endphp
        <div class="d-flex align-items-center gap-3 mb-3">
          @if($c && !empty($c->flag_url))
            <img src="{{ $c->flag_url }}" alt="{{ $c->iso2 }}" style="width:42px;height:30px;object-fit:cover;border-radius:4px;border:1px solid #cbd5e1;">
          @else
            <span class="display-5">{{ $c->flag_emoji ?? '🏳️' }}</span>
          @endif
          <div>
            <h5 class="fw-bold mb-0 text-dark">{{ $c->name ?? 'Global' }}</h5>
            <small class="text-muted">ISO: {{ $c->iso2 ?? '' }} &bull; Currency: {{ $c->currency_code ?? 'USD' }}</small>
          </div>
        </div>

        <div class="border rounded-3 p-3">
          <div class="small text-muted mb-2 fw-semibold">APPLIED PRICING RESOLUTION:</div>
          <div class="d-flex justify-content-between mb-1 small">
            <span>Membership Plan Price:</span>
            <span class="fw-bold text-dark">${{ number_format($application->applied_plan_price, 2) }}</span>
          </div>
          @if($application->applied_registration_fee > 0)
          <div class="d-flex justify-content-between mb-1 small">
            <span>Registration / App Fee:</span>
            <span class="fw-bold text-dark">${{ number_format($application->applied_registration_fee, 2) }}</span>
          </div>
          @endif
          <hr class="my-2">
          <div class="d-flex justify-content-between fw-bold text-dark">
            <span>Total Applied Fee:</span>
            <span class="text-success fs-5">${{ number_format($application->applied_total_amount, 2) }} {{ $application->applied_currency }}</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Payment & Invoice Info -->
    <div class="card border-0 shadow-sm rounded-3">
      <div class="card-header bg-white py-3">
        <h5 class="card-title fw-bold mb-0">Payment Details</h5>
      </div>
      <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <span class="text-muted small">Payment Status:</span>
          @if($application->payment_status === 'paid')
            <span class="badge bg-success fs-6"><i class="fa fa-check me-1"></i> Paid</span>
          @else
            <span class="badge bg-warning text-dark fs-6"><i class="fa fa-clock me-1"></i> Pending</span>
          @endif
        </div>

        @forelse($application->payments as $p)
          <div class="border rounded-3 p-3 mb-2 bg-light small">
            <div class="d-flex justify-content-between mb-1">
              <span class="text-muted">Gateway:</span>
              <span class="fw-bold text-uppercase">{{ $p->gateway_name }}</span>
            </div>
            <div class="d-flex justify-content-between mb-1">
              <span class="text-muted">Transaction ID:</span>
              <code class="text-dark">{{ $p->payment_method_details['transfer_proof']['transaction_id'] ?? $p->transaction_id }}</code>
            </div>
            @if($proof = $p->payment_method_details['transfer_proof'] ?? null)
              <div class="mb-1"><strong>Bank Name</strong> {{ $proof['bank_name'] }}</div>
              <div class="mb-1"><strong>Account Holder Name</strong> {{ $proof['account_holder_name'] }}</div>
              @if(filled($proof['notes'] ?? null))
                <div class="mb-1"><strong>Additional Info / Note</strong> {{ $proof['notes'] }}</div>
              @endif
              @if(!empty($proof['receipt_path']))
                <a class="btn btn-sm btn-outline-primary mb-2" href="{{ route('admin.applications.transfer-receipt', [$application->id, $p->id]) }}">Download transfer receipt</a>
              @endif
            @endif
            <div class="d-flex justify-content-between mb-1">
              <span class="text-muted">Amount:</span>
              <span class="fw-bold text-success">${{ number_format($p->amount, 2) }} {{ $p->currency }}</span>
            </div>
            <div class="d-flex justify-content-between">
              <span class="text-muted">Paid Date:</span>
              <span>{{ $p->paid_at ? $p->paid_at->format('d/m/y h:i A') : 'Pending' }}</span>
            </div>
          </div>
        @empty
          <p class="text-muted small mb-0">No payment transaction records found.</p>
        @endforelse

        @if($application->invoices->count() > 0)
          <div class="mt-3">
            <span class="text-muted small">Official Invoices:</span>
            @foreach($application->invoices as $inv)
              <div class="d-flex justify-content-between align-items-center mt-1 p-2 border rounded bg-white small">
                <span class="fw-bold font-monospace text-primary">{{ $inv->invoice_number }}</span>
                <span class="badge bg-success">PAID</span>
              </div>
            @endforeach
          </div>
        @endif
      </div>
    </div>
  </div>

  <!-- Right/Center Column: Submitted Dynamic Form Data & Uploaded Documents -->
  <div class="col-lg-8">
    <div class="card border-0 shadow-sm rounded-3 mb-4">
      <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <div>
          <h5 class="card-title fw-bold mb-0">Submitted Application Form Responses</h5>
          <small class="text-muted">Form: {{ $application->membershipPlan->name ?? 'Standard Form' }}</small>
        </div>
      </div>
      <div class="card-body p-4">
        @php
          $submission = $application->formSubmissions->first();
        @endphp

        @if($submission && $submission->values->count() > 0)
          <div class="row g-3">
            @foreach($submission->values as $val)
            @php
              $field = $val->field;
              $fieldType = $field->field_type ?? 'text';
              $width = $field->field_width ?? '100%';
              $colClass = match($width) {
                '25%' => 'col-md-3 col-sm-6 col-12',
                '50%' => 'col-md-6 col-12',
                '75%' => 'col-md-9 col-12',
                default => 'col-12',
              };
            @endphp

            @if($fieldType === 'section_divider')
              <div class="col-12 mt-4 pt-2 border-top">
                <h6 class="fw-bold text-primary text-uppercase mb-1" style="letter-spacing: 0.5px;">
                  <i class="fa fa-folder-open me-2"></i> {{ $field->label ?? $val->field_key }}
                </h6>
              </div>
            @elseif(in_array($fieldType, ['file_upload', 'multi_file', 'image_upload']) || $val->file_path)
              <div class="{{ $colClass }}">
                <label class="form-label small fw-semibold text-muted mb-1">{{ $field->label ?? $val->field_key }}</label>
                <div class="p-3 border rounded-3 bg-light d-flex align-items-center justify-content-between">
                  <div class="d-flex align-items-center gap-2">
                    <i class="fa fa-file-pdf fa-2x text-danger"></i>
                    <div>
                      <div class="fw-bold text-dark small">{{ $val->file_original_name ?: 'Uploaded Document' }}</div>
                      <small class="text-muted">Stored securely in storage</small>
                    </div>
                  </div>
                  @if($val->file_path)
                    <a href="{{ asset('storage/' . $val->file_path) }}" target="_blank" class="btn btn-sm btn-primary">
                      <i class="fa fa-download me-1"></i> View / Download
                    </a>
                  @endif
                </div>
              </div>
            @else
              <div class="{{ $colClass }}">
                <label class="form-label small fw-semibold text-muted mb-1">{{ $field->label ?? ucwords(str_replace('_', ' ', $val->field_key)) }}</label>
                <div class="p-2 border rounded-2 bg-light text-dark fw-semibold">
                  @php
                    $displayVal = $val->field_value;
                    $decoded = json_decode($displayVal, true);
                    if (is_array($decoded)) {
                      $displayVal = implode(', ', $decoded);
                    }
                  @endphp
                  {{ $displayVal ?: '-' }}
                </div>
              </div>
            @endif
            @endforeach
          </div>
        @else
          <div class="text-center py-5 text-muted">
            <i class="fa fa-file-alt fa-3x text-secondary opacity-50 mb-3"></i>
            <p>No dynamic form field values recorded for this application.</p>
          </div>
        @endif
      </div>
    </div>

    <!-- Status History / Audit Trail Timeline -->
    <div class="card border-0 shadow-sm rounded-3">
      <div class="card-header bg-white py-3">
        <h5 class="card-title fw-bold mb-0">Application Audit Trail &amp; Status History</h5>
      </div>
      <div class="card-body p-4">
        <div class="timeline">
          @forelse($application->statusHistories as $history)
            <div class="d-flex gap-3 mb-3 pb-3 border-bottom">
              <div class="rounded-circle bg-light border d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                <i class="fa fa-history text-primary"></i>
              </div>
              <div class="flex-grow-1">
                <div class="d-flex justify-content-between align-items-center">
                  <div class="fw-bold text-dark">
                    Transitioned to <span class="badge bg-secondary">{{ ucwords(str_replace('_', ' ', $history->to_status)) }}</span>
                  </div>
                  <small class="text-muted">{{ $history->created_at->format('d/m/y h:i A') }}</small>
                </div>
                @if($history->remarks)
                  <p class="small text-muted mb-1 mt-1">{{ $history->remarks }}</p>
                @endif
                <small class="text-secondary">Actor: {{ $history->user->name ?? 'System Automated' }}</small>
              </div>
            </div>
          @empty
            <p class="text-muted small mb-0">No status transitions recorded yet.</p>
          @endforelse
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal: Approve Application -->
<div class="modal fade" id="approveModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="{{ route('admin.applications.approve', $application->id) }}" method="POST">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title fw-bold text-success"><i class="fa fa-check-circle me-1"></i> Approve Membership Application</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <p>Are you sure you want to approve this application? Approving will:</p>
          <ul>
            <li>Activate official member standing for <b>{{ $application->first_name }} {{ $application->last_name }}</b>.</li>
            <li>Generate an official IASSW Membership ID (e.g. <code>IASSW-MEM-XXXX</code>).</li>
            <li>Calculate start and expiration dates based on the <b>{{ $application->membershipPlan->name ?? 'Plan' }}</b> duration.</li>
            <li>Send a welcome confirmation notification.</li>
          </ul>

          <div class="mb-3">
            <label class="form-label fw-semibold">Administrative Approval Remarks</label>
            <textarea name="notes" class="form-control" rows="2" placeholder="e.g. Verified accreditation documents and received council confirmation."></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-success fw-semibold">Confirm Approval &amp; Activate Member</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal: Reject Application -->
<div class="modal fade" id="rejectModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="{{ route('admin.applications.reject', $application->id) }}" method="POST">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title fw-bold text-danger"><i class="fa fa-times-circle me-1"></i> Reject Application</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label fw-semibold">Rejection Reason (Required) <span class="text-danger">*</span></label>
            <textarea name="rejection_reason" class="form-control" rows="4" placeholder="Explain why this application cannot be accepted..." required></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-danger fw-semibold">Confirm Rejection</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal: Request Additional Info -->
<div class="modal fade" id="requestInfoModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="{{ route('admin.applications.request-info', $application->id) }}" method="POST">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title fw-bold text-info"><i class="fa fa-question-circle me-1"></i> Request Additional Information</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label fw-semibold">Remarks for Applicant <span class="text-danger">*</span></label>
            <textarea name="remarks" class="form-control" rows="4" placeholder="Specify which additional documents or clarifications are needed from applicant..." required></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-info fw-semibold text-white">Send Request</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal: Record Offline Payment -->
<div class="modal fade" id="recordPaymentModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="{{ route('admin.applications.record-payment', $application->id) }}" method="POST">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title fw-bold text-primary"><i class="fa fa-money-bill-wave me-1"></i> Record Offline Wire / Cash Payment</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row g-2 mb-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold">Amount Received <span class="text-danger">*</span></label>
              <div class="input-group">
                <span class="input-group-text">$</span>
                <input type="number" step="any" min="0" name="amount" class="form-control fw-bold" value="{{ $application->applied_total_amount }}" required>
              </div>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Payment Date <span class="text-danger">*</span></label>
              <input type="date" name="payment_date" class="form-control" value="{{ date('Y-m-d') }}" required>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Bank Wire Ref / Transaction ID <span class="text-danger">*</span></label>
            <input type="text" name="transaction_id" class="form-control" placeholder="e.g. WIRE-2026-BARCLAYS-9812" required>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Administrative Notes</label>
            <textarea name="notes" class="form-control" rows="2" placeholder="e.g. Bank slip verified by Finance department"></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary fw-semibold">Record Payment &amp; Issue Invoice</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
