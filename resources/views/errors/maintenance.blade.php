<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Scheduled Maintenance – {{ $siteName ?? 'IASSW AIETS' }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            color: #0f172a;
            background: radial-gradient(circle at top left, #0c4c81 0%, #07284a 45%, #041529 100%);
        }
        .maint-card {
            width: 100%;
            max-width: 600px;
            background: #ffffff;
            border-radius: 18px;
            padding: 46px 40px 38px;
            text-align: center;
            box-shadow: 0 28px 60px rgba(2, 12, 27, 0.45);
            border-top: 5px solid #f4a724;
        }
        .maint-logo {
            max-height: 62px;
            width: auto;
            margin: 0 auto 22px;
            display: block;
        }
        .maint-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fde68a;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            padding: 6px 14px;
            border-radius: 999px;
            margin-bottom: 18px;
        }
        .maint-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #d97706;
            animation: pulse 1.6s ease-in-out infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.45; transform: scale(0.85); }
        }
        h1 {
            font-size: 28px;
            font-weight: 800;
            color: #0c2340;
            line-height: 1.25;
            margin-bottom: 14px;
        }
        .maint-msg {
            font-size: 15.5px;
            line-height: 1.68;
            color: #475569;
            margin-bottom: 28px;
        }
        .maint-divider {
            height: 1px;
            background: #e2e8f0;
            margin: 0 0 22px;
        }
        .maint-footer {
            font-size: 13.5px;
            color: #64748b;
            line-height: 1.6;
        }
        .maint-footer a {
            color: #0c4c81;
            font-weight: 600;
            text-decoration: none;
        }
        .maint-footer a:hover { text-decoration: underline; }
        .maint-admin-link {
            display: inline-block;
            margin-top: 16px;
            font-size: 12.5px;
            color: #94a3b8 !important;
            font-weight: 500 !important;
        }
        .maint-admin-link:hover { color: #0c4c81 !important; }
        @media (max-width: 520px) {
            .maint-card { padding: 34px 24px 28px; }
            h1 { font-size: 23px; }
        }
    </style>
</head>
<body>
    <main class="maint-card">
        <img src="{{ asset('images/logo.png') }}" alt="{{ $siteName ?? 'IASSW AIETS' }}" class="maint-logo">
        <div class="maint-badge">
            <span class="maint-dot"></span>
            Scheduled Maintenance
        </div>
        <h1>We&rsquo;ll Be Back Soon</h1>
        <p class="maint-msg">{{ $maintenanceMessage }}</p>
        <div class="maint-divider"></div>
        <div class="maint-footer">
            @if(!empty($contactEmail))
                For urgent enquiries, please contact
                <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>.<br>
            @endif
            <span>&copy; {{ date('Y') }} {{ $siteName ?? 'IASSW AIETS' }}. Thank you for your patience.</span>
            <br>
            <a href="{{ url('/admin/login') }}" class="maint-admin-link">Administrator Login</a>
        </div>
    </main>
</body>
</html>
