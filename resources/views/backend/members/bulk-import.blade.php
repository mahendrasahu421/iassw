@extends('backend.layouts.master')
@section('title', 'School / Bulk Membership Import')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
  <div>
    <nav aria-label="breadcrumb" class="mb-1">
      <ol class="breadcrumb mb-0 small">
        <li class="breadcrumb-item"><a href="{{ url('/admin') }}" class="text-decoration-none text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.members.index') }}" class="text-decoration-none text-muted">Members</a></li>
        <li class="breadcrumb-item active text-primary fw-semibold">School / Bulk Import</li>
      </ol>
    </nav>
    <h3 class="mb-0 fw-bold"><i class="fa fa-file-excel text-success me-2"></i>School / Bulk Membership Excel Import</h3>
    <p class="text-muted small mb-0 mt-1">Import regional school groups (e.g., Japan's 118 school members) via Excel (.xlsx) or CSV with automatic 25% bulk discount and individual login provisioning.</p>
  </div>
  <div class="d-flex gap-2">
    <a href="{{ route('admin.members.bulk-import.template') }}" class="btn btn-outline-success fw-semibold">
      <i class="fa fa-download me-1"></i> Download Sample CSV Template
    </a>
    <a href="{{ route('admin.members.index') }}" class="btn btn-light border fw-semibold">&larr; Back to Members</a>
  </div>
</div>

@if(session('ok'))
  <div class="alert alert-success border-0 shadow-sm">{{ session('ok') }}</div>
@endif
@if(session('error'))
  <div class="alert alert-danger border-0 shadow-sm">{{ session('error') }}</div>
@endif
@if($errors->any())
  <div class="alert alert-danger border-0 shadow-sm">
    <ul class="mb-0 small">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
  </div>
@endif

<div class="row g-4">
  <div class="col-lg-8">
    <div class="card border-0 shadow-sm rounded-3">
      <div class="card-header bg-white py-3">
        <h5 class="card-title fw-bold mb-0">Upload School Group Spreadsheet (.xlsx / .csv)</h5>
      </div>
      <div class="card-body p-4">
        <form method="POST" action="{{ route('admin.members.bulk-import.store') }}" enctype="multipart/form-data">
          @csrf
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label fw-semibold">Excel (.xlsx) or CSV File <span class="text-danger">*</span></label>
              <input type="file" name="import_file" accept=".xlsx,.csv,.txt" class="form-control" required>
              <small class="text-muted">Required columns: <code>School Name</code>, <code>IASSW Membership Number</code>, <code>Contact Person Name</code>, <code>Email Address</code>.</small>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold">School Subscription Plan <span class="text-danger">*</span></label>
              <select name="arm_plan_id" class="form-select" required>
                @foreach($schoolPlans as $p)
                  <option value="{{ $p->arm_subscription_plan_id }}" @selected(str_contains(strtolower($p->arm_subscription_plan_name), 'imc') || str_contains(strtolower($p->arm_subscription_plan_name), 'school'))>
                    {{ $p->arm_subscription_plan_name }} (${{ number_format($p->arm_subscription_plan_amount, 2) }})
                  </option>
                @endforeach
              </select>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold">Country / Region</label>
              <select name="country_id" class="form-select">
                <option value="">-- Optional: Select Country (e.g. Japan) --</option>
                @foreach($countries as $c)
                  <option value="{{ $c->id }}" @selected($c->iso2 === 'JP')>{{ $c->name }} ({{ $c->iso2 }})</option>
                @endforeach
              </select>
            </div>

            <div class="col-md-4">
              <label class="form-label fw-semibold">Bulk Discount (%) <span class="text-danger">*</span></label>
              <input type="number" step="0.5" min="0" max="100" name="discount_pct" value="25" class="form-control fw-bold" required>
              <small class="text-muted">Default official bulk discount: 25%</small>
            </div>

            <div class="col-md-4">
              <label class="form-label fw-semibold">Membership Start Date <span class="text-danger">*</span></label>
              <input type="date" name="starts_at" value="{{ date('Y-m-d') }}" class="form-control" required>
            </div>

            <div class="col-md-4">
              <label class="form-label fw-semibold">Membership Expiry Date <span class="text-danger">*</span></label>
              <input type="date" name="expires_at" value="{{ date('Y-m-d', strtotime('+1 year')) }}" class="form-control" required>
            </div>

            <div class="col-12 pt-2">
              <div class="form-check mb-2">
                <input type="hidden" name="create_logins" value="0">
                <input class="form-check-input" type="checkbox" name="create_logins" value="1" id="createLogins" checked>
                <label class="form-check-label fw-semibold" for="createLogins">
                  Automatically create individual Member Portal login accounts for each contact email
                </label>
              </div>
              <div class="form-check">
                <input type="hidden" name="send_welcome" value="0">
                <input class="form-check-input" type="checkbox" name="send_welcome" value="1" id="sendWelcome">
                <label class="form-check-label fw-semibold" for="sendWelcome">
                  Send automated personalized Welcome Email (with login credentials &amp; confirmation)
                </label>
              </div>
            </div>

            <div class="col-12 pt-2">
              <button type="submit" class="btn btn-primary btn-lg fw-semibold px-4">
                <i class="fa fa-upload me-1"></i> Run Bulk School Import
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card border-0 shadow-sm rounded-3">
      <div class="card-header bg-white py-3">
        <h6 class="fw-bold mb-0"><i class="fa fa-info-circle text-primary me-1"></i> Expected Spreadsheet Format</h6>
      </div>
      <div class="card-body small">
        <p class="text-muted">Your Excel (<code>.xlsx</code>) or CSV file should contain these 4 columns in the first row:</p>
        <ol class="ps-3">
          <li class="mb-1"><strong>School Name</strong></li>
          <li class="mb-1"><strong>IASSW Membership Number</strong></li>
          <li class="mb-1"><strong>Contact Person Name</strong></li>
          <li class="mb-1"><strong>Email Address</strong></li>
        </ol>
        <hr>
        <p class="mb-1"><strong>Bulk Discount Calculation:</strong></p>
        <p class="text-muted mb-0">At the default <strong>25% bulk discount</strong>, a $345 GT10K School Membership is automatically recorded at <strong>$258.75 / school</strong> (CAT_B $115 → $86.25, CAT_C $60 → $45.00).</p>
      </div>
    </div>
  </div>
</div>
@endsection
