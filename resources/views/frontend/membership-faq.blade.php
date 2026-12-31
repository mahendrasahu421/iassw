@extends('layouts.master')
@section('title', 'Membership FAQs – IASSW AIETS')
@section('meta_description', 'Find quick answers regarding membership payments, sign-up errors, invoice numbers, and
    account assistance.')

@section('content')
    <style>
        /* ==========================================================================
         MEMBERSHIP FAQS PAGE — EXACT FIGMA MATCH (SECTIONS 1, 2 & 3)
         ========================================================================== */

        .mfaq-container {
            width: 100%;
            max-width: 1230px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* --- 1. FIRST SECTION: HERO BANNER --- */
        .mfaq-hero-section {
            position: relative;
            background-color: #1a336c;
            background: linear-gradient(135deg, #182e63 0%, #20419e 50%, #182e63 100%);
            min-height: 560px;
            padding: 95px 0 90px;
            color: #ffffff;
            overflow: hidden;
            display: flex;
            align-items: center;
        }

        .mfaq-hero-collage {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            background-image: url('{{ asset('images/membership/why-join/hero-collage.png') }}');
            background-size: cover;
            background-position: center center;
            opacity: 0.95;
            pointer-events: none;
        }

        .mfaq-hero-texture {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 252px;
            background-image: url('{{ asset('images/membership/why-join/dotted-texture.svg') }}');
            background-repeat: repeat-x;
            background-position: top center;
            opacity: 0.20;
            pointer-events: none;
        }

        .mfaq-hero-content {
            position: relative;
            z-index: 2;
            max-width: 820px;
        }

        .mfaq-hero-title {
            font-size: clamp(36px, 4.4vw, 54px);
            font-weight: 800;
            color: #ffffff;
            line-height: 1.15;
            letter-spacing: -0.6px;
            margin: 0 0 16px;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }

        .mfaq-hero-desc {
            font-size: clamp(16px, 1.55vw, 19px);
            line-height: 1.5;
            color: rgba(255, 255, 255, 0.92);
            margin: 0;
            max-width: 780px;
            font-weight: 400;
            font-family: 'Inter', sans-serif;
            text-shadow: 0 1px 3px rgba(0, 0, 0, 0.35);
        }

        /* --- BREADCRUMB BAR --- */
        .mfaq-breadcrumb-bar {
            background: #f1f5f9;
            border-bottom: 1px solid #e2e8f0;
            padding: 12px 0;
            font-size: 14px;
            min-height: 44px;
            display: flex;
            align-items: center;
        }

        .mfaq-breadcrumb-list {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .mfaq-breadcrumb-list li {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #64748b;
        }

        .mfaq-breadcrumb-list a {
            color: #64748b;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: color 0.15s ease;
            font-family: 'Inter', sans-serif;
        }

        .mfaq-breadcrumb-list a:hover {
            color: #234193;
        }

        .mfaq-breadcrumb-list .sep {
            color: #94a3b8;
            font-size: 14px;
        }

        .mfaq-breadcrumb-list .current {
            color: #234193;
            font-weight: 700;
            font-family: 'Inter', sans-serif;
        }

        /* --- 2. SECOND SECTION: CENTERED NUMBERED FAQ ACCORDION --- */
        .mfaq-body-section {
            background: #ffffff;
            padding: 75px 0 88px;
        }

        .mfaq-sec-header {
            text-align: center;
            max-width: 900px;
            margin: 0 auto 44px;
        }

        .mfaq-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 6px 20px;
            border-radius: 999px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            color: #1e3a8a;
            font-size: 13.5px;
            font-weight: 700;
            margin-bottom: 14px;
            font-family: 'Inter', sans-serif;
        }

        .mfaq-sec-title {
            font-size: clamp(28px, 3.2vw, 38px);
            font-weight: 800;
            color: #111827;
            letter-spacing: -0.5px;
            margin: 0 0 10px;
            line-height: 1.22;
            font-family: 'Inter', sans-serif;
        }

        .mfaq-sec-subtitle {
            font-size: 17px;
            color: #6b788f;
            line-height: 1.55;
            margin: 0 auto;
            font-weight: 400;
            font-family: 'Inter', sans-serif;
        }

        .mfaq-stack {
            max-width: 1120px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .mfaq-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.06);
            overflow: hidden;
            transition: box-shadow 0.2s ease, border-color 0.2s ease;
        }

        .mfaq-card:hover {
            border-color: #cbd5e1;
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.09);
        }

        .mfaq-card-btn {
            width: 100%;
            text-align: left;
            background: transparent;
            border: none;
            padding: 22px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
        }

        .mfaq-card-left {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .mfaq-num-badge {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: #dff2ff;
            color: #0f172a;
            font-size: 16px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-family: 'Inter', sans-serif;
        }

        .mfaq-question-text {
            font-size: 18px;
            font-weight: 700;
            color: #111827;
            line-height: 1.35;
        }

        .mfaq-chevron {
            color: #111827;
            flex-shrink: 0;
            transition: transform 0.2s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .mfaq-card.open .mfaq-chevron {
            transform: rotate(180deg);
        }

        .mfaq-card-body {
            display: none;
            border-top: 1px solid #e2e8f0;
            padding: 22px 28px 26px;
            font-size: 16px;
            color: #111827;
            line-height: 1.65;
            font-family: 'Inter', sans-serif;
        }

        .mfaq-card.open .mfaq-card-body {
            display: block;
        }

        .mfaq-card-body p {
            margin: 0 0 10px;
        }

        .mfaq-card-body p:last-child {
            margin-bottom: 0;
        }

        .mfaq-card-body a {
            color: #058cd9;
            text-decoration: underline;
            font-weight: 500;
        }

        /* Renewal Guide Box */
        .mfaq-renewal-box {
            max-width: 900px;
            margin: 56px auto 52px;
            background: #ffffff;
            border: 1px solid #bfdbfe;
            border-top: 4px solid #0c4c81;
            border-radius: 14px;
            padding: 34px 36px;
            box-shadow: 0 6px 22px rgba(12, 76, 129, 0.06);
        }

        .mfaq-renewal-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #e0f2fe;
            color: #0369a1;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.4px;
            text-transform: uppercase;
            padding: 4px 12px;
            border-radius: 20px;
            margin-bottom: 12px;
        }

        .mfaq-renewal-title {
            margin: 0 0 10px;
            font-size: clamp(22px, 2.6vw, 28px);
            font-weight: 800;
            color: #0c4c81;
            line-height: 1.25;
        }

        .mfaq-renewal-lead {
            margin: 0 0 20px;
            font-size: 15.5px;
            color: #475569;
            line-height: 1.65;
        }

        .mfaq-renewal-subhead {
            margin: 0 0 12px;
            font-size: 17px;
            font-weight: 700;
            color: #0f172a;
        }

        .mfaq-renewal-steps {
            margin: 0 0 22px;
            padding-left: 20px !important;
            list-style: decimal outside !important;
            list-style-type: decimal !important;
            color: #334155;
            font-size: 15px;
            line-height: 1.7;
        }

        .mfaq-renewal-steps li {
            list-style: decimal outside !important;
            list-style-type: decimal !important;
            margin-bottom: 10px;
        }

        .mfaq-renewal-steps li:last-child {
            margin-bottom: 0;
        }

        .mfaq-renewal-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: center;
            padding-top: 8px;
            border-top: 1px solid #e2e8f0;
        }

        .mfaq-btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #0c4c81;
            color: #ffffff !important;
            text-decoration: none !important;
            font-size: 14px;
            font-weight: 700;
            padding: 11px 20px;
            border-radius: 8px;
            transition: background 0.18s ease;
        }

        .mfaq-btn-primary:hover {
            background: #07355c;
        }

        .mfaq-btn-outline {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #f8fafc;
            color: #0c4c81 !important;
            border: 1px solid #cbd5e1;
            text-decoration: none !important;
            font-size: 14px;
            font-weight: 700;
            padding: 10px 18px;
            border-radius: 8px;
            transition: background 0.18s ease, border-color 0.18s ease;
        }

        .mfaq-btn-outline:hover {
            background: #eff6ff;
            border-color: #93c5fd;
        }

        .mfaq-subsection-header {
            max-width: 900px;
            margin: 0 auto 24px;
            text-align: left;
        }

        .mfaq-subsection-title {
            margin: 0 0 6px;
            font-size: clamp(22px, 2.5vw, 26px);
            font-weight: 800;
            color: #0f172a;
        }

        .mfaq-subsection-desc {
            margin: 0;
            font-size: 15px;
            color: #64748b;
            line-height: 1.6;
        }

        @media (max-width: 640px) {
            .mfaq-renewal-box {
                padding: 22px 18px;
            }
        }

        /* --- 3. THIRD SECTION: STILL HAVE QUESTIONS? CTA BANNER --- */
        .mfaq-cta-section {
            position: relative;
            background-color: #0c4c81;
            padding: 76px 0 84px;
            color: #ffffff;
            text-align: center;
            overflow: hidden;
        }

        .mfaq-cta-bg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            background-image: url('{{ asset('images/membership/why-join/world-map-pattern.png') }}');
            background-size: cover;
            background-position: center;
            opacity: 0.12;
            pointer-events: none;
        }

        .mfaq-cta-inner {
            position: relative;
            z-index: 2;
            max-width: 780px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .mfaq-cta-title {
            font-size: clamp(28px, 3.6vw, 38px);
            font-weight: 800;
            color: #ffffff;
            letter-spacing: -0.5px;
            margin: 0 0 14px;
            line-height: 1.2;
            font-family: 'Inter', sans-serif;
        }

        .mfaq-cta-desc {
            font-size: 16px;
            color: #dbeafe;
            line-height: 1.55;
            max-width: 640px;
            margin: 0 auto 30px;
            font-weight: 400;
            font-family: 'Inter', sans-serif;
        }

        .btn-mfaq-gold {
            background: #dda200;
            color: #ffffff;
            font-size: 17px;
            font-weight: 700;
            min-width: 280px;
            height: 52px;
            padding: 0 32px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.18);
            font-family: 'Inter', sans-serif;
        }

        .btn-mfaq-gold:hover {
            background: #c79100;
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.26);
        }

        @media (max-width: 640px) {
            .mfaq-hero-section {
                min-height: 360px;
                padding: 64px 0 60px;
            }

            .mfaq-body-section {
                padding: 54px 0 64px;
            }

            .mfaq-card-btn {
                padding: 18px 18px;
            }

            .mfaq-card-body {
                padding: 18px 18px 20px;
            }

            .mfaq-question-text {
                font-size: 16px;
            }

            .btn-mfaq-gold {
                width: 100%;
            }
        }
    </style>

    {{-- 1. FIRST SECTION: HERO BANNER --}}
    <section class="site-hero mfaq-hero-section">
        <div class="mfaq-hero-collage" aria-hidden="true"></div>
        <div class="mfaq-hero-texture" aria-hidden="true"></div>

        <div class="mfaq-container site-hero__frame">
            <div class="mfaq-hero-content site-hero__copy">
                <h1 class="mfaq-hero-title">Membership FAQs</h1>
                <p class="mfaq-hero-desc">
                    Find quick answers regarding membership payments, sign-up errors, invoice numbers, and account
                    assistance.
                </p>
            </div>
        </div>
    </section>

    @include('partials.breadcrumb', [
        'items' => [['label' => 'Members', 'url' => route('members')], ['label' => 'Membership FAQs']],
        'badge' => 'Support & Guidance',
        'badgeIcon' => '❓',
    ])

    {{-- 2. SECOND SECTION: GENERAL MEMBERSHIP FAQs + RENEWAL GUIDE + ACCOUNT FAQs --}}
    <section class="mfaq-body-section">
        <div class="mfaq-container">
            <div class="mfaq-sec-header">
                <div class="mfaq-pill">Member Support &amp; Guidance</div>
                <h2 class="mfaq-sec-title">Membership Frequently Asked Questions</h2>
                <p class="mfaq-sec-subtitle">
                    Find clear answers regarding membership payments, active participation, renewals, and your IASSW website
                    account.
                </p>
            </div>

            @php
                $faqItems = [
                    [
                        'q' => 'How can I pay for a membership on IASSW?',
                        'a_html' =>
                            '<p>Payment can be made using any credit card.</p><p>For an alternate payment method, please email <a href="mailto:communication@iassw-aiets.org">communication@iassw-aiets.org</a>.</p>',
                    ],
                    [
                        'q' => 'I received an error while signing up. What do I do?',
                        'a_html' =>
                            '<p>Double-check that all required fields are entered accurately. If the error persists, please email <a href="mailto:communication@iassw-aiets.org">communication@iassw-aiets.org</a> with a screenshot of the issue.</p>',
                    ],
                    [
                        'q' => "I don't have an invoice number. What do I do?",
                        'a_html' =>
                            '<p>If signing up for a new membership, an invoice number is generated automatically after you submit your application. If renewing without an invoice number, please email <a href="mailto:communication@iassw-aiets.org">communication@iassw-aiets.org</a>.</p>',
                    ],
                    [
                        'q' => 'I need help signing up for membership.',
                        'a_html' =>
                            '<p>Our Secretariat team is happy to guide you through individual, institutional, or bulk membership registration. Please reach out to <a href="mailto:communication@iassw-aiets.org">communication@iassw-aiets.org</a> for assistance.</p>',
                    ],
                    [
                        'q' => 'How can IASSW members become more actively involved in the Association?',
                        'a_html' =>
                            '<p>Members can engage by participating in IASSW committees and Special Interest Groups, hosting conferences and knowledge-sharing initiatives, contributing to joint research projects and publications, and taking part in the governance of the Association. Members are encouraged to identify areas where their expertise can contribute to the Association’s work and to communicate with the Secretariat at <a href="mailto:communication@iassw-aiets.org">communication@iassw-aiets.org</a> about opportunities for engagement.</p>',
                    ],
                ];

                $accountFaqItems = [
                    [
                        'q' => 'Do I need an account on the IASSW website to become a member?',
                        'a_html' =>
                            '<p>Yes. You need an IASSW website account to become a member and to access the features and benefits exclusively offered to IASSW members. You can create your account seamlessly when you join IASSW or renew your membership.</p>',
                    ],
                    [
                        'q' => 'How do I create an account on the IASSW website?',
                        'a_html' =>
                            '<p>When you apply for a new IASSW membership—or renew your existing IASSW membership for the first time in January 2027 on our revamped website—you will be asked to create a new account directly during the online membership or renewal process.</p>',
                    ],
                    [
                        'q' => 'How do I log in to my IASSW account?',
                        'a_html' =>
                            '<p>If you already have an account on the IASSW website, please visit the <a href="' .
                            e(route('member.login')) .
                            '">Member Login</a> page and sign in with your account details. If you do not remember your password, use the <strong>Lost Your Password / Reset Password</strong> link on the login page—a link to create a new password will be sent to you by email.</p>',
                    ],
                    [
                        'q' => 'Do I need to log in before renewing my membership?',
                        'a_html' =>
                            '<p>If you are renewing in early 2027, the answer is most likely no. Because we have revamped our website, most returning members will set up a new website account while completing their renewal, following the step-by-step process outlined above. Once your account is active, you can log in directly for future renewals. If the website still prompts you that an account already exists, please email us at <a href="mailto:communication@iassw-aiets.org">communication@iassw-aiets.org</a> and we will help you.</p>',
                    ],
                    [
                        'q' => 'What should I do if I experience a technical problem during the renewal process?',
                        'a_html' =>
                            '<p>If you experience a technical problem during the renewal process, please email us at <a href="mailto:communication@iassw-aiets.org">communication@iassw-aiets.org</a> and include a screenshot of the issue. This will help us identify and resolve the problem more efficiently.</p>',
                    ],
                    [
                        'q' => 'What if my question(s) is not answered here?',
                        'a_html' =>
                            '<p>If your question(s) is not addressed in these FAQs or you need further assistance, please email us at <a href="mailto:communication@iassw-aiets.org">communication@iassw-aiets.org</a>. We will respond as soon as possible.</p>',
                    ],
                ];
            @endphp

            <div class="mfaq-stack" id="mfaqAccordion">
                @foreach ($faqItems as $idx => $item)
                    <div class="mfaq-card {{ $idx === 0 ? 'open' : '' }}">
                        <button type="button" class="mfaq-card-btn" onclick="this.parentElement.classList.toggle('open')">
                            <div class="mfaq-card-left">
                                <span class="mfaq-num-badge">{{ $idx + 1 }}</span>
                                <span class="mfaq-question-text">{{ $item['q'] }}</span>
                            </div>
                            <span class="mfaq-chevron" aria-hidden="true">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="6 9 12 15 18 9"></polyline>
                                </svg>
                            </span>
                        </button>
                        <div class="mfaq-card-body">
                            {!! $item['a_html'] !!}
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- HOW TO RENEW IASSW MEMBERSHIP GUIDE --}}
            <div class="mfaq-renewal-box" id="how-to-renew">
                <span class="mfaq-renewal-eyebrow">Step-by-Step Renewal Guide</span>
                <h3 class="mfaq-renewal-title">How Do I Renew My IASSW Membership?</h3>
                <p class="mfaq-renewal-lead">
                    If you are looking for guidance on renewing your IASSW membership, the steps below will guide you
                    through the renewal process. If you have any questions or need assistance at any stage, please contact
                    us at <a href="mailto:communication@iassw-aiets.org"
                        style="color:#058cd9;font-weight:600;">communication@iassw-aiets.org</a>. Our team is available to
                    assist you.
                </p>

                <h4 class="mfaq-renewal-subhead">IASSW Membership Renewal Process</h4>
                <p style="margin: 0 0 14px; font-size: 15px; color: #334155; line-height: 1.65;">
                    If you have received an IASSW membership renewal invoice, follow the steps below to renew your
                    membership and continue enjoying the benefits of belonging to IASSW’s global community:
                </p>
                <ol class="mfaq-renewal-steps">
                    <li>
                        <strong>Locate your renewal invoice email:</strong> Membership renewal invoices are emailed to
                        existing members whose memberships are due for renewal. Each email contains a <strong>Renew
                            Membership Online</strong> button that directs you to a dedicated webpage where you can complete
                        your membership renewal.
                    </li>
                    <li>
                        <strong>Click &ldquo;Renew Membership Online&rdquo;:</strong> Open the email you received from
                        IASSW, scroll down to the <strong>Renew Membership Online</strong> button, and click it.
                    </li>
                    <li>
                        <strong>Sign in (or create your account) &amp; complete payment:</strong> Log in to your account—or
                        follow the prompt to create a new account if renewing for the first time on the revamped website—and
                        follow the on-screen instructions to complete your membership renewal and payment.
                    </li>
                </ol>

                <div class="mfaq-renewal-actions">
                    <a href="{{ route('members.join', ['action' => 'renew']) }}" class="mfaq-btn-primary">Renew Membership
                        Online &rarr;</a>
                    <a href="{{ route('member.login') }}" class="mfaq-btn-outline">Member Login</a>
                    <span style="font-size: 13.5px; color: #64748b; margin-left: auto;">
                        Need help? Email <a href="mailto:communication@iassw-aiets.org"
                            style="color:#058cd9;font-weight:600;">communication@iassw-aiets.org</a>
                    </span>
                </div>
            </div>

            {{-- IASSW ACCOUNT – FREQUENTLY ASKED QUESTIONS --}}
            <div class="mfaq-subsection-header" id="account-faqs">
                <h3 class="mfaq-subsection-title">IASSW Account &amp; Renewal – Frequently Asked Questions</h3>
                <p class="mfaq-subsection-desc">
                    Everything you need to know about creating an account, logging in, and renewing your IASSW membership
                    online.
                </p>
            </div>

            <div class="mfaq-stack" id="mfaqAccountAccordion">
                @foreach ($accountFaqItems as $idx => $item)
                    <div class="mfaq-card {{ $idx === 0 ? 'open' : '' }}">
                        <button type="button" class="mfaq-card-btn" onclick="this.parentElement.classList.toggle('open')">
                            <div class="mfaq-card-left">
                                <span class="mfaq-num-badge">{{ $idx + 1 }}</span>
                                <span class="mfaq-question-text">{{ $item['q'] }}</span>
                            </div>
                            <span class="mfaq-chevron" aria-hidden="true">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="6 9 12 15 18 9"></polyline>
                                </svg>
                            </span>
                        </button>
                        <div class="mfaq-card-body">
                            {!! $item['a_html'] !!}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 3. THIRD SECTION: STILL HAVE QUESTIONS? CTA BANNER --}}
    <section class="mfaq-cta-section">
        <div class="mfaq-cta-bg" aria-hidden="true"></div>
        <div class="mfaq-cta-inner">
            <h2 class="mfaq-cta-title">Still have questions?</h2>
            <p class="mfaq-cta-desc">
                Our secretariat team, hosted at the University of Pretoria, South Africa, is ready to assist you with your
                membership enquiries and renewals.
            </p>
            <a href="mailto:communication@iassw-aiets.org" class="btn-mfaq-gold">
                Email: communication@iassw-aiets.org
            </a>
        </div>
    </section>
@endsection
