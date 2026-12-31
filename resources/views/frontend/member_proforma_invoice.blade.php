<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Next-Year Renewal Proforma Invoice — {{ $proforma['invoice_number'] }}</title>
  <style>
    * { box-sizing: border-box; }
    body { margin: 0; padding: 28px 16px; background: #f1f5f9; font-family: Inter, Arial, sans-serif; color: #0f172a; }
    .toolbar { max-width: 780px; margin: 0 auto 16px; display: flex; justify-content: space-between; align-items: center; }
    .btn { display: inline-flex; align-items: center; gap: 6px; padding: 9px 18px; border-radius: 8px; text-decoration: none; font-weight: 700; font-size: 13.5px; cursor: pointer; border: 1px solid #cbd5e1; background: #fff; color: #0f172a; }
    .btn-primary { background: #0c4c81; color: #fff; border-color: #0c4c81; }
    .invoice { max-width: 780px; margin: 0 auto; background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 40px 44px; box-shadow: 0 8px 28px rgba(15, 23, 42, 0.08); }
    .top { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #0c4c81; padding-bottom: 20px; margin-bottom: 24px; }
    .brand { font-size: 20px; font-weight: 800; color: #0c4c81; }
    .tag { display: inline-block; background: #fef3c7; color: #92400e; font-weight: 800; font-size: 11px; padding: 4px 10px; border-radius: 999px; letter-spacing: 0.05em; text-transform: uppercase; }
    .meta { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 28px; font-size: 13.5px; }
    .meta h4 { margin: 0 0 6px; font-size: 11px; text-transform: uppercase; letter-spacing: 0.06em; color: #64748b; }
    table { width: 100%; border-collapse: collapse; margin-bottom: 24px; font-size: 14px; }
    th { text-align: left; padding: 11px 14px; background: #0c4c81; color: #fff; font-size: 12px; text-transform: uppercase; }
    td { padding: 13px 14px; border-bottom: 1px solid #e2e8f0; }
    .total-row td { font-weight: 800; font-size: 16px; background: #f8fafc; color: #0c4c81; }
    .note { background: #eff6ff; border-left: 4px solid #0284c7; padding: 14px 16px; border-radius: 6px; font-size: 13px; color: #1e3a8a; line-height: 1.6; }
    @media print {
      body { background: #fff; padding: 0; }
      .toolbar { display: none; }
      .invoice { box-shadow: none; border: none; }
    }
  </style>
</head>
<body>
  <div class="toolbar">
    <a href="{{ route('members.portal') }}" class="btn">&larr; Back to Portal</a>
    <button type="button" class="btn btn-primary" onclick="window.print()">Print / Download PDF</button>
  </div>

  <div class="invoice">
    <div class="top">
      <div>
        <div class="brand">IASSW-AIETS</div>
        <div style="font-size: 12.5px; color: #475569; margin-top: 3px;">International Association of Schools of Social Work<br>hello@iassw-aiets.org</div>
      </div>
      <div style="text-align: right;">
        <span class="tag">Next-Year Renewal Proforma Invoice</span>
        <div style="font-family: monospace; font-size: 16px; font-weight: 800; color: #0c4c81; margin-top: 8px;">{{ $proforma['invoice_number'] }}</div>
        <div style="font-size: 12.5px; color: #64748b;">Issued: {{ $proforma['issued_on'] }}</div>
      </div>
    </div>

    <div class="meta">
      <div>
        <h4>Billed To</h4>
        <div style="font-weight: 700; font-size: 15px;">{{ $proforma['member_name'] }}</div>
        @if(!empty($proforma['institution_name']))
          <div>{{ $proforma['institution_name'] }}</div>
        @endif
        <div style="color: #475569;">{{ $proforma['member_email'] }}</div>
        <div style="color: #475569;">{{ $proforma['country_name'] }}</div>
      </div>
      <div style="text-align: right;">
        <h4>Renewal Summary</h4>
        <div><strong>Member ID:</strong> <code>{{ $proforma['membership_number'] }}</code></div>
        <div><strong>Renewal Due Date:</strong> {{ $proforma['due_date'] }}</div>
        <div><strong>Renewal Period:</strong> {{ $proforma['period_start'] }} – {{ $proforma['period_end'] }}</div>
      </div>
    </div>

    <table>
      <thead>
        <tr>
          <th>Description</th>
          <th>Renewal Cycle</th>
          <th style="text-align: right;">Amount</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>
            <strong>{{ $proforma['plan_name'] }} — Annual Renewal</strong>
            <div style="font-size: 12px; color: #64748b; margin-top: 3px;">Full access to all IASSW member resources, archives, and governance privileges</div>
          </td>
          <td>{{ $proforma['period_start'] }} to {{ $proforma['period_end'] }}</td>
          <td style="text-align: right; font-weight: 700;">${{ number_format($proforma['amount'], 2) }} {{ $proforma['currency'] }}</td>
        </tr>
        <tr class="total-row">
          <td colspan="2" style="text-align: right;">Total Renewal Payable</td>
          <td style="text-align: right;">${{ number_format($proforma['amount'], 2) }} {{ $proforma['currency'] }}</td>
        </tr>
      </tbody>
    </table>

    <div class="note">
      <strong>Payment Options:</strong><br>
      1. <strong>Online Payment:</strong> Log in to your Member Portal and renew immediately by card/online checkout for instant receipt &amp; activation.<br>
      2. <strong>Bank / Wire Transfer:</strong> Complete your institutional wire transfer quoting <strong>{{ $proforma['invoice_number'] }}</strong> and upload your payment proof directly in your Member Portal.
    </div>

    <div style="margin-top: 18px; border: 1px solid #cbd5e1; border-radius: 8px; padding: 16px 18px; font-size: 13px; line-height: 1.65; color: #0f172a; background: #f8fafc;">
      <div style="font-weight: 800; margin-bottom: 6px;">For Wire Transfer / Electronic Transfer:</div>
      <div><strong>Beneficiary Name:</strong> International Association of Schools of Social Work</div>
      <div><strong>Beneficiary Address:</strong> 1701 Duke St, Suite 200, Alexandria, VA 22314, USA</div>
      <div style="margin-top: 8px;"><strong>Beneficiary Bank:</strong> Amalgamated Bank</div>
      <div><strong>SWIFT Code:</strong> ANYOUS31</div>
      <div><strong>Beneficiary Account #:</strong> 81034736</div>
      <div><strong>Intermediary Bank:</strong> Chase Bank, 270 Park Ave, New York, NY 10017, USA</div>
      <div><strong>Intermediary Bank Account#:</strong> 310001293</div>
      <div><strong>SWIFT CODE:</strong> CHASUS33</div>
      <div style="margin-top: 8px; font-weight: 800;">Note: PLEASE INCLUDE YOUR INVOICE NUMBER IN ALL ELECTRONIC TRANSFERS</div>
    </div>
  </div>
</body>
</html>
