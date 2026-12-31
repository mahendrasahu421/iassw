<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>IASSW Membership Renewal Reminder</title>
</head>
<body style="margin:0;padding:0;background:#f1f5f9;font-family:Arial,Helvetica,sans-serif;color:#1e293b;">
  <table width="100%" cellpadding="0" cellspacing="0" style="padding:28px 16px;">
    <tr>
      <td align="center">
        <table width="600" cellpadding="0" cellspacing="0" style="max-width:600px;background:#ffffff;border-radius:12px;overflow:hidden;border:1px solid #e2e8f0;">
          <tr>
            <td style="background:#0c4c81;padding:24px 32px;color:#ffffff;">
              <div style="font-size:12px;letter-spacing:1px;text-transform:uppercase;color:#fde68a;font-weight:bold;">Membership Renewal Notice</div>
              <h1 style="margin:6px 0 0;font-size:22px;color:#ffffff;">Your IASSW Membership Expires in {{ $daysRemaining }} Days</h1>
            </td>
          </tr>
          <tr>
            <td style="padding:28px 32px;font-size:15px;line-height:1.65;">
              <p style="margin-top:0;">Dear <strong>{{ $memberName }}</strong>,</p>
              <p>This is a friendly automated reminder that your <strong>{{ $planName }}</strong> @if($membershipNumber)(ID: <code>{{ $membershipNumber }}</code>)@endif is scheduled to expire on <strong>{{ $expiryDate }}</strong>.</p>
              <p>To maintain uninterrupted full access to IASSW member resources, voting privileges, and international networks, please renew online or upload your bank/wire transfer proof through your Member Dashboard. Once renewed, reminder emails will stop automatically.</p>

              <p style="text-align:center;margin:26px 0;">
                <a href="{{ $renewUrl }}" style="display:inline-block;background:#e09f1f;color:#ffffff;text-decoration:none;font-weight:bold;padding:13px 28px;border-radius:8px;">
                  Renew Membership Now
                </a>
              </p>

              <p style="margin-bottom:0;color:#475569;font-size:13.5px;">Thank you for your continued commitment to global social work education.<br><strong>IASSW Secretariat</strong></p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
