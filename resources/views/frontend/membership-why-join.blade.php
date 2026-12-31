@extends('layouts.master')
@section('title', 'Why Join IASSW? – Benefits, Representation & Community')
@section('meta_description',
    'Discover why schools of social work, educators and institutions worldwide join IASSW:
    democratic representation, congress discounts, research grants, UN consultative advocacy, and global networking.')

@section('content')
    <style>
        /* ==========================================================
             WHY JOIN IASSW — EXACT FIGMA MATCH (Node 1388:2299)
             ========================================================== */

        :root {
            --why-navy-900: #203c85;
            --why-navy-800: #2345ac;
            --why-navy-700: #0c4c81;
            --why-blue-brand: #058cd9;
            --why-gold-cta: #dda200;
            --why-gold-btn: #f4a724;
            --why-dark-text: #111827;
            --why-slate-text: #6b788f;
            --why-card-border: #e8eef5;
        }

        /* --- HERO SECTION --- */
        .why-hero-section {
            min-height: 560px;
            position: relative;
            background-color: #1a336c;
            background: linear-gradient(135deg, #182e63 0%, #20419e 50%, #182e63 100%);
           
            padding: 95px 0 90px;
            color: #ffffff;
            overflow: hidden;
            display: flex;
            align-items: center;
        }

        .why-hero-collage {

            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            background-image: url('{{ asset('images/membership/why-join/why-join-Membership.svg') }}');
            background-size: cover;
            background-position: center center;
            opacity: 0.95;
            pointer-events: none;
        }

        .why-hero-texture {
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

        .why-hero-content {
            position: relative;
            z-index: 2;
            max-width: 900px;
        }

        .why-hero-title {
            font-size: clamp(38px, 4.4vw, 56px);
            font-weight: 800;
            color: #ffffff;
            line-height: 1.15;
            letter-spacing: -0.6px;
            margin-bottom: 18px;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }

        .why-hero-desc {
            font-size: clamp(16px, 1.6vw, 19px);
            line-height: 1.45;
            color: #ffffff;
            margin-bottom: 34px;
            max-width: 820px;
            font-weight: 400;
            font-family: 'Inter', sans-serif;
            text-shadow: 0 1px 3px rgba(0, 0, 0, 0.4);
        }

        .why-hero-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 16px;
        }

        .btn-hero-gold {
            background: #f4a724;
            color: #061a47;
            font-weight: 700;
            font-size: 15px;
            padding: 14px 34px;
            border-radius: 12px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
            border: none;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.25);
        }

        .btn-hero-gold:hover {
            background: #e59918;
            color: #000000;
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.35);
        }

        .btn-hero-white {
            background: #ffffff;
            color: #0c4c81;
            font-weight: 700;
            font-size: 15px;
            padding: 14px 28px;
            border-radius: 12px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
            border: none;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.2);
        }

        .btn-hero-white:hover {
            background: #f8fafc;
            color: #062a4a;
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.28);
        }

        /* --- BREADCRUMB --- */
        .why-breadcrumb-bar {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 12px 0;
            font-size: 14px;
            height: 44px;
            display: flex;
            align-items: center;
        }

        .why-breadcrumb-list {
            display: flex;
            align-items: center;
            gap: 10px;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .why-breadcrumb-list li {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #64748b;
        }

        .why-breadcrumb-list a {
            color: #64748b;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: color 0.15s ease;
        }

        .why-breadcrumb-list a:hover {
            color: #234193;
        }

        .why-breadcrumb-list .sep {
            color: #94a3b8;
            font-size: 14px;
        }

        .why-breadcrumb-list .current {
            color: #234193;
            font-weight: 700;
        }

        /* --- TANGIBLE BENEFITS GRID SECTION --- */
        .why-benefits-section {
            padding: 85px 0 95px;
            background: #ffffff;
        }

        .why-section-header {
            text-align: center;
            max-width: 1089px;
            margin: 0 auto 55px;
        }

        .why-section-title {
            font-size: clamp(28px, 3.2vw, 36px);
            font-weight: 700;
            color: #111827;
            letter-spacing: -0.5px;
            line-height: 1.25;
            margin-bottom: 14px;
            font-family: 'Inter', sans-serif;
        }

        .why-section-subtitle {
            font-size: 18px;
            color: #6b788f;
            line-height: 28px;
            margin: 0 auto;
            max-width: 1076px;
            font-weight: 400;
            font-family: 'Inter', sans-serif;
        }

        /* Benefits Grid */
        .why-cards-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
            max-width: 1200px;
            margin: 0 auto;
        }

        @media (max-width: 991px) {
            .why-cards-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 20px;
            }
        }

        @media (max-width: 640px) {
            .why-cards-grid {
                grid-template-columns: 1fr;
                gap: 18px;
            }
        }

        /* Benefit Card */
        .why-card {
            background: #ffffff;
            border: 1px solid #e8eef5;
            border-radius: 12px;
            padding: 26px 28px 18px;
            min-height: 268px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: all 0.25s ease;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
        }

        .why-card:hover {
            border-color: #93c5fd;
            box-shadow: 0 8px 24px rgba(5, 140, 217, 0.1);
            transform: translateY(-3px);
        }

        .why-card-list {
            margin: 10px 0 0;
            padding-left: 18px !important;
            list-style: disc outside !important;
            list-style-type: disc !important;
            color: #475569;
            font-size: 14px;
            line-height: 1.6;
        }

        .why-card-list li {
            list-style: disc outside !important;
            list-style-type: disc !important;
            margin-bottom: 6px;
        }

        .why-card-list li:last-child {
            margin-bottom: 0;
        }

        .why-closing-banner {
            max-width: 1200px;
            margin: 38px auto 0;
            background: linear-gradient(135deg, #f0f9ff 0%, #eff6ff 100%);
            border: 1px solid #bae6fd;
            border-left: 5px solid #0c4c81;
            border-radius: 12px;
            padding: 26px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            flex-wrap: wrap;
        }

        .why-closing-banner p {
            margin: 0;
            font-size: 16.5px;
            line-height: 1.7;
            color: #0f172a;
            font-weight: 500;
            flex: 1;
            min-width: 260px;
        }

        .why-closing-banner a {
            background: #0c4c81;
            color: #ffffff;
            text-decoration: none;
            font-weight: 700;
            font-size: 14.5px;
            padding: 13px 24px;
            border-radius: 8px;
            white-space: nowrap;
            transition: background 0.2s ease, transform 0.2s ease;
        }

        .why-closing-banner a:hover {
            background: #07355c;
            color: #ffffff;
            transform: translateY(-1px);
        }

        .why-card-iconbox {
            width: 48px;
            height: 45px;
            border-radius: 4px;
            background: #058cd9;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            margin-bottom: 16px;
        }

        .why-card-iconbox img,
        .why-card-iconbox svg {
            width: 28px;
            height: 28px;
            object-fit: contain;
        }

        .why-card-title {
            font-size: 20px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 10px;
            line-height: 1.3;
            font-family: 'Inter', sans-serif;
        }

        .why-card-desc {
            font-size: 14px;
            color: #64748b;
            line-height: 1.5;
            margin: 0 0 14px;
            font-weight: 400;
            font-family: 'Inter', sans-serif;
        }

        .why-card-footer {
            border-top: 1px solid #e8eef5;
            padding-top: 12px;
            margin-top: auto;
        }

        .why-card-link {
            font-size: 14px;
            font-weight: 400;
            color: #058cd9;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            transition: color 0.15s ease;
            font-family: 'Inter', sans-serif;
        }

        .why-card-link:hover {
            color: #026aa7;
            text-decoration: underline;
        }

        /* --- CALENDAR YEAR NOTICE SECTION --- */
        .why-term-section {
            background: #ddf3ff;
            padding: 60px 0 65px;
            text-align: center;
        }

        .why-term-inner {
            max-width: 980px;
            margin: 0 auto;
        }

        .why-term-title {
            font-size: clamp(26px, 3.2vw, 36px);
            font-weight: 700;
            color: #111827;
            letter-spacing: -0.4px;
            margin-bottom: 14px;
            line-height: 40px;
            font-family: 'Inter', sans-serif;
        }

        .why-term-desc {
            font-size: 16px;
            color: #6b788f;
            line-height: 24px;
            max-width: 808px;
            margin: 0 auto 30px;
            font-weight: 400;
            font-family: 'Inter', sans-serif;
        }

        .btn-why-renew {
            background: #dda200;
            color: #ffffff;
            font-weight: 700;
            font-size: 18px;
            padding: 15px 44px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
            border: none;
            box-shadow: 0 4px 12px rgba(221, 162, 0, 0.3);
        }

        .btn-why-renew:hover {
            background: #c48f00;
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(221, 162, 0, 0.45);
        }

        /* --- SECRETARIAT SUPPORT SECTION --- */
        .why-secretariat-section {
            position: relative;
            background-color: #0c4c81;
            padding: 75px 0 85px;
            color: #ffffff;
            text-align: center;
            overflow: hidden;
        }

        .why-secretariat-bg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            background-image: url('{{ asset('images/membership/why-join/world-map-pattern.png') }}');
            background-size: cover;
            background-position: center;
            opacity: 0.10;
            pointer-events: none;
        }

        .why-secretariat-content {
            position: relative;
            z-index: 2;
            max-width: 896px;
            margin: 0 auto;
        }

        .why-pill-badge {
            display: inline-flex;
            align-items: center;
            padding: 6px 20px;
            border-radius: 50px;
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid #e5edf7;
            color: #3b82f6;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .why-secretariat-title {
            font-size: clamp(28px, 3.8vw, 36px);
            font-weight: 700;
            color: #ffffff;
            letter-spacing: -0.5px;
            margin-bottom: 14px;
            line-height: 40px;
            font-family: 'Inter', sans-serif;
        }

        .why-secretariat-desc {
            font-size: 16px;
            color: #ddf3ff;
            line-height: 24px;
            max-width: 672px;
            margin: 0 auto 32px;
            font-weight: 400;
            font-family: 'Inter', sans-serif;
        }

        /* Contact Pill Card */
        .why-contact-pill {
            background: #ffffff;
            border-radius: 8px;
            padding: 11px 28px;
            max-width: 715px;
            margin: 0 auto 36px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.12);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            text-align: left;
        }

        @media (max-width: 680px) {
            .why-contact-pill {
                padding: 16px 20px;
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }
        }

        .why-contact-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .why-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e0f2fe;
            color: #058cd9;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .why-avatar img,
        .why-avatar svg {
            width: 24px;
            height: 24px;
        }

        .why-officer-name {
            font-size: 18px;
            font-weight: 700;
            color: #111827;
            line-height: 20px;
            font-family: 'Inter', sans-serif;
        }

        .why-officer-role {
            font-size: 15px;
            color: #6b788f;
            line-height: 20px;
            font-family: 'Inter', sans-serif;
        }

        .why-contact-divider {
            width: 1px;
            height: 40px;
            background-color: #e2e8f0;
        }

        @media (max-width: 680px) {
            .why-contact-divider {
                display: none;
            }
        }

        .why-contact-right {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .why-contact-email {
            color: #6b788f;
            font-weight: 400;
            font-size: 16px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: color 0.15s ease;
            font-family: 'Inter', sans-serif;
        }

        .why-contact-email:hover {
            color: #0c4c81;
            text-decoration: underline;
        }

        .why-contact-email img,
        .why-contact-email svg {
            width: 22px;
            height: 17px;
        }

        /* Secretariat Action Buttons */
        .why-secretariat-actions {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
            gap: 16px;
        }

        .btn-why-action-gold {
            background: #dda200;
            color: #ffffff;
            font-weight: 700;
            font-size: 18px;
            padding: 15px 34px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
            border: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .btn-why-action-gold:hover {
            background: #c48f00;
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.25);
        }
    </style>

    @php
        $wj = $whyJoinSettings ?? \App\Http\Controllers\Admin\ContentController::getWhyJoinSettings();
        $benefitRecords = isset($benefits)
            ? $benefits
            : \App\Models\Content::where('type', 'benefit')
                ->where('published', true)
                ->orderBy('sort')
                ->orderBy('id')
                ->get();

        $resolveWhyUrl = function (?string $rawUrl): string {
            $u = trim((string) $rawUrl);
            if ($u === '') {
                return '#';
            }
            if (
                str_starts_with($u, '#') ||
                str_starts_with($u, 'http://') ||
                str_starts_with($u, 'https://') ||
                str_starts_with($u, 'mailto:')
            ) {
                return $u;
            }
            return url($u);
        };
    @endphp

    <!-- ==========================================================
             HERO SECTION (100% Dynamic via Admin -> Benefits (Why Join))
             ========================================================== -->
    <section class="site-hero why-hero-section">
        <div class="why-hero-collage"></div>
        <div class="why-hero-texture"></div>
        <div class="container position-relative site-hero__frame">
            <div class="why-hero-content site-hero__copy">
                <h1 class="why-hero-title">{{ $wj['why_join_hero_title'] ?? 'Why Join IASSW?' }}</h1>
                <p class="why-hero-desc">
                    {{ $wj['why_join_hero_desc'] ?? '' }}
                </p>
                <div class="why-hero-actions site-hero__actions">
                    @if (!empty($wj['why_join_hero_btn1_label']))
                        <a href="{{ $resolveWhyUrl($wj['why_join_hero_btn1_url'] ?? '/about') }}"
                            class="btn-hero-gold">{{ $wj['why_join_hero_btn1_label'] }}</a>
                    @endif
                    @if (!empty($wj['why_join_hero_btn2_label']))
                        <a href="{{ $resolveWhyUrl($wj['why_join_hero_btn2_url'] ?? '#benefits') }}"
                            class="btn-hero-white">{{ $wj['why_join_hero_btn2_label'] }}</a>
                    @endif
                </div>
            </div>
        </div>
    </section>

    @include('partials.breadcrumb', [
        'items' => [
            ['label' => 'Members', 'url' => url('/members')],
            ['label' => $wj['why_join_hero_title'] ?? 'Why Join IASSW'],
        ],
        'badge' => 'Member Benefits',
        'badgeIcon' => '✨',
    ])

    <!-- ==========================================================
             CORE BENEFITS GRID SECTION (100% Dynamic from CMS)
             ========================================================== -->
    <section class="why-benefits-section" id="benefits">
        <div class="container">
            <div class="why-section-header">
                <h2 class="why-section-title">
                    {{ $wj['why_join_sec_title'] ?? 'Opportunities & Benefits of IASSW Membership' }}</h2>
                @if (!empty($wj['why_join_sec_subtitle']))
                    <p class="why-section-subtitle">
                        {{ $wj['why_join_sec_subtitle'] }}
                    </p>
                @endif
            </div>

            <div class="why-cards-grid">
                @foreach ($benefitRecords as $bItem)
                    @php
                        $bd = is_array($bItem->data) ? $bItem->data : [];
                        $bTitle = trim((string) ($bd['title'] ?? ''));
                        $bText = trim((string) ($bd['text'] ?? ''));
                        $bBulletsRaw = trim((string) ($bd['bullets'] ?? ''));
                        $bBullets =
                            $bBulletsRaw !== ''
                                ? array_values(
                                    array_filter(
                                        array_map('trim', preg_split('/\r\n|\r|\n/', strip_tags($bBulletsRaw))),
                                    ),
                                )
                                : [];
                        $bLinkLabel = trim((string) ($bd['link'] ?? ''));
                        $bLinkUrl = trim((string) ($bd['link_url'] ?? ''));
                        $bIcon = strtolower(trim((string) ($bd['icon'] ?? 'globe')));
                    @endphp
                    <div class="why-card">
                        <div>
                            <div class="why-card-iconbox" aria-hidden="true">
                                @switch($bIcon)
                                    @case('funding')
                                        <img src="{{ asset('images/membership/why-join/icon-funding.svg') }}"
                                            alt="{{ $bTitle }}">
                                    @break

                                    @case('un')
                                        <img src="{{ asset('images/membership/why-join/icon-un-rep.svg') }}"
                                            alt="{{ $bTitle }}">
                                    @break

                                    @case('governance')
                                        <img src="{{ asset('images/membership/why-join/icon-scale.svg') }}"
                                            alt="{{ $bTitle }}">
                                    @break

                                    @case('groups')
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" style="width:24px; height:24px;">
                                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                                            <circle cx="9" cy="7" r="4" />
                                            <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                                            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                        </svg>
                                    @break

                                    @case('heart')
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" style="width:24px; height:24px;">
                                            <path
                                                d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                                        </svg>
                                    @break

                                    @case('award')
                                        <svg viewBox="0 0 24 24" fill="currentColor" style="width:24px; height:24px;">
                                            <path
                                                d="M12 2C8.69 2 6 4.69 6 8c0 1.93.92 3.65 2.34 4.74L6 22l6-3.5 6 3.5-2.34-9.26C17.08 11.65 18 9.93 18 8c0-3.31-2.69-6-6-6zm0 9c-1.66 0-3-1.34-3-3s1.34-3 3-3 3 1.34 3 3-1.34 3-3 3z" />
                                        </svg>
                                    @break

                                    @case('discount')
                                        <svg viewBox="0 0 24 24" fill="currentColor" style="width:24px; height:24px;">
                                            <path
                                                d="M21.41 11.58l-9-9A2 2 0 0 0 11 2H4a2 2 0 0 0-2 2v7a2 2 0 0 0 .59 1.42l9 9A2 2 0 0 0 13 22a2 2 0 0 0 1.41-.59l7-7a2 2 0 0 0 0-2.83zM6.5 8C5.67 8 5 7.33 5 6.5S5.67 5 6.5 5 8 5.67 8 6.5 7.33 8 6.5 8z" />
                                        </svg>
                                    @break

                                    @case('book')
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" style="width:24px; height:24px;">
                                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
                                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" />
                                        </svg>
                                    @break

                                    @default
                                        <img src="{{ asset('images/membership/why-join/icon-global-network.svg') }}"
                                            alt="{{ $bTitle }}">
                                @endswitch
                            </div>
                            <h3 class="why-card-title">{{ $bTitle }}</h3>
                            @if ($bText !== '')
                                <p class="why-card-desc">{!! nl2br(e(strip_tags($bText))) !!}</p>
                            @endif
                            @if (!empty($bBullets))
                                <ul class="why-card-list">
                                    @foreach ($bBullets as $line)
                                        <li>{{ $line }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                        @if ($bLinkLabel !== '')
                            <div class="why-card-footer">
                                <a href="{{ $resolveWhyUrl($bLinkUrl !== '' ? $bLinkUrl : '/members/join') }}"
                                    class="why-card-link">{{ $bLinkLabel }}</a>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            @if (!empty($wj['why_join_closing_text']))
                <!-- Closing Callout -->
                <div class="why-closing-banner">
                    <p>{{ $wj['why_join_closing_text'] }}</p>
                    @if (!empty($wj['why_join_closing_btn_label']))
                        <a href="{{ $resolveWhyUrl($wj['why_join_closing_btn_url'] ?? '/members/join') }}">{{ $wj['why_join_closing_btn_label'] }}
                            &rarr;</a>
                    @endif
                </div>
            @endif
        </div>
    </section>

    <!-- ==========================================================
             MEMBERSHIP TERM & CALENDAR YEAR CYCLE
             ========================================================== -->
    <section class="why-term-section">
        <div class="container">
            <div class="why-term-inner">
                <h2 class="why-term-title">{{ $wj['why_join_term_title'] ?? 'Membership Term & Calendar Year Cycle' }}</h2>
                <p class="why-term-desc">
                    {{ $wj['why_join_term_desc'] ?? '' }}
                </p>
                @if (!empty($wj['why_join_term_btn_label']))
                    <a href="{{ $resolveWhyUrl($wj['why_join_term_btn_url'] ?? '/members/join') }}"
                        class="btn-why-renew">{{ $wj['why_join_term_btn_label'] }}</a>
                @endif
            </div>
        </div>
    </section>

    <!-- ==========================================================
             SECRETARIAT SUPPORT / HAVE QUESTIONS?
             ========================================================== -->
    <section class="why-secretariat-section">
        <div class="why-secretariat-bg"></div>
        <div class="container">
            <div class="why-secretariat-content">
                @if (!empty($wj['why_join_support_badge']))
                    <div class="why-pill-badge">{{ $wj['why_join_support_badge'] }}</div>
                @endif
                <h2 class="why-secretariat-title">{{ $wj['why_join_support_title'] ?? 'Have Questions About Membership?' }}
                </h2>
                <p class="why-secretariat-desc">
                    {{ $wj['why_join_support_desc'] ?? '' }}
                </p>

                <!-- Contact Pill Card -->
                <div class="why-contact-pill">
                    <div class="why-contact-left">
                        <div class="why-avatar">
                            <img src="{{ asset('images/membership/why-join/icon-user.svg') }}" alt="Secretary">
                        </div>
                        <div>
                            <div class="why-officer-name">
                                {{ $wj['why_join_officer_name'] ?? 'Dr. Janestic Mwende-Twikirize' }}</div>
                            <div class="why-officer-role">{{ $wj['why_join_officer_role'] ?? 'IASSW Secretary' }}</div>
                        </div>
                    </div>
                    <div class="why-contact-divider"></div>
                    <div class="why-contact-right">
                        @php $officerEmail = trim((string) ($wj['why_join_officer_email'] ?? 'secretary25@iassw-aiets.org')); @endphp
                        <a href="mailto:{{ $officerEmail }}" class="why-contact-email">
                            <img src="{{ asset('images/membership/why-join/icon-mail.svg') }}" alt="Email">
                            <span>{{ $officerEmail }}</span>
                        </a>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="why-secretariat-actions">
                    @if (!empty($wj['why_join_action1_label']))
                        <a href="{{ $resolveWhyUrl($wj['why_join_action1_url'] ?? '/members/categories') }}"
                            class="btn-why-action-gold">{{ $wj['why_join_action1_label'] }}</a>
                    @endif
                    @if (!empty($wj['why_join_action2_label']))
                        <a href="{{ $resolveWhyUrl($wj['why_join_action2_url'] ?? '/members/join') }}"
                            class="btn-why-action-gold">{{ $wj['why_join_action2_label'] }}</a>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
