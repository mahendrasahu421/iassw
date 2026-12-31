@php
    $isInvoice = ($layoutStyle ?? 'letter') === 'invoice';
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $subjectLine ?? ($isInvoice ? 'Invoice from International Association of Schools of Social Work (IASSW)' : 'IASSW Membership Confirmation') }}</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: {{ $isInvoice ? '#f3f4f6' : '#e5e7eb' }};
            font-family: Arial, Helvetica, sans-serif;
            color: {{ $isInvoice ? '#18181b' : '#111827' }};
        }

        .letter-body p {
            margin: 0 0 14px 0;
            line-height: 1.65;
        }

        .letter-body ul {
            margin: 6px 0 16px 0;
            padding-left: 28px;
            list-style-type: {{ $isInvoice ? 'disc' : 'square' }};
        }

        .letter-body li {
            margin-bottom: 6px;
            line-height: 1.58;
        }

        .letter-body a {
            color: #0563c1;
            text-decoration: underline;
        }

        @media print {
            body {
                background: #ffffff !important;
            }

            .outer-wrap {
                padding: 0 !important;
            }

            .letter-card {
                box-shadow: none !important;
                border: none !important;
                max-width: none !important;
            }
        }
    </style>
</head>

<body style="margin:0;padding:0;background:{{ $isInvoice ? '#f3f4f6' : '#e5e7eb' }};font-family:Arial,Helvetica,sans-serif;color:{{ $isInvoice ? '#18181b' : '#111827' }};">
    @if($isInvoice)
        {{-- Exact Official IASSW Invoice Email Format (Centred Globe Logo + Sky-Blue #4bb7e5 Banner) --}}
        <table class="outer-wrap" width="100%" cellpadding="0" cellspacing="0" style="padding:24px 12px;background:#f3f4f6;">
            <tr>
                <td align="center">
                    <table class="letter-card" width="760" cellpadding="0" cellspacing="0"
                        style="max-width:760px;width:100%;background:#fbfbfb;border:1px solid #e5e7eb;box-shadow:0 6px 24px rgba(15,23,42,0.08);">
                        <tr>
                            <td style="padding:24px 24px 12px 24px;text-align:center;">
                                <img src="{{ asset('images/signatures/iassw-letterhead-logo.png') }}"
                                    alt="IASSW AIETS" width="175"
                                    style="width:175px;max-width:45%;height:auto;display:block;margin:0 auto 18px auto;">
                                <div style="background:#4bb7e5;padding:14px;text-align:center;color:#ffffff;font-weight:700;font-size:17px;letter-spacing:0.3px;">
                                    Invoice
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="letter-body"
                                style="padding:12px 28px 34px 28px;font-family:Arial,Helvetica,sans-serif;font-size:11pt;line-height:1.62;color:#18181b;">
                                {!! $bodyHtml !!}
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    @else
        {{-- Exact Official IASSW Confirmation Letter Header (matches Rashmi's sample PDF) --}}
        <table class="outer-wrap" width="100%" cellpadding="0" cellspacing="0" style="padding:28px 16px;background:#e5e7eb;">
            <tr>
                <td align="center">
                    <table class="letter-card" width="760" cellpadding="0" cellspacing="0"
                        style="max-width:760px;width:100%;background:#ffffff;border:1px solid #d1d5db;box-shadow:0 8px 28px rgba(15,23,42,0.10);">
                        <tr>
                            <td style="padding:36px 52px 18px 52px;">
                                <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                    <tr>
                                        <td width="205" valign="middle"
                                            style="padding-right:24px;border-right:2px solid #111827;text-align:center;">
                                            <img src="{{ asset('images/signatures/iassw-letterhead-logo.png') }}"
                                                alt="IASSW AIETS" width="165"
                                                style="width:165px;max-width:100%;height:auto;display:block;margin:0 auto;">
                                        </td>
                                        <td valign="middle"
                                            style="padding-left:28px;font-family:Arial,Helvetica,sans-serif;color:#111827;">
                                            <div
                                                style="font-size:24px;font-weight:700;color:#000000;line-height:1.2;margin:0 0 12px 0;">
                                                www.iassw-aiets.org
                                            </div>
                                            <div style="font-size:13.5px;line-height:1.45;color:#111827;">
                                                International Association of Schools of Social Work<br>
                                                Association Internationale des &Eacute;coles de Travail Social<br>
                                                Asociaci&oacute;n Internacional de Escuelas de Trabajo Social<br>
                                                &#22269;&#38469;&#31038;&#20250;&#24037;&#20316;&#25945;&#32946;&#32852;&#30431;<br>
                                                &#22269;&#38555;&#12477;&#12540;&#12471;&#12515;&#12523;&#12527;&#12540;&#12463;&#25945;&#32946;&#23398;&#26657;&#36899;&#30431;
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>

                        {{-- Horizontal Divider Rule --}}
                        <tr>
                            <td style="padding:0 52px;">
                                <div style="border-top:1.5px solid #111827;height:1px;line-height:1px;font-size:1px;">&nbsp;</div>
                            </td>
                        </tr>

                        {{-- Dynamic Confirmation Letter Body --}}
                        <tr>
                            <td class="letter-body"
                                style="padding:26px 52px 44px 52px;font-family:Arial,Helvetica,sans-serif;font-size:14.5px;line-height:1.68;color:#111827;">
                                {!! $bodyHtml !!}
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    @endif
</body>

</html>
