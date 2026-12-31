@extends('layouts.master')
@section('title', $pendingWire ? 'Bank Transfer Pending Verification – IASSW AIETS' : 'Application Confirmed – IASSW AIETS')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<script>
(() => {
  const applicationNumber = @js($application->application_number);
  try {
    if (sessionStorage.getItem('iassw.checkoutPopup') !== applicationNumber) return;
    const channel = new BroadcastChannel('iassw.checkout.' + applicationNumber);
    channel.onmessage = ({ data }) => {
      if (data !== 'close') return;
      sessionStorage.removeItem('iassw.checkoutPopup');
      channel.close();
      window.close();
    };
    channel.postMessage('finished');
  } catch {
    // The confirmation page also serves as the receipt when no parent tab is available.
  }
})();
</script>
@endpush

@section('content')
<style>
  .mj-bs-wrap .fa { font-family: "Font Awesome 6 Free"; font-weight: 900; font-style: normal; }
  .mj-bs-wrap .row { display: grid; grid-template-columns: repeat(12, minmax(0, 1fr)); gap: 16px; }
  .mj-bs-wrap .col-12 { grid-column: span 12; }
  .mj-bs-wrap .col-lg-8 { grid-column: span 12; max-width: 820px; margin: 0 auto; width: 100%; }
  .mj-bs-wrap .col-sm-6 { grid-column: span 6; }
  @media (max-width: 640px) { .mj-bs-wrap .col-sm-6 { grid-column: span 12; } }
  .mj-bs-wrap .d-flex { display: flex; }
  .mj-bs-wrap .d-inline-flex { display: inline-flex; }
  .mj-bs-wrap .d-inline-block { display: inline-block; }
  .mj-bs-wrap .flex-wrap { flex-wrap: wrap; }
  .mj-bs-wrap .justify-content-center { justify-content: center; }
  .mj-bs-wrap .justify-content-between { justify-content: space-between; }
  .mj-bs-wrap .align-items-center { align-items: center; }
  .mj-bs-wrap .align-items-start { align-items: flex-start; }
  .mj-bs-wrap .gap-2 { gap: 8px; }
  .mj-bs-wrap .gap-3 { gap: 16px; }
  .mj-bs-wrap .py-4 { padding-top: 24px; padding-bottom: 24px; }
  .mj-bs-wrap .py-5 { padding-top: 48px; padding-bottom: 48px; }
  .mj-bs-wrap .py-2 { padding-top: 8px; padding-bottom: 8px; }
  .mj-bs-wrap .pt-2 { padding-top: 10px; }
  .mj-bs-wrap .pt-3 { padding-top: 14px; }
  .mj-bs-wrap .pb-2 { padding-bottom: 10px; }
  .mj-bs-wrap .px-3 { padding-left: 16px; padding-right: 16px; }
  .mj-bs-wrap .px-4 { padding-left: 24px; padding-right: 24px; }
  .mj-bs-wrap .p-3 { padding: 16px; }
  .mj-bs-wrap .p-4 { padding: 28px; }
  .mj-bs-wrap .mb-2 { margin-bottom: 8px; }
  .mj-bs-wrap .mb-3 { margin-bottom: 14px; }
  .mj-bs-wrap .mb-4 { margin-bottom: 22px; }
  .mj-bs-wrap .mt-1 { margin-top: 4px; }
  .mj-bs-wrap .mt-3 { margin-top: 14px; }
  .mj-bs-wrap .me-1 { margin-right: 6px; }
  .mj-bs-wrap .ms-1 { margin-left: 6px; }
  .mj-bs-wrap .mx-auto { margin-left: auto; margin-right: auto; }
  .mj-bs-wrap .g-2 { gap: 12px; }
  .mj-bs-wrap .bg-light { background: #f8fafc !important; }
  .mj-bs-wrap .bg-white { background: #ffffff !important; }
  .mj-bs-wrap .bg-success { background: #16a34a !important; }
  .mj-bs-wrap .bg-success-subtle { background: #dcfce7 !important; }
  .mj-bs-wrap .text-white { color: #ffffff !important; }
  .mj-bs-wrap .text-dark { color: #0f172a !important; }
  .mj-bs-wrap .text-muted { color: #64748b !important; }
  .mj-bs-wrap .text-primary { color: #0284c7 !important; }
  .mj-bs-wrap .text-success { color: #16a34a !important; }
  .mj-bs-wrap .text-center { text-align: center; }
  .mj-bs-wrap .text-start { text-align: left; }
  .mj-bs-wrap .text-uppercase { text-transform: uppercase; }
  .mj-bs-wrap .small { font-size: 13px; }
  .mj-bs-wrap .fs-4 { font-size: 1.4rem; }
  .mj-bs-wrap .fs-6 { font-size: 1rem; }
  .mj-bs-wrap .display-6 { font-size: 2rem; }
  .mj-bs-wrap .fw-bold { font-weight: 800; }
  .mj-bs-wrap .fw-semibold { font-weight: 600; }
  .mj-bs-wrap .font-monospace { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; }
  .mj-bs-wrap .border { border: 1px solid #e2e8f0; }
  .mj-bs-wrap .border-0 { border: 0; }
  .mj-bs-wrap .border-top { border-top: 1px solid #cbd5e1; }
  .mj-bs-wrap .border-bottom { border-bottom: 1px solid #cbd5e1; }
  .mj-bs-wrap .border-info { border: 1px solid #bae6fd; }
  .mj-bs-wrap .border-success-subtle { border: 1px solid #86efac; }
  .mj-bs-wrap .rounded-3 { border-radius: 12px; }
  .mj-bs-wrap .rounded-4 { border-radius: 16px; }
  .mj-bs-wrap .rounded-circle { border-radius: 50%; }
  .mj-bs-wrap .rounded-pill { border-radius: 999px; }
  .mj-bs-wrap .card { border-radius: 16px; border: 1px solid #e2e8f0; box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06); }
  .mj-bs-wrap .badge { display: inline-block; font-size: 12px; }
  .mj-bs-wrap .btn { display: inline-flex; align-items: center; justify-content: center; gap: 6px; border-radius: 8px; text-decoration: none; cursor: pointer; font-weight: 700; font-size: 13.5px; padding: 9px 16px; border: 1px solid transparent; transition: all 0.16s ease; }
  .mj-bs-wrap .btn-sm { padding: 7px 14px; font-size: 12.5px; }
  .mj-bs-wrap .btn-primary { background: #0c4c81; color: #ffffff; border-color: #0c4c81; }
  .mj-bs-wrap .btn-primary:hover { background: #093a63; }
  .mj-bs-wrap .btn-outline-secondary { background: #ffffff; color: #334155; border: 1px solid #cbd5e1; }
  .mj-bs-wrap .btn-outline-secondary:hover { background: #f1f5f9; color: #0f172a; }
  .mj-bs-wrap .btn-light { background: #f8fafc; color: #0f172a; border: 1px solid #cbd5e1; }
  .mj-bs-wrap .receipt-actions { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; }
  .print-only-header { display: none; }

  @media print {
    @page { size: A4 portrait; margin: 14mm; }
    html, body { background: #ffffff !important; margin: 0 !important; padding: 0 !important; color: #0f172a !important; }
    header, footer, nav, .topbar, .navbar, .newsletter, .nl, .bc-bar, .site-bc, .breadcrumb-bar, .no-print, #iassw_google_translate_element, .iassw-lang-switcher { display: none !important; }
    main, .mj-bs-wrap, .mj-bs-wrap section { padding: 0 !important; margin: 0 !important; background: #ffffff !important; min-height: 0 !important; }
    .mj-bs-wrap .container, .mj-bs-wrap .col-lg-8 { max-width: 100% !important; width: 100% !important; padding: 0 !important; margin: 0 !important; }
    .mj-bs-wrap .card { border: 1.5px solid #0c4c81 !important; border-radius: 8px !important; box-shadow: none !important; padding: 26px 28px !important; }
    .print-only-header { display: flex !important; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #0c4c81; padding-bottom: 14px; margin-bottom: 20px; text-align: left; }
    .mj-bs-wrap .bg-light { background: #f8fafc !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    .mj-bs-wrap .bg-success-subtle, .mj-bs-wrap .bg-success { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
  }
</style>
<div class="mj-bs-wrap">
<div class="no-print">
@include('partials.breadcrumb', [
    'items' => [
        ['label' => 'Members', 'url' => route('members')],
        ['label' => $pendingWire ? 'Bank Transfer' : 'Application Confirmed'],
    ],
    'badge' => $pendingWire ? 'Pending Verification' : ($application->status === 'approved' ? 'Membership Active' : 'Payment Received • Pending Approval'),
    'badgeIcon' => ($pendingWire || $application->status !== 'approved') ? '⏳' : '✅',
])
</div>
<section class="py-5 bg-light" style="min-height: 80vh;">
  <div class="container py-4">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 text-center p-4 p-md-5 bg-white">
          @if($pendingWire)
          <h2 class="fw-bold text-dark mb-2">Bank transfer pending verification</h2>
          <p class="text-muted mb-4">Your bank transfer for application <strong>{{ $application->application_number }}</strong> is awaiting review by the IASSW secretariat.</p>
          @else
          <div class="print-only-header">
            <div>
              <div style="font-size: 18px; font-weight: 800; color: #0c4c81;">International Association of Schools of Social Work (IASSW)</div>
              <div style="font-size: 12px; color: #475569; margin-top: 3px;">C/o CSWE, 333 John Carlyle Street, Suite 400, Alexandria, VA 22314, USA</div>
            </div>
            <div style="text-align: right;">
              <div style="font-size: 15px; font-weight: 800; color: #0c4c81;">OFFICIAL PAYMENT RECEIPT</div>
              <div style="font-size: 12px; color: #475569; margin-top: 3px;">Date: {{ now()->format('d/m/y') }}</div>
            </div>
          </div>

          <div class="mb-4 no-print">
            <div class="rounded-circle bg-success text-white d-inline-flex align-items-center justify-content-center shadow" style="width: 80px; height: 80px; font-size: 36px;">
              <i class="fa fa-check"></i>
            </div>
          </div>

          <span class="badge {{ $application->status === 'approved' ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-warning-subtle text-dark border border-warning' }} px-3 py-2 rounded-pill fw-bold text-uppercase mx-auto mb-3" style="letter-spacing: 0.5px;">
            {{ $application->status === 'approved' ? 'Payment Received & Membership Active' : 'Payment Received • Pending Admin Approval' }}
          </span>

          <h2 class="display-6 fw-bold text-dark mb-2">Thank You for Your Payment!</h2>
          <p class="text-muted lead fs-6 mb-4">
            @if($application->status === 'approved')
              Your membership for <b>{{ $application->membershipPlan->name ?? 'Membership' }}</b> is active under Application Reference:
            @else
              Your payment for <b>{{ $application->membershipPlan->name ?? 'Membership' }}</b> has been received. Your application is now <b>Under Review</b> and your membership will be activated once approved by the IASSW Secretariat. Application Reference:
            @endif
          </p>

          <div class="p-3 bg-light rounded-3 d-inline-block mx-auto mb-4 border font-monospace fs-4 fw-bold text-primary">
            {{ $application->application_number }}
          </div>

          <!-- Application & Transaction Details -->
          <div class="border rounded-3 p-4 text-start mb-4 bg-light">
            <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">Order &amp; Transaction Summary</h6>
            <div class="row g-2 small">
              <div class="col-sm-6">
                <span class="text-muted">Applicant Name:</span>
                <div class="fw-bold text-dark">{{ $application->first_name }} {{ $application->last_name }}</div>
              </div>
              <div class="col-sm-6">
                <span class="text-muted">Official Email:</span>
                <div class="fw-bold text-dark">{{ $application->email }}</div>
              </div>
              <div class="col-sm-6">
                <span class="text-muted">Country:</span>
                <div class="fw-bold text-dark d-flex align-items-center gap-2">
                  @if(!empty($application->country->flag_url))
                    <img src="{{ $application->country->flag_url }}" alt="{{ $application->country->iso2 }}" style="width:22px;height:16px;object-fit:cover;border-radius:2px;border:1px solid #cbd5e1;">
                  @endif
                  <span>{{ $application->country->name ?? 'Global' }}</span>
                </div>
              </div>
              <div class="col-sm-6">
                <span class="text-muted">Total Fee Paid:</span>
                <div class="fw-bold text-success">${{ number_format($application->applied_total_amount, 2) }} {{ $application->applied_currency }}</div>
              </div>
              @php
                $latestPaid = $application->payments->where('status', 'completed')->sortByDesc('id')->first();
              @endphp
              @if($latestPaid && !empty($latestPaid->transaction_id))
              <div class="col-sm-6">
                <span class="text-muted">Payment Reference:</span>
                <div class="fw-bold font-monospace text-dark" style="word-break: break-all;">{{ $latestPaid->transaction_id }}</div>
              </div>
              <div class="col-sm-6">
                <span class="text-muted">Payment Date:</span>
                <div class="fw-bold text-dark">{{ ($latestPaid->paid_at ?: $latestPaid->created_at)?->format('d/m/y') }}</div>
              </div>
              @endif

              @if($invoice)
              <div class="col-12 mt-3 pt-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                  <span class="text-muted">Official Invoice Number:</span>
                  <span class="fw-bold font-monospace text-primary ms-1">{{ $invoice->invoice_number }}</span>
                </div>
                <div class="receipt-actions no-print">
                  <a href="{{ route('membership.checkout.invoice-pdf', ['app_no' => $application->application_number]) }}" target="_blank" class="btn btn-sm btn-primary">
                    <i class="fa fa-file-pdf"></i> Download Official Invoice PDF
                  </a>
                  <button type="button" class="btn btn-sm btn-outline-secondary" onclick="window.print()">
                    <i class="fa fa-print"></i> Print Receipt
                  </button>
                </div>
              </div>
              @endif
            </div>
          </div>

          <!-- Next Steps -->
          <div class="p-3 border border-info rounded-3 text-start mb-4 no-print" style="background-color: #f0f9ff;">
            <div class="d-flex align-items-start gap-2">
              <i class="fa fa-info-circle text-primary mt-1"></i>
              <div class="small text-muted">
                <b class="text-dark">What happens next?</b> A confirmation copy of your application has been sent to <b>{{ $application->email }}</b>. Our secretariat verifies institutional and academic credentials within 1&ndash;2 business days. You will receive an official notification with your IASSW Membership ID and credentials.
              </div>
            </div>
          </div>

          @endif
          <div class="d-flex flex-wrap justify-content-center gap-3 no-print">
            <a href="{{ route('members.portal') }}" class="btn btn-primary px-4 py-2 fw-semibold shadow-sm">
              <i class="fa fa-user-circle me-1"></i> Go to Member Portal
            </a>
            <a href="{{ url('/') }}" class="btn btn-light border px-4 py-2 fw-semibold">
              <i class="fa fa-home me-1"></i> Return to Homepage
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
</div>
@endsection
