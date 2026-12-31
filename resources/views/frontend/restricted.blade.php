@extends('layouts.master')
@section('title', 'Access Restricted – IASSW AIETS')

@section('content')
    <section class="site-hero phero"
        style="--img:url('{{ asset('images/about-hero.svg') }}')">
        <div class="wrap in site-hero__frame">
            <span class="pill site-hero__badge">
                🔒 Authorisation Required
            </span>
            <h1>
                Access Restricted
            </h1>
            <p>
                You do not currently have the required permissions to view <strong>{{ $navItem->title }}</strong>.
            </p>
        </div>
    </section>

    @include('partials.breadcrumb', [
        'items' => [
            ['label' => $navItem->title ?? 'Restricted Page'],
        ],
        'badge' => 'Member Access Only',
        'badgeIcon' => '🔒',
    ])

    <section class="sec" style="padding: 60px 0; background: #f8fafc;">
        <div class="wrap" style="max-width: 700px; margin: 0 auto;">
            <div
                style="background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 36px; box-shadow: 0 4px 20px rgba(0,0,0,0.04); text-align: center;">
                <div style="font-size: 48px; margin-bottom: 16px;">🛡️</div>

                <h3 style="font-size: 20px; font-weight: 700; color: #1e293b; margin: 0 0 12px;">
                    Permission Level Insufficient
                </h3>

                <div
                    style="background: #f1f5f9; border-radius: 10px; padding: 18px; margin: 20px 0; text-align: left; font-size: 14px;">
                    <div style="margin-bottom: 8px;">
                        <span style="color: #64748b; font-weight: 500;">Your Current Account:</span>
                        <strong style="color: #0f172a; margin-left: 6px;">{{ $user->name ?? 'Guest' }}
                            ({{ $user->email ?? 'Not Logged In' }})</strong>
                    </div>
                    <div style="margin-bottom: 8px;">
                        <span style="color: #64748b; font-weight: 500;">Your Role:</span>
                        <span
                            style="margin-left: 6px; display: inline-block; background: #e2e8f0; color: #334155; font-weight: 700; padding: 2px 8px; border-radius: 6px; font-size: 12px; text-transform: uppercase;">
                            {{ $user->role ?? 'Guest' }}
                        </span>
                    </div>
                    <div>
                        <span style="color: #64748b; font-weight: 500;">Permitted Roles for this Page:</span>
                        <span style="margin-left: 6px; font-weight: 700; color: #0284c7;">
                            {{ implode(', ', array_map('ucfirst', $requiredRoles ?? [])) }}
                        </span>
                    </div>
                </div>

                <p style="font-size: 14px; line-height: 1.6; color: #64748b; margin-bottom: 24px;">
                    If you believe your institutional membership or faculty account should have access to this resource,
                    please contact your university administrator or the IASSW Secretariat.
                </p>

                <div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
                    <a href="{{ url('/') }}" class="cta cta-o"
                        style="font-size: 14px; height: 44px; padding: 0 24px; text-decoration: none;">
                        Return to Homepage
                    </a>
                    <a href="{{ url('/members') }}" class="cta cta-w"
                        style="font-size: 14px; height: 44px; padding: 0 24px; border: 1px solid #cbd5e1; color: #334155; text-decoration: none;">
                        Apply for Membership
                    </a>
                    <a href="{{ route('admin.login') }}" class="cta cta-w"
                        style="font-size: 14px; height: 44px; padding: 0 24px; border: 1px solid #cbd5e1; color: #334155; text-decoration: none;">
                        Switch Account
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
