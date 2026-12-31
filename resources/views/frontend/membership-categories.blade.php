@extends('layouts.master')
@section('title', 'Membership Categories & Pricing – IASSW AIETS')
@section('meta_description', 'Explore official IASSW membership categories, per capita GDP tiers
    ($60/$115/$345 for schools, $20/$35/$50 for individuals), and streamlined registration steps.')

@section('content')
    <style>
        /* ==========================================================
         MEMBERSHIP CATEGORIES & PRICING — EXACT FIGMA MATCH
         Matches Node 1408:2632 ("Members - Membership Categories")
         ========================================================== */

        :root {
            --cat-navy-950: #06152d;
            --cat-navy-900: #081d3b;
            --cat-navy-800: #0c2b54;
            --cat-navy-700: #0c4c81;
            --cat-blue-600: #0284c7;
            --cat-blue-500: #0ea5e9;
            --cat-blue-100: #e0f2fe;
            --cat-blue-50: #f0f9ff;
            --cat-gold-500: #f59e0b;
            --cat-gold-600: #d97706;
            --cat-slate-900: #0f172a;
            --cat-slate-800: #1e293b;
            --cat-slate-600: #475569;
            --cat-slate-500: #64748b;
            --cat-slate-100: #f1f5f9;
        }

        /* --- HERO SECTION --- */
        .cat-hero {
            min-height:560px;
            position: relative;
            background-color: var(--cat-navy-900);
            background-image:
                /* linear-gradient(to right, rgba(8, 24, 48, 0.90) 0%, rgba(12, 32, 64, 0.70) 50%, rgba(8, 22, 44, 0.85) 100%), */
                url('{{ asset('images/membership/bg-hero.svg') }}');
            background-size: cover;
            background-position: center center;
            background-repeat: no-repeat;
            padding: 85px 0 80px;
            color: #ffffff;
            overflow: hidden;
        }

        .cat-hero-content {
            max-width: 860px;
            position: relative;
            z-index: 2;
        }

        .cat-hero-title {
            font-size: clamp(36px, 5.2vw, 56px);
            font-weight: 800;
            color: #ffffff;
            line-height: 1.15;
            letter-spacing: -0.8px;
            margin-bottom: 20px;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }

        .cat-hero-desc {
            font-size: clamp(16px, 2vw, 18.5px);
            line-height: 1.65;
            color: rgba(255, 255, 255, 0.94);
            margin-bottom: 0;
            max-width: 740px;
            font-weight: 400;
        }

        /* --- BREADCRUMB --- */
        .cat-breadcrumb-bar {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 14px 0;
            font-size: 13.5px;
        }

        .cat-breadcrumb-list {
            display: flex;
            align-items: center;
            gap: 10px;
            list-style: none;
            margin: 0;
            padding: 0;
            flex-wrap: wrap;
        }

        .cat-breadcrumb-list li {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--cat-slate-500);
        }

        .cat-breadcrumb-list a {
            color: var(--cat-slate-600);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: color 0.15s ease;
        }

        .cat-breadcrumb-list a:hover {
            color: var(--cat-blue-600);
        }

        .cat-breadcrumb-list .sep {
            color: #cbd5e1;
            font-size: 12px;
        }

        .cat-breadcrumb-list .current {
            color: var(--cat-blue-600);
            font-weight: 600;
        }

        /* --- SECTION 1: PRICING MATRIX TABLE --- */
        .cat-table-section {
            padding: 80px 0 90px;
            background: #ffffff;
        }

        .cat-section-header {
            text-align: center;
            max-width: 860px;
            margin: 0 auto 48px;
        }

        .cat-section-title {
            font-size: clamp(28px, 4vw, 38px);
            font-weight: 800;
            color: var(--cat-slate-900);
            letter-spacing: -0.6px;
            line-height: 1.25;
            margin-bottom: 14px;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }

        /* Table Card */
        .cat-table-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05);
            overflow: hidden;
        }

        .cat-matrix-table {
            width: 100%;
            border-collapse: collapse;
            margin: 0;
        }

        .cat-matrix-table thead tr {
            background: #0f172a;
            color: #ffffff;
        }

        .cat-matrix-table th {
            padding: 16px 24px;
            font-size: 14px;
            font-weight: 700;
            border: none;
            text-align: left;
            letter-spacing: 0.2px;
        }

        .cat-matrix-table td {
            padding: 20px 24px;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: middle;
            font-size: 14.5px;
            color: var(--cat-slate-800);
        }

        .cat-matrix-table tbody tr:last-child td {
            border-bottom: none;
        }

        .cat-matrix-table tbody tr:hover {
            background: #f8fafc;
        }

        .cat-name-title {
            font-weight: 700;
            font-size: 15.5px;
            color: var(--cat-slate-900);
            line-height: 1.3;
            margin-bottom: 3px;
        }

        .cat-name-sub {
            font-size: 13px;
            color: var(--cat-slate-500);
            line-height: 1.35;
        }

        .cat-price-val {
            font-weight: 700;
            font-size: 15px;
            color: var(--cat-slate-900);
        }

        .cat-tag-discount {
            display: inline-block;
            margin-left: 6px;
            font-size: 11.5px;
            font-weight: 600;
            color: #0284c7;
            background: #e0f2fe;
            padding: 3px 8px;
            border-radius: 4px;
            vertical-align: middle;
        }

        .cat-flat-rate {
            color: var(--cat-blue-600);
            font-weight: 700;
            font-size: 14.5px;
        }

        .cat-dash {
            color: #94a3b8;
            font-size: 16px;
        }

        /* --- SECTION 2: HOW TO JOIN (CONNECTED STEPPER) --- */
        .cat-stepper-section {
            background: var(--cat-blue-100);
            padding: 80px 0 90px;
            border-top: 1px solid #bae6fd;
            border-bottom: 1px solid #bae6fd;
        }

        .cat-stepper-header {
            text-align: center;
            max-width: 820px;
            margin: 0 auto 50px;
        }

        .cat-pill-streamlined {
            display: inline-flex;
            align-items: center;
            padding: 5px 16px;
            border-radius: 50px;
            background: #ffffff;
            border: 1px solid #bae6fd;
            color: var(--cat-blue-600);
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 14px;
        }

        .cat-stepper-title {
            font-size: clamp(28px, 4vw, 38px);
            font-weight: 800;
            color: var(--cat-slate-900);
            letter-spacing: -0.6px;
            margin-bottom: 12px;
        }

        .cat-stepper-desc {
            font-size: 16px;
            color: var(--cat-slate-600);
            line-height: 1.65;
            margin: 0 auto;
            max-width: 720px;
        }

        /* Horizontal Stepper Track */
        .cat-stepper-track {
            position: relative;
            display: flex;
            justify-content: space-between;
            margin-bottom: 60px;
        }

        .cat-stepper-line {
            position: absolute;
            top: 24px;
            left: 8%;
            right: 8%;
            height: 2px;
            background: var(--cat-blue-600);
            z-index: 1;
        }

        .cat-step-item {
            position: relative;
            z-index: 2;
            text-align: center;
            flex: 1;
            padding: 0 10px;
        }

        .cat-step-badge {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: var(--cat-blue-600);
            color: #ffffff;
            font-size: 18px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
            box-shadow: 0 4px 12px rgba(2, 132, 199, 0.3);
        }

        .cat-step-title {
            font-size: 14.5px;
            font-weight: 700;
            color: var(--cat-slate-900);
            margin-bottom: 6px;
            line-height: 1.3;
        }

        .cat-step-desc {
            font-size: 12px;
            color: var(--cat-slate-600);
            line-height: 1.5;
        }

        @media (max-width: 860px) {
            .cat-stepper-track {
                flex-direction: column;
                gap: 24px;
            }

            .cat-stepper-line {
                display: none;
            }

            .cat-step-item {
                display: flex;
                align-items: flex-start;
                gap: 16px;
                text-align: left;
                padding: 0;
            }

            .cat-step-badge {
                margin: 0;
                flex-shrink: 0;
            }
        }

        /* --- SECTION 3: TWO HUB CARDS (BULK & MULTI-YEAR) --- */
        .cat-hub-cards-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 28px;
        }

        @media (max-width: 768px) {
            .cat-hub-cards-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
        }

        .cat-hub-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 30px 28px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
            transition: all 0.25s ease;
        }

        .cat-hub-card:hover {
            border-color: #93c5fd;
            box-shadow: 0 10px 24px rgba(2, 132, 199, 0.08);
            transform: translateY(-3px);
        }

        .cat-hub-iconbox {
            width: 46px;
            height: 46px;
            border-radius: 10px;
            background: var(--cat-blue-600);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            margin-bottom: 20px;
            box-shadow: 0 4px 10px rgba(2, 132, 199, 0.25);
        }

        .cat-hub-iconbox svg {
            width: 24px;
            height: 24px;
            fill: currentColor;
        }

        .cat-hub-title {
            font-size: 19px;
            font-weight: 700;
            color: var(--cat-slate-900);
            margin-bottom: 12px;
            line-height: 1.3;
        }

        .cat-hub-desc {
            font-size: 13.5px;
            color: var(--cat-slate-600);
            line-height: 1.65;
            margin-bottom: 22px;
        }

        .cat-hub-link {
            color: var(--cat-gold-600);
            font-weight: 700;
            font-size: 14px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: color 0.15s ease, gap 0.2s ease;
        }

        .cat-hub-link:hover {
            color: #b45309;
            text-decoration: underline;
            gap: 9px;
        }

        /* --- SECTION 4: SECRETARIAT SUPPORT --- */
        .cat-secretariat-section {
            position: relative;
            background: radial-gradient(circle at top center, #0e3f78 0%, #07274f 100%);
            padding: 80px 0 90px;
            color: #ffffff;
            text-align: center;
            overflow: hidden;
        }

        .cat-secretariat-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0.08;
            background-image: radial-gradient(#ffffff 1px, transparent 1px);
            background-size: 28px 28px;
            pointer-events: none;
        }

        .cat-secretariat-content {
            position: relative;
            z-index: 2;
            max-width: 860px;
            margin: 0 auto;
        }

        .cat-pill-inquiries {
            display: inline-flex;
            align-items: center;
            padding: 5px 18px;
            border-radius: 50px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.25);
            color: #ffffff;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 16px;
        }

        .cat-secretariat-desc {
            font-size: 16px;
            color: #cbd5e1;
            line-height: 1.65;
            max-width: 720px;
            margin: 0 auto 34px;
        }

        /* Contact Card Pill */
        .cat-contact-pill {
            background: #ffffff;
            border-radius: 60px;
            padding: 12px 28px;
            max-width: 700px;
            margin: 0 auto 36px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.18);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            text-align: left;
        }

        @media (max-width: 640px) {
            .cat-contact-pill {
                border-radius: 16px;
                padding: 18px 20px;
                flex-direction: column;
                align-items: flex-start;
                gap: 14px;
            }
        }

        .cat-contact-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .cat-avatar {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: #e0f2fe;
            color: var(--cat-blue-600);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .cat-avatar svg {
            width: 22px;
            height: 22px;
            fill: currentColor;
        }

        .cat-officer-name {
            font-size: 15.5px;
            font-weight: 700;
            color: var(--cat-slate-900);
            line-height: 1.3;
        }

        .cat-officer-role {
            font-size: 13px;
            color: var(--cat-slate-500);
            line-height: 1.2;
        }

        .cat-contact-right {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .cat-contact-email {
            color: var(--cat-blue-600);
            font-weight: 600;
            font-size: 14.5px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: color 0.15s ease;
        }

        .cat-contact-email:hover {
            color: var(--cat-navy-700);
            text-decoration: underline;
        }

        .cat-contact-email svg {
            width: 18px;
            height: 18px;
            fill: var(--cat-blue-600);
        }

        /* Secretariat Action Buttons */
        .cat-secretariat-actions {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
            gap: 16px;
        }

        .btn-cat-action-gold {
            background: var(--cat-gold-500);
            color: var(--cat-slate-900);
            font-weight: 700;
            font-size: 15px;
            padding: 13px 32px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.2);
            transition: all 0.2s ease;
            border: none;
        }

        .btn-cat-action-gold:hover {
            background: var(--cat-gold-600);
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
        }
    </style>

    <!-- ==========================================================
         HERO SECTION
         ========================================================== -->
    <section class="site-hero cat-hero">
        <div class="container site-hero__frame">
            <div class="cat-hero-content site-hero__copy">
                <h1 class="cat-hero-title">Membership Categories &amp; Pricing</h1>
                <p class="cat-hero-desc">
                    Membership runs on a calendar year (January–December) for all categories except Individual Life
                    Membership. Dues are structured according to country Per Capita GDP tiers to ensure global equity.
                </p>
            </div>
        </div>
    </section>

    @include('partials.breadcrumb', [
        'items' => [
            ['label' => 'Members', 'url' => url('/members')],
            ['label' => 'Membership Categories'],
        ],
        'badge' => 'Equitable GDP Tiers',
        'badgeIcon' => '🏷️',
    ])

    <!-- ==========================================================
         SECTION 1: OFFICIAL MEMBERSHIP CATEGORIES PRICING TABLE
         ========================================================== -->
    <section class="cat-table-section">
        <div class="container">
            <div class="cat-section-header">
                <h2 class="cat-section-title">Official Membership Categories</h2>
                <p style="max-width: 820px; margin: 12px auto 0; font-size: 16.5px; line-height: 1.7; color: #475569; text-align: center;">
                    Membership is open to institutions (School and Affiliate) and individuals (Individual, Individual Life and Student) worldwide. It provides access to the global community of social work education and opportunities for international collaboration.
                </p>
            </div>

            <!-- Table Card (Exact Figma Match) -->
            <div class="cat-table-card">
                <div class="table-responsive">
                    <table class="cat-matrix-table">
                        @php
                            $tierLow  = $economicCategories['CAT_C'] ?? null;
                            $tierMid  = $economicCategories['CAT_B'] ?? null;
                            $tierHigh = $economicCategories['CAT_A'] ?? null;

                            $fmtMoney = function ($val) {
                                $f = (float) $val;
                                return '$' . (fmod($f, 1.0) == 0.0 ? number_format($f, 0) : number_format($f, 2));
                            };

                            $resolveTierPrice = function ($plan, $cat) {
                                if ($cat) {
                                    $cp = $plan->categoryPrices->firstWhere('economic_category_id', $cat->id);
                                    if ($cp) {
                                        return (float) $cp->price;
                                    }
                                    return round((float) $plan->base_price * (float) ($cat->pricing_multiplier ?: 1), 2);
                                }
                                return (float) $plan->base_price;
                            };
                        @endphp
                        <thead>
                            <tr>
                                <th style="width: 38%;">Category</th>
                                <th style="width: 20%;">GDP &lt; $5,000</th>
                                <th style="width: 20%;">GDP $5,000–$10,000</th>
                                <th style="width: 22%;">GDP &gt; $10,000</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($plans as $plan)
                                @php
                                    $pLow  = $resolveTierPrice($plan, $tierLow);
                                    $pMid  = $resolveTierPrice($plan, $tierMid);
                                    $pHigh = $resolveTierPrice($plan, $tierHigh);
                                    $isLifetime = strtolower((string) $plan->duration_type) === 'lifetime';
                                    $isStudent  = str_contains(strtolower((string) $plan->slug . ' ' . $plan->name), 'student');
                                    $isFlatRate = !$isLifetime && ($pLow == $pMid && $pMid == $pHigh);
                                    $planOffer  = isset($planDiscounts[$plan->id]) ? $planDiscounts[$plan->id]->first() : null;
                                    $planUrl    = route('members.join.plan', $plan->slug);
                                @endphp
                                <tr>
                                    <td>
                                        <div class="cat-name-title">
                                            <a href="{{ $planUrl }}" style="color: inherit; text-decoration: none;">
                                                {{ $plan->name }}
                                            </a>
                                        </div>
                                        @if(!empty($plan->description))
                                            <div class="cat-name-sub">{{ \Illuminate\Support\Str::limit(strip_tags($plan->description), 120) }}</div>
                                        @endif
                                    </td>
                                    <td>
                                        @if($isFlatRate)
                                            <span class="cat-flat-rate">{{ $fmtMoney($pLow) }} / year flat rate</span>
                                            @if($isStudent || !empty($plan->requires_approval))
                                                <span class="cat-tag-discount" style="background:#fef3c7;color:#92400e;">Required Valid Student ID</span>
                                            @endif
                                        @else
                                            <span class="cat-price-val">{{ $fmtMoney($pLow) }}</span>
                                            @if($isLifetime)
                                                <span class="cat-tag-discount">One-time lifetime fee</span>
                                            @endif
                                        @endif
                                    </td>
                                    <td>
                                        <span class="cat-price-val">{{ $fmtMoney($pMid) }}</span>
                                        @if($isLifetime)
                                            <span class="cat-tag-discount">One-time lifetime fee</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="cat-price-val">{{ $fmtMoney($pHigh) }}</span>
                                        @if($isLifetime)
                                            <span class="cat-tag-discount">One-time lifetime fee</span>
                                        @elseif($planOffer && !$isStudent)
                                            <span class="cat-tag-discount">{{ $planOffer->formatted_value }} ({{ $planOffer->code }})</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" style="text-align:center;color:#64748b;padding:32px;">
                                        No active membership plans are configured yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- 2-Tier Access Policy Callout (Members = Full Access | Non-Members = Preview Only) -->
            <div
                style="margin-top:24px;padding:18px 24px;background:#f0f9ff;border:1px solid #bae6fd;border-left:4px solid #0284c7;border-radius:10px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:14px;">
                <div style="max-width:760px;">
                    <div style="font-weight:800;color:#0c4c81;font-size:15px;margin-bottom:4px;">Unified Full Member Access
                        Policy</div>
                    <div style="font-size:13.8px;color:#334155;line-height:1.55;">
                        Website access is organised into two clear levels: <strong>All Paid Members</strong> receive
                        <strong>100% Full Access</strong> to all member resources, archives, and publications regardless of
                        membership category (School, Individual, Affiliate, Student, or Life). <strong>Non-Members</strong>
                        receive limited preview access only.
                    </div>
                </div>
                <a href="{{ route('members.join') }}"
                    style="background:#0c4c81;color:#fff;font-weight:700;font-size:13.5px;padding:10px 20px;border-radius:8px;text-decoration:none;white-space:nowrap;">Join
                    Now &rarr;</a>
            </div>
        </div>
    </section>

    <!-- ==========================================================
         SECTION 2: HOW TO JOIN IASSW (5-STEP STEPPER)
         ========================================================== -->
    <section class="cat-stepper-section">
        <div class="container">
            <div class="cat-stepper-header">
                <div class="cat-pill-streamlined">Streamlined Registration</div>
                <h2 class="cat-stepper-title">How to Join IASSW</h2>
                <p class="cat-stepper-desc">
                    Follow these 5 simple steps to complete your membership enrolment or annual renewal.
                </p>
            </div>

            <!-- Stepper Track -->
            <div class="cat-stepper-track">
                <div class="cat-stepper-line" aria-hidden="true"></div>

                <!-- Step 1 -->
                <div class="cat-step-item">
                    <div class="cat-step-badge">1</div>
                    <div class="cat-step-title">Select Membership Type</div>
                    <div class="cat-step-desc">Choose between School, Individual, Affiliate, or Student tiers.</div>
                </div>

                <!-- Step 2 -->
                <div class="cat-step-item">
                    <div class="cat-step-badge">2</div>
                    <div class="cat-step-title">Select Country of Residence</div>
                    <div class="cat-step-desc">Determine your correct per-capita GDP bracket for equitable pricing.</div>
                </div>

                <!-- Step 3 -->
                <div class="cat-step-item">
                    <div class="cat-step-badge">3</div>
                    <div class="cat-step-title">Click Sign-up Portal</div>
                    <div class="cat-step-desc">Proceed to the relevant secure online registration page.</div>
                </div>

                <!-- Step 4 -->
                <div class="cat-step-item">
                    <div class="cat-step-badge">4</div>
                    <div class="cat-step-title">Complete Details &amp; Checkout</div>
                    <div class="cat-step-desc">Fill in organisation/personal details and complete secure payment.</div>
                </div>

                <!-- Step 5 -->
                <div class="cat-step-item">
                    <div class="cat-step-badge">5</div>
                    <div class="cat-step-title">Approval Confirmation</div>
                    <div class="cat-step-desc">Receive your formal approval confirmation and membership badge by email.
                    </div>
                </div>
            </div>

            <!-- Hub Cards (Bulk & Multi-Year) -->
            <div class="cat-hub-cards-grid">
                <!-- Card 1: Bulk Membership Payment -->
                <div class="cat-hub-card">
                    <div>
                        <div class="cat-hub-iconbox" aria-hidden="true">
                            <!-- Document / Sheet Icon -->
                            <svg viewBox="0 0 24 24">
                                <path
                                    d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z" />
                            </svg>
                        </div>
                        <h3 class="cat-hub-title">Bulk Membership Payment</h3>
                        <p class="cat-hub-desc">
                            Designed for institutions and organisations enrolling multiple members at once. Requires payment
                            type (new/renewal), invoice number (or "NEW"), organisation billing details, country, and a
                            spreadsheet upload (xls / xlsx / numbers, max 20MB) listing each organisation's name, email,
                            contact person, and address.
                        </p>
                    </div>
                    <div>
                        <a href="{{ url('/members/join?mode=bulk') }}" class="cat-hub-link">
                            <span>Access Bulk Upload Portal</span>
                            <svg style="width:14px;height:14px;fill:currentColor" viewBox="0 0 24 24">
                                <path d="M5 12h14M12 5l7 7-7 7" stroke="currentColor" stroke-width="2" fill="none" />
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Card 2: Multi-Year Payments -->
                <div class="cat-hub-card">
                    <div>
                        <div class="cat-hub-iconbox" aria-hidden="true">
                            <!-- Calendar Checkmark Icon -->
                            <svg viewBox="0 0 24 24">
                                <path
                                    d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7z" />
                            </svg>
                        </div>
                        <h3 class="cat-hub-title">Multi-Year Payments</h3>
                        <p class="cat-hub-desc">
                            Enjoy uninterrupted membership benefits and avoid annual renewals by securing membership for 2,
                            3, 4, 5, 10, or 20 years at once across Individual, Affiliate, or School tiers. Coupon code
                            support is fully integrated during checkout for applicable regional discounts.
                        </p>
                    </div>
                    <div>
                        <a href="{{ url('/members/join?mode=multiyear') }}" class="cat-hub-link">
                            <span>Configure Multi-Year Renewal</span>
                            <svg style="width:14px;height:14px;fill:currentColor" viewBox="0 0 24 24">
                                <path d="M5 12h14M12 5l7 7-7 7" stroke="currentColor" stroke-width="2" fill="none" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if (isset($activePublicOffers) && $activePublicOffers->isNotEmpty())
        <section
            style="background:#f0f7ff;padding:54px 20px;border-top:1px solid #dbeafe;border-bottom:1px solid #dbeafe;">
            <div class="container" style="max-width:1160px;margin:0 auto;">
                <div style="text-align:center;margin-bottom:28px;">
                    <span
                        style="display:inline-block;background:#dcfce7;color:#166534;font-size:12px;font-weight:700;padding:4px 14px;border-radius:999px;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:10px;">
                        Active Membership Offers
                    </span>
                    <h2 style="margin:0 0 8px;font-size:clamp(1.5rem,3vw,2rem);font-weight:800;color:#0c4c81;">Current
                        Discounts &amp; Group Offers</h2>
                    <p style="margin:0;color:#475569;font-size:0.95rem;">Apply eligible offer codes directly during
                        checkout or contact the Secretariat for institutional bulk enrolments.</p>
                </div>

                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:18px;">
                    @foreach ($activePublicOffers as $offer)
                        <div
                            style="background:#ffffff;border:1px solid #cbd5e1;border-top:4px solid #0c4c81;border-radius:14px;padding:20px;display:flex;flex-direction:column;justify-content:space-between;gap:12px;box-shadow:0 4px 16px rgba(15,23,42,0.04);">
                            <div>
                                <div
                                    style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:10px;">
                                    <span
                                        style="font-family:ui-monospace,monospace;font-size:12px;font-weight:800;background:#0f172a;color:#fff;padding:4px 10px;border-radius:6px;">{{ $offer->code }}</span>
                                    <span
                                        style="font-size:12px;font-weight:800;background:#dcfce7;color:#166534;padding:4px 10px;border-radius:999px;">{{ $offer->formatted_value }}</span>
                                </div>
                                <h4 style="margin:0 0 6px;font-size:1rem;font-weight:700;color:#0f172a;">
                                    {{ $offer->title }}</h4>
                                @if ($offer->description)
                                    <p style="margin:0;font-size:0.84rem;color:#475569;line-height:1.5;">
                                        {{ $offer->description }}</p>
                                @endif
                            </div>
                            <div
                                style="display:flex;align-items:center;justify-content:space-between;padding-top:10px;border-top:1px solid #f1f5f9;font-size:0.78rem;color:#64748b;">
                                <span>{{ $offer->plan->name ?? 'All Plans' }}</span>
                                <a href="{{ route('members.join') }}"
                                    style="color:#0c4c81;font-weight:700;text-decoration:none;">Apply at Checkout
                                    &rarr;</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- ==========================================================
         SECTION 4: SECRETARIAT SUPPORT / INQUIRIES & ASSISTANCE
         ========================================================== -->
    <section class="cat-secretariat-section">
        <div class="cat-secretariat-bg"></div>
        <div class="container">
            <div class="cat-secretariat-content">
                <div class="cat-pill-inquiries">Membership Enquiries &amp; Assistance</div>
                <p class="cat-secretariat-desc">
                    For personalized membership support, invoice assistance, or alternate payment methods.
                </p>

                <!-- Contact Pill Card -->
                <div class="cat-contact-pill">
                    <div class="cat-contact-left">
                        <div class="cat-avatar">
                            <svg viewBox="0 0 24 24">
                                <path
                                    d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
                            </svg>
                        </div>
                        <div>
                            <div class="cat-officer-name">{{ $secretaryName }}</div>
                            <div class="cat-officer-role">{{ $secretaryRole }}</div>
                        </div>
                    </div>
                    <div class="cat-contact-right">
                        <a href="mailto:{{ $secretaryEmail }}" class="cat-contact-email">
                            <svg viewBox="0 0 24 24">
                                <path
                                    d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z" />
                            </svg>
                            <span>{{ $secretaryEmail }}</span>
                        </a>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="cat-secretariat-actions">
                    <a href="{{ url('/members/join') }}" class="btn-cat-action-gold">Apply / Join Online</a>
                    <a href="{{ url('/members/why-join') }}" class="btn-cat-action-gold">Why Join IASSW?</a>
                </div>
            </div>
        </div>
    </section>
@endsection
