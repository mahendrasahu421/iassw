<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Welcome to IASSW</title>
</head>
<body style="margin:0;padding:0;background:#f1f5f9;font-family:Arial,Helvetica,sans-serif;color:#1e293b;">
  <table width="100%" cellpadding="0" cellspacing="0" style="padding:28px 16px;">
    <tr>
      <td align="center">
        <table width="600" cellpadding="0" cellspacing="0" style="max-width:600px;background:#ffffff;border-radius:12px;overflow:hidden;border:1px solid #e2e8f0;">
          <tr>
            <td style="background:#0c4c81;padding:28px 32px;color:#ffffff;">
              <div style="font-size:12px;letter-spacing:1px;text-transform:uppercase;color:#bae6fd;font-weight:bold;">International Association of Schools of Social Work</div>
              <h1 style="margin:8px 0 0;font-size:24px;color:#ffffff;">Welcome to IASSW!</h1>
            </td>
          </tr>
          <tr>
            <td style="padding:28px 32px;font-size:15px;line-height:1.65;">
              <p style="margin-top:0;">Dear <strong>{{ $memberName }}</strong>,</p>
              <p>Thank you for joining the <strong>International Association of Schools of Social Work (IASSW)</strong>. We are delighted to confirm that your membership is now active, granting you full access to all IASSW member resources, global forums, and official publications.</p>

              <table width="100%" cellpadding="8" cellspacing="0" style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;margin:18px 0;font-size:14px;">
                <tr>
                  <td style="color:#64748b;width:42%;"><strong>Membership Plan:</strong></td>
                  <td style="color:#0f172a;font-weight:bold;">{{ $planName }}</td>
                </tr>
                @if($membershipNumber)
                <tr>
                  <td style="color:#64748b;"><strong>Membership Number:</strong></td>
                  <td style="color:#0c4c81;font-weight:bold;font-family:monospace;">{{ $membershipNumber }}</td>
                </tr>
                @endif
                @if($startsAt)
                <tr>
                  <td style="color:#64748b;"><strong>Start Date:</strong></td>
                  <td>{{ $startsAt }}</td>
                </tr>
                @endif
                <tr>
                  <td style="color:#64748b;"><strong>Valid Until:</strong></td>
                  <td>{{ $isLifetime ? 'Lifetime (No Renewal Required)' : ($expiresAt ?: 'Active Annual Cycle') }}</td>
                </tr>
                @if($loginEmail && $tempPassword)
                <tr>
                  <td style="color:#64748b;"><strong>Portal Login Email:</strong></td>
                  <td>{{ $loginEmail }}</td>
                </tr>
                <tr>
                  <td style="color:#64748b;"><strong>Temporary Password:</strong></td>
                  <td style="font-family:monospace;font-weight:bold;">{{ $tempPassword }}</td>
                </tr>
                @endif
              </table>

              <p>You can access your Member Dashboard anytime to download your official Joining Letter &amp; Membership Certificate, view payment receipts, or manage renewals:</p>
              <p style="text-align:center;margin:24px 0;">
                <a href="{{ url('/members/portal') }}" style="display:inline-block;background:#0c4c81;color:#ffffff;text-decoration:none;font-weight:bold;padding:12px 26px;border-radius:8px;">
                  Open Member Dashboard
                </a>
              </p>

              <p style="margin-bottom:0;color:#475569;font-size:13.5px;">Warm regards,<br><strong>IASSW Secretariat</strong><br>International Association of Schools of Social Work</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
